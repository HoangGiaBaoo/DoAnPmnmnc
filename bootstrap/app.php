<?php

use App\Http\Middleware\EnsureUserIsActive;
use App\Http\Middleware\EnsureUserIsAdmin;
use App\Http\Middleware\EnsureUserIsNotAdmin;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
        // Cả nhóm /admin bắt buộc đăng nhập và là quản trị viên; thêm route vào routes/admin.php là tự được bảo vệ.
        then: fn () => Route::middleware(['web', 'auth', 'admin'])->prefix('admin')->name('admin.')
            ->group(__DIR__.'/../routes/admin.php'),
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->web(append: [EnsureUserIsActive::class]);
        // Đổi mật khẩu thì các phiên đăng nhập khác của tài khoản đó hết hiệu lực.
        $middleware->authenticateSessions();
        $middleware->alias(['admin' => EnsureUserIsAdmin::class, 'not-admin' => EnsureUserIsNotAdmin::class]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
