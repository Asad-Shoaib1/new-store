@php
    $stories = [
        ['name' => 'Ayesha K.', 'initials' => 'AK', 'image' => 'handbag-tan.jpg', 'product' => 'Everyday Handbag', 'city' => 'Lahore', 'title' => 'My new everyday favourite', 'quote' => 'The bag fits everything I need, and the finish looks even better in person.', 'rating' => 5],
        ['name' => 'Sara M.', 'initials' => 'SM', 'image' => 'cardigan.jpg', 'product' => 'Everyday Cardigan', 'city' => 'Karachi', 'title' => 'A little detail, a big difference', 'quote' => 'Such a lovely addition to my wardrobe. Easy to style and comfortable all day.', 'rating' => 5],
        ['name' => 'Hina R.', 'initials' => 'HR', 'image' => 'dress-navy.jpg', 'product' => 'Navy Dress', 'city' => 'Islamabad', 'title' => 'Worth the wait', 'quote' => 'The colour is beautiful and the packaging made it feel like a gift to myself.', 'rating' => 4],
        ['name' => 'Maryam A.', 'initials' => 'MA', 'image' => 'handbag-leather.jpg', 'product' => 'Leather Handbag', 'city' => 'Faisalabad', 'title' => 'Already planning my next order', 'quote' => 'A simple shopping experience and a piece I have been reaching for every day.', 'rating' => 5],
    ];
@endphp
<section class="customer-stories" aria-labelledby="testimonials-title">
    <div class="community-heading">
        <p class="customer-stories-eyebrow">THE VELLORA COMMUNITY</p>
        <h2 id="testimonials-title">Your stories. <em>Our favourite part.</em></h2>
        <p>Every piece has a story. Discover a few everyday favourites.</p>
    </div>
    <div class="community-carousel">
        <div class="community-scroll" tabindex="0" aria-label="Sample testimonials. Automatically scrolling; scroll to explore.">
            <div class="community-track">
                @for ($copy = 0; $copy < 2; $copy++)
                    <div class="community-group" @if($copy === 1) aria-hidden="true" @endif>
                        @foreach ($stories as $story)
                            <article class="story-card">
                                <div class="review-product">
                                    <img class="review-product-image" src="{{ asset('media/catalog/'.$story['image']) }}" alt="{{ $story['product'] }}" loading="lazy" width="96" height="96">
                                    
                                </div>
                                <span class="story-quote" aria-hidden="true">&ldquo;</span>
                                <h3>{{ $story['title'] }}</h3>
                                <p class="review-stars" aria-label="{{ $story['rating'] }} out of 5 stars">{{ str_repeat('★', $story['rating']) }}{{ str_repeat('☆', 5 - $story['rating']) }}</p>
                                <p class="story-body">{{ $story['quote'] }}</p>
                                <div class="review-person"><span class="review-avatar">{{ $story['initials'] }}</span><div><strong>{{ $story['name'] }}</strong><span>{{ $story['city'] }} &middot; Demo story</span></div></div>
                            </article>
                        @endforeach
                    </div>
                @endfor
            </div>
        </div>
    </div>
</section>
