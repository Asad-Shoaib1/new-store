<?php

namespace App\Livewire\Storefront;

use App\Models\Order;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.storefront')]
#[Title('Order Confirmed — Vellora')]
class OrderConfirmation extends Component
{
    public Order $order;

    public function mount(string $orderNumber): void
    {
        $this->order = Order::with('items')
            ->where('order_number', $orderNumber)
            ->firstOrFail();
    }

    public function render()
    {
        return view('livewire.storefront.order-confirmation');
    }
}
