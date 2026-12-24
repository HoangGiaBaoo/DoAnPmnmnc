<?php

namespace App\Http\Requests;

use Illuminate\Auth\Events\Lockout;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class LoginRequest extends FormRequest
{
    private const MAX_ATTEMPTS = 5;

    // Form đăng nhập nhanh nằm ở mọi trang, nên lỗi luôn đưa về trang đăng nhập.
    protected $redirectRoute = 'login';

    /** @return array<string, list<string>> */
    public function rules(): array
    {
        return [
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ];
    }

    /** Đăng nhập, chặn thử mật khẩu quá 5 lần trong một phút. */
    public function authenticate(): void
    {
        if (RateLimiter::tooManyAttempts($this->throttleKey(), self::MAX_ATTEMPTS)) {
            event(new Lockout($this));
            $this->fail('Bạn đã nhập sai quá nhiều lần. Vui lòng thử lại sau '.RateLimiter::availableIn($this->throttleKey()).' giây.');
        }

        if (! Auth::validate($this->only('email', 'password'))) {
            RateLimiter::hit($this->throttleKey(), 60);
            // Không nói rõ sai email hay sai mật khẩu để người lạ không dò được email nào có tài khoản.
            $this->fail('Email hoặc mật khẩu không chính xác.');
        }

        // Chỉ người biết đúng mật khẩu mới thấy thông báo tài khoản bị khóa.
        if (! Auth::attempt([...$this->only('email', 'password'), 'is_active' => true], $this->boolean('remember'))) {
            $this->fail('Tài khoản của bạn đã bị khóa. Vui lòng liên hệ cửa hàng.');
        }

        RateLimiter::clear($this->throttleKey());
    }

    private function fail(string $message): never
    {
        throw ValidationException::withMessages(['email' => $message])->redirectTo(route('login'));
    }

    private function throttleKey(): string
    {
        return Str::transliterate(Str::lower($this->string('email')).'|'.$this->ip());
    }
}
