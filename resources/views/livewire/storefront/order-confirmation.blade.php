<div class="mx-auto max-w-3xl px-4 py-14 sm:px-6 lg:px-8">
    <div class="text-center">
        <span class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-emerald-50">
            <svg class="h-7 w-7 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg>
        </span>
        <h1 class="mt-4 font-display text-3xl font-bold text-slate-900">Thank you, {{ $order->customer_name }}!</h1>
        <p class="mt-2 text-slate-500">Your order has been placed successfully.</p>
    </div>

    <div class="mt-10 rounded-2xl border border-slate-200 p-6">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 pb-4">
            <div>
                <p class="text-xs uppercase tracking-wide text-slate-400">Order Number</p>
                <p class="text-sm font-semibold text-slate-800">{{ $order->order_number }}</p>
            </div>
            <div class="flex gap-2">
                <x-status-badge :status="$order->status" />
                <x-status-badge :status="$order->payment_status" />
            </div>
        </div>

        <div class="mt-4 space-y-3">
            @foreach ($order->items as $item)
                <div class="flex items-center justify-between text-sm">
                    <div>
                        <p class="font-medium text-slate-800">{{ $item->name_snapshot }}</p>
                        <p class="text-xs text-slate-400">Qty {{ $item->qty }} &times; Rs. {{ number_format($item->price_snapshot) }}</p>
                    </div>
                    <span class="font-medium text-slate-700">Rs. {{ number_format($item->subtotal) }}</span>
                </div>
            @endforeach
        </div>

        <div class="mt-4 flex items-center justify-between border-t border-slate-100 pt-4">
            <span class="text-sm font-medium text-slate-500">Total</span>
            <span class="text-lg font-semibold text-slate-900">Rs. {{ number_format($order->total) }}</span>
        </div>

        <div class="mt-6 grid gap-4 border-t border-slate-100 pt-4 text-sm sm:grid-cols-2">
            <div>
                <p class="text-xs uppercase tracking-wide text-slate-400">Delivery Address</p>
                <p class="mt-1 text-slate-700">{{ $order->address }}, {{ $order->city }}</p>
            </div>
            <div>
                <p class="text-xs uppercase tracking-wide text-slate-400">Payment Method</p>
                <p class="mt-1 text-slate-700">{{ $order->payment_method === 'cod' ? 'Cash on Delivery' : 'Card Payment' }}</p>
            </div>
        </div>
    </div>

    <div class="mt-8 text-center">
        <a href="{{ route('home') }}" class="inline-block rounded-full bg-brand-800 px-6 py-3 text-sm font-semibold text-white hover:bg-brand-900">
            Continue Shopping
        </a>
    </div>
</div>
