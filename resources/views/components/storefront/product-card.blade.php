@props(['product'])

<a href="{{ route('products.show', $product) }}" data-scroll-reveal class="group block">
    <div class="relative aspect-square overflow-hidden rounded-xl bg-brand-50">
        <img
            src="{{ $product->image }}"
            alt="{{ $product->name }}"
            loading="lazy"
            class="h-full w-full object-cover transition duration-300 group-hover:scale-105"
        >

        @if ($product->is_on_sale)
            <span class="absolute left-3 top-3 rounded-full bg-brand-700 px-2.5 py-1 text-[11px] font-semibold uppercase tracking-wide text-white">
                Sale
            </span>
        @elseif ($product->is_new_arrival)
            <span class="absolute left-3 top-3 rounded-full bg-slate-900 px-2.5 py-1 text-[11px] font-semibold uppercase tracking-wide text-white">
                New
            </span>
        @endif

        @if ($product->stock < 1)
            <span class="absolute inset-x-0 bottom-0 bg-slate-900/80 py-1.5 text-center text-[11px] font-semibold uppercase tracking-wide text-white">
                Sold out
            </span>
        @endif
    </div>

    <div class="mt-3 space-y-1">
        <p class="text-[11px] font-medium uppercase tracking-wide text-slate-400">{{ $product->category->name }}</p>
        <div class="product-title-price"><h3 class="text-sm font-medium text-slate-800">{{ $product->name }}</h3>
        <div class="product-card-price">
            @if ($product->is_on_sale)
                <span class="product-price-value text-brand-700">Rs. {{ number_format($product->sale_price) }}</span>
                <span class="text-xs text-slate-400 line-through">Rs. {{ number_format($product->price) }}</span>
            @else
                <span class="product-price-value text-slate-800">Rs. {{ number_format($product->price) }}</span>
            @endif
        </div>
        </div>
        <x-storefront.product-rating :product="$product" />
    </div>
</a>
