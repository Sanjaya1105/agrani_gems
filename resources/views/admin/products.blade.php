@extends('admin.layout')
@section('admin-content')
<section id="products" class="panel inventory admin-section">
            <h2>Product details</h2><p>Your most recently added gemstones.</p>
            @error('product')<p class="error" role="alert">{{ $message }}</p>@enderror
            @forelse($products as $product)
                <div class="inventory-item"><div class="inventory-thumb">@if(!empty($product->images))<img src="{{ asset('storage/'.$product->images[0]) }}" alt="">@elseif($product->image_url)<img src="{{ $product->image_url }}" alt="">@else &#9670; @endif</div><div><strong>{{ $product->name }}</strong><span>{{ $product->gem_type }} &middot; {{ $product->stock }} in stock &middot; {{ ucfirst($product->selling_type) }}</span></div><b>@if($product->selling_type === 'bidding')<span class="price-caption">Starting price</span>@endif LKR {{ number_format((float) $product->price, 2) }}</b><div class="product-admin-actions"><a href="{{ route('admin.products.edit', $product) }}">Edit</a><form method="POST" action="{{ route('admin.products.destroy', $product) }}" onsubmit="return confirm('Delete this product? This cannot be undone.');">@csrf @method('DELETE')<button type="submit">Delete</button></form></div></div>
            @empty
                <div class="inventory-empty">No products yet. Add your first gemstone to get started.</div>
            @endforelse
            <div class="pagination">{{ $products->links() }}</div>
            <h2>Recent orders</h2>
            @forelse($orders as $order)
                <div class="inventory-item"><div><strong>{{ $order->product_name }} &middot; {{ $order->quantity }}</strong><span>{{ $order->customer_name }} &middot; {{ $order->email }} &middot; {{ $order->phone }}</span><span>{{ $order->address }}</span></div><b>LKR {{ number_format((float) $order->unit_price * $order->quantity, 2) }}</b></div>
            @empty<p>No orders yet.</p>@endforelse
        </section>
@endsection
