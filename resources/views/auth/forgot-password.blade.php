@extends('auth.layout')

@section('title', 'Quên mật khẩu')

@section('tabs')
    <div class="tab active">Khôi phục mật khẩu</div>
@endsection

@section('form')
    <form class="form" method="POST" action="{{ route('password.email') }}">
        @csrf
        <p class="form-hint">Nhập email đã đăng ký, chúng tôi sẽ gửi liên kết để bạn đặt mật khẩu mới.</p>
        <input type="email" name="email" placeholder="Email" aria-label="Email" value="{{ old('email') }}" autocomplete="email" required autofocus>
        @error('email') <p class="field-error">{{ $message }}</p> @enderror
        <div class="form-footer">
            <button type="submit" class="btn-submit">Gửi liên kết</button>
            <div class="links"><p><a href="{{ route('login') }}">Quay lại đăng nhập</a></p></div>
        </div>
    </form>
@endsection
