<?php

use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ProductController::class, 'index'])->name('products.index');
Route::get('/products/data', [ProductController::class, 'getData'])->name('products.data');
Route::post('/products', [ProductController::class, 'store'])->name('products.store');