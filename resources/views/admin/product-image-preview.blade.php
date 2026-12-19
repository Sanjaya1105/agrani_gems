<script>
    const sellingType = document.getElementById('selling_type');
    const biddingDuration = document.getElementById('bidding-duration');
    function updateBiddingDuration() {
        biddingDuration.hidden = sellingType.value !== 'bidding';
        document.getElementById('price-label').textContent = sellingType.value === 'bidding' ? 'Starting price (LKR)' : 'Price (LKR)';
        document.getElementById('bidding_hours').required = sellingType.value === 'bidding' && sellingType.dataset.hasBiddingDeadline !== 'true';
    }
    sellingType.addEventListener('change', updateBiddingDuration);
    updateBiddingDuration();

    const imageGroups = [
        { input: document.getElementById('main_image'), list: document.getElementById('main-image-previews'), error: document.getElementById('main-image-error'), maximum: 1, images: [], version: 0 },
        { input: document.getElementById('additional_images'), list: document.getElementById('additional-images-previews'), error: document.getElementById('additional-images-error'), maximum: 4, images: [], version: 0 },
    ];
    const productForm = imageGroups[0].input.form;
    const videoInput = document.getElementById('video');
    const videoError = document.getElementById('video-size-error');
    videoInput?.addEventListener('change', () => {
        const oversized = videoInput.files.length && videoInput.files[0].size > 10 * 1024 * 1024;
        const message = oversized ? 'The video must be 10 MB or smaller. Please choose a smaller video.' : '';
        videoInput.setCustomValidity(message);
        videoError.textContent = message;
        videoError.hidden = !message;
    });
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
