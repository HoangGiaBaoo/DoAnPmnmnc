@extends('layouts.admin')

@section('title', "Hồ sơ: $user->name")

@section('actions')
    <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left"></i> Quay lại</a>
@endsection

@section('content')
    @php($isSelf = $user->is(auth()->user()))
    <div class="row g-4">
        <div class="col-lg-5">
            <form action="{{ route('admin.users.update', $user) }}" method="POST" class="card shadow-sm p-3">
                @csrf
                @method('PUT')
                <h2 class="h5 mb-3">Thông tin cá nhân</h2>
                <div class="mb-3">
                    <label class="form-label" for="email">Email</label>
                    <input type="email" id="email" class="form-control" value="{{ $user->email }}" disabled>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="name">Họ và tên *</label>
                    <input type="text" id="name" name="name" class="form-control" value="{{ old('name', $user->name) }}" maxlength="100" required>
                    @error('name') <div class="invalid-text">{{ $message }}</div> @enderror
                </div>
                <div class="mb-3">
                    <label class="form-label" for="phone">Điện thoại</label>
                    <input type="tel" id="phone" name="phone" class="form-control" value="{{ old('phone', $user->phone) }}" maxlength="11">
                    @error('phone') <div class="invalid-text">{{ $message }}</div> @enderror
                </div>
                <div class="mb-3">
                    <label class="form-label" for="address">Địa chỉ</label>
                    <input type="text" id="address" name="address" class="form-control" value="{{ old('address', $user->address) }}" maxlength="255">
                    @error('address') <div class="invalid-text">{{ $message }}</div> @enderror
                </div>
                <p class="mb-3 text-muted">
                    Giới tính: {{ $user->gender?->label() ?? 'chưa có' }} ·
                    Ngày sinh: {{ $user->birthday?->format('d/m/Y') ?? 'chưa có' }} ·
                    Đăng ký: {{ $user->created_at->format('d/m/Y') }}
                </p>
                <div class="row g-2 mb-3">
                    <div class="col">
                        <label class="form-label" for="role">Vai trò</label>
                        <select id="role" name="role" class="form-select">
                            @foreach (App\Enums\UserRole::cases() as $case)
                                <option value="{{ $case->value }}" @selected($user->role === $case) @disabled($isSelf && $user->role !== $case)>{{ $case->label() }}</option>
                            @endforeach
                        </select>
                        @error('role') <div class="invalid-text">{{ $message }}</div> @enderror
                    </div>
                    <div class="col">
                        <label class="form-label" for="is_active">Trạng thái</label>
                        <select id="is_active" name="is_active" class="form-select">
                            <option value="1" @selected($user->is_active)>Hoạt động</option>
                            <option value="0" @selected(! $user->is_active) @disabled($isSelf)>Khóa tài khoản</option>
                        </select>
                        @error('is_active') <div class="invalid-text">{{ $message }}</div> @enderror
                    </div>
                </div>
                <button class="btn btn-danger">Lưu thay đổi</button>
                @if ($isSelf)
                    <small class="text-muted mt-2">Đây là tài khoản của bạn nên không thể tự khóa hoặc tự hạ quyền.</small>
                @endif
            </form>
        </div>
        <div class="col-lg-7">
            <div class="card shadow-sm p-3">
                <h2 class="h5 mb-3">Lịch sử mua hàng <small class="text-muted">— {{ $orderCount }} đơn, đã mua @money($spent)</small></h2>
                <div class="table-responsive">
                    <table class="table table-hover text-center align-middle">
                        <thead><tr><th>Mã ĐH</th><th>Ngày đặt</th><th>Tổng tiền</th><th>Trạng thái</th></tr></thead>
                        <tbody>
                            @forelse ($orders as $order)
                                <tr>
                                    <td><a href="{{ route('admin.orders.show', $order->code) }}">#{{ $order->code }}</a></td>
                                    <td>{{ $order->created_at->format('d/m/Y') }}</td>
                                    <td>@money($order->total)</td>
                                    <td><span class="badge text-bg-{{ $order->status->color() }}">{{ $order->status->label() }}</span></td>
                                </tr>
                            @empty
                                <tr><td colspan="4">Chưa có đơn hàng nào.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                {{ $orders->onEachSide(1)->links('partials.pagination') }}
            </div>
        </div>
    </div>
@endsection
