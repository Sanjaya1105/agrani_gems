@extends('layout')
@section('title', 'About us | Agrani Gems')
@section('content')
<section class="page-hero"><p class="eyebrow light">OUR STORY</p><h1>Beauty with <em>meaning.</em></h1><p>An appreciation for the extraordinary, found in nature.</p></section>
<section class="story-section wrap">
    <div class="about-story-intro">
        <p class="eyebrow">WELCOME TO AGRANI GEMS</p>
        <h2>A closer look at<br><em>something special.</em></h2>
        <div class="about-logo-art">@include('partials.logo-animation')</div>
    </div>
    <div class="story-copy"><p>At Agrani Gems, we believe a gemstone is more than its colour or sparkle. Each stone is a small expression of nature, with its own character and a story waiting to be discovered.</p><p>Our collection brings together a love of gemstones and an appreciation for Sri Lanka's rich gem heritage. Take your time, explore the details, and find the piece that feels right for you.</p><a class="underlined-link" href="{{ route('products.index') }}">Explore the collection</a></div>
</section>
<section class="values"><div><span>&#10023;</span><h3>Thoughtfully selected</h3><p>A collection that celebrates the individuality of every stone.</p></div><div><span>&#10023;</span><h3>Inspired by heritage</h3><p>Rooted in appreciation for Sri Lanka's enduring gem traditions.</p></div><div><span>&#10023;</span><h3>Here to help</h3><p>Have a question about a gem? We would love to hear from you.</p></div></section>
@endsection
