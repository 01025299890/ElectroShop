<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\CustomerProductController;

Route::get('/', [CustomerProductController::class, 'index'])->name('home');

Route::get('/dashboard',[OrderController::class, 'showOrderForAdmin'])->middleware(['auth'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';



Route::resource('products', ProductController::class)->middleware('admin');

Route::resource('n-product', CustomerProductController::class);

Route::resource('customer-order', OrderController::class);
Route::get('customer-order/success/{order}', [OrderController::class, 'index'])->name('customer-order.success');

Route::get('product/{type}', [CustomerProductController::class, 'productsByType'])->name('products.type');

Route::get('data', function () {
    return view('dashboard');
});
