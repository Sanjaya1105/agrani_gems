@extends('admin.layout')
@section('admin-content')
<section class="panel admin-section">
    <h2>Categories</h2>
    <p>Add and manage your gemstone categories.</p>
    <form method="POST" action="{{ route('admin.categories.store') }}">
        @csrf
        <label for="category-name">Category name</label>
        <input id="category-name" name="name" value="{{ $errors->has('name') ? old('name') : '' }}" maxlength="255" required>
        @error('name')<p class="error">{{ $message }}</p>@enderror
        <button class="button button-dark" type="submit">Add category</button>
    </form>
</section>
<section class="panel admin-section">
    <h2>Existing categories</h2>
    <p>Select a category to edit or delete it.</p>
    @forelse($categories as $category)
        <details class="admin-user" @if($errors->getBag('category'.$category->id)->any()) open @endif>
            <summary><strong>{{ $category->name }}</strong></summary>
            <form method="POST" action="{{ route('admin.categories.update', $category) }}">
                @csrf
                @method('PUT')
                <label for="category-{{ $category->id }}">Category name</label>
                <input id="category-{{ $category->id }}" name="name" value="{{ $errors->getBag('category'.$category->id)->any() ? old('name', $category->name) : $category->name }}" maxlength="255" required>
                @if($errors->getBag('category'.$category->id)->has('name'))<p class="error">{{ $errors->getBag('category'.$category->id)->first('name') }}</p>@endif
                <button class="button button-dark" type="submit">Save changes</button>
            </form>
            <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" onsubmit="return confirm('Delete this category?')">
                @csrf
                @method('DELETE')
                <button class="admin-remove" type="submit">Delete category</button>
            </form>
        </details>
    @empty
        <div class="inventory-empty">No categories yet. Add your first category above.</div>
    @endforelse
    <div class="pagination">{{ $categories->links() }}</div>
</section>
@endsection
