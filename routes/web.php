<?php

use App\Http\Controllers\{AuthController, CartController, CatalogController, OrderController, ProductController};
use Illuminate\Support\Facades\Route;

Route::get('/', [CatalogController::class, 'index'])->name('catalog');
Route::get('/products/{product}', [CatalogController::class, 'show'])->name('product');

Route::middleware('guest')->group(function () {
    Route::view('/login', 'auth.login')->name('login');
    Route::view('/register', 'auth.register')->name('register');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:15,1');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:15,1');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/account', [OrderController::class, 'index'])->name('account');

    Route::middleware('role:buyer')->group(function () {
        Route::get('/cart', [CartController::class, 'index'])->name('cart');
        Route::post('/cart', [CartController::class, 'store'])->name('cart.add');
        Route::patch('/cart/{variant}', [CartController::class, 'update'])->name('cart.update');
        Route::delete('/cart/{variant}', [CartController::class, 'destroy'])->name('cart.remove');
        Route::delete('/cart', [CartController::class, 'clear'])->name('cart.clear');
        Route::post('/orders', [OrderController::class, 'store'])->name('checkout');
    });

    Route::prefix('admin')->name('admin.')->middleware('role:admin')->group(function () {
        Route::resource('products', ProductController::class)->except('show');
    });
});
