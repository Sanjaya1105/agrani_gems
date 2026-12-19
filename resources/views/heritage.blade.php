@extends('layout')
@section('title', 'Sri Lankan gem heritage | Agrani Gems')
@section('content')
<section class="page-hero heritage-hero heritage-page-hero"><p class="eyebrow light">SRI LANKA'S GEM HERITAGE</p><h1>An island of <em>jewels.</em></h1><p>Discover the landscape, craft and traditions behind Sri Lanka's renowned gemstones.</p></section>

<section class="heritage-island wrap">
    <div class="heritage-island-copy"><p class="eyebrow">RATNA DWEEPA · THE ISLAND OF JEWELS</p><h2>A story shaped<br><em>by the earth.</em></h2><p class="heritage-island-lead">A small island with an extraordinary legacy.</p><p>Sri Lanka has long been known as Ratna Dweepa, the Island of Jewels. For generations, its gem-bearing gravels have brought remarkable colour and wonder to people around the world.</p><p>Ratnapura, often called the City of Gems, lies at the heart of this tradition. The surrounding region is among the island's best-known sources of gemstones.</p><div class="heritage-island-note"><span aria-hidden="true">&#10022;</span><span>Celebrating the natural treasures of Sri Lanka</span></div></div>
    <figure class="heritage-map"><div class="heritage-map-image"><img src="{{ asset('graphics/map.jpg') }}" alt="Illustrated map of Sri Lanka surrounded by a variety of gemstones" loading="lazy"></div><figcaption><span>THE ISLAND OF JEWELS</span><strong>Sri Lanka in colour</strong></figcaption></figure>
</section>

<section class="heritage-discover"><div class="wrap"><div class="heritage-discover-heading"><p class="eyebrow">A LIVING HERITAGE</p><h2>From the earth<br><em>to the extraordinary.</em></h2><p>Every gemstone carries the story of a place, its people and the craft that reveals its beauty.</p></div>
    <div class="heritage-chapters"><article><span class="chapter-icon">01</span><p class="eyebrow">THE STONES</p><h3>A spectrum of colour</h3><p>From blue and star sapphires to spinel, garnet and tourmaline, Sri Lanka is known for a remarkable variety of coloured stones.</p></article><article><span class="chapter-icon">02</span><p class="eyebrow">THE CRAFT</p><h3>Skill across generations</h3><p>Mining, sorting and cutting each play a part in a gemstone's journey. Traditional knowledge and modern techniques continue to shape the island's industry.</p></article><article><span class="chapter-icon">03</span><p class="eyebrow">THE JOURNEY</p><h3>From earth to light</h3><p>Many Sri Lankan gemstones are found in alluvial gravels. Once discovered, a stone can be carefully cut and polished to reveal its natural character.</p></article></div>
</div></section>

<section class="closing heritage-closing"><p class="eyebrow light">A LIVING TRADITION</p><h2>Discover a little<br><em>piece of wonder.</em></h2><p>Explore the collection and find a stone that speaks to you.</p><a class="button button-light" href="{{ route('products.index') }}">Explore the collection</a><p class="source-note">Learn more from the <a href="https://ngja.gov.lk/gems/gemstone-mining-industry/">National Gem and Jewellery Authority</a> and <a href="https://www.gia.edu/gems-gemology/fall-2014-sri-lanka-expedition-island-of-jewels">GIA</a>.</p></section>
@endsection
