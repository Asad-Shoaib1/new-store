<div>
    <x-admin-flash />

    <div class="flex justify-end">
        <button wire:click="openCreate" class="rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-indigo-700">
            + Add Category
        </button>
    </div>

    <div class="mt-6 space-y-4">
        @forelse ($topCategories as $parent)
            <div class="rounded-xl border border-slate-200 bg-white">
                <div class="flex items-center justify-between gap-4 px-5 py-4">
                    <div class="flex items-center gap-3">
                        <img src="{{ $parent->image }}" alt="" class="h-10 w-10 rounded-lg object-cover">
                        <div>
                            <p class="font-medium text-slate-800">{{ $parent->name }}</p>
                            <p class="text-xs text-slate-400">{{ $parent->slug }} &middot; sort {{ $parent->sort_order }}</p>
                        </div>
                    </div>
                    <div>
                        <button wire:click="openEdit({{ $parent->id }})" class="text-sm font-medium text-indigo-600 hover:underline">Edit</button>
                        <button
                            wire:click="delete({{ $parent->id }})"
                            wire:confirm="Delete this category?"
                            class="ml-3 text-sm font-medium text-red-600 hover:underline"
                        >
                            Delete
                        </button>
                    </div>
                </div>

                @if ($parent->children->isNotEmpty())
                    <div class="divide-y divide-slate-100 border-t border-slate-100">
                        @foreach ($parent->children as $child)
                            <div class="flex items-center justify-between gap-4 px-5 py-3 pl-14">
                                <div>
                                    <p class="text-sm text-slate-700">{{ $child->name }}</p>
                                    <p class="text-xs text-slate-400">{{ $child->slug }} &middot; sort {{ $child->sort_order }}</p>
                                </div>
                                <div>
                                    <button wire:click="openEdit({{ $child->id }})" class="text-sm font-medium text-indigo-600 hover:underline">Edit</button>
                                    <button
                                        wire:click="delete({{ $child->id }})"
                                        wire:confirm="Delete this category?"
                                        class="ml-3 text-sm font-medium text-red-600 hover:underline"
                                    >
                                        Delete
                                    </button>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        @empty
            <div class="rounded-xl border border-dashed border-slate-200 py-12 text-center text-slate-400">
                No categories yet.
            </div>
        @endforelse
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
            <div class="relative w-full max-w-lg rounded-2xl bg-white p-6 shadow-xl" @click.stop>
                <h2 class="text-lg font-semibold text-slate-900">{{ $editingId ? 'Edit Category' : 'Add Category' }}</h2>

                <div class="mt-5 grid gap-4">
                    <div>
                        <label class="text-sm font-medium text-slate-700">Parent Category (optional)</label>
                        <select wire:model="parent_id" class="mt-1 w-full rounded-lg border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="">None (top-level)</option>
                            @foreach ($parentOptions as $option)
                                @if ($option->id !== $editingId)
                                    <option value="{{ $option->id }}">{{ $option->name }}</option>
                                @endif
                            @endforeach
                        </select>
                        @error('parent_id') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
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
                        <label class="text-sm font-medium text-slate-700">Image URL</label>
                        <input type="text" wire:model="image" class="mt-1 w-full rounded-lg border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                        @error('image') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="text-sm font-medium text-slate-700">Sort Order</label>
                        <input type="number" wire:model="sort_order" class="mt-1 w-full rounded-lg border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                        @error('sort_order') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="mt-6 flex justify-end gap-3">
                    <button @click="open = false" class="rounded-lg px-4 py-2.5 text-sm font-medium text-slate-600 hover:bg-slate-100">
                        Cancel
                    </button>
                    <button wire:click="save" wire:loading.attr="disabled" class="rounded-lg bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-indigo-700 disabled:opacity-50">
                        Save Category
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
