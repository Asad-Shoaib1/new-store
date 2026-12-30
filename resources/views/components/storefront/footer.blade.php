@props(['navCategories' => collect()])

<footer class="store-footer" aria-label="Store footer">
    <div class="footer-main">
        <div class="footer-story">
            <p class="footer-kicker">EVERYDAY, BEAUTIFULLY.</p>
            <h2>A little elegance.<br>A lot of <em>you.</em></h2>
            <p>From your favourite bag to a quiet corner at home. Explore abayas, bags, bean bags and the finishing touches that make life yours.</p>
            <a href="{{ route('home') }}#new-arrivals" class="footer-cta">Explore the latest edit <span aria-hidden="true">&#8599;</span></a>
        </div>
        <nav class="footer-links" aria-label="Shop collections">
            <h3>The collections</h3>
            @foreach(($navCategories ?? collect()) as $category)
                <a href="{{ route('category', $category) }}">{{ $category->name }} <span aria-hidden="true">&#8599;</span></a>
            @endforeach
        </nav>
        <nav class="footer-links" aria-label="Shopping shortcuts">
            <h3>Your Vellora</h3>
            <a href="{{ route('login') }}">My account <span aria-hidden="true">&#8599;</span></a>
            <a href="{{ route('cart') }}">Shopping bag <span aria-hidden="true">&#8599;</span></a>
            <a href="{{ route('home') }}#new-arrivals">New arrivals <span aria-hidden="true">&#8599;</span></a>
        </nav>
        <div class="footer-note">
            <span class="footer-note-symbol" aria-hidden="true">&#10022;</span>
            <h3>Wear it.<br>Carry it.<br>Make it home.</h3>
            <p>Your style, in every detail.</p>
        </div>
    </div>
    <div class="footer-bottom"><p>&copy; {{ date('Y') }} Vellora. All rights reserved.</p><span>Bags &middot; Abayas &middot; Living &middot; Accessories</span><a href="#store-top">Back to top &#8593;</a></div>
</footer>
