@extends('layouts.admin')

@section('title', 'Quản lý người dùng')

@section('content')
    <form method="GET" class="row g-2 mb-3">
        <div class="col-md-4">
            <input type="search" name="keyword" class="form-control" placeholder="Tìm tên, email, SĐT" aria-label="Từ khóa" value="{{ $keyword }}" maxlength="100">
        </div>
        <div class="col-md-2">
            <select name="role" class="form-select" aria-label="Vai trò">
                <option value="">Mọi vai trò</option>
                @foreach (App\Enums\UserRole::cases() as $case)
                    <option value="{{ $case->value }}" @selected($role === $case)>{{ $case->label() }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <select name="status" class="form-select" aria-label="Trạng thái">
                <option value="">Mọi trạng thái</option>
                <option value="locked" @selected($locked)>Đang bị khóa</option>
            </select>
        </div>
        <div class="col-6 col-md-2"><button class="btn btn-dark w-100"><i class="bi bi-search"></i> Tìm</button></div>
        <div class="col-6 col-md-2"><a href="{{ route('admin.users.index') }}" class="btn btn-secondary w-100">Reset</a></div>
    </form>
    <div class="table-responsive">
        <table class="table table-bordered align-middle">
            <thead><tr><th>ID</th><th>Họ tên</th><th>Email</th><th>Điện thoại</th><th>Vai trò</th><th>Số đơn</th><th>Trạng thái</th><th>Chi tiết</th></tr></thead>
            <tbody>
                @forelse ($users as $user)
                    <tr>
                        <td class="text-center">{{ $user->id }}</td>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td>{{ $user->phone }}</td>
                        <td class="text-center"><span class="badge text-bg-{{ $user->isAdmin() ? 'dark' : 'light' }}">{{ $user->role->label() }}</span></td>
                        <td class="text-center">{{ $user->orders_count }}</td>
                        <td class="text-center"><span class="badge text-bg-{{ $user->is_active ? 'success' : 'danger' }}">{{ $user->is_active ? 'Hoạt động' : 'Đã khóa' }}</span></td>
                        <td class="text-center"><a href="{{ route('admin.users.show', $user) }}" class="btn btn-sm btn-outline-secondary" aria-label="Xem {{ $user->name }}"><i class="bi bi-eye"></i></a></td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="text-center text-muted">Không tìm thấy người dùng</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $users->onEachSide(1)->links('partials.pagination') }}
@endsection
