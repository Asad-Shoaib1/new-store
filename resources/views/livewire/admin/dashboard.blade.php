<div>
    <x-admin-flash />

    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <div class="rounded-xl border border-slate-200 bg-white p-5">
            <p class="text-xs font-medium uppercase tracking-wide text-slate-400">Total Products</p>
            <p class="mt-2 text-2xl font-semibold text-slate-900">{{ $totalProducts }}</p>
        </div>
        <div class="rounded-xl border border-slate-200 bg-white p-5">
            <p class="text-xs font-medium uppercase tracking-wide text-slate-400">Low Stock (&lt; 5)</p>
            <p class="mt-2 text-2xl font-semibold text-amber-600">{{ $lowStockCount }}</p>
        </div>
        <div class="rounded-xl border border-slate-200 bg-white p-5">
            <p class="text-xs font-medium uppercase tracking-wide text-slate-400">Total Orders</p>
            <p class="mt-2 text-2xl font-semibold text-slate-900">{{ $totalOrders }}</p>
            <p class="mt-1 text-xs text-slate-400">{{ $pendingOrders }} pending</p>
        </div>
        <div class="rounded-xl border border-slate-200 bg-white p-5">
            <p class="text-xs font-medium uppercase tracking-wide text-slate-400">Revenue (Paid)</p>
            <p class="mt-2 text-2xl font-semibold text-emerald-700">Rs. {{ number_format($revenue) }}</p>
        </div>
    </div>

    <div class="mt-8 rounded-xl border border-slate-200 bg-white">
        <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
            <h2 class="text-sm font-semibold text-slate-800">Recent Orders</h2>
            <a href="{{ route('admin.orders') }}" class="text-xs font-medium text-indigo-600 hover:underline">View all</a>
        </div>

        @if ($recentOrders->isEmpty())
            <p class="px-5 py-8 text-center text-sm text-slate-400">No orders yet.</p>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-100 text-sm">
                    <thead>
                        <tr class="text-left text-xs uppercase tracking-wide text-slate-400">
                            <th class="px-5 py-3 font-medium">Order</th>
                            <th class="px-5 py-3 font-medium">Customer</th>
                            <th class="px-5 py-3 font-medium">Total</th>
                            <th class="px-5 py-3 font-medium">Payment</th>
                            <th class="px-5 py-3 font-medium">Status</th>
                            <th class="px-5 py-3 font-medium">Placed</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($recentOrders as $order)
                            <tr class="hover:bg-slate-50">
                                <td class="px-5 py-3">
                                    <a href="{{ route('admin.orders.show', $order) }}" class="font-medium text-indigo-600 hover:underline">{{ $order->order_number }}</a>
                                </td>
                                <td class="px-5 py-3 text-slate-700">{{ $order->customer_name }}</td>
                                <td class="px-5 py-3 text-slate-700">Rs. {{ number_format($order->total) }}</td>
                                <td class="px-5 py-3"><x-status-badge :status="$order->payment_status" /></td>
                                <td class="px-5 py-3"><x-status-badge :status="$order->status" /></td>
                                <td class="px-5 py-3 text-slate-500">{{ $order->created_at->diffForHumans() }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
