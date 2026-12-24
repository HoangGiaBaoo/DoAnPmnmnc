@extends('layouts.admin')

@section('title', "Chi tiết đơn hàng #$order->code")

@section('actions')
    <span class="badge fs-6 text-bg-{{ $order->status->color() }}">{{ $order->status->label() }}</span>
@endsection

@section('content')
    <div class="row g-3 mb-3">
        <div class="col-lg-7">
            <div class="card h-100">
                <div class="card-body">
                    <p><b>Người nhận:</b> {{ $order->receiver_name }}</p>
                    <p><b>SĐT:</b> {{ $order->receiver_phone }}</p>
                    <p><b>Email:</b> {{ $order->receiver_email }}</p>
                    <p><b>Địa chỉ:</b> {{ $order->receiver_address }}</p>
                    <p><b>Ghi chú:</b> {{ $order->note ?: 'Không có' }}</p>
                    <p class="mb-0"><b>Tài khoản đặt:</b>
                        @if (Route::has('admin.users.show'))
                            <a href="{{ route('admin.users.show', $order->user) }}">{{ $order->user->email }}</a>
                        @else
                            {{ $order->user->email }}
                        @endif
                    </p>
                </div>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="card h-100">
                <div class="card-body">
                    <h2 class="h6 fw-semibold">Lịch sử trạng thái</h2>
                    <ul class="list-unstyled mb-0">
                        @foreach ($order->histories as $history)
                            <li class="mb-2">
                                <small class="text-muted">{{ $history->created_at->format('d/m/Y H:i') }}</small>
                                <b>{{ $history->to_status->label() }}</b>
                                @if ($history->user) <span class="text-muted">— {{ $history->user->name }}</span> @endif
                                @if ($history->note) <div class="small">{{ $history->note }}</div> @endif
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered align-middle">
            <thead><tr><th>STT</th><th>Tên SP</th><th>SKU</th><th>Màu</th><th>Size</th><th>Số lượng</th><th>Giá</th><th>Thành tiền</th></tr></thead>
            <tbody>
                @foreach ($order->items as $item)
                    <tr>
                        <td class="text-center">{{ $loop->iteration }}</td>
                        <td>{{ $item->product_name }}</td>
                        <td>{{ $item->sku }}</td>
                        <td>{{ $item->color }}</td>
                        <td class="text-center">{{ $item->size }}</td>
                        <td class="text-center">{{ $item->quantity }}</td>
                        <td class="text-end">@money($item->unit_price)</td>
                        <td class="text-end">@money($item->lineTotal())</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="card mb-3">
        <div class="card-body text-end">
            <p>Tổng tiền: <b>@money($order->subtotal)</b></p>
            <p>Phí ship: <b>@money($order->shipping_fee)</b></p>
            <div class="h5">Thanh toán: <span class="text-danger">@money($order->total)</span></div>
            <a href="{{ route('admin.orders.index') }}" class="btn btn-sm btn-secondary"><i class="bi bi-arrow-left"></i> Quay lại</a>
            @include('admin.orders._next-status')
        </div>
    </div>

    @if ($order->status->canChangeTo(App\Enums\OrderStatus::Cancelled))
        <form action="{{ route('admin.orders.status', $order->code) }}" method="POST" class="card border-danger" data-confirm="Hủy đơn #{{ $order->code }}? Tồn kho sẽ được cộng lại và không thể hoàn tác.">
            @csrf
            @method('PUT')
            <input type="hidden" name="status" value="cancelled">
            <div class="card-body">
                <label for="cancel_reason" class="form-label fw-bold">Hủy đơn hàng</label>
                <textarea id="cancel_reason" name="cancel_reason" class="form-control" rows="2" minlength="10" maxlength="500" required placeholder="Lý do hủy, ít nhất 10 ký tự (ví dụ: giao hàng thất bại, khách không nghe máy)">{{ old('cancel_reason') }}</textarea>
                @error('cancel_reason') <div class="invalid-text">{{ $message }}</div> @enderror
                <button class="btn btn-danger mt-2">Hủy đơn và hoàn kho</button>
            </div>
        </form>
    @elseif ($order->cancel_reason)
        <div class="alert alert-danger"><b>Lý do hủy:</b> {{ $order->cancel_reason }}</div>
    @endif
@endsection
