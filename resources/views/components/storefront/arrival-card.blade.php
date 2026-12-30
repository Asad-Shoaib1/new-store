@props(['product', 'index'])

<a href="{{ route('products.show', $product) }}" class="arrival-card">
    <div class="arrival-image-wrap">
        <img src="{{ $product->image }}" alt="{{ $product->name }}" loading="lazy" decoding="async" class="arrival-image">
        <div class="arrival-image-shade" aria-hidden="true"></div>
        <span class="arrival-badge">{{ $product->is_on_sale ? 'On sale' : 'Just in' }}</span>
        <span class="arrival-index" aria-hidden="true">{{ str_pad($index, 2, '0', STR_PAD_LEFT) }}</span>
        @if($product->stock < 1)
            <span class="arrival-stock">Sold out</span>
        @endif
    </div>
    <div class="arrival-details">
        <p class="arrival-category">{{ $product->category?->name ?? 'The collection' }}</p>
        <div class="product-title-price"><h3>{{ $product->name }}</h3>

            <div class="arrival-price">
                <span>Rs. {{ number_format($product->is_on_sale ? $product->sale_price : $product->price) }}</span>
                @if($product->is_on_sale)
                    <del>Rs. {{ number_format($product->price) }}</del>
                @endif
            </div>

        </div>
        <x-storefront.product-rating :product="$product" />
    </div>
</a>
