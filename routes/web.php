<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');
    Route::view('products', 'products')->name('products');
    Route::view('cart', 'cart')->name('cart');
    Route::view('checkout', 'checkout')->name('checkout');
    Route::view('orders', 'orders')->name('orders');
});

Route::view('profile', 'profile')
    ->middleware(['auth'])
    ->name('profile');

require __DIR__.'/auth.php';
