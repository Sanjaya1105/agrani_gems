@extends('layout')
@section('title', 'Agrani Gems | Nature, beautifully discovered')
@section('content')
<section class="hero"><div class="hero-inner"><p class="eyebrow light">FROM SRI LANKA, WITH WONDER</p><h1>Extraordinary gems.<br><em>Endlessly yours.</em></h1><p class="hero-copy">Discover the colour, character and quiet beauty of gemstones inspired by an island with a remarkable story.</p><a class="button button-light" href="{{ route('products.index') }}">Explore the collection</a></div><div class="hero-art" aria-hidden="true">@include('partials.logo-animation')<span class="art-caption">NATURE'S RAREST DETAILS</span></div><div class="hero-bottom"><span>CURATED WITH CARE</span><span>TIMELESS BY NATURE</span></div></section>
<section class="intro"><p class="eyebrow">A LITTLE BIT OF WONDER</p><h2>Something beautiful,<br><em>just for you.</em></h2><p>From vivid colour to captivating clarity, every gemstone has a story to tell. Find the one that speaks to you.</p></section>
<section class="collection wrap"><div class="section-heading"><div><p class="eyebrow">THE AGRANI COLLECTION</p><h2>Discover your gem</h2></div><a class="underlined-link" href="{{ route('products.index') }}">View all gemstones</a></div><div class="products">@forelse($products as $product) @include('partials.product-card', ['product' => $product]) @empty <div class="empty"><span aria-hidden="true">&#10023;</span><h3>Our collection is taking shape</h3><p>Beautiful gemstones will be arriving here soon. Please check back again.</p></div> @endforelse</div></section>
<section class="heritage-banner"><div class="heritage-gallery" aria-hidden="true"><div class="heritage-symbol heritage-video"><video muted loop playsinline preload="none" poster="{{ asset('graphics/gem-02-poster.jpg') }}"><source src="{{ asset('graphics/GEM_02.mp4') }}" type="video/mp4"></video></div><div class="heritage-symbol heritage-video"><video muted loop playsinline preload="none" poster="{{ asset('graphics/gem-03-poster.jpg') }}"><source src="{{ asset('graphics/GEM_03.mp4') }}" type="video/mp4"></video></div></div><div><p class="eyebrow light">THE ISLAND OF GEMS</p><h2>A heritage that<br><em>runs deep.</em></h2><p>For generations, Sri Lanka's gemstone traditions have connected the land, its people and the wider world.</p><a class="button button-light" href="{{ route('heritage') }}">Discover our heritage</a></div></section>
<script>
    const heritageVideos = document.querySelectorAll('.heritage-video video');
    const heritageReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
    function updateHeritageMotion() {
        heritageVideos.forEach(video => {
            if (heritageReducedMotion.matches) { video.pause(); }
            else { video.play().catch(() => {}); }
        });
    }
    heritageReducedMotion.addEventListener('change', updateHeritageMotion);
    updateHeritageMotion();
</script>
@endsection
