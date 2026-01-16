<?php

namespace App\Livewire;

use App\Jobs\LowStockNotification;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class ProductList extends Component
{
    public string $search = '';

    public function addToCart(int $productId): void
    {
        $product = Product::findOrFail($productId);

        if ($product->stock_quantity < 1) {
            session()->flash('error', 'Product is out of stock.');
            return;
        }

        $user = Auth::user();
        $cart = $user->getOrCreateCart();

        $cartItem = $cart->items()->where('product_id', $productId)->first();

        if ($cartItem) {
            if ($cartItem->quantity >= $product->stock_quantity) {
                session()->flash('error', 'Not enough stock available.');
                return;
            }
            $cartItem->increment('quantity');
        } else {
            $cart->items()->create([
                'product_id' => $productId,
                'quantity' => 1,
            ]);
        }

        // Check for low stock and dispatch job
        if ($product->isLowStock()) {
            LowStockNotification::dispatch($product);
        }

        $this->dispatch('cart-updated');
        session()->flash('success', 'Product added to cart!');
    }

    public function render()
    {
        $products = Product::query()
            ->when($this->search, function ($query) {
                $query->where('name', 'like', '%' . $this->search . '%')
                    ->orWhere('description', 'like', '%' . $this->search . '%');
            })
            ->orderBy('name')
            ->paginate(12);

        return view('livewire.product-list', [
            'products' => $products,
        ]);
    }
}
