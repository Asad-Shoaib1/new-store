<div class="mx-auto max-w-5xl px-4 py-10 sm:px-6 lg:px-8">
    <h1 class="font-display text-3xl font-bold text-slate-900">Checkout</h1>

    <form wire:submit="placeOrder" class="mt-8 grid gap-10 lg:grid-cols-3">
        <label class="flex items-start gap-3 rounded-lg bg-brand-50 p-4 text-sm text-slate-600 lg:col-span-3">
            <input type="checkbox" wire:model="purchase_popup_consent" class="mt-1 rounded border-slate-300 text-brand-700 focus:ring-brand-500">
            <span>Optional: show my first name, city and purchased product in the store's recent-purchase popup after payment. My contact details and address remain private.</span>
        </label>
        <div class="space-y-6 lg:col-span-2">
            <div class="rounded-2xl border border-slate-200 p-6">
                <h2 class="text-base font-semibold text-slate-900">Contact &amp; Delivery</h2>

                <div class="mt-4 grid gap-4 sm:grid-cols-2">
                    <div class="sm:col-span-2">
                        <label class="text-sm font-medium text-slate-700">Full Name</label>
                        <input type="text" wire:model="name" class="mt-1 w-full rounded-lg border-slate-300 focus:border-brand-500 focus:ring-brand-500">
                        @error('name') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="text-sm font-medium text-slate-700">Email</label>
                        <input type="email" wire:model="email" class="mt-1 w-full rounded-lg border-slate-300 focus:border-brand-500 focus:ring-brand-500">
                        @error('email') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="text-sm font-medium text-slate-700">Phone</label>
                        <input type="text" wire:model="phone" class="mt-1 w-full rounded-lg border-slate-300 focus:border-brand-500 focus:ring-brand-500">
                        @error('phone') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div class="sm:col-span-2">
                        <label class="text-sm font-medium text-slate-700">Address</label>
                        <textarea wire:model="address" rows="2" class="mt-1 w-full rounded-lg border-slate-300 focus:border-brand-500 focus:ring-brand-500"></textarea>
                        @error('address') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="text-sm font-medium text-slate-700">City</label>
                        <input type="text" wire:model="city" class="mt-1 w-full rounded-lg border-slate-300 focus:border-brand-500 focus:ring-brand-500">
                        @error('city') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>
                </div>
            </div>

            <div class="rounded-2xl border border-slate-200 p-6">
                <h2 class="text-base font-semibold text-slate-900">Payment Method</h2>

                <div class="mt-4 space-y-3">
                    <label class="flex cursor-pointer items-center gap-3 rounded-lg border border-slate-200 p-4 has-[:checked]:border-brand-500 has-[:checked]:bg-brand-50">
                        <input type="radio" wire:model="payment_method" value="cod" class="text-brand-700 focus:ring-brand-500">
                        <span class="text-sm font-medium text-slate-800">Cash on Delivery</span>
                    </label>

                    <label class="flex cursor-pointer items-center gap-3 rounded-lg border border-slate-200 p-4 has-[:checked]:border-brand-500 has-[:checked]:bg-brand-50">
                        <input type="radio" wire:model="payment_method" value="stripe" class="text-brand-700 focus:ring-brand-500">
                        <span class="text-sm font-medium text-slate-800">Pay by Card</span>
                    </label>
                </div>
                @error('payment_method') <p class="mt-2 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="h-fit rounded-2xl border border-slate-200 p-6">
            <h2 class="text-base font-semibold text-slate-900">Order Summary</h2>

            <div class="mt-4 max-h-64 space-y-3 overflow-y-auto">
                @foreach ($items as $item)
                    <div class="flex items-center gap-3 text-sm">
                        <div class="h-12 w-12 shrink-0 overflow-hidden rounded-lg bg-brand-50">
                            <img src="{{ $item->product->image }}" alt="{{ $item->product->name }}" class="h-full w-full object-cover">
                        </div>
                        <div class="flex-1">
                            <p class="line-clamp-1 font-medium text-slate-800">{{ $item->product->name }}</p>
                            <p class="text-xs text-slate-400">Qty {{ $item->qty }}</p>
                        </div>
                        <span class="font-medium text-slate-700">Rs. {{ number_format($item->subtotal) }}</span>
                    </div>
                @endforeach
            </div>

            <div class="mt-4 flex items-center justify-between border-t border-slate-100 pt-4 text-sm">
                <span class="text-slate-500">Subtotal</span>
                <span class="font-semibold text-slate-900">Rs. {{ number_format($subtotal) }}</span>
            </div>

            <button
                type="submit"
                wire:loading.attr="disabled"
                wire:target="placeOrder"
                class="mt-6 w-full rounded-full bg-brand-800 px-6 py-3 text-sm font-semibold text-white hover:bg-brand-900 disabled:opacity-50"
            >
                <span wire:loading.remove wire:target="placeOrder">Place Order</span>
                <span wire:loading wire:target="placeOrder">Placing Order…</span>
            </button>
        </div>
    </form>
</div>
