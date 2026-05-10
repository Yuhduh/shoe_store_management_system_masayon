<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\ShoeController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaymentController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::get('/shoe', [ShoeController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('shoe');

Route::get('/customer', [CustomerController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('customer');

Route::get('/order', [OrderController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('order');

Route::get('/pay', [PaymentController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('payment');

Route::middleware('auth')->group(function () {
    // Customers Routes
    Route::get('/customers', [CustomerController::class, 'index'])->name('customers.index');
    Route::post('/customers', [CustomerController::class, 'store'])->name('customers.store');
    Route::get('/customers/{id}/edit', [CustomerController::class, 'edit'])->name('customers.edit');
    Route::put('/customers/{id}', [CustomerController::class, 'update'])->name('customers.update');
    Route::get('/customers/{id}/delete', [CustomerController::class, 'destroy'])->name('customers.destroy');

    // Shoes Routes
    Route::get('/shoes', [ShoeController::class, 'index'])->name('shoes.index');
    Route::post('/shoes', [ShoeController::class, 'store'])->name('shoes.store');
    Route::get('/shoes/{id}/edit', [ShoeController::class, 'edit'])->name('shoes.edit');
    Route::put('/shoes/{id}', [ShoeController::class, 'update'])->name('shoes.update');
    Route::get('/shoes/{id}/delete', [ShoeController::class, 'destroy'])->name('shoes.destroy');

    // Orders Routes
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');
    Route::get('/orders/{id}/edit', [OrderController::class, 'edit'])->name('orders.edit');
    Route::put('/orders/{id}', [OrderController::class, 'update'])->name('orders.update');
    Route::get('/orders/{id}/delete', [OrderController::class, 'destroy'])->name('orders.destroy');

    // Payments Routes
    Route::get('/payments', [PaymentController::class, 'index'])->name('payments.index');
    Route::post('/payments', [PaymentController::class, 'store'])->name('payments.store');
    Route::get('/payments/{id}/edit', [PaymentController::class, 'edit'])->name('payments.edit');
    Route::put('/payments/{id}', [PaymentController::class, 'update'])->name('payments.update');
    Route::get('/payments/{id}/delete', [PaymentController::class, 'destroy'])->name('payments.destroy');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
