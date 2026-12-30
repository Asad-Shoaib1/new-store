<div>
    <x-admin-flash />

    <a href="{{ route('admin.orders') }}" class="inline-flex items-center gap-1 text-sm font-medium text-slate-500 hover:text-slate-700">
        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" /></svg>
        Back to Orders
    </a>

    <div class="mt-4 grid gap-6 lg:grid-cols-3">
        <div class="space-y-6 lg:col-span-2">
            <div class="rounded-xl border border-slate-200 bg-white p-6">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <h1 class="text-lg font-semibold text-slate-900">Order {{ $order->order_number }}</h1>
                    <div class="flex gap-2">
                        <x-status-badge :status="$order->payment_status" />
                        <x-status-badge :status="$order->status" />
                    </div>
                </div>
                <p class="mt-1 text-sm text-slate-400">Placed {{ $order->created_at->format('d M Y, H:i') }}</p>

                <div class="mt-6 divide-y divide-slate-100">
                    @foreach ($order->items as $item)
                        <div class="flex items-center justify-between py-3 text-sm">
                            <div class="flex items-center gap-3">
                                @if ($item->product)
                                    <img src="{{ $item->product->image }}" alt="" class="h-10 w-10 rounded-lg object-cover">
                                @endif
                                <div>
                                    <p class="font-medium text-slate-800">{{ $item->name_snapshot }}</p>
                                    <p class="text-xs text-slate-400">Qty {{ $item->qty }} &times; Rs. {{ number_format($item->price_snapshot) }}</p>
                                </div>
                            </div>
                            <span class="font-medium text-slate-700">Rs. {{ number_format($item->subtotal) }}</span>
                        </div>
                    @endforeach
                </div>

                <div class="mt-4 flex items-center justify-between border-t border-slate-100 pt-4">
                    <span class="text-sm font-medium text-slate-500">Total</span>
                    <span class="text-lg font-semibold text-slate-900">Rs. {{ number_format($order->total) }}</span>
                </div>
            </div>

            <div class="rounded-xl border border-slate-200 bg-white p-6">
                <h2 class="text-sm font-semibold text-slate-800">Customer &amp; Delivery</h2>
                <div class="mt-3 grid gap-3 text-sm sm:grid-cols-2">
                    <div>
                        <p class="text-xs uppercase tracking-wide text-slate-400">Name</p>
                        <p class="text-slate-700">{{ $order->customer_name }}</p>
                    </div>
                    <div>
                        <p class="text-xs uppercase tracking-wide text-slate-400">Email</p>
                        <p class="text-slate-700">{{ $order->email }}</p>
                    </div>
                    <div>
                        <p class="text-xs uppercase tracking-wide text-slate-400">Phone</p>
                        <p class="text-slate-700">{{ $order->phone }}</p>
                    </div>
                    <div>
                        <p class="text-xs uppercase tracking-wide text-slate-400">Payment Method</p>
                        <p class="text-slate-700">{{ $order->payment_method === 'cod' ? 'Cash on Delivery' : 'Card Payment' }}</p>
                    </div>
                    <div class="sm:col-span-2">
                        <p class="text-xs uppercase tracking-wide text-slate-400">Address</p>
                        <p class="text-slate-700">{{ $order->address }}, {{ $order->city }}</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="h-fit rounded-xl border border-slate-200 bg-white p-6">
            <h2 class="text-sm font-semibold text-slate-800">Update Status</h2>
            <select wire:model="status" class="mt-3 w-full rounded-lg border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                <option value="pending">Pending</option>
                <option value="processing">Processing</option>
                <option value="shipped">Shipped</option>
                <option value="delivered">Delivered</option>
                <option value="cancelled">Cancelled</option>
            </select>
            @error('status') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror

            <button wire:click="updateStatus" wire:loading.attr="disabled" class="mt-4 w-full rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-indigo-700 disabled:opacity-50">
                Save Status
            </button>
        </div>
    </div>
</div>
