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
                    <div><label for="price">Price (LKR)</label><input id="price" name="price" type="number" min="0" max="9999999999.99" step="0.01" value="{{ old('price') }}" required>@error('price')<p class="error">{{ $message }}</p>@enderror</div>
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
<script>
    const sellingType = document.getElementById('selling_type');
    const biddingDuration = document.getElementById('bidding-duration');
    function updateBiddingDuration() {
        biddingDuration.hidden = sellingType.value !== 'bidding';
        document.getElementById('bidding_hours').required = sellingType.value === 'bidding';
    }
    sellingType.addEventListener('change', updateBiddingDuration);
    updateBiddingDuration();

    const imageGroups = [
        { input: document.getElementById('main_image'), list: document.getElementById('main-image-previews'), error: document.getElementById('main-image-error'), maximum: 1, images: [], version: 0 },
        { input: document.getElementById('additional_images'), list: document.getElementById('additional-images-previews'), error: document.getElementById('additional-images-error'), maximum: 4, images: [], version: 0 },
    ];
    const productForm = imageGroups[0].input.form;
    const submitButton = productForm.querySelector('button[type="submit"]');
    let readyToSubmit = false;

    function showImageError(group, message) {
        group.error.textContent = message;
        group.error.hidden = !message;
        group.input.setCustomValidity(message);
    }

    function drawImage(canvas, image, zoom) {
        const context = canvas.getContext('2d');
        const size = canvas.width;
        const scale = Math.max(size / image.naturalWidth, size / image.naturalHeight) * zoom;
        const width = image.naturalWidth * scale;
        const height = image.naturalHeight * scale;
        context.fillStyle = '#fff';
        context.fillRect(0, 0, size, size);
        context.drawImage(image, (size - width) / 2, (size - height) / 2, width, height);
    }

    imageGroups.forEach((group, groupIndex) => group.input.addEventListener('change', async () => {
        const version = ++group.version;
        const files = Array.from(group.input.files);
        group.images = [];
        group.list.replaceChildren();
        showImageError(group, '');
        if (!files.length) return;
        if (files.length > group.maximum || files.some(file => !['image/jpeg', 'image/png', 'image/webp'].includes(file.type) || file.size > 10 * 1024 * 1024)) {
            showImageError(group, `Choose up to ${group.maximum} JPG, PNG or WebP image${group.maximum === 1 ? '' : 's'}, each no larger than 10 MB.`);
            return;
        }
        showImageError(group, 'Images are loading. Please wait.');
        try {
            const images = await Promise.all(files.map(file => new Promise((resolve, reject) => {
                const image = new Image();
                const url = URL.createObjectURL(file);
                image.onload = () => { URL.revokeObjectURL(url); resolve({ file, image, zoom: 1 }); };
                image.onerror = () => { URL.revokeObjectURL(url); reject(new Error('An image could not be opened. Please select another file.')); };
                image.src = url;
            })));
            if (version !== group.version) return;
            group.images = images;
            images.forEach((item, index) => {
                const card = document.createElement('div');
                card.className = 'image-preview-card';
                const canvas = document.createElement('canvas');
                canvas.width = canvas.height = 320;
                canvas.setAttribute('role', 'img');
                canvas.setAttribute('aria-label', `Preview of image ${index + 1}: ${item.file.name}`);
                const label = document.createElement('label');
                const slider = document.createElement('input');
                slider.type = 'range'; slider.min = '1'; slider.max = '3'; slider.step = '0.01'; slider.value = '1';
                slider.id = `image-zoom-${groupIndex}-${index}`;
                label.htmlFor = slider.id;
                label.textContent = `Zoom image ${index + 1}`;
                const value = document.createElement('output');
                value.textContent = '100%';
                slider.addEventListener('input', () => {
                    item.zoom = Number(slider.value);
                    value.textContent = `${Math.round(item.zoom * 100)}%`;
                    drawImage(canvas, item.image, item.zoom);
                });
                const name = document.createElement('p');
                name.textContent = item.file.name;
                card.append(canvas, name, label, slider, value);
                group.list.append(card);
                drawImage(canvas, item.image, item.zoom);
            });
            showImageError(group, '');
        } catch (error) {
            if (version === group.version) showImageError(group, error.message);
        }
    }));

    productForm.addEventListener('submit', async event => {
        if (readyToSubmit) return;
        event.preventDefault();
        const invalidGroup = imageGroups.find(group => group.images.length !== group.input.files.length || (group.input.required && !group.images.length));
        if (invalidGroup) {
            showImageError(invalidGroup, 'Please select valid images and wait for the previews to load.');
            invalidGroup.input.reportValidity();
            return;
        }
        submitButton.disabled = true;
        imageGroups.forEach(group => { group.input.disabled = true; });
        try {
            for (const group of imageGroups) {
                const processed = new DataTransfer();
                for (const item of group.images) {
                    const canvas = document.createElement('canvas');
                    canvas.width = canvas.height = 1600;
                    drawImage(canvas, item.image, item.zoom);
                    const blob = await new Promise(resolve => canvas.toBlob(resolve, 'image/jpeg', 0.9));
                    if (!blob || blob.size > 10 * 1024 * 1024) throw new Error('An image could not be prepared.');
                    processed.items.add(new File([blob], item.file.name.replace(/\.[^.]+$/, '') + '.jpg', { type: 'image/jpeg' }));
                }
                group.input.files = processed.files;
            }
            imageGroups.forEach(group => { group.input.disabled = false; });
            readyToSubmit = true;
            productForm.requestSubmit();
        } catch (error) {
            imageGroups.forEach(group => { group.input.disabled = false; });
            imageGroups[0].error.textContent = 'Could not prepare the images. Please try again or use a different browser.';
            imageGroups[0].error.hidden = false;
            submitButton.disabled = false;
        }
    });
</script>
@endsection
