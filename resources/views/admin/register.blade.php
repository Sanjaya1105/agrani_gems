@extends('layout')
@section('title', 'Create admin account | Agrani Gems')
@section('content')
<section class="login-page">
    <div class="login-card">
        <p class="eyebrow">AGRANI GEMS</p>
        <h1>Create an admin.</h1>
        <p>Add an administrator who can manage your collection.</p>
        @if(session('success'))<div class="success" role="status">{{ session('success') }}</div>@endif
        <form method="POST" action="{{ route('admin.register.store') }}">
            @csrf
            <label for="name">Name</label>
            <input id="name" name="name" value="{{ old('name') }}" maxlength="255" autocomplete="name" required autofocus>
            @error('name')<p class="error">{{ $message }}</p>@enderror
            <label for="email">Email address (login username)</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" maxlength="255" autocomplete="email" required>
            @error('email')<p class="error">{{ $message }}</p>@enderror
            <label for="password">Password</label>
            <input id="password" name="password" type="password" minlength="8" autocomplete="new-password" required>
            @error('password')<p class="error">{{ $message }}</p>@enderror
            <label for="password_confirmation">Confirm password</label>
            <input id="password_confirmation" name="password_confirmation" type="password" minlength="8" autocomplete="new-password" required>
            <button class="button button-dark" type="submit">Create admin account</button>
        </form>
        <a class="back-link" href="{{ route('login') }}">Go to admin sign in</a>
    </div>
</section>
@endsection
