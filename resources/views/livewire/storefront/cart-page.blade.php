<div class="mx-auto max-w-5xl px-4 py-10 sm:px-6 lg:px-8">
    <h1 class="font-display text-3xl font-bold text-slate-900">Your Cart</h1>

    @if ($items->isEmpty())
        <div class="mt-10 rounded-2xl border border-dashed border-slate-200 py-16 text-center">
            <p class="text-slate-500">Your cart is empty.</p>
            <a href="{{ route('home') }}" class="mt-4 inline-block rounded-full bg-brand-800 px-6 py-2.5 text-sm font-semibold text-white hover:bg-brand-900">
                Continue Shopping
            </a>
        </div>
    @else
        <div class="mt-8 grid gap-10 lg:grid-cols-3">
            <div class="divide-y divide-slate-100 lg:col-span-2">
                @foreach ($items as $item)
                    <div wire:key="cart-item-{{ $item->product->id }}" class="flex gap-4 py-5">
                        <a href="{{ route('products.show', $item->product) }}" class="h-24 w-24 shrink-0 overflow-hidden rounded-lg bg-brand-50">
                            <img src="{{ $item->product->image }}" alt="{{ $item->product->name }}" class="h-full w-full object-cover">
                        </a>

                        <div class="flex flex-1 flex-col justify-between">
                            <div class="flex items-start justify-between gap-4">
                                <div>
                                    <a href="{{ route('products.show', $item->product) }}" class="text-sm font-medium text-slate-800 hover:text-brand-700">
                                        {{ $item->product->name }}
                                    </a>
                                    <p class="text-xs text-slate-400">{{ $item->product->category->name }}</p>
                                </div>
                                <button wire:click="remove({{ $item->product->id }})" class="text-slate-400 hover:text-red-600" aria-label="Remove item">
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" /></svg>
                                </button>
                            </div>

                            <div class="mt-2 flex items-center justify-between">
                                <div class="flex items-center rounded-full border border-slate-300">
                                    <button wire:click="decrement({{ $item->product->id }})" class="px-3 py-1.5 text-slate-500 hover:text-brand-700" aria-label="Decrease quantity">−</button>
                                    <span class="w-6 text-center text-sm font-medium">{{ $item->qty }}</span>
                                    <button wire:click="increment({{ $item->product->id }})" class="px-3 py-1.5 text-slate-500 hover:text-brand-700" aria-label="Increase quantity">+</button>
                                </div>
                                <span class="text-sm font-semibold text-slate-800">Rs. {{ number_format($item->subtotal) }}</span>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="h-fit rounded-2xl border border-slate-200 p-6">
                <h2 class="text-base font-semibold text-slate-900">Order Summary</h2>
                <div class="mt-4 flex items-center justify-between text-sm">
                    <span class="text-slate-500">Subtotal</span>
                    <span class="font-medium text-slate-800">Rs. {{ number_format($subtotal) }}</span>
                </div>
                <p class="mt-1 text-xs text-slate-400">Shipping and taxes calculated at checkout.</p>

                <a href="{{ route('checkout') }}" class="mt-6 block rounded-full bg-brand-800 px-6 py-3 text-center text-sm font-semibold text-white hover:bg-brand-900">
                    Proceed to Checkout
                </a>
                <a href="{{ route('home') }}" class="mt-3 block text-center text-sm font-medium text-slate-500 hover:text-brand-700">
                    Continue Shopping
                </a>
            </div>
        </div>
    @endif
</div>
