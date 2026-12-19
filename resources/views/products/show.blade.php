@extends('layout')
@section('title', $product->name.' | Agrani Gems')
@section('content')
<section class="wrap product-detail">
    <a class="back-collection" href="{{ route('products.index') }}">&larr; Back to collection</a>
    <div class="detail-grid">
        <div class="detail-media">
            <div class="detail-image">@if(!empty($product->images))<img id="featured-image" src="{{ asset('storage/'.$product->images[0]) }}" alt="{{ $product->name }} — image 1">@elseif($product->image_url)<img id="featured-image" src="{{ $product->image_url }}" alt="{{ $product->name }}">@else<span aria-hidden="true">&#10022;</span>@endif</div>
            @if(count($product->images ?? []) > 1)
                <div class="detail-thumbnails" aria-label="Product images">
                    @foreach($product->images as $image)
                        <a href="{{ asset('storage/'.$image) }}" class="detail-thumbnail{{ $loop->first ? ' is-active' : '' }}" aria-label="View image {{ $loop->iteration }} of {{ $product->name }}" @if($loop->first) aria-current="true" @endif><img src="{{ asset('storage/'.$image) }}" alt="" loading="lazy"></a>
                    @endforeach
                </div>
                <p class="detail-media-hint">Select an image to view it in detail.</p>
            @endif
            @if($product->certificate_path)
                <section class="detail-certificate" aria-labelledby="certificate-heading">
                    <p class="detail-overline">Gemstone documentation</p><h2 id="certificate-heading">Certificate</h2>
                    @if(\Illuminate\Support\Str::endsWith(strtolower($product->certificate_path), ['.jpg', '.jpeg', '.png', '.webp']))
                        <a href="{{ asset('storage/'.$product->certificate_path) }}" target="_blank" rel="noopener noreferrer"><img src="{{ asset('storage/'.$product->certificate_path) }}" alt="Certificate for {{ $product->name }}" loading="lazy"></a>
                    @else
                        <p>The certificate is available as a PDF document.</p>
                    @endif
                    <a class="underlined-link" href="{{ asset('storage/'.$product->certificate_path) }}" target="_blank" rel="noopener noreferrer">View certificate &rarr;</a>
                </section>
            @endif
            @if($product->video_url)
                <div class="detail-video"><p class="detail-overline">A closer look</p><a class="button button-dark" href="{{ $product->video_url }}" target="_blank" rel="noopener noreferrer">&#9655; Play video</a></div>
            @elseif($product->video_path)
                <section class="detail-video" aria-labelledby="video-heading">
                    <div class="detail-video-heading"><div><p class="detail-overline">A closer look</p><h2 id="video-heading">See it in motion</h2></div><span aria-hidden="true">&#9655;</span></div>
                    <video controls preload="metadata" playsinline><source src="{{ asset('storage/'.$product->video_path) }}">Your browser does not support video.</video>
                </section>
            @endif
        </div>
        <div class="detail-copy">
            <p class="eyebrow">{{ $product->gem_type }} <span class="detail-eyebrow-divider">/</span> Agrani Gems</p><h1>{{ $product->name }}</h1>
            @if($product->product_code || $product->subcategory || $product->weight_carats)<dl class="gem-details">@if($product->product_code)<div><dt>Product code</dt><dd>{{ $product->product_code }}</dd></div>@endif @if($product->subcategory)<div><dt>Subcategory</dt><dd>{{ $product->subcategory }}</dd></div>@endif @if($product->weight_carats)<div><dt>Weight</dt><dd>{{ $product->weight_carats }} ct</dd></div>@endif</dl>@endif
            <p class="detail-price">@if($product->selling_type === 'bidding')<span class="price-caption">Starting price</span>@endif LKR {{ number_format((float) $product->price, 2) }}</p>
            <p class="detail-stock"><span class="detail-stock-dot{{ $product->stock < 1 ? ' is-unavailable' : '' }}" aria-hidden="true"></span>{{ $product->stock > 0 ? 'Available · '.$product->stock.' in stock' : 'Currently unavailable' }}</p>
            <div class="detail-description"><h2>About this gemstone</h2><p>{{ $product->description }}</p></div>
            @if(session('success'))<p class="success" role="status">{{ session('success') }}</p>@endif
            @if($errors->any())<div class="detail-errors error" role="alert"><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
            <div class="detail-purchase">
            @if($product->selling_type === 'bidding' && $product->bidding_ends_at)
                <p class="detail-overline">Bidding</p><h2>Make your bid</h2>
                <div id="countdown" class="bid-countdown" data-end="{{ $product->bidding_ends_at->toIso8601String() }}">
                    <div class="bid-countdown-heading"><span class="bid-countdown-label">Bidding closes in</span><span class="bid-countdown-mark" aria-hidden="true">&#10022;</span></div>
                    <div class="bid-countdown-grid" hidden aria-hidden="true">
                        <div><strong data-unit="days">00</strong><span>Days</span></div>
                        <div><strong data-unit="hours">00</strong><span>Hours</span></div>
                        <div><strong data-unit="minutes">00</strong><span>Minutes</span></div>
                        <div><strong data-unit="seconds">00</strong><span>Seconds</span></div>
                    </div>
                    <p class="bid-countdown-end">Ends {{ $product->bidding_ends_at->format('d M Y, H:i') }} Sri Lanka time</p>
                    <p class="bid-countdown-status" role="status">{{ $product->bidding_ends_at->isPast() ? 'Bidding has ended.' : '' }}</p>
                </div>
            @elseif($product->selling_type === 'offer')
                <p class="detail-overline">Make it yours</p><h2>Send an offer</h2><p class="detail-purchase-note">Share your offer with us on WhatsApp.</p>
            @endif
            @if($product->stock > 0 && in_array($product->selling_type, ['bidding', 'offer']) && ($product->selling_type !== 'bidding' || ($product->bidding_ends_at && $product->bidding_ends_at->isFuture())))
                <form id="inquiry-form" method="POST" action="{{ route('products.inquiry', $product) }}">@csrf
                    @if($product->selling_type === 'bidding')
                        <label for="currency">Bid currency</label>
                        <select id="currency" name="currency" required><option value="LKR" @selected(old('currency', 'LKR') === 'LKR')>LKR – Sri Lankan rupees</option><option value="USD" @selected(old('currency') === 'USD')>USD – US dollars</option></select>
                        <p class="detail-purchase-note">The starting price above is shown in LKR. Enter your bid in your selected currency.</p>
                    @endif
                    <label for="amount">{{ $product->selling_type === 'bidding' ? 'Your bid' : 'Your offer (LKR)' }}</label>
                    <input id="amount" name="amount" type="number" step="0.01" min="0.01" max="9999999999.99" value="{{ old('amount') }}" required>
                    <button class="button button-dark" type="submit">Inquire on WhatsApp</button>
                </form>
            @elseif($product->selling_type === 'fixed' && $product->stock > 0)
                <p class="detail-overline">Make it yours</p><h2>Place an order</h2><p class="detail-purchase-note">We will contact you to arrange payment.</p>
                <form method="POST" action="{{ route('orders.store', $product) }}">@csrf
                    <label for="customer_name">Name</label><input id="customer_name" name="customer_name" value="{{ old('customer_name') }}" required maxlength="255">
                    <label for="email">Email</label><input id="email" type="email" name="email" value="{{ old('email') }}" required maxlength="255">
                    <label for="phone">Phone</label><input id="phone" name="phone" value="{{ old('phone') }}" required maxlength="40">
                    <label for="address">Address</label><textarea id="address" name="address" required maxlength="2000">{{ old('address') }}</textarea>
                    <label for="quantity">Quantity</label><input id="quantity" name="quantity" type="number" min="1" max="{{ $product->stock }}" value="{{ old('quantity', 1) }}" required>
                    <button class="button button-dark" type="submit">Place order</button>
                </form>
            @elseif($product->stock < 1)
                <p class="detail-purchase-note">This gemstone is currently unavailable.</p>
            @endif
            </div>
        </div>
    </div>
</section>
<script>
    const featuredImage = document.getElementById('featured-image');
    document.querySelectorAll('.detail-thumbnail').forEach(thumbnail => {
        thumbnail.addEventListener('click', event => {
            if (!featuredImage || event.button !== 0 || event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) return;
            event.preventDefault();
            featuredImage.src = thumbnail.href;
            featuredImage.alt = thumbnail.getAttribute('aria-label').replace('View ', '');
            document.querySelectorAll('.detail-thumbnail').forEach(item => {
                item.classList.remove('is-active');
                item.removeAttribute('aria-current');
            });
            thumbnail.classList.add('is-active');
            thumbnail.setAttribute('aria-current', 'true');
        });
    });
    const countdown = document.getElementById('countdown');
    if (countdown) {
        const deadline = Date.parse(countdown.dataset.end);
        const grid = countdown.querySelector('.bid-countdown-grid');
        const status = countdown.querySelector('.bid-countdown-status');
        let timer;
        const updateCountdown = () => {
            const seconds = Math.max(0, Math.ceil((deadline - Date.now()) / 1000));
            if (!seconds) {
                grid.hidden = true;
                status.textContent = 'Bidding has ended.';
                countdown.classList.add('is-ended');
                const form = document.getElementById('inquiry-form');
                if (form) form.hidden = true;
                clearInterval(timer);
                return;
            }
            const units = { days: Math.floor(seconds / 86400), hours: Math.floor(seconds % 86400 / 3600), minutes: Math.floor(seconds % 3600 / 60), seconds: seconds % 60 };
            Object.entries(units).forEach(([unit, value]) => { grid.querySelector(`[data-unit="${unit}"]`).textContent = String(value).padStart(2, '0'); });
            grid.hidden = false;
            status.textContent = '';
        };
        if (Number.isFinite(deadline)) {
            updateCountdown();
            if (!countdown.classList.contains('is-ended')) timer = setInterval(updateCountdown, 1000);
        }
    }
</script>
@endsection
