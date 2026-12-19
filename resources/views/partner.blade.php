@extends('layout')
@section('title', 'Be a partner | Agrani Gems')
@section('content')
<section class="page-hero partner-hero"><p class="eyebrow light">LET'S GROW TOGETHER</p><h1>Be a partner.<br><em>Share something extraordinary.</em></h1><p>We believe meaningful partnerships begin with shared values and a love for natural gemstones.</p></section>
<section class="partner-applications wrap"><div class="partner-applications-heading"><p class="eyebrow">PARTNER WITH AGRANI GEMS</p><h2>Let's grow <em>together.</em></h2><p>Choose the opportunity that suits you and tell us a little about yourself.</p></div>
    @foreach (['supplier' => ['Supplier', 'Supply gemstones or work with us as a supplier.', 'Tell us about the gemstones or products you supply'], 'agent' => ['Agent', 'Connect with us about representing Agrani Gems.', 'Tell us about your experience and location'], 'workshop' => ['Gem workshop applicant', 'Apply to join a gemstone workshop.', 'Tell us about your interest or experience']] as $type => [$title, $description, $detailsLabel])
        <details class="partner-form-card" @if (old('type') === $type) open @endif><summary><span><strong>{{ $title }}</strong><small>{{ $description }}</small></span><span class="partner-form-toggle" aria-hidden="true">+</span></summary>
            <form method="POST" action="{{ route('partner.store') }}" class="partner-form">
                @csrf
                <input type="hidden" name="type" value="{{ $type }}">
                <div class="partner-form-grid">
                    @foreach (['name' => ['Full name', 'text', 'name'], 'email' => ['Email address', 'email', 'email'], 'phone' => ['Phone number', 'tel', 'tel'], 'address' => ['Address', 'text', 'street-address']] as $field => [$label, $inputType, $autocomplete])
                        <div><label for="{{ $type }}-{{ $field }}">{{ $label }}</label><input id="{{ $type }}-{{ $field }}" type="{{ $inputType }}" name="{{ $field }}" autocomplete="{{ $autocomplete }}" maxlength="{{ $field === 'phone' ? 40 : ($field === 'address' ? 500 : 255) }}" value="{{ old('type') === $type ? old($field) : '' }}" required @if (old('type') === $type && $errors->has($field)) aria-invalid="true" aria-describedby="{{ $type }}-{{ $field }}-error" @endif>@if (old('type') === $type) @error($field)<p class="error" id="{{ $type }}-{{ $field }}-error">{{ $message }}</p>@enderror @endif</div>
                    @endforeach
                </div>
                <label for="{{ $type }}-details">{{ $detailsLabel }} <span class="optional">(optional)</span></label><textarea id="{{ $type }}-details" name="details" rows="3" maxlength="1000">{{ old('type') === $type ? old('details') : '' }}</textarea>
                <p class="partner-form-note">Continue to WhatsApp to review and send your details to Agrani Gems.</p><button class="button button-dark" type="submit">Continue to WhatsApp &rarr;</button>
            </form>
        </details>
    @endforeach
</section>
@endsection
