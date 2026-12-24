@extends('auth.layout')

@section('title', 'Đăng nhập')

@section('tabs')
    <div class="tab active">Đăng nhập</div>
    <div class="tab-divider">|</div>
    <a href="{{ route('register') }}" class="tab">Đăng ký</a>
@endsection

@section('form')
    <form class="form" method="POST" action="{{ route('login.store') }}">
        @csrf
        @if (session()->has('url.intended') && $errors->isEmpty())
            <div class="flash flash-info"><span>Vui lòng đăng nhập để tiếp tục.</span></div>
        @endif

        <input type="email" name="email" placeholder="Email" aria-label="Email" value="{{ old('email') }}" autocomplete="email" required autofocus>
        @error('email') <p class="field-error">{{ $message }}</p> @enderror
        <input type="password" name="password" placeholder="Mật khẩu" aria-label="Mật khẩu" autocomplete="current-password" required>
        @error('password') <p class="field-error">{{ $message }}</p> @enderror
        <label class="remember"><input type="checkbox" name="remember" value="1"> Ghi nhớ đăng nhập</label>

        <div class="form-footer">
            <button type="submit" class="btn-submit">Đăng nhập</button>
            <div class="links">
                <p>Bạn chưa có tài khoản? <a href="{{ route('register') }}">Đăng ký</a></p>
                <p>Bạn quên mật khẩu? <a href="{{ route('password.request') }}">Quên mật khẩu?</a></p>
            </div>
        </div>
    </form>
@endsection
