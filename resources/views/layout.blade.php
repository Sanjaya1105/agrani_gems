<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Agrani Gems')</title>
    <link rel="icon" type="image/png" href="{{ asset('graphics/logo.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/store.css') }}?v={{ substr(hash_file('sha256', public_path('css/store.css')), 0, 12) }}">
</head>
<body>
<header class="header">
    <a class="brand" href="{{ route('storefront') }}" aria-label="Agrani Gems home"><img class="header-logo" src="{{ asset('graphics/logo.png') }}" alt="" width="68" height="68"><span>AGRANI <small>GEMS</small></span></a>
    <nav class="site-nav" aria-label="Main navigation">
        <a href="{{ route('storefront') }}" @if(request()->routeIs('storefront')) aria-current="page" @endif>Home</a>
        <a href="{{ route('products.index') }}" @if(request()->routeIs('products.*')) aria-current="page" @endif>Collection</a>
        <a href="{{ route('about') }}" @if(request()->routeIs('about')) aria-current="page" @endif>About us</a>
        <a href="{{ route('heritage') }}" @if(request()->routeIs('heritage')) aria-current="page" @endif>Our heritage</a>
        <a href="{{ route('partner') }}" @if(request()->routeIs('partner')) aria-current="page" @endif>Be a partner</a>
        <a href="{{ route('contact') }}" @if(request()->routeIs('contact')) aria-current="page" @endif>Contact</a>
    </nav>
</header>
<main>@yield('content')</main>
<footer><div><a class="brand footer-brand" href="{{ route('storefront') }}"><img class="header-logo" src="{{ asset('graphics/logo.png') }}" alt="" width="68" height="68"><span>AGRANI <small>GEMS</small></span></a><p>Natural beauty, chosen with care.</p></div><div class="footer-links"><a href="{{ route('products.index') }}">Collection</a><a href="{{ route('heritage') }}">Our heritage</a><a href="{{ route('contact') }}">Contact us</a></div><span>&copy; {{ date('Y') }} Agrani Gems</span></footer>
<a class="whatsapp-float" href="https://wa.me/94766567710" target="_blank" rel="noopener noreferrer" aria-label="Chat with Agrani Gems on WhatsApp at 076 656 7710" title="Chat with us on WhatsApp"><svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M20.52 3.48A11.87 11.87 0 0 0 12.05 0C5.45 0 .08 5.37.08 11.97c0 2.11.55 4.17 1.6 5.99L0 24l6.18-1.62a11.93 11.93 0 0 0 5.87 1.5h.01c6.6 0 11.97-5.37 11.97-11.97 0-3.2-1.25-6.21-3.51-8.43ZM12.06 21.86h-.01a9.9 9.9 0 0 1-5.05-1.38l-.36-.21-3.67.96.98-3.58-.24-.37a9.91 9.91 0 0 1-1.52-5.3c0-5.45 4.43-9.88 9.88-9.88a9.81 9.81 0 0 1 6.99 2.9 9.81 9.81 0 0 1 2.89 7c0 5.44-4.43 9.87-9.89 9.87Zm5.42-7.4c-.3-.15-1.77-.87-2.04-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.17-.17.2-.35.22-.65.07-.3-.15-1.26-.46-2.4-1.47a9.02 9.02 0 0 1-1.66-2.06c-.17-.3-.02-.46.13-.61.13-.13.3-.35.45-.52.15-.18.2-.3.3-.5.1-.2.05-.37-.03-.52-.07-.15-.67-1.62-.92-2.22-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.07-.79.37-.27.3-1.04 1.02-1.04 2.49s1.07 2.89 1.22 3.09c.15.2 2.1 3.2 5.08 4.49.71.31 1.27.49 1.7.63.72.23 1.38.2 1.9.12.58-.09 1.77-.72 2.02-1.42.25-.7.25-1.3.17-1.42-.07-.12-.27-.2-.57-.35Z"/></svg></a>
</body></html>
