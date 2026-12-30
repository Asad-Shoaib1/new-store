<?php

namespace App\Livewire\Admin;

use App\Models\Order;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.admin', ['title' => 'Order Detail'])]
class OrderDetail extends Component
{
    public Order $order;

    public string $status = '';

    public function mount(Order $order): void
    {
        $this->order = $order->load('items.product');
        $this->status = $order->status;
    }

    public function updateStatus(): void
    {
        $this->validate([
            'status' => ['required', 'in:pending,processing,shipped,delivered,cancelled'],
        ]);

        $this->order->update(['status' => $this->status]);

        session()->flash('success', 'Order status updated.');
    }

    public function render()
    {
        return view('livewire.admin.order-detail');
    }
}
