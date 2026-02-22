<?php

use App\Http\Controllers\Customer\CustomerController;
use App\Http\Controllers\Home\HomeController;
use App\Http\Controllers\Product\CategoryController;
use App\Http\Controllers\Product\ProductController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->group(function () {

    Route::get('/', [HomeController::class, 'dashboard'])->name('dashboard');

    // category
    Route::resource('category', CategoryController::class)->names('category');
    // product
    Route::resource('product', ProductController::class)->names('product');
    Route::get('/product-getdata', [ProductController::class, 'getData'])->name('product.get-data');

    // customer
    Route::resource('customer', CustomerController::class)->names('customer');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
