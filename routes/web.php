<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\ResourceController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\TrackController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ShopController::class, 'home'])->name('home');
Route::get('/category/{category}', [ShopController::class, 'category'])->name('category');
Route::get('/brand/{brand}', [ShopController::class, 'brand'])->name('brand');
Route::get('/product/{product}', [ShopController::class, 'product'])->name('product');
Route::get('/search', [ShopController::class, 'search'])->name('search');
Route::get('/magazine', [ShopController::class, 'magazine'])->name('magazine');
Route::get('/magazine/{article}', [ShopController::class, 'article'])->name('article');
Route::get('/gift/{gift}', [ShopController::class, 'gift'])->name('gift');

Route::get('/track', [TrackController::class, 'index'])->name('order.track');

Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/{product}', [CartController::class, 'add'])->name('cart.add');
Route::post('/cart/{product}/update', [CartController::class, 'update'])->name('cart.update');
Route::delete('/cart/{product}', [CartController::class, 'remove'])->name('cart.remove');

Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout');
Route::post('/checkout', [CheckoutController::class, 'store'])->middleware('throttle:20,1')->name('checkout.store');
Route::get('/order/{order}', [CheckoutController::class, 'success'])->name('order.success');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('login', [AuthController::class, 'login'])->middleware('throttle:6,1')->name('login.attempt');

    Route::middleware('auth')->group(function () {
        Route::post('logout', [AuthController::class, 'logout'])->name('logout');
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        Route::get('orders', [OrderController::class, 'index'])->name('orders.index');
        Route::get('orders/{order}', [OrderController::class, 'show'])->name('orders.show');
        Route::put('orders/{order}', [OrderController::class, 'update'])->name('orders.update');
        Route::delete('orders/{order}', [OrderController::class, 'destroy'])->name('orders.destroy');

        Route::get('settings', [SettingController::class, 'edit'])->name('settings.edit');
        Route::post('settings', [SettingController::class, 'update'])->name('settings.update');

        Route::get('content/{resource}', [ResourceController::class, 'index'])->name('resources.index');
        Route::get('content/{resource}/create', [ResourceController::class, 'create'])->name('resources.create');
        Route::post('content/{resource}', [ResourceController::class, 'store'])->name('resources.store');
        Route::get('content/{resource}/{id}/edit', [ResourceController::class, 'edit'])->name('resources.edit');
        Route::put('content/{resource}/{id}', [ResourceController::class, 'update'])->name('resources.update');
        Route::delete('content/{resource}/{id}', [ResourceController::class, 'destroy'])->name('resources.destroy');
    });
});
