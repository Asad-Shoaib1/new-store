<?php

namespace App\Livewire\Admin;

use App\Models\Order;
use App\Models\Product;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.admin', ['title' => 'Dashboard'])]
class Dashboard extends Component
{
    public function render()
    {
        return view('livewire.admin.dashboard', [
            'totalProducts' => Product::count(),
            'lowStockCount' => Product::where('stock', '<', 5)->count(),
            'totalOrders' => Order::count(),
            'pendingOrders' => Order::where('status', 'pending')->count(),
            'revenue' => (int) Order::where('payment_status', 'paid')->sum('total'),
            'recentOrders' => Order::latest()->take(6)->get(),
        ]);
    }
}
