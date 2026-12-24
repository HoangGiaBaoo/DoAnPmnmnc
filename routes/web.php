<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\NewsletterController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::post('/nhan-tin', [NewsletterController::class, 'store'])->middleware('throttle:10,1')->name('newsletter.store');

// Sản phẩm
Route::controller(ProductController::class)->name('products.')->group(function () {
    Route::get('/san-pham', 'index')->name('index');
    Route::get('/san-pham-moi', 'new')->name('new');
    Route::get('/khuyen-mai', 'sale')->name('sale');
    Route::get('/danh-muc/{category:slug}', 'category')->name('category');
    Route::get('/bo-suu-tap/{collection:slug}', 'collection')->name('collection');
    Route::get('/tim-kiem/goi-y', 'suggest')->name('suggest');
    Route::get('/san-pham/{product:slug}', 'show')->name('show');
});
