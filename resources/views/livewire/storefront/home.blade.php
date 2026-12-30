<div>
    <section class="hero-video-banner relative flex items-center justify-center overflow-hidden bg-brand-950" style="--hero-height: {{ max(30, min(100, $hero?->height ?? 50)) }}svh" x-data="{ playing: false, failed: false, reduced: window.matchMedia('(prefers-reduced-motion: reduce)').matches }">
        @if($hero?->poster_url)
            <img src="{{ $hero->poster_url }}" alt="" class="absolute inset-0 h-full w-full object-cover" fetchpriority="high">
        @endif
        @if($hero?->enabled && $hero->video_url)
            <video x-ref="video" data-src="{{ $hero->video_url }}" :src="reduced ? null : $el.dataset.src" x-init="if (!reduced) $nextTick(() => $el.play().catch(() => {}))" @play="playing = true" @pause="playing = false" x-on:error="failed = true; playing = false" x-show="!failed" muted loop playsinline preload="none" poster="{{ $hero->poster_url }}" aria-hidden="true" class="absolute inset-0 h-full w-full object-cover"></video>
        @endif
        <div class="absolute inset-0 bg-black/45"></div>
        <div class="relative mx-auto w-full max-w-7xl px-4 py-16 text-center sm:px-6 lg:px-8">
            <p class="text-sm font-semibold uppercase tracking-[0.2em] text-brand-200">Summer Sale Live</p>
            <h1 class="mt-3 font-display text-4xl font-bold leading-tight text-white sm:text-6xl">Up to 50% Off</h1>
            <p class="mx-auto mt-4 max-w-md text-base leading-relaxed text-brand-100">Handpicked bags, clothing and accessories &mdash; with Cash on Delivery and nationwide shipping.</p>
            <div class="mt-8 flex flex-wrap justify-center gap-3">
                <a href="#new-arrivals" class="rounded-full border border-white/60 px-6 py-3 text-sm font-semibold text-white transition hover:bg-white/10">Shop New Arrivals</a>
            </div>
        </div>
    </section>

    <x-storefront.dimension-showcase :bags="$railBags" :bags-category="$bagsCategory" />

    @if ($newArrivals->isNotEmpty())
        <section id="new-arrivals" class="arrivals-section" aria-labelledby="arrivals-title">
            <div class="arrivals-orbit" aria-hidden="true"></div>
            <div class="relative w-full">
                <div class="arrivals-heading mx-auto max-w-7xl px-4 sm:px-6 lg:px-8" data-arrival-reveal>
                    <div>
                        <p class="arrivals-eyebrow"><span aria-hidden="true">&#10022;</span> THE LATEST EDIT</p>
                        <h2 id="arrivals-title" class="arrivals-title">New <em>Arrivals</em><span aria-hidden="true">.</span></h2>
                    </div>
                    <p class="arrivals-intro">A fresh perspective on everyday style.<br>Find your next favourite, right here.</p>
                </div>
                <div class="arrivals-grid">
                    @foreach ($newArrivals as $product)
                        <div data-arrival-reveal style="--reveal-delay: {{ ($loop->index % 4) * 90 }}ms" wire:key="arrival-{{ $product->id }}">
                            <x-storefront.arrival-card :product="$product" :index="$loop->iteration" />
                        </div>
                    @endforeach
                </div>
                <div class="arrivals-footnote"><span></span><p>Thoughtfully chosen. Beautifully yours.</p><span></span></div>
            </div>
        </section>
    @endif
    @if ($topCategories->isNotEmpty())
        <section class="bg-brand-50/50 py-14">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <h2 class="text-center font-display text-2xl font-bold uppercase tracking-wide text-slate-900">Shop by Category</h2>
                <div class="mt-8 grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-4">
                    @foreach ($topCategories as $topCategory)
                        <a href="{{ route('category', $topCategory) }}" data-scroll-reveal class="group relative aspect-[4/5] overflow-hidden rounded-xl bg-slate-100">
                            <img src="{{ $topCategory->image }}" alt="{{ $topCategory->name }}" class="h-full w-full object-cover transition duration-300 group-hover:scale-105">
                            <div class="absolute inset-0 bg-gradient-to-t from-slate-900/70 via-slate-900/10 to-transparent"></div>
                            <span class="absolute bottom-4 left-4 text-lg font-semibold text-white">{{ $topCategory->name }}</span>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
    @if ($featuredProducts->isNotEmpty())
        <section class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
            <h2 class="text-center font-display text-2xl font-bold uppercase tracking-wide text-slate-900">Bestsellers</h2>
            <div class="mt-8 grid grid-cols-2 gap-x-4 gap-y-8 sm:grid-cols-3 lg:grid-cols-4">
                @foreach ($featuredProducts as $product)
                    <x-storefront.product-card :product="$product" />
                @endforeach
            </div>
        </section>
    @endif
    <x-storefront.customer-community />
</div>
