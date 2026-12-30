<div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
    <!-- Breadcrumb -->
    <nav class="flex items-center gap-1.5 text-xs text-slate-400">
        <a href="{{ route('home') }}" class="hover:text-brand-700">Home</a>
        <span>/</span>
        <a href="{{ route('category', $product->category) }}" class="hover:text-brand-700">{{ $product->category->name }}</a>
        <span>/</span>
        <span class="text-slate-600">{{ $product->name }}</span>
    </nav>

    <div class="mt-6 grid gap-10 lg:grid-cols-2">
        <!-- Gallery -->
        <div
            x-data="{
                images: [@js($product->image), @foreach ($product->images as $img)@js($img->path),@endforeach].filter(Boolean),
                active: 0,
            }"
        >
            <div class="aspect-square overflow-hidden rounded-2xl bg-brand-50">
                <img data-cart-product-image :src="images[active]" alt="{{ $product->name }}" class="h-full w-full object-cover">
            </div>

            <div class="mt-4 grid grid-cols-5 gap-3" x-show="images.length > 1">
                <template x-for="(img, index) in images" :key="index">
                    <button
                        @click="active = index"
                        class="aspect-square overflow-hidden rounded-lg ring-2 ring-offset-2"
                        :class="active === index ? 'ring-brand-600' : 'ring-transparent'"
                    >
                        <img :src="img" class="h-full w-full object-cover">
                    </button>
                </template>
            </div>
        </div>

        <!-- Details -->
        <div>
            <p class="text-xs font-medium uppercase tracking-widest text-brand-700">{{ $product->category->name }}</p>
            <h1 class="mt-2 font-display text-3xl font-bold text-slate-900">{{ $product->name }}</h1>

            <div class="mt-4 flex items-center gap-3">
                @if ($product->is_on_sale)
                    <span class="text-2xl font-semibold text-brand-700">Rs. {{ number_format($product->sale_price) }}</span>
                    <span class="text-base text-slate-400 line-through">Rs. {{ number_format($product->price) }}</span>
                @else
                    <span class="text-2xl font-semibold text-slate-900">Rs. {{ number_format($product->price) }}</span>
                @endif
            </div>

            <p class="mt-2 text-sm">
                @if ($product->stock > 0)
                    <span class="font-medium text-emerald-600">In Stock</span>
                    <span class="text-slate-400">({{ $product->stock }} available)</span>
                @else
                    <span class="font-medium text-red-600">Out of Stock</span>
                @endif
            </p>

            <p class="mt-6 max-w-lg text-sm leading-relaxed text-slate-600">
                {{ $product->description }}
            </p>

            @if ($product->stock > 0)
                <div class="mt-8 flex items-center gap-4">
                    <div class="flex items-center rounded-full border border-slate-300">
                        <button wire:click="decrementQty" class="px-3.5 py-2 text-slate-500 hover:text-brand-700" aria-label="Decrease quantity">−</button>
                        <span class="w-8 text-center text-sm font-medium">{{ $qty }}</span>
                        <button wire:click="incrementQty" class="px-3.5 py-2 text-slate-500 hover:text-brand-700" aria-label="Increase quantity">+</button>
                    </div>

                    <button
                        wire:click="addToCart" data-add-to-cart
                        wire:loading.attr="disabled"
                        class="flex-1 rounded-full bg-brand-800 px-8 py-3 text-sm font-semibold text-white transition hover:bg-brand-900 disabled:opacity-50"
                    >
                        Add to Cart
                    </button>
                </div>
            @else
                <button disabled class="mt-8 w-full rounded-full bg-slate-200 px-8 py-3 text-sm font-semibold text-slate-500">
                    Out of Stock
                </button>
            @endif

            <p class="mt-4 text-xs text-slate-400">SKU: {{ $product->sku }}</p>
        </div>
    </div>

    @if ($related->isNotEmpty())
        <section class="mt-20">
            <h2 class="font-display text-2xl font-bold text-slate-900">You May Also Like</h2>
            <div class="mt-6 grid grid-cols-2 gap-x-4 gap-y-8 sm:grid-cols-3 lg:grid-cols-4">
                @foreach ($related as $relatedProduct)
                    <x-storefront.product-card :product="$relatedProduct" />
                @endforeach
            </div>
        </section>
    @endif
</div>
