@extends('layout')
@section('title', 'Dashboard | Agrani Gems')
@section('content')
<div class="admin-shell">
    <aside class="admin-sidebar">
        <p class="eyebrow">STORE MANAGEMENT</p>
        <h2><a href="{{ route('admin.index') }}">Dashboard</a></h2>
        <nav aria-label="Admin navigation">
            <a href="{{ route('admin.products.create') }}" @if(request()->routeIs('admin.products.create')) aria-current="page" @endif>Add new product</a>
            <a href="{{ route('admin.categories.index') }}" @if(request()->routeIs('admin.categories.*')) aria-current="page" @endif>Categories</a>
            <a href="{{ route('admin.users.index') }}" @if(request()->routeIs('admin.users.index')) aria-current="page" @endif>User details</a>
            <a href="{{ route('admin.products.index') }}" @if(request()->routeIs('admin.products.index')) aria-current="page" @endif>Product details</a>
        </nav>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit">Log out</button>
        </form>
    </aside>
    <div class="admin-content">
        @if(session('success'))<div class="success" role="status">{{ session('success') }}</div>@endif
        @yield('admin-content')
    </div>
</div>
@endsection
