<div class="max-w-3xl space-y-6">
    <div>
        <h2 class="text-xl font-semibold text-slate-900">Store announcement</h2>
        <p class="mt-2 text-sm text-slate-500">Manage the scrolling message above the header on every storefront page.</p>
    </div>
    <x-admin-flash />
    <form wire:submit="save" class="space-y-6 rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
        <label class="flex items-center gap-3 text-sm font-medium text-slate-800">
            <input type="checkbox" wire:model="enabled" class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
            Show announcement bar
        </label>
        <div>
            <label for="announcement-message" class="block text-sm font-medium text-slate-700">Announcement message</label>
            <textarea id="announcement-message" wire:model="message" rows="4" maxlength="500" required class="mt-2 block w-full rounded-lg border-slate-300 focus:border-indigo-500 focus:ring-indigo-500" placeholder="New arrivals: explore our latest abayas and bags"></textarea>
            <p class="mt-2 text-xs text-slate-500">Up to 500 characters. Separate offers with a bullet or dash.</p>
            @error('message') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="announcement-duration" class="block text-sm font-medium text-slate-700">Scroll duration (seconds)</label>
            <input id="announcement-duration" type="number" wire:model="duration" min="10" max="90" required class="mt-2 block w-32 rounded-lg border-slate-300 focus:border-indigo-500 focus:ring-indigo-500">
            <p class="mt-2 text-xs text-slate-500">10 is faster; 90 is slower. Recommended: 25 seconds.</p>
            @error('duration') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>
        <button type="submit" wire:loading.attr="disabled" class="rounded-lg bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-indigo-700 disabled:opacity-50">Save announcement</button>
    </form>
</div>
