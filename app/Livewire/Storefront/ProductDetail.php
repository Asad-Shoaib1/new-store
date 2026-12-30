<?php

namespace App\Livewire\Storefront;

use App\Models\Product;
use App\Services\CartService;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.storefront')]
class ProductDetail extends Component
{
    public Product $product;

    public int $qty = 1;

    public function mount(Product $product): void
    {
        $this->product = $product->load(['images', 'category.parent']);
    }

    public function incrementQty(): void
    {
        $this->qty = min($this->qty + 1, max(1, $this->product->stock));
    }

    public function decrementQty(): void
    {
        $this->qty = max(1, $this->qty - 1);
    }

    public function addToCart(): void
    {
        if ($this->product->stock < 1) {
            return;
        }

        $this->qty = max(1, min($this->qty, $this->product->stock));

        app(CartService::class)->add($this->product->id, $this->qty);

        $this->dispatch('cart-updated');
        $this->dispatch('product-added-to-cart');
        $this->dispatch('toast', message: 'Added to your cart');
    }

    public function render()
    {
        return view('livewire.storefront.product-detail', [
            'related' => Product::with('category')
                ->where('category_id', $this->product->category_id)
                ->whereKeyNot($this->product->id)
                ->take(4)
                ->get(),
        ])->title($this->product->name.' — Vellora');
    }
}
