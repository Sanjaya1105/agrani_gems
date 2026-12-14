@extends('layout')
@section('title', 'Gemstone collection | Agrani Gems')
@section('content')
<section class="page-hero"><p class="eyebrow light">THE AGRANI COLLECTION</p><h1>Find your <em>one of a kind.</em></h1><p>Explore gemstones with a beauty all their own.</p></section>
<section class="collection wrap catalog">
    <div class="section-heading"><div><p class="eyebrow">EXPLORE THE COLLECTION</p><h2>Our gemstones</h2></div><p>Discover the details that make each stone special.</p></div>
    <form class="collection-filters" method="GET" action="{{ route('products.index') }}" role="search" aria-label="Filter gemstones">
        <div class="collection-filter-heading"><div><p class="eyebrow">FIND YOUR GEM</p><h3>Filter the collection</h3></div><a href="{{ route('products.index') }}">Clear filters</a></div>
        <div class="collection-filter-fields">
            <div><label for="filter-name">Product name</label><input id="filter-name" name="name" type="search" placeholder="Search by name" value="{{ $filters['name'] ?? '' }}" maxlength="255"></div>
            <div><label for="filter-category">Category</label><select id="filter-category" name="category"><option value="">All categories</option>@foreach($categories as $category)<option value="{{ $category->id }}" @selected(($filters['category'] ?? '') == $category->id)>{{ $category->name }}</option>@endforeach</select></div>
        </div>
        <fieldset class="price-filters"><legend>Price range <span>(LKR)</span></legend><div class="price-filter-options">
            @foreach(['' => 'Any price', 'under-50000' => 'Under 50,000', '50000-100000' => '50,000 to under 100,000', '100000-500000' => '100,000 to under 500,000', 'over-500000' => '500,000 and above'] as $value => $label)
                <label><input type="radio" name="price" value="{{ $value }}" @checked(($filters['price'] ?? '') === $value)><span>{{ $label }}</span></label>
            @endforeach
        </div></fieldset>
        <div class="collection-filter-bottom"><p>Price ranges include starting prices for bidding products.</p><button class="button button-dark" type="submit">Show gemstones</button></div>
    </form>
    <p class="collection-result-count">{{ $products->total() }} {{ $products->total() === 1 ? 'gemstone' : 'gemstones' }} found</p>
    <div class="products">
        @forelse($products as $product)
            @include('partials.product-card', ['product' => $product])
        @empty
            <div class="empty"><span aria-hidden="true">&#10023;</span>@if(collect($filters)->contains(fn ($value) => $value !== null && $value !== ''))<h3>No gemstones match your filters</h3><p>Try a different name, category or price range.</p><a class="underlined-link" href="{{ route('products.index') }}">Clear filters</a>@else<h3>Our collection is taking shape</h3><p>Beautiful gemstones will be arriving here soon. Please check back again.</p>@endif</div>
        @endforelse
    </div>
    <div class="pagination">{{ $products->links() }}</div>
</section>
@endsection
