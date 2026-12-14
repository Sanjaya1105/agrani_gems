<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Agrani Gems')</title>
    <link rel="icon" type="image/png" href="{{ asset('graphics/logo.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/store.css') }}">
</head>
<body>
<header class="header">
    <a class="brand" href="{{ route('storefront') }}" aria-label="Agrani Gems home"><img class="header-logo" src="{{ asset('graphics/logo.png') }}" alt="" width="68" height="68"><span>AGRANI <small>GEMS</small></span></a>
    <nav class="site-nav" aria-label="Main navigation">
        <a href="{{ route('storefront') }}" @if(request()->routeIs('storefront')) aria-current="page" @endif>Home</a>
        <a href="{{ route('products.index') }}" @if(request()->routeIs('products.*')) aria-current="page" @endif>Collection</a>
        <a href="{{ route('about') }}" @if(request()->routeIs('about')) aria-current="page" @endif>About us</a>
        <a href="{{ route('heritage') }}" @if(request()->routeIs('heritage')) aria-current="page" @endif>Our heritage</a>
        <a href="{{ route('contact') }}" @if(request()->routeIs('contact')) aria-current="page" @endif>Contact</a>
    </nav>
</header>
<main>@yield('content')</main>
<footer><div><a class="brand footer-brand" href="{{ route('storefront') }}"><img class="header-logo" src="{{ asset('graphics/logo.png') }}" alt="" width="68" height="68"><span>AGRANI <small>GEMS</small></span></a><p>Natural beauty, chosen with care.</p></div><div class="footer-links"><a href="{{ route('products.index') }}">Collection</a><a href="{{ route('heritage') }}">Our heritage</a><a href="{{ route('contact') }}">Contact us</a></div><span>&copy; {{ date('Y') }} Agrani Gems</span></footer>
</body></html>
