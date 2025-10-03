<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\OrderController;


// Halaman Beranda
Route::get('/', [HomeController::class, 'index'])->name('home');

// Halaman Produk
Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/products/{product}', [ProductController::class, 'show'])->name('products.show');

// Halaman Artikel
Route::get('/articles', [ArticleController::class, 'index'])->name('articles.index');
Route::get('/articles/{slug}', [ArticleController::class, 'show'])->name('articles.show');
Route::get('/resellers', [ResellerController::class, 'index'])->name('resellers.index');

// Cart & Checkout Routes
Route::controller(CartController::class)->group(function () {
    Route::get('cart', 'index')->name('cart.index');
    Route::post('cart/add/{product}', 'add')->name('cart.add');
    Route::post('cart/update', 'update')->name('cart.update');
    Route::post('cart/remove', 'remove')->name('cart.remove');
});

Route::controller(CheckoutController::class)->group(function () {
    Route::get('checkout', 'index')->name('checkout.index');
    Route::post('checkout', 'process')->name('checkout.process');
    Route::get('checkout/success', 'success')->name('checkout.success');
});
// ADMIN ROUTES
Route::prefix('admin')->name('admin.')->group(function () {

 // Rute untuk Guest (yang belum login)
Route::middleware('guest:admin')->group(function () {
    Route::get('login', [App\Http\Controllers\Admin\Auth\LoginController::class, 'showLoginForm'])->name('login');
    Route::post('login', [App\Http\Controllers\Admin\Auth\LoginController::class, 'login'])->name('login.submit');
});

// Rute untuk Admin yang sudah login
Route::middleware('auth:admin')->group(function () {
    Route::post('logout', [App\Http\Controllers\Admin\Auth\LoginController::class, 'logout'])->name('logout');
    Route::get('dashboard', [App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');

// Rute CRUD produk
Route::resource('products', App\Http\Controllers\Admin\ProductController::class)->except(['show']);
    Route::get('orders', [App\Http\Controllers\Admin\OrderController::class, 'index'])->name('orders.index');
    Route::get('orders/{order}', [App\Http\Controllers\Admin\OrderController::class, 'show'])->name('orders.show');
    });

Route::resource('articles', App\Http\Controllers\Admin\ArticleController::class)->except(['show']);

Route::resource('resellers', App\Http\Controllers\Admin\ResellerController::class)->except(['show']);

Route::resource('testimonials', App\Http\Controllers\Admin\TestimonialController::class)->only(['index', 'destroy']);
    Route::post('testimonials/{testimonial}/approve', [App\Http\Controllers\Admin\TestimonialController::class, 'approve'])->name('testimonials.approve');

    Route::post('orders/{order}/update-status', [App\Http\Controllers\Admin\OrderController::class, 'updateStatus'])->name('orders.updateStatus');

});
