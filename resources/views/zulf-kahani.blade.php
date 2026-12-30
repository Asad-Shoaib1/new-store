<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Zulf Kahani — Royal Hair Oil</title>
    <meta name="description" content="Zulf Kahani. A royal hair oil. One gold drop, and the story your hair tells.">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=cinzel:400,500,600|cormorant-garamond:400,500,600,400i,500i&display=swap" rel="stylesheet">
    <link rel="preload" as="image" href="{{ asset('media/zulf-kahani/frame-0001.webp') }}">
    <link rel="stylesheet" href="{{ asset('zulf/zulf.css') }}?v=10">
</head>
<body class="zk-body">
    <header class="zk-nav">
        <a class="zk-brand" href="#film" aria-label="Zulf Kahani">
            @include('zulf.crest')
            <span class="zk-brand-name">Zulf <em>Kahani</em></span>
        </a>
        <a class="zk-nav-kicker" href="#collection">The Collection</a>
    </header>

    <section class="zk-film" id="film" data-zulf-film>
        <div class="zk-stage">
            <div class="zk-tilt" data-zulf-tilt>
                <canvas class="zk-canvas" data-zulf-canvas aria-hidden="true"></canvas>
                <canvas class="zk-dust" data-zulf-dust aria-hidden="true"></canvas>
            </div>
            <div class="zk-shade" aria-hidden="true"></div>
            <div class="zk-mat" aria-hidden="true"></div>

            <div class="zk-beat zk-beat--open" data-beat data-a="0" data-b="0.26">
                <div class="zk-beat-inner">
                    <p class="zk-kicker">Royal Hair Oil</p>
                    <h2>The story <em>your hair</em> tells.</h2>
                    <p class="zk-line">A gold oil for the length and the ends. Warm it between the palms, then follow one drop down the lock.</p>
                </div>
            </div>

            <div class="zk-beat zk-beat--side" data-beat data-a="0.3" data-b="0.64">
                <div class="zk-beat-inner">
                    <p class="zk-kicker">The pour</p>
                    <h2>One <em>drop.</em></h2>
                    <p class="zk-line">A whole story, set loose.</p>
                </div>
            </div>

            <div class="zk-beat zk-beat--high" data-beat data-a="0.74" data-b="0.98">
                <div class="zk-beat-inner">
                    <p class="zk-kicker">In gold</p>
                    <h2>Held. <em>Then released.</em></h2>
                </div>
            </div>

            <div class="zk-hint" data-zulf-hint>
                <span>Scroll</span>
                <i></i>
            </div>
            <div class="zk-scrub" aria-hidden="true"><span data-zulf-scrub></span></div>

            <div class="zk-veil" data-zulf-veil></div>
        </div>
    </section>

    <section class="zk-house" aria-labelledby="house-title">
        <div class="zk-house-head">
            <p class="zk-kicker">The House</p>
            <div class="zk-rule" aria-hidden="true"></div>
            <h2 id="house-title">Luxury, <em>worn in the hair.</em></h2>
            <p class="zk-lede">Dark stone. A gold collar. Oil the colour of evening light. Zulf Kahani is a hair oil composed like a private house.</p>
        </div>
        <ol class="zk-rites">
            <li>
                <span>01</span>
                <h3>The glass</h3>
                <p>A clear vessel, cut so the oil reads as light before it ever touches the hair.</p>
            </li>
            <li>
                <span>02</span>
                <h3>The collar</h3>
                <p>Gold, polished and quiet. Jewellery made for the bottle, not for show.</p>
            </li>
            <li>
                <span>03</span>
                <h3>The ritual</h3>
                <p>Tip. Pause. Let a single drop find the lock, and leave the rest of the story there.</p>
            </li>
        </ol>
    </section>

    <section class="zk-collection" id="collection" aria-labelledby="collection-title">
        <div class="zk-house-head">
            <p class="zk-kicker">The Collection</p>
            <div class="zk-rule" aria-hidden="true"></div>
            <h2 id="collection-title">Other <em>rites</em> of the house.</h2>
            <p class="zk-lede">Three ways to wear the same gold. Each one begins with the bottle, and ends in the hair.</p>
        </div>
        <ul class="zk-products">
            <li>
                <img src="{{ asset('media/zulf-kahani/frame-0001.webp') }}" alt="The signature Zulf Kahani bottle, standing on black marble">
                <div>
                    <p class="zk-kicker">01 — The daily pour</p>
                    <h3>Signature Oil</h3>
                    <p>The bottle in the film. A light gold oil for shine along the length, worn each morning.</p>
                </div>
            </li>
            <li>
                <img src="{{ asset('media/zulf-kahani/frame-0060.webp') }}" alt="A single drop of gold oil at the collar of the bottle">
                <div>
                    <p class="zk-kicker">02 — The evening</p>
                    <h3>Night Oil</h3>
                    <p>A richer measure for the ends. Press it in before sleep and leave the story there until morning.</p>
                </div>
            </li>
            <li>
                <img src="{{ asset('media/zulf-kahani/frame-0084.webp') }}" alt="A crown of gold oil where a drop has fallen">
                <div>
                    <p class="zk-kicker">03 — The finish</p>
                    <h3>Crown Drop</h3>
                    <p>A fingertip at the last. For the part, the ends, and any lock that asks for a quieter polish.</p>
                </div>
            </li>
        </ul>
    </section>

    <section class="zk-letters" id="letters" aria-labelledby="letters-title">
        <div class="zk-house-head">
            <p class="zk-kicker">Letters</p>
            <div class="zk-rule" aria-hidden="true"></div>
            <h2 id="letters-title">What the hair <em>remembers.</em></h2>
            <p class="zk-lede">Notes from the dressing table, in the same spirit as the stories on the shop.</p>
        </div>
        <div class="zk-letter-scroll" tabindex="0" aria-label="Sample letters about Zulf Kahani. They drift on their own.">
            <div class="zk-letter-track">
                @foreach ([0, 1] as $copy)
                    <div class="zk-letter-group" @if($copy === 1) aria-hidden="true" @endif>
                        @foreach ([
                            ['name' => 'Ayesha K.', 'initials' => 'AK', 'city' => 'Lahore', 'product' => 'Signature Oil', 'frame' => 'frame-0001.webp', 'title' => 'One drop, and the length woke up', 'quote' => 'I warm it in my palms the way the bottle asks. The shine looks like light, not grease.', 'rating' => 5],
                            ['name' => 'Sara M.', 'initials' => 'SM', 'city' => 'Karachi', 'product' => 'Night Oil', 'frame' => 'frame-0060.webp', 'title' => 'Left in the ends overnight', 'quote' => 'A richer measure before sleep. In the morning the ends felt dressed, not heavy.', 'rating' => 5],
                            ['name' => 'Hina R.', 'initials' => 'HR', 'city' => 'Islamabad', 'product' => 'The Pour', 'frame' => 'frame-0048.webp', 'title' => 'The gold collar is the ritual', 'quote' => 'I keep it on the dressing table. The bottle alone makes the evening feel finished.', 'rating' => 5],
                            ['name' => 'Maryam A.', 'initials' => 'MA', 'city' => 'Faisalabad', 'product' => 'Crown Drop', 'frame' => 'frame-0084.webp', 'title' => 'A fingertip at the part', 'quote' => 'Just the last drop, where the hair catches the light. Quiet, and enough.', 'rating' => 4],
                        ] as $letter)
                            <article class="zk-letter">
                                <img src="{{ asset('media/zulf-kahani/'.$letter['frame']) }}" alt="" width="84" height="84">
                                <p class="zk-kicker">{{ $letter['product'] }}</p>
                                <h3>{{ $letter['title'] }}</h3>
                                <p class="zk-stars" aria-label="{{ $letter['rating'] }} out of 5 stars">{{ str_repeat('★', $letter['rating']) }}{{ str_repeat('☆', 5 - $letter['rating']) }}</p>
                                <p>{{ $letter['quote'] }}</p>
                                <div class="zk-letter-person">
                                    <span>{{ $letter['initials'] }}</span>
                                    <div><strong>{{ $letter['name'] }}</strong><em>{{ $letter['city'] }}</em></div>
                                </div>
                            </article>
                        @endforeach
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="zk-close">
        @include('zulf.crest')
        <p class="zk-kicker" style="margin-top: 18px;">Zulf Kahani</p>
        <p class="zk-giant">Kahani</p>
        <p class="zk-line">The story your hair tells.</p>
        <a class="zk-return" href="#film">Return to the pour</a>
        <div class="zk-foot">
            <span>Maison Zulf Kahani</span>
            <span>Royal Hair Oil</span>
        </div>
    </section>

    <script src="{{ asset('zulf/zulf.js') }}?v=10" defer></script>
</body>
</html>
