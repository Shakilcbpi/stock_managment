<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;  

Route::get('/', function () {
    return view('welcome');
});

//Product entry 
Route::get('product-list', [ProductController::class, 'index'])->name('product.list');
Route::get('product-create', [ProductController::class, 'create'])->name('product.create');
Route::post('product-store', [ProductController::class, 'store'])->name('product.store');
//Order entry 
Route::post('place-order/{id}/{quantity}', [ProductController::class, 'productOrder']);
Route::post('place-order-entry/{id}/{quantity}', [ProductController::class, 'placeProductOrder']);
