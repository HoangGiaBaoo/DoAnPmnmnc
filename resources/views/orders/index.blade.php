@extends('account.layout')

@section('title', 'Đơn mua')

@section('account')
    <h2 class="section-title">Danh sách đơn hàng mới nhất</h2>

    <nav class="orders-tabs" aria-label="Lọc theo trạng thái">
        <a href="{{ route('orders.index') }}" @class(['order-tab', 'active' => $status === null])>Tất cả</a>
        @foreach (App\Enums\OrderStatus::cases() as $case)
            <a href="{{ route('orders.index', ['status' => $case->value]) }}" @class(['order-tab', 'active' => $status === $case])>{{ $case->label() }}</a>
        @endforeach
    </nav>

    @if ($orders->isEmpty())
        <div class="empty-message">Bạn chưa có đơn hàng nào</div>
    @else
        <div class="table-scroll">
            <table class="orders-table">
                <thead>
                    <tr>
                        <th>Mã đơn hàng</th>
                        <th>Ngày đặt</th>
                        <th>Thành tiền</th>
                        <th>Trạng thái đơn hàng</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($orders as $order)
                        <tr>
                            <td class="order-id"><a href="{{ route('orders.show', $order->code) }}">#{{ $order->code }}</a></td>
                            <td>{{ $order->created_at->format('d/m/Y') }}</td>
                            <td class="order-amount">@money($order->total)</td>
                            <td><span class="order-status status-{{ $order->status->value }}">{{ $order->status->label() }}</span></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        {{ $orders->links('partials.pagination') }}
    @endif
@endsection
