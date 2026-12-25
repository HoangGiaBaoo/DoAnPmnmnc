@extends('layouts.admin')

@section('title', 'Đổi mật khẩu')

@section('content')
    <form action="{{ route('account.password.update') }}" method="POST" class="card shadow-sm p-4" style="max-width: 500px;">
        @csrf
        @method('PUT')
        @foreach ([
            ['current_password', 'Mật khẩu hiện tại', 'current-password'],
            ['password', 'Mật khẩu mới (ít nhất 6 ký tự)', 'new-password'],
            ['password_confirmation', 'Nhập lại mật khẩu mới', 'new-password'],
        ] as [$field, $label, $autocomplete])
            <div class="mb-3">
                <label class="form-label fw-bold" for="{{ $field }}">{{ $label }} <span class="text-danger">*</span></label>
                <input type="password" id="{{ $field }}" name="{{ $field }}" class="form-control" maxlength="72" autocomplete="{{ $autocomplete }}" required>
                @error($field) <div class="invalid-text">{{ $message }}</div> @enderror
            </div>
        @endforeach
        <div><button type="submit" class="btn btn-danger">Đổi mật khẩu</button></div>
    </form>
@endsection
