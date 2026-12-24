@extends('account.layout')

@section('title', 'Đổi mật khẩu')

@section('account')
    <h2 class="section-title">Đổi mật khẩu</h2>
    <p class="form-hint">Để bảo mật tài khoản, vui lòng không chia sẻ mật khẩu cho người khác</p>

    <form class="password-form" method="POST" action="{{ route('account.password.update') }}">
        @csrf
        @method('PUT')
        <div class="form-group-password">
            <label for="current_password">Mật khẩu hiện tại <span class="required">*</span></label>
            <input type="password" id="current_password" name="current_password" placeholder="Nhập mật khẩu hiện tại" autocomplete="current-password" required>
            @error('current_password') <p class="field-error">{{ $message }}</p> @enderror
        </div>
        <div class="form-group-password">
            <label for="password">Mật khẩu mới <span class="required">*</span></label>
            <input type="password" id="password" name="password" placeholder="Nhập mật khẩu mới" minlength="6" maxlength="72" autocomplete="new-password" required>
            <small>Mật khẩu phải có ít nhất 6 ký tự</small>
            @error('password') <p class="field-error">{{ $message }}</p> @enderror
        </div>
        <div class="form-group-password">
            <label for="password_confirmation">Xác nhận mật khẩu mới <span class="required">*</span></label>
            <input type="password" id="password_confirmation" name="password_confirmation" placeholder="Nhập lại mật khẩu mới" maxlength="72" autocomplete="new-password" required>
        </div>
        <div class="form-actions">
            <button type="submit" class="btn-save-password">Xác nhận</button>
            <button type="reset" class="btn-cancel-password">Hủy</button>
        </div>
    </form>
@endsection
