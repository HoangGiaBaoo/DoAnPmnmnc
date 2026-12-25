<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateProfileRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class AccountController extends Controller
{
    public function show(Request $request): View
    {
        return view('account.show', ['user' => $request->user()]);
    }

    public function update(UpdateProfileRequest $request): RedirectResponse
    {
        $request->user()->update($request->validated());

        return redirect()->route('account.show')->with('success', 'Cập nhật thông tin thành công!');
    }

    public function password(Request $request): View
    {
        // Quản trị viên không vào được cửa hàng nên dùng form riêng trong khung trang quản trị.
        return view($request->user()->isAdmin() ? 'admin.password' : 'account.password');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'current_password' => ['required', 'string', 'current_password'],
            'password' => ['required', 'confirmed', 'different:current_password', Password::min(6), 'max:72'],
        ], ['password.different' => 'Mật khẩu mới phải khác mật khẩu hiện tại.']);

        $request->user()->update(['password' => $data['password']]);

        return redirect()->route('account.password')->with('success', 'Đổi mật khẩu thành công!');
    }
}
