<?php

use App\Http\Controllers\CartController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StripeController;
use App\Http\Controllers\VendorController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'home'])->name('home');

Route::prefix('product')->controller(ProductController::class)->group(function () {
    Route::get('/{product:slug}', 'show')->name('product.show');
});

Route::prefix('cart')->controller(CartController::class)->group(function () {
    Route::get('', 'index')->name('cart.index');
    Route::post('/store/{product}', 'store')->name('cart.store');
    Route::put('/{product}', 'update')->name('cart.update');
    Route::delete('/{product}', 'destroy')->name('cart.destroy');
    Route::post('/checkout', 'checkout')->middleware('auth')->name('cart.checkout');
});

Route::prefix('stripe')->controller(StripeController::class)->group(function () {
    Route::get('/success', 'success')->name('stripe.success');
    Route::get('/cancel', 'cancel')->name('stripe.cancel');
    Route::post('/webhook', 'webhook')->name('stripe.webhook');
});

Route::get('/seller/{vendor:store_name}', [VendorController::class, 'profile'])->name('vendor.profile');
Route::get('/departments/{department:slug}', [ProductController::class, 'department'])->name('product.department');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [HomeController::class, 'dashboard'])->name('dashboard');

    Route::post('/become-vendor', [VendorController::class, 'store'])->name('vendor.store');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
