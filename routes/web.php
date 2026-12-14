<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\OrderController;
use App\Models\Product;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => view('storefront', ['products' => Product::latest()->take(3)->get()]))->name('storefront');
Route::get('/products', fn () => view('products.index', ['products' => Product::latest()->paginate(12)]))->name('products.index');
Route::get('/products/{product}', fn (Product $product) => view('products.show', ['product' => $product]))->name('products.show');
Route::post('/products/{product}/orders', [OrderController::class, 'store'])->middleware('throttle:10,1')->name('orders.store');
Route::post('/products/{product}/inquiry', [OrderController::class, 'inquiry'])->middleware('throttle:10,1')->name('products.inquiry');
Route::view('/about', 'about')->name('about');
Route::view('/contact', 'contact')->name('contact');
Route::view('/heritage', 'heritage')->name('heritage');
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
    Route::get('/admin/users', [AdminController::class, 'users'])->name('admin.users.index');
    Route::put('/admin/users/{user}', [AdminController::class, 'updateAdmin'])->name('admin.users.update');
    Route::delete('/admin/users/{user}', [AdminController::class, 'deleteAdmin'])->name('admin.users.destroy');
    Route::post('/admin/products', [AdminController::class, 'store'])->name('admin.products.store');
});
