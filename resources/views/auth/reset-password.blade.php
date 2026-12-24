@extends('auth.layout')

@section('title', 'Đặt lại mật khẩu')

@section('tabs')
    <div class="tab active">Đặt lại mật khẩu</div>
@endsection

@section('form')
    <form class="form" method="POST" action="{{ route('password.store') }}">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">
        <input type="email" name="email" placeholder="Email" aria-label="Email" value="{{ old('email', $email) }}" autocomplete="email" required>
        @error('email') <p class="field-error">{{ $message }}</p> @enderror
        <input type="password" name="password" placeholder="Mật khẩu mới (ít nhất 6 ký tự)" aria-label="Mật khẩu mới" minlength="6" maxlength="72" autocomplete="new-password" required>
        <input type="password" name="password_confirmation" placeholder="Nhập lại mật khẩu mới" aria-label="Nhập lại mật khẩu mới" maxlength="72" autocomplete="new-password" required>
        @error('password') <p class="field-error">{{ $message }}</p> @enderror
        <div class="form-footer">
            <button type="submit" class="btn-submit">Lưu mật khẩu mới</button>
        </div>
    </form>
@endsection
