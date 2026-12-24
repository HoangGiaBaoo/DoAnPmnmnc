@extends('account.layout')

@section('title', 'Tài khoản của bạn')

@section('account')
    <h2 class="section-title">Thông tin tài khoản</h2>

    <div class="profile-view" id="profileView" @if ($errors->isNotEmpty()) hidden @endif>
        <div class="info-grid">
            @foreach ([
                'Họ và tên' => $user->name,
                'Email' => $user->email,
                'Số điện thoại' => $user->phone,
                'Địa chỉ' => $user->address,
                'Giới tính' => $user->gender?->label(),
                'Ngày sinh' => $user->birthday?->format('d/m/Y'),
            ] as $label => $value)
                <div class="info-row">
                    <div class="info-label">{{ $label }}:</div>
                    <div class="info-value">{{ $value ?: 'Chưa cập nhật' }}</div>
                </div>
            @endforeach
        </div>
        <button type="button" class="btn-edit-profile" id="editProfile"><i class="fas fa-edit"></i> <span>Chỉnh sửa</span></button>
    </div>

    <form @class(['profile-form', 'active' => $errors->isNotEmpty()]) id="profileForm" method="POST" action="{{ route('account.update') }}">
        @csrf
        @method('PUT')
        <div class="form-group">
            <label for="name">Họ và tên <span class="required">*</span></label>
            <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" maxlength="100" required>
            @error('name') <p class="field-error">{{ $message }}</p> @enderror
        </div>
        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" value="{{ $user->email }}" disabled>
            <small>Email không thể thay đổi</small>
        </div>
        <div class="form-group">
            <label for="phone">Số điện thoại <span class="required">*</span></label>
            <input type="tel" id="phone" name="phone" value="{{ old('phone', $user->phone) }}" maxlength="11" required>
            @error('phone') <p class="field-error">{{ $message }}</p> @enderror
        </div>
        <div class="form-group">
            <label for="address">Địa chỉ</label>
            <textarea id="address" name="address" maxlength="255">{{ old('address', $user->address) }}</textarea>
            @error('address') <p class="field-error">{{ $message }}</p> @enderror
        </div>
        <div class="form-group">
            <label for="gender">Giới tính</label>
            <select id="gender" name="gender">
                <option value="">Chưa chọn</option>
                @foreach (App\Enums\Gender::cases() as $gender)
                    <option value="{{ $gender->value }}" @selected(old('gender', $user->gender?->value) === $gender->value)>{{ $gender->label() }}</option>
                @endforeach
            </select>
            @error('gender') <p class="field-error">{{ $message }}</p> @enderror
        </div>
        <div class="form-group">
            <label for="birthday">Ngày sinh</label>
            <input type="date" id="birthday" name="birthday" value="{{ old('birthday', $user->birthday?->toDateString()) }}" max="{{ now()->subDay()->toDateString() }}">
            @error('birthday') <p class="field-error">{{ $message }}</p> @enderror
        </div>
        <div class="form-actions">
            <button type="submit" class="btn-save"><i class="fas fa-save"></i> <span>Lưu thay đổi</span></button>
            <a href="{{ route('account.show') }}" class="btn-cancel"><i class="fas fa-times"></i> <span>Hủy</span></a>
        </div>
    </form>
@endsection

@push('scripts')
    <script>
        document.getElementById('editProfile').addEventListener('click', () => {
            document.getElementById('profileView').hidden = true;
            document.getElementById('profileForm').classList.add('active');
            document.getElementById('name').focus();
        });
    </script>
@endpush
