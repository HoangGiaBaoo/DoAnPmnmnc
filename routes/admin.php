<?php

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\HomeImageController;
use App\Http\Controllers\Admin\MessageController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\UserController;
use Illuminate\Support\Facades\Route;

// Tiền tố /admin, tên admin.*, middleware auth + admin: khai báo ở bootstrap/app.php
Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

Route::resource('danh-muc', CategoryController::class)->except('show')
    ->names('categories')->parameters(['danh-muc' => 'category']);

Route::controller(HomeImageController::class)->prefix('anh-trang-chu')->name('images.')->group(function () {
    Route::get('/', 'index')->name('index');
    Route::post('/banner', 'storeBanner')->name('banners.store');
    Route::put('/banner/{banner}', 'updateBanner')->name('banners.update');
    Route::delete('/banner/{banner}', 'destroyBanner')->name('banners.destroy');
    Route::put('/danh-muc/{category}', 'updateCategory')->name('categories.update');
    Route::delete('/danh-muc/{category}', 'destroyCategory')->name('categories.destroy');
});

Route::controller(OrderController::class)->prefix('don-hang')->name('orders.')->group(function () {
    Route::get('/', 'index')->name('index');
    Route::get('/{order:code}', 'show')->name('show');
    Route::put('/{order:code}/trang-thai', 'updateStatus')->name('status');
});

Route::resource('san-pham', ProductController::class)->except('show')
    ->names('products')->parameters(['san-pham' => 'product']);
Route::put('/san-pham/{id}/khoi-phuc', [ProductController::class, 'restore'])->whereNumber('id')->name('products.restore');

Route::resource('nguoi-dung', UserController::class)->only(['index', 'show', 'update'])
    ->names('users')->parameters(['nguoi-dung' => 'user']);

Route::controller(MessageController::class)->prefix('tin-nhan')->name('messages.')->group(function () {
    Route::get('/', 'index')->name('index');
    Route::get('/{customer}', 'index')->name('show');
    Route::get('/{customer}/noi-dung', 'messages')->name('messages');
    Route::post('/{customer}', 'store')->name('store');
});

Route::get('/thong-ke', [ReportController::class, 'index'])->name('reports.index');
Route::get('/thong-ke/xuat-excel', [ReportController::class, 'export'])->name('reports.export');
