<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\PaymentCallbackController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\MockShippingController;


Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::get(
    '/products',
    [ProductController::class, 'index']
)->name('products.index');

Route::post('/orders', [OrderController::class, 'store'])
    ->name('orders.store');
Route::get('/orders/{id}', [OrderController::class, 'show'])
    ->name('orders.show');
Route::post(
    '/orders/{id}/checkout',
    [OrderController::class, 'checkout']
)->name('orders.checkout');

Route::post(
    '/payment/callback',
    [PaymentCallbackController::class, 'handle']
)->name('payment.callback');


Route::post(
    '/cart/add',
    [CartController::class, 'add']
)->name('cart.add');

Route::get(
    '/cart',
    [CartController::class, 'index']
)->name('cart.index');


Route::post(
    '/updateOrder',
    [OrderController::class, 'updateOrder']
);

Route::post(
    '/mock/shipping/calculate',
    [MockShippingController::class, 'calculate']
);

require __DIR__.'/auth.php';
