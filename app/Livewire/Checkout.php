<?php

namespace App\Livewire;

use App\Jobs\LowStockNotification;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class Checkout extends Component
{
    public function placeOrder(): void
    {
        $user = Auth::user();
        $cart = $user->cart;

        if (!$cart || $cart->items->isEmpty()) {
            session()->flash('error', 'Your cart is empty.');
            return;
        }

        // Validate stock availability
        foreach ($cart->items as $item) {
            if ($item->quantity > $item->product->stock_quantity) {
                session()->flash('error', "Not enough stock for {$item->product->name}.");
                return;
            }
        }

        DB::transaction(function () use ($cart, $user) {
            // Create order
            $order = Order::create([
                'user_id' => $user->id,
                'total' => $cart->total,
                'status' => 'completed',
            ]);

            // Create order items and update stock
            foreach ($cart->items as $item) {
                $order->items()->create([
                    'product_id' => $item->product_id,
                    'quantity' => $item->quantity,
                    'price' => $item->product->price,
                ]);

                // Decrease stock
                $item->product->decrement('stock_quantity', $item->quantity);

                // Check for low stock
                if ($item->product->fresh()->isLowStock()) {
                    LowStockNotification::dispatch($item->product);
                }
            }

            // Clear cart
            $cart->items()->delete();
        });

        $this->dispatch('cart-updated');
        session()->flash('success', 'Order placed successfully!');
        $this->redirect(route('orders'));
    }

    public function render()
    {
        $cart = Auth::user()->cart;
        $items = $cart ? $cart->items()->with('product')->get() : collect();
        $total = $cart ? $cart->total : 0;

        return view('livewire.checkout', [
            'items' => $items,
            'total' => $total,
        ]);
    }
}
