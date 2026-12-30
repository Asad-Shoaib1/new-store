@props(['bags' => collect(), 'bagsCategory' => null])

@php
    $railItems = $bags->isNotEmpty()
        ? $bags->map(fn ($bag) => [
            'url' => route('products.show', $bag),
            'image' => $bag->image,
            'name' => $bag->name,
            'price' => $bag->is_on_sale ? $bag->sale_price : $bag->price,
            'tag' => $bag->is_on_sale ? 'Sale' : 'Bag',
        ])
        : collect([
            ['url' => '#new-arrivals', 'image' => '/media/catalog/handbag-leather.jpg', 'name' => 'Leather tote', 'price' => 6500, 'tag' => 'Bag'],
            ['url' => '#new-arrivals', 'image' => '/media/catalog/handbag-tan.jpg', 'name' => 'Tan shoulder', 'price' => 5200, 'tag' => 'Bag'],
            ['url' => '#new-arrivals', 'image' => '/media/catalog/handbag-brown.jpg', 'name' => 'Brown crossbody', 'price' => 4800, 'tag' => 'Bag'],
            ['url' => '#new-arrivals', 'image' => '/media/catalog/handbag-detail.jpg', 'name' => 'Studio detail', 'price' => 7100, 'tag' => 'Bag'],
            ['url' => '#new-arrivals', 'image' => '/media/catalog/backpack.jpg', 'name' => 'Everyday pack', 'price' => 3900, 'tag' => 'Bag'],
        ]);
    $count = max(1, $railItems->count());
@endphp

<section class="wardrobe" data-bag-3d aria-labelledby="wardrobe-title">
    <div class="wardrobe-shell" data-bag-3d-viewport>
        <div class="wardrobe-top" aria-hidden="true"></div>

        <button type="button" class="wardrobe-door wardrobe-door-left" data-wardrobe-door="left" aria-label="Open left door"></button>
        <button type="button" class="wardrobe-door wardrobe-door-right" data-wardrobe-door="right" aria-label="Open right door"></button>

        <div class="wardrobe-interior" data-bag-3d-scene>
            <div class="wardrobe-back" aria-hidden="true"></div>
            <div class="wardrobe-rail" aria-hidden="true"><span></span></div>

            <div class="wardrobe-rack" data-bag-3d-rack>
                @foreach ($railItems as $i => $item)
                    @php
                        $mid = ($count - 1) / 2;
                        $offset = $i - $mid;
                        $depth = 2 - abs($offset);
                    @endphp
                    <a
                        href="{{ $item['url'] }}"
                        class="wardrobe-bag"
                        data-bag-3d-item
                        style="--i: {{ $i }}; --offset: {{ $offset }}; --depth: {{ $depth }};"
                        @if($bags->isNotEmpty() && isset($bags[$i])) wire:key="wardrobe-bag-{{ $bags[$i]->id }}" @endif
                    >
                        <span class="wardrobe-hook" aria-hidden="true"></span>
                        <span class="wardrobe-hanger" aria-hidden="true"></span>
                        <span class="wardrobe-bag-face">
                            <img src="{{ $item['image'] }}" alt="{{ $item['name'] }}" loading="lazy" decoding="async">
                            <span class="wardrobe-bag-shine" aria-hidden="true"></span>
                        </span>
                        <span class="wardrobe-bag-card">
                            <span class="wardrobe-bag-tag">{{ $item['tag'] }}</span>
                            <span class="wardrobe-bag-name">{{ $item['name'] }}</span>
                            <span class="wardrobe-bag-price">Rs. {{ number_format($item['price']) }}</span>
                            <span class="wardrobe-bag-cta">View bag</span>
                        </span>
                    </a>
                @endforeach
            </div>

            <div class="wardrobe-floor" aria-hidden="true"></div>
            <div class="wardrobe-spotlight" data-wardrobe-spotlight aria-hidden="true"></div>
        </div>

        <div class="wardrobe-copy">
            <p class="wardrobe-eyebrow">Ladies bags</p>
            <h2 id="wardrobe-title">Inside the <em>wardrobe</em></h2>
            <p class="wardrobe-hint">Hover a bag — it swings forward.</p>
            @if ($bagsCategory)
                <a href="{{ route('category', $bagsCategory) }}" class="wardrobe-shop">Shop all bags</a>
            @endif
        </div>
    </div>
</section>
