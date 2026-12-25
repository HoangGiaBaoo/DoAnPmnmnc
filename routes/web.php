<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\NewsletterController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ReviewController;
use Illuminate\Support\Facades\Route;

// Cửa hàng: khách vãng lai và khách hàng. Trang mới của cửa hàng thêm vào trong nhóm này để quản trị viên không vào được.
Route::middleware('not-admin')->group(function () {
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

    // Tài khoản
    Route::middleware('guest')->group(function () {
        Route::get('/dang-nhap', [LoginController::class, 'create'])->name('login');
        Route::post('/dang-nhap', [LoginController::class, 'store'])->name('login.store');
        Route::get('/dang-ky', [RegisterController::class, 'create'])->name('register');
        Route::post('/dang-ky', [RegisterController::class, 'store'])->middleware('throttle:10,1')->name('register.store');

        Route::controller(PasswordResetController::class)->name('password.')->group(function () {
            Route::get('/quen-mat-khau', 'request')->name('request');
            Route::post('/quen-mat-khau', 'email')->middleware('throttle:5,1')->name('email');
            Route::get('/dat-lai-mat-khau/{token}', 'edit')->name('reset');
            Route::post('/dat-lai-mat-khau', 'update')->middleware('throttle:5,1')->name('store');
        });
    });

    Route::middleware('auth')->group(function () {
        Route::controller(AccountController::class)->name('account.')->group(function () {
            Route::get('/tai-khoan', 'show')->name('show');
            Route::put('/tai-khoan', 'update')->name('update');
        });

        // Giỏ hàng, thanh toán, đơn hàng
        Route::controller(CartController::class)->prefix('gio-hang')->name('cart.')->group(function () {
            Route::get('/', 'index')->name('index');
            Route::post('/', 'store')->name('store');
            Route::put('/{itemId}', 'update')->whereNumber('itemId')->name('update');
            Route::delete('/{itemId}', 'destroy')->whereNumber('itemId')->name('destroy');
        });
        Route::get('/thanh-toan', [CheckoutController::class, 'create'])->name('checkout.create');
        Route::post('/thanh-toan', [CheckoutController::class, 'store'])->name('checkout.store');

        Route::controller(OrderController::class)->prefix('don-hang')->name('orders.')->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/{code}', 'show')->name('show');
            Route::get('/{code}/thanh-cong', 'success')->name('success');
            Route::put('/{code}/huy', 'cancel')->name('cancel');
        });

        Route::post('/san-pham/{product:slug}/danh-gia', [ReviewController::class, 'store'])->middleware('throttle:10,1')->name('reviews.store');

        Route::get('/tin-nhan', [ChatController::class, 'index'])->name('chat.index');
        Route::post('/tin-nhan', [ChatController::class, 'store'])->middleware('throttle:20,1')->name('chat.store');
    });
});

// Khách hàng và quản trị viên đều dùng
Route::middleware('auth')->group(function () {
    Route::post('/dang-xuat', [LoginController::class, 'destroy'])->name('logout');
    Route::get('/tai-khoan/mat-khau', [AccountController::class, 'password'])->name('account.password');
    Route::put('/tai-khoan/mat-khau', [AccountController::class, 'updatePassword'])->middleware('throttle:10,1')->name('account.password.update');
});
