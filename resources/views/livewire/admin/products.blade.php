<div>
    <x-admin-flash />

    <div class="flex flex-wrap items-center justify-between gap-4">
        <div class="relative w-full max-w-xs">
            <input
                type="text"
                wire:model.live.debounce.400ms="search"
                placeholder="Search by name or SKU…"
                class="w-full rounded-lg border-slate-300 pl-9 text-sm focus:border-indigo-500 focus:ring-indigo-500"
            >
            <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" /></svg>
        </div>

        <button wire:click="openCreate" class="rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-indigo-700">
            + Add Product
        </button>
    </div>

    <div class="mt-6 overflow-hidden rounded-xl border border-slate-200 bg-white">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-100 text-sm">
                <thead>
                    <tr class="text-left text-xs uppercase tracking-wide text-slate-400">
                        <th class="px-5 py-3 font-medium">Product</th>
                        <th class="px-5 py-3 font-medium">Category</th>
                        <th class="px-5 py-3 font-medium">Price</th>
                        <th class="px-5 py-3 font-medium">Stock</th>
                        <th class="px-5 py-3 font-medium">Flags</th>
                        <th class="px-5 py-3 font-medium text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($products as $product)
                        <tr wire:key="product-{{ $product->id }}" class="hover:bg-slate-50">
                            <td class="px-5 py-3">
                                <div class="flex items-center gap-3">
                                    <img src="{{ $product->image }}" alt="" class="h-10 w-10 rounded-lg object-cover">
                                    <div>
                                        <p class="font-medium text-slate-800">{{ $product->name }}</p>
                                        <p class="text-xs text-slate-400">{{ $product->sku }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-5 py-3 text-slate-600">{{ $product->category->name }}</td>
                            <td class="px-5 py-3 text-slate-700">
                                @if ($product->is_on_sale)
                                    <span class="font-medium text-indigo-600">Rs. {{ number_format($product->sale_price) }}</span>
                                    <span class="ml-1 text-xs text-slate-400 line-through">Rs. {{ number_format($product->price) }}</span>
                                @else
                                    Rs. {{ number_format($product->price) }}
                                @endif
                            </td>
                            <td class="px-5 py-3">
                                <span class="{{ $product->stock < 5 ? 'text-amber-600 font-medium' : 'text-slate-600' }}">{{ $product->stock }}</span>
                            </td>
                            <td class="px-5 py-3">
                                <div class="flex gap-1.5">
                                    @if ($product->is_featured)
                                        <span class="rounded-full bg-indigo-50 px-2 py-0.5 text-[11px] font-medium text-indigo-700">Featured</span>
                                    @endif
                                    @if ($product->is_new_arrival)
                                        <span class="rounded-full bg-emerald-50 px-2 py-0.5 text-[11px] font-medium text-emerald-700">New</span>
                                    @endif
                                </div>
                            </td>
                            <td class="px-5 py-3 text-right">
                                <button wire:click="openEdit({{ $product->id }})" class="text-sm font-medium text-indigo-600 hover:underline">Edit</button>
                                <button
                                    wire:click="delete({{ $product->id }})"
                                    wire:confirm="Delete this product? This cannot be undone."
                                    class="ml-3 text-sm font-medium text-red-600 hover:underline"
                                >
                                    Delete
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-10 text-center text-slate-400">No products found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-6">
        {{ $products->links() }}
    </div>

    <!-- Create / Edit modal -->
    <div
        x-data="{ open: @entangle('showModal') }"
        x-show="open"
        x-cloak
        class="fixed inset-0 z-50 overflow-y-auto"
    >
        <div @click="open = false" class="fixed inset-0 bg-slate-900/60"></div>

        <div class="flex min-h-full items-center justify-center p-4">
            <div class="relative w-full max-w-2xl rounded-2xl bg-white p-6 shadow-xl" @click.stop>
                <h2 class="text-lg font-semibold text-slate-900">{{ $editingId ? 'Edit Product' : 'Add Product' }}</h2>

                <div class="mt-5 grid gap-4 sm:grid-cols-2">
                    <div class="sm:col-span-2">
                        <label class="text-sm font-medium text-slate-700">Category</label>
                        <select wire:model="category_id" class="mt-1 w-full rounded-lg border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="">Select a category</option>
                            @foreach ($categories as $option)
                                <option value="{{ $option->id }}">{{ $option->parent->name ?? '' }} / {{ $option->name }}</option>
                            @endforeach
                        </select>
                        @error('category_id') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="text-sm font-medium text-slate-700">Name</label>
                        <input type="text" wire:model.live="name" class="mt-1 w-full rounded-lg border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                        @error('name') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="text-sm font-medium text-slate-700">Slug</label>
                        <input type="text" wire:model="slug" class="mt-1 w-full rounded-lg border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                        @error('slug') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="text-sm font-medium text-slate-700">SKU</label>
                        <input type="text" wire:model="sku" class="mt-1 w-full rounded-lg border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                        @error('sku') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="text-sm font-medium text-slate-700">Stock</label>
                        <input type="number" wire:model="stock" class="mt-1 w-full rounded-lg border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                        @error('stock') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="text-sm font-medium text-slate-700">Price (Rs.)</label>
                        <input type="number" wire:model="price" class="mt-1 w-full rounded-lg border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                        @error('price') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="text-sm font-medium text-slate-700">Sale Price (Rs.)</label>
                        <input type="number" wire:model="sale_price" class="mt-1 w-full rounded-lg border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                        @error('sale_price') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div class="sm:col-span-2">
                        <label class="text-sm font-medium text-slate-700">Main Image URL</label>
                        <input type="text" wire:model="image" class="mt-1 w-full rounded-lg border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                        @error('image') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div class="sm:col-span-2">
                        <label class="text-sm font-medium text-slate-700">Gallery Image URLs (one per line)</label>
                        <textarea wire:model="extra_images" rows="3" class="mt-1 w-full rounded-lg border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500"></textarea>
                    </div>

                    <div class="sm:col-span-2">
                        <label class="text-sm font-medium text-slate-700">Description</label>
                        <textarea wire:model="description" rows="3" class="mt-1 w-full rounded-lg border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500"></textarea>
                        @error('description') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <label class="flex items-center gap-2 text-sm text-slate-700">
                        <input type="checkbox" wire:model="is_featured" class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                        Featured
                    </label>
                    <label class="flex items-center gap-2 text-sm text-slate-700">
                        <input type="checkbox" wire:model="is_new_arrival" class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                        New Arrival
                    </label>
                </div>

                <div class="mt-6 flex justify-end gap-3">
                    <button @click="open = false" class="rounded-lg px-4 py-2.5 text-sm font-medium text-slate-600 hover:bg-slate-100">
                        Cancel
                    </button>
                    <button wire:click="save" wire:loading.attr="disabled" class="rounded-lg bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-indigo-700 disabled:opacity-50">
                        Save Product
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
