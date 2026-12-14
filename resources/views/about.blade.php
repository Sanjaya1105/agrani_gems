@extends('layout')
@section('title', 'About us | Agrani Gems')
@section('content')
<section class="page-hero"><p class="eyebrow light">OUR STORY</p><h1>Beauty with <em>meaning.</em></h1><p>An appreciation for the extraordinary, found in nature.</p></section>
<section class="story-section about-story wrap">
    <div class="about-story-intro">
        <p class="eyebrow">WELCOME TO AGRANI GEMS</p>
        <h2>A closer look at<br><em>something special.</em></h2>
        <div class="about-logo-art">@include('partials.logo-animation')</div>
    </div>
    <div class="story-copy about-story-copy">
        <p class="about-letter-kicker">OUR STORY</p>
        <h2>From the island of gems</h2>
        <p><strong>Agrani Gems</strong> is an individually owned gemstone business registered under Hand to Hand Trusted Company in Sri Lanka. We are dedicated to sharing the natural beauty, uniqueness and exceptional value of <strong>authentic Ceylon gemstones</strong> with customers both locally and internationally.</p>
        <p>Rooted in <strong>Sri Lanka’s rich gemstone heritage</strong>, we specialize in a diverse collection of natural gemstones, including sapphires, spinels, garnets, zircons and tourmalines. Our business operates through both local and international markets, offering <strong>direct gemstone exports</strong> to overseas customers.</p>
        <p>At Agrani Gems, we make gemstone purchasing convenient and accessible. Customers can explore and purchase our gemstones through online platforms, with orders delivered safely through courier services. We also welcome customers who prefer a personal experience to <strong>meet us in person</strong>, view our gemstones and make their selections.</p>
        <p>Our business is built on a passion for natural gemstones, <strong>authenticity, quality and customer satisfaction</strong>. We believe in building lasting relationships through honesty, trust and a genuine appreciation for the beauty of natural gemstones.</p>
        <a class="underlined-link" href="{{ route('products.index') }}">Explore the collection</a>
    </div>
</section>
<section class="values"><div><span>&#10023;</span><h3>Thoughtfully selected</h3><p>A collection that celebrates the individuality of every stone.</p></div><div><span>&#10023;</span><h3>Inspired by heritage</h3><p>Rooted in appreciation for Sri Lanka's enduring gem traditions.</p></div><div><span>&#10023;</span><h3>Here to help</h3><p>Have a question about a gem? We would love to hear from you.</p></div></section>
@endsection
