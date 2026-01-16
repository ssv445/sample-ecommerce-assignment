<?php

namespace App\Livewire;

use App\Models\CartItem;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\On;
use Livewire\Component;

class ShoppingCart extends Component
{
    #[On('cart-updated')]
    public function refreshCart(): void
    {
        // This will trigger a re-render
    }

    public function updateQuantity(int $itemId, int $quantity): void
    {
        $cartItem = CartItem::findOrFail($itemId);

        // Verify ownership
        if ($cartItem->cart->user_id !== Auth::id()) {
            return;
        }

        if ($quantity < 1) {
            $this->removeItem($itemId);
            return;
        }

        if ($quantity > $cartItem->product->stock_quantity) {
            session()->flash('error', 'Not enough stock available.');
            return;
        }

        $cartItem->update(['quantity' => $quantity]);
        $this->dispatch('cart-updated');
    }

    public function removeItem(int $itemId): void
    {
        $cartItem = CartItem::findOrFail($itemId);

        // Verify ownership
        if ($cartItem->cart->user_id !== Auth::id()) {
            return;
        }

        $cartItem->delete();
        $this->dispatch('cart-updated');
        session()->flash('success', 'Item removed from cart.');
    }

    public function render()
    {
        $cart = Auth::user()->cart;
        $items = $cart ? $cart->items()->with('product')->get() : collect();
        $total = $cart ? $cart->total : 0;

        return view('livewire.shopping-cart', [
            'items' => $items,
            'total' => $total,
        ]);
    }
}
