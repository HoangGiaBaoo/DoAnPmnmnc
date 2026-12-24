@extends('layouts.admin')

@section('title', 'Quản lý đơn hàng')

@section('content')
    <form method="GET" class="row g-2 mb-3">
        <div class="col-md-5">
            <input type="search" name="keyword" class="form-control" placeholder="Tìm mã đơn, người nhận, SĐT" aria-label="Từ khóa" value="{{ $keyword }}" maxlength="100">
        </div>
        <div class="col-md-3">
            <select name="status" class="form-select" aria-label="Trạng thái">
                <option value="">-- Tất cả trạng thái --</option>
                @foreach (App\Enums\OrderStatus::cases() as $case)
                    <option value="{{ $case->value }}" @selected($status === $case)>{{ $case->label() }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-6 col-md-2"><button class="btn btn-dark w-100"><i class="bi bi-search"></i> Tìm</button></div>
        <div class="col-6 col-md-2"><a href="{{ route('admin.orders.index') }}" class="btn btn-secondary w-100">Reset</a></div>
    </form>

    <div class="table-responsive">
        <table class="table table-bordered align-middle">
            <thead><tr><th>Mã ĐH</th><th>Người nhận</th><th>SĐT</th><th>Ngày đặt</th><th>Thanh toán</th><th>Trạng thái</th><th>Xử lý</th><th>Chi tiết</th></tr></thead>
            <tbody>
                @forelse ($orders as $order)
                    <tr>
                        <td>#{{ $order->code }}</td>
                        <td>{{ $order->receiver_name }}</td>
                        <td>{{ $order->receiver_phone }}</td>
                        <td class="text-nowrap">{{ $order->created_at->format('d/m/Y H:i') }}</td>
                        <td class="text-end">@money($order->total)</td>
                        <td class="text-center"><span class="badge text-bg-{{ $order->status->color() }}">{{ $order->status->label() }}</span></td>
                        <td class="text-center">@include('admin.orders._next-status')</td>
                        <td class="text-center"><a class="btn btn-sm btn-outline-secondary" href="{{ route('admin.orders.show', $order->code) }}" aria-label="Xem đơn {{ $order->code }}"><i class="bi bi-eye"></i></a></td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="text-center">Không có đơn hàng</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $orders->onEachSide(1)->links('partials.pagination') }}
@endsection
