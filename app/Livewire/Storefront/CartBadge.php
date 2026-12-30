<?php

namespace App\Livewire\Storefront;

use App\Services\CartService;
use Livewire\Attributes\On;
use Livewire\Component;

class CartBadge extends Component
{
    #[On('cart-updated')]
    public function refreshBadge(): void
    {
        // Re-render only; the count is read fresh from the session in render().
    }

    public function render()
    {
        return view('livewire.storefront.cart-badge', [
            'count' => app(CartService::class)->count(),
        ]);
    }
}
