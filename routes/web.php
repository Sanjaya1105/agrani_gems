<?php

use App\Http\Controllers\AdminController;
use App\Models\Product;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => view('storefront', ['products' => Product::latest()->take(3)->get()]))->name('storefront');
Route::get('/products', fn () => view('products.index', ['products' => Product::latest()->paginate(12)]))->name('products.index');
Route::get('/products/{product}', fn (Product $product) => view('products.show', ['product' => $product]))->name('products.show');
Route::view('/about', 'about')->name('about');
Route::view('/contact', 'contact')->name('contact');
Route::view('/heritage', 'heritage')->name('heritage');
Route::get('/slogin', [AdminController::class, 'loginForm'])->name('login');
Route::post('/slogin', [AdminController::class, 'login'])->middleware('throttle:5,1')->name('login.submit');
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AdminController::class, 'logout'])->name('logout');
    Route::get('/admin', [AdminController::class, 'index'])->name('admin.index');
    Route::post('/admin/products', [AdminController::class, 'store'])->name('admin.products.store');
});
