<div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
    <!-- Breadcrumb -->
    <nav aria-label="Breadcrumb" class="inline-flex flex-wrap items-center gap-2 rounded-lg bg-neutral-100 px-4 py-2.5 text-xs text-slate-500">
        <a href="{{ route('home') }}" class="hover:text-brand-700">Home</a>
        <span>/</span>
        @if ($category->parent)
            <a href="{{ route('category', $category->parent) }}" class="hover:text-brand-700">{{ $category->parent->name }}</a>
            <span>/</span>
        @endif
        <span aria-current="page" class="font-medium text-slate-700">{{ $category->name }}</span>
    </nav>

    <div class="mt-4 flex flex-wrap items-end justify-between gap-4">
        <h1 class="font-display text-3xl font-bold text-slate-900">{{ $category->name }}</h1>

        <select wire:model.live="sort" class="rounded-lg border-slate-300 py-2 pl-3 pr-8 text-sm text-slate-700 focus:border-brand-500 focus:ring-brand-500">
            <option value="newest">Newest</option>
            <option value="price_asc">Price: Low to High</option>
            <option value="price_desc">Price: High to Low</option>
        </select>
    </div>

    @if ($category->children->isNotEmpty())
        <div class="mt-5 flex flex-wrap gap-2">
            @foreach ($category->children as $child)
                <a href="{{ route('category', $child) }}" class="rounded-full border border-slate-200 px-4 py-1.5 text-sm text-slate-600 hover:border-brand-300 hover:text-brand-700">
                    {{ $child->name }}
                </a>
            @endforeach
        </div>
    @endif

    @if ($products->isEmpty())
        <div class="mt-16 rounded-2xl border border-dashed border-slate-200 py-16 text-center">
            <p class="text-slate-500">No products in this category yet.</p>
            <a href="{{ route('home') }}" class="mt-4 inline-block text-sm font-semibold text-brand-700 hover:underline">Back to Home</a>
        </div>
    @else
        <div class="mt-8 grid grid-cols-2 gap-x-4 gap-y-8 sm:grid-cols-3 lg:grid-cols-4">
            @foreach ($products as $product)
                <x-storefront.product-card :product="$product" />
            @endforeach
        </div>

        <div class="mt-10">
            {{ $products->links() }}
        </div>
    @endif
</div>
