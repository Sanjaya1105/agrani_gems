@extends('admin.layout')
@section('admin-content')
<section id="add-product" class="panel admin-section">
            <h2>Add new product</h2>
            <p>Enter the details of your gemstone below.</p>
            <form method="POST" action="{{ route('admin.products.store') }}" enctype="multipart/form-data">
                @csrf
                <label for="name">Product name</label><input id="name" name="name" value="{{ old('name') }}" required maxlength="255">
                @error('name')<p class="error">{{ $message }}</p>@enderror
                <label for="category_id">Gem type / category</label><select id="category_id" name="category_id" required><option value="">Select a category</option>@foreach($categories as $category)<option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>{{ $category->name }}</option>@endforeach</select>
                @error('category_id')<p class="error">{{ $message }}</p>@enderror
                @if($categories->isEmpty())<p class="hint">Add a category before creating a product. <a href="{{ route('admin.categories.index') }}">Manage categories</a></p>@endif
                <label for="description">Description</label><textarea id="description" name="description" rows="4" required maxlength="5000">{{ old('description') }}</textarea>
                @error('description')<p class="error">{{ $message }}</p>@enderror
                <div class="form-row">
                    <div><label for="price" id="price-label">{{ old('selling_type') === 'bidding' ? 'Starting price' : 'Price' }} (LKR)</label><input id="price" name="price" type="number" min="0" max="9999999999.99" step="0.01" value="{{ old('price') }}" required>@error('price')<p class="error">{{ $message }}</p>@enderror</div>
                    <div><label for="stock">Stock quantity</label><input id="stock" name="stock" type="number" min="0" max="1000000" step="1" value="{{ old('stock', 1) }}" required>@error('stock')<p class="error">{{ $message }}</p>@enderror</div>
                </div>
                <label for="selling_type">Selling type</label><select id="selling_type" name="selling_type" required><option value="fixed" @selected(old('selling_type', 'fixed') === 'fixed')>Fixed price</option><option value="bidding" @selected(old('selling_type') === 'bidding')>Bidding inquiries</option><option value="offer" @selected(old('selling_type') === 'offer')>Accept offers</option></select>
                @error('selling_type')<p class="error">{{ $message }}</p>@enderror
                <div id="bidding-duration"><label for="bidding_hours">Bidding duration (hours from when the product is added)</label><input id="bidding_hours" name="bidding_hours" type="number" min="1" max="8760" value="{{ old('bidding_hours') }}">@error('bidding_hours')<p class="error">{{ $message }}</p>@enderror</div>
                <label for="main_image">Main product image</label><input id="main_image" name="main_image" type="file" accept="image/jpeg,image/png,image/webp" required>
                @error('main_image')<p class="error">{{ $message }}</p>@enderror
                <p class="hint">This image appears first in the collection and on the product page. Adjust the zoom in the preview.</p>
                <p id="main-image-error" class="error" role="alert" hidden></p><div id="main-image-previews" class="image-previews"></div>
                <label for="additional_images">Additional product images <span class="optional">(up to four, optional)</span></label><input id="additional_images" name="additional_images[]" type="file" accept="image/jpeg,image/png,image/webp" multiple>
                @error('additional_images')<p class="error">{{ $message }}</p>@enderror @error('additional_images.*')<p class="error">{{ $message }}</p>@enderror
                <p class="hint">These images appear in the product gallery. Each image is cropped to the square shown in its preview.</p>
                <p id="additional-images-error" class="error" role="alert" hidden></p><div id="additional-images-previews" class="image-previews"></div>
                <label for="video">Product video <span class="optional">(optional)</span></label><input id="video" name="video" type="file" accept="video/mp4,video/quicktime,video/webm">@error('video')<p class="error">{{ $message }}</p>@enderror
                <p class="hint">Images: JPG, PNG or WebP, up to 10 MB each. Video: MP4, MOV or WebM, up to 100 MB.</p>
                <button class="button button-dark" type="submit">Add to collection</button>
            </form>
        </section>
@include('admin.product-image-preview')
@endsection
