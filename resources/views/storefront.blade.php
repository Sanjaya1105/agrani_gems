@extends('layout')
@section('title', 'Agrani Gems | Nature, beautifully discovered')
@section('content')
<section class="hero"><div class="hero-inner"><p class="eyebrow light">FROM SRI LANKA, WITH WONDER</p><h1>Extraordinary gems.<br><em>Endlessly yours.</em></h1><p class="hero-copy">Discover the colour, character and quiet beauty of gemstones inspired by an island with a remarkable story.</p><a class="button button-light" href="{{ route('products.index') }}">Explore the collection</a></div><div class="hero-art" aria-hidden="true">@include('partials.logo-animation', ['shineAfterReveal' => true])<span class="art-caption">NATURE'S RAREST DETAILS</span></div><div class="hero-bottom"><span>CURATED WITH CARE</span><span>TIMELESS BY NATURE</span></div></section>
<section class="intro"><div class="intro-inner"><div class="intro-copy"><p class="eyebrow">THE AGRANI DIFFERENCE</p><h2>Why choose<br><em>Agrani Gems?</em></h2><p class="intro-lead">Experience you can trust, beauty to treasure.</p><p>We bring experience and care to every gemstone, helping you find something you will cherish.</p></div><div class="intro-stats" role="group" aria-label="15 years of gemstone industry experience and over 1,500 trusted customers"><div class="intro-stat" aria-hidden="true"><strong><span data-count-to="15">15</span></strong><span>Years of experience</span></div><div class="intro-stat" aria-hidden="true"><strong><span data-count-to="1500">1,500</span>+</strong><span>Trusted customers</span></div></div></div></section>
<section class="collection gem-collection"><div class="wrap">
    <div class="gem-collection-heading"><p class="eyebrow">THE AGRANI COLLECTION</p><h2>Discover your <em>gemstone.</em></h2><p>Explore a world of remarkable colour, character and natural beauty.</p></div>
    <div class="gem-categories">
        <article class="gem-category"><div class="gem-category-image"><img src="{{ asset('graphics/Sapphire.jpeg') }}" alt="Sapphire gemstone" loading="lazy"></div><div class="gem-category-copy"><span>01 / THE COLLECTION</span><h3>Sapphire</h3><p>Timeless elegance in captivating shades, treasured for its colour and enduring beauty.</p></div></article>
        <article class="gem-category"><div class="gem-category-image gem-category-image-spinel"><img src="{{ asset('graphics/Spinel.jpeg') }}" alt="Spinel gemstone" loading="lazy"></div><div class="gem-category-copy"><span>02 / THE COLLECTION</span><h3>Spinel</h3><p>Vivid colour and a brilliant spirit make this gem a distinctive choice.</p></div></article>
        <article class="gem-category"><div class="gem-category-image"><img src="{{ asset('graphics/Garnet.jpeg') }}" alt="Garnet gemstone" loading="lazy"></div><div class="gem-category-copy"><span>03 / THE COLLECTION</span><h3>Garnet</h3><p>Rich, expressive hues bring warmth and character to a timeless gemstone.</p></div></article>
        <article class="gem-category"><div class="gem-category-image"><img src="{{ asset('graphics/Zircon.jpg') }}" alt="Zircon gemstone" loading="lazy"></div><div class="gem-category-copy"><span>04 / THE COLLECTION</span><h3>Zircon</h3><p>Admired for its exceptional sparkle, zircon catches the light beautifully.</p></div></article>
        <article class="gem-category"><div class="gem-category-image"><img src="{{ asset('graphics/Tourmaline-transparent.png') }}" alt="Tourmaline gemstone" loading="lazy"></div><div class="gem-category-copy"><span>05 / THE COLLECTION</span><h3>Tourmaline</h3><p>A gem of extraordinary variety, loved for its palette of enchanting colours.</p></div></article>
    </div>
    <div class="gem-collection-link"><a class="underlined-link" href="{{ route('products.index') }}">Explore all gemstones <span aria-hidden="true">&rarr;</span></a></div>
    </div>
</section>
<section class="heritage-banner mining-banner"><div class="heritage-gallery mining-gallery"><img src="{{ asset('graphics/mining.jpg') }}" alt="Gem mining in Sri Lanka" loading="lazy"><img src="{{ asset('graphics/mining2.png') }}" alt="Gem mining work" loading="lazy"><img src="{{ asset('graphics/minning3.jpg') }}" alt="Gem mining in progress" loading="lazy"></div><div class="mining-copy"><p class="eyebrow light">FROM THE EARTH TO YOU</p><h2>Rooted in the land,<br><em>revealed with care.</em></h2><p>With our own gem mining operations in Sri Lanka, our journey begins at the source. From the earth to your hands, each gemstone carries a story of discovery and the heritage of our island.</p><a class="button button-light" href="{{ route('heritage') }}">Discover our heritage <span aria-hidden="true">&rarr;</span></a></div></section>
<script>
    const counters = document.querySelectorAll('[data-count-to]');
    const counterReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
    if (!counterReducedMotion.matches && 'IntersectionObserver' in window) {
        const counterObserver = new IntersectionObserver(entries => {
            entries.forEach(entry => {
                if (!entry.isIntersecting) { return; }
                counterObserver.unobserve(entry.target);
                const target = Number(entry.target.dataset.countTo);
                const startedAt = performance.now();
                function countUp(now) {
                    const progress = Math.min((now - startedAt) / 1600, 1);
                    entry.target.textContent = Math.round(target * (1 - Math.pow(1 - progress, 3))).toLocaleString('en-US');
                    if (progress < 1 && !counterReducedMotion.matches) { requestAnimationFrame(countUp); }
                    else { entry.target.textContent = target.toLocaleString('en-US'); }
                }
                requestAnimationFrame(countUp);
            });
        }, { threshold: 0.5 });
        counters.forEach(counter => counterObserver.observe(counter));
    }
</script>
@endsection
