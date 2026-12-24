<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\View\View;

class LoginController extends Controller
{
    public function create(): View
    {
        return view('auth.login');
    }

    public function store(LoginRequest $request): RedirectResponse
    {
        // Trang đang xem lấy từ phiên trên máy chủ, không nhận returnUrl từ form (bản cũ bị chuyển hướng ra web lạ).
        $previous = $request->session()->previousUrl();

        $request->authenticate();
        $request->session()->regenerate();

        if ($request->user()->isAdmin() && Route::has('admin.dashboard')) {
            return redirect()->intended(route('admin.dashboard'));
        }

        $isAuthPage = $previous === null || in_array($previous, [route('login'), route('register'), route('password.request')], true)
            || str_contains($previous, '/dat-lai-mat-khau');

        return redirect()->intended($isAuthPage ? route('home') : $previous);
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('success', 'Bạn đã đăng xuất.');
    }
}
