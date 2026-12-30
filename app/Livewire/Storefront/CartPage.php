<?php

namespace App\Livewire\Storefront;

use App\Services\CartService;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.storefront')]
#[Title('Your Cart — Vellora')]
class CartPage extends Component
{
    public function increment(int $productId): void
    {
        $cart = app(CartService::class);
        $current = collect(session('cart', []))->get($productId, 0);
        $cart->updateQty($productId, $current + 1);
        $this->dispatch('cart-updated');
    }

    public function decrement(int $productId): void
    {
        $cart = app(CartService::class);
        $current = collect(session('cart', []))->get($productId, 0);
        $cart->updateQty($productId, $current - 1);
        $this->dispatch('cart-updated');
    }

    public function remove(int $productId): void
    {
        app(CartService::class)->remove($productId);
        $this->dispatch('cart-updated');
    }

    public function render()
    {
        $cart = app(CartService::class);

        return view('livewire.storefront.cart-page', [
            'items' => $cart->items(),
            'subtotal' => $cart->subtotal(),
        ]);
    }
}
