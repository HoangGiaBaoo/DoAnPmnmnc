@extends('auth.layout')

@section('title', 'Đăng ký')

@section('tabs')
    <a href="{{ route('login') }}" class="tab">Đăng nhập</a>
    <div class="tab-divider">|</div>
    <div class="tab active">Đăng ký</div>
@endsection

@section('form')
    <form class="form" method="POST" action="{{ route('register.store') }}">
        @csrf
        <input type="text" name="name" placeholder="Họ và tên" aria-label="Họ và tên" value="{{ old('name') }}" maxlength="100" autocomplete="name" required>
        @error('name') <p class="field-error">{{ $message }}</p> @enderror
        <input type="tel" name="phone" placeholder="Số điện thoại" aria-label="Số điện thoại" value="{{ old('phone') }}" maxlength="11" autocomplete="tel" required>
        @error('phone') <p class="field-error">{{ $message }}</p> @enderror
        <input type="text" name="address" placeholder="Địa chỉ" aria-label="Địa chỉ" value="{{ old('address') }}" maxlength="255" autocomplete="street-address">
        @error('address') <p class="field-error">{{ $message }}</p> @enderror

        <div class="gender-selection">
            @foreach ([App\Enums\Gender::Female, App\Enums\Gender::Male] as $gender)
                <label>
                    <input type="radio" name="gender" value="{{ $gender->value }}" @checked(old('gender') === $gender->value)>
                    <span>{{ $gender->label() }}</span>
                </label>
            @endforeach
        </div>
        @error('gender') <p class="field-error">{{ $message }}</p> @enderror

        <label class="field-label" for="birthday">Ngày sinh:</label>
        <input type="date" id="birthday" name="birthday" value="{{ old('birthday') }}" max="{{ now()->subDay()->toDateString() }}">
        @error('birthday') <p class="field-error">{{ $message }}</p> @enderror

        <input type="email" name="email" placeholder="Email" aria-label="Email" value="{{ old('email') }}" maxlength="100" autocomplete="email" required>
        @error('email') <p class="field-error">{{ $message }}</p> @enderror
        <input type="password" name="password" placeholder="Mật khẩu (ít nhất 6 ký tự)" aria-label="Mật khẩu" minlength="6" maxlength="72" autocomplete="new-password" required>
        <input type="password" name="password_confirmation" placeholder="Nhập lại mật khẩu" aria-label="Nhập lại mật khẩu" maxlength="72" autocomplete="new-password" required>
        @error('password') <p class="field-error">{{ $message }}</p> @enderror

        <div class="form-footer">
            <button type="submit" class="btn-submit">Đăng ký</button>
        </div>
    </form>
@endsection
