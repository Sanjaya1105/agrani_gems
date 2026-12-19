@extends('layout')
@section('title', 'About us | Agrani Gems')
@section('content')
<section class="page-hero about-hero">
    <p class="eyebrow light">OUR STORY · SRI LANKA</p>
    <h1>From the island<br><em>of gems.</em></h1>
    <p>Sharing the beauty of Ceylon gemstones, guided by experience and a passion for the extraordinary.</p>
</section>

<section class="about-introduction wrap">
    <div class="about-heading"><p class="eyebrow">WELCOME TO AGRANI GEMS</p><h2>A story shaped by<br><em>nature and trust.</em></h2></div>
    <div class="about-introduction-copy">
        <p class="about-opening">For 15 years, gemstones have been more than our business. They have been our passion.</p>
        <p>Agrani Gems is an individually owned gemstone business registered under Hand to Hand Trusted Company in Sri Lanka. We share the natural beauty and individuality of authentic Ceylon gemstones with customers at home and around the world.</p>
        <p>Rooted in Sri Lanka's rich gemstone heritage, our experience in the industry guides every relationship we build and every gemstone we offer. With our own gem mines, our connection to this island's treasures begins at the source.</p>
    </div>
</section>

<section class="about-highlight">
    <div class="about-highlight-inner wrap"><div><span class="about-highlight-number">15</span><span>Years of gemstone<br>industry experience</span></div><div><span class="about-highlight-number">1,500+</span><span>Customers who<br>trust Agrani Gems</span></div><div><span class="about-highlight-number">15</span><span>Countries we<br>export to</span></div></div>
</section>

<section class="about-collection wrap">
    <div class="about-collection-image"><img src="{{ asset('graphics/Sapphire.jpeg') }}" alt="Blue sapphire gemstone" loading="lazy"></div>
    <div class="about-collection-copy"><p class="eyebrow">NATURALLY EXTRAORDINARY</p><h2>Every gemstone<br><em>has a story.</em></h2><p>Our collection celebrates the colour and character of natural gemstones, from sapphires and spinels to garnets, zircons and tourmalines. Each one is a distinctive piece of nature, ready to become part of your story.</p><a class="underlined-link" href="{{ route('products.index') }}">Explore the collection &rarr;</a></div>
</section>

<section class="about-service">
    <div class="wrap"><div class="about-service-heading"><p class="eyebrow">A PERSONAL EXPERIENCE</p><h2>Here for you,<br><em>wherever you are.</em></h2><p>Whether you discover your gemstone online or visit us in person, we are here to help you choose with confidence.</p></div>
        <div class="about-service-grid"><article><span>01</span><h3>Explore online</h3><p>Browse and purchase gemstones through our online platforms, with orders delivered by courier.</p></article><article><span>02</span><h3>Meet us in person</h3><p>Prefer a closer look? Meet us, view our gemstones and take your time finding the right one.</p></article><article><span>03</span><h3>Discover worldwide</h3><p>From Sri Lanka to 15 countries, we offer direct gemstone exports to customers overseas.</p></article></div>
    </div>
</section>

<section class="about-husma"><div class="wrap"><div class="about-husma-intro"><p class="eyebrow">THE HUSMA PROJECT</p><h2>Giving back <em>to the earth.</em></h2><p>Nature gives us so much, and we believe in giving back. Through our Husma project, we take part in planting trees and greenery to help nurture a better future for the generations to come.</p><p>Each plant is a small step towards a greener tomorrow and a reminder of the land that inspires our work.</p></div><div class="about-husma-gallery"><figure><img src="{{ asset('graphics/husma1.jpg') }}" alt="A sapling presented at a Husma project event" loading="lazy"></figure><figure><img src="{{ asset('graphics/husma2.jpg') }}" alt="Participants planting a young tree together" loading="lazy"></figure><figure><img src="{{ asset('graphics/husma3.jpg') }}" alt="A participant planting a sapling" loading="lazy"></figure><figure><img src="{{ asset('graphics/husma4.jpg') }}" alt="A sapling presented as part of the Husma project" loading="lazy"></figure></div></div></section>

<section class="about-closing"><p class="eyebrow light">OUR PROMISE</p><h2>Trust is always<br><em>in the details.</em></h2><p>Authenticity, quality and customer satisfaction are at the heart of what we do. We believe in honest service and lasting relationships, built around a shared love of natural gemstones.</p><a class="button button-light" href="{{ route('contact') }}">Get in touch</a></section>
@endsection
