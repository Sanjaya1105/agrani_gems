@extends('admin.layout')
@section('admin-content')
<section id="add-product" class="panel admin-section">
            <h2>Add new product</h2>
            <p>Enter the details of your gemstone below.</p>
            <form method="POST" action="{{ route('admin.products.store') }}" enctype="multipart/form-data">
                @csrf
                <div class="product-form-group"><div class="product-form-heading"><span>01</span><div><h3>Selling details</h3><p>Choose how this gemstone will be sold.</p></div></div>
                <label for="selling_type">Selling type</label><select id="selling_type" name="selling_type" required><option value="fixed" @selected(old('selling_type', 'fixed') === 'fixed')>Fixed price</option><option value="bidding" @selected(old('selling_type') === 'bidding')>Bidding inquiries</option><option value="offer" @selected(old('selling_type') === 'offer')>Accept offers</option></select>@error('selling_type')<p class="error">{{ $message }}</p>@enderror
                <div id="bidding-duration"><label for="bidding_hours">Bidding duration (hours from when the product is added)</label><input id="bidding_hours" name="bidding_hours" type="number" min="1" max="8760" value="{{ old('bidding_hours') }}">@error('bidding_hours')<p class="error">{{ $message }}</p>@enderror</div>
                <div class="form-row"><div><label for="price" id="price-label">{{ old('selling_type') === 'bidding' ? 'Starting price' : 'Price' }} (LKR)</label><input id="price" name="price" type="number" min="0" max="9999999999.99" step="0.01" value="{{ old('price') }}" required>@error('price')<p class="error">{{ $message }}</p>@enderror</div><div><label for="stock">Stock quantity</label><input id="stock" name="stock" type="number" min="0" max="1000000" step="1" value="{{ old('stock', 1) }}" required>@error('stock')<p class="error">{{ $message }}</p>@enderror</div></div></div>
                <div class="product-form-group"><div class="product-form-heading"><span>02</span><div><h3>Gemstone details</h3><p>Add the information customers will see.</p></div></div>
                <label for="product_code">Product code <span class="optional">(optional)</span></label><input id="product_code" name="product_code" value="{{ old('product_code') }}" maxlength="255">@error('product_code')<p class="error">{{ $message }}</p>@enderror
                <label for="name">Product name</label><input id="name" name="name" value="{{ old('name') }}" required maxlength="255">
                @error('name')<p class="error">{{ $message }}</p>@enderror
                <label for="category_id">Gem type / category</label><select id="category_id" name="category_id" required><option value="">Select a category</option>@foreach($categories as $category)<option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>{{ $category->name }}</option>@endforeach</select>
                @error('category_id')<p class="error">{{ $message }}</p>@enderror
                @if($categories->isEmpty())<p class="hint">Add a category before creating a product. <a href="{{ route('admin.categories.index') }}">Manage categories</a></p>@endif
                <label for="subcategory">Subcategory name <span class="optional">(optional)</span></label><input id="subcategory" name="subcategory" value="{{ old('subcategory') }}" maxlength="255">@error('subcategory')<p class="error">{{ $message }}</p>@enderror
                <label for="weight_carats">Weight (carats) <span class="optional">(optional)</span></label><input id="weight_carats" name="weight_carats" type="number" min="0.001" max="9999999.999" step="0.001" value="{{ old('weight_carats') }}">@error('weight_carats')<p class="error">{{ $message }}</p>@enderror
                <label for="description">Description</label><textarea id="description" name="description" rows="4" required maxlength="5000">{{ old('description') }}</textarea>
                @error('description')<p class="error">{{ $message }}</p>@enderror
                </div><div class="product-form-group"><div class="product-form-heading"><span>03</span><div><h3>Certificate and media</h3><p>Add a certificate, images and a video link.</p></div></div>
                <label for="certificate">Gemstone certificate <span class="optional">(optional)</span></label><input id="certificate" name="certificate" type="file" accept=".pdf,image/jpeg,image/png,image/webp">@error('certificate')<p class="error">{{ $message }}</p>@enderror<p class="hint">PDF, JPG, PNG or WebP, up to 10 MB.</p>
                <label for="main_image">Main product image</label><input id="main_image" name="main_image" type="file" accept="image/jpeg,image/png,image/webp" required>
                @error('main_image')<p class="error">{{ $message }}</p>@enderror
                <p class="hint">This image appears first in the collection and on the product page. Adjust the zoom in the preview.</p>
                <p id="main-image-error" class="error" role="alert" hidden></p><div id="main-image-previews" class="image-previews"></div>
                <label for="additional_images">Additional product images <span class="optional">(up to four, optional)</span></label><input id="additional_images" name="additional_images[]" type="file" accept="image/jpeg,image/png,image/webp" multiple>
                @error('additional_images')<p class="error">{{ $message }}</p>@enderror @error('additional_images.*')<p class="error">{{ $message }}</p>@enderror
                <p class="hint">These images appear in the product gallery. Each image is cropped to the square shown in its preview.</p>
                <p id="additional-images-error" class="error" role="alert" hidden></p><div id="additional-images-previews" class="image-previews"></div>
                <label for="video_url">Google Drive video link <span class="optional">(optional)</span></label><input id="video_url" name="video_url" type="url" maxlength="2048" value="{{ old('video_url') }}" placeholder="https://drive.google.com/...">@error('video_url')<p class="error">{{ $message }}</p>@enderror<p class="hint">Make sure visitors have permission to view the video. Images: JPG, PNG or WebP, up to 10 MB each.</p>
                </div><button class="button button-dark" type="submit">Add to collection</button>
            </form>
        </section>
@include('admin.product-image-preview')
@endsection
