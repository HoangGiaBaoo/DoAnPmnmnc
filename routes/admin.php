<?php

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\DashboardController;
use Illuminate\Support\Facades\Route;

// Tiền tố /admin, tên admin.*, middleware auth + admin: khai báo ở bootstrap/app.php
Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

Route::resource('danh-muc', CategoryController::class)->except('show')
    ->names('categories')->parameters(['danh-muc' => 'category']);
