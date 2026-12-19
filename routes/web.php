<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PartnerInquiryController;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Validation\Rule;

Route::get('/', fn () => view('storefront', ['products' => Product::latest()->take(3)->get()]))->name('storefront');
Route::get('/products', function (Request $request) {
    $filters = $request->validate([
        'name' => ['nullable', 'string', 'max:255'],
        'category' => ['nullable', 'integer', 'min:1'],
        'price' => ['nullable', Rule::in(['under-50000', '50000-100000', '100000-500000', 'over-500000'])],
    ]);
    $query = Product::query();
    if (isset($filters['name']) && trim($filters['name']) !== '') {
        $name = str_replace(['!', '%', '_'], ['!!', '!%', '!_'], trim($filters['name']));
        $query->whereRaw("name LIKE ? ESCAPE '!'", ['%'.$name.'%']);
    }
    if (! empty($filters['category'])) {
        $query->where('category_id', $filters['category']);
    }
    match ($filters['price'] ?? null) {
        'under-50000' => $query->where('price', '<', 50000),
        '50000-100000' => $query->where('price', '>=', 50000)->where('price', '<', 100000),
        '100000-500000' => $query->where('price', '>=', 100000)->where('price', '<', 500000),
        'over-500000' => $query->where('price', '>=', 500000),
        default => null,
    };

    return view('products.index', [
        'products' => $query->latest()->paginate(12)->withQueryString(),
        'categories' => Category::orderBy('name')->get(),
        'filters' => $filters,
    ]);
})->name('products.index');
Route::get('/products/{product}', fn (Product $product) => view('products.show', ['product' => $product]))->name('products.show');
Route::post('/products/{product}/orders', [OrderController::class, 'store'])->middleware('throttle:10,1')->name('orders.store');
Route::post('/products/{product}/inquiry', [OrderController::class, 'inquiry'])->middleware('throttle:10,1')->name('products.inquiry');
Route::view('/about', 'about')->name('about');
Route::view('/contact', 'contact')->name('contact');
Route::view('/heritage', 'heritage')->name('heritage');
Route::view('/be-a-partner', 'partner')->name('partner');
Route::post('/be-a-partner', [PartnerInquiryController::class, 'store'])->middleware('throttle:10,1')->name('partner.store');
Route::get('/slogin', [AdminController::class, 'loginForm'])->name('login');
Route::post('/slogin', [AdminController::class, 'login'])->middleware('throttle:5,1')->name('login.submit');
Route::get('/crt', [AdminController::class, 'registrationForm'])->name('admin.register');
Route::post('/crt', [AdminController::class, 'register'])->middleware('throttle:5,1')->name('admin.register.store');
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AdminController::class, 'logout'])->name('logout');
    Route::get('/admin', [AdminController::class, 'index'])->name('admin.index');
    Route::resource('/admin/categories', CategoryController::class)->only(['index', 'store', 'update', 'destroy'])->names('admin.categories');
    Route::get('/admin/products/create', [AdminController::class, 'createProduct'])->name('admin.products.create');
    Route::get('/admin/products', [AdminController::class, 'products'])->name('admin.products.index');
    Route::get('/admin/products/{product}/edit', [AdminController::class, 'editProduct'])->name('admin.products.edit');
    Route::put('/admin/products/{product}', [AdminController::class, 'updateProduct'])->name('admin.products.update');
    Route::delete('/admin/products/{product}', [AdminController::class, 'deleteProduct'])->name('admin.products.destroy');
    Route::get('/admin/users', [AdminController::class, 'users'])->name('admin.users.index');
    Route::put('/admin/users/{user}', [AdminController::class, 'updateAdmin'])->name('admin.users.update');
    Route::delete('/admin/users/{user}', [AdminController::class, 'deleteAdmin'])->name('admin.users.destroy');
    Route::post('/admin/products', [AdminController::class, 'store'])->name('admin.products.store');
});
