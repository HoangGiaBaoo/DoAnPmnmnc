@extends('layouts.app')

@section('title', 'Đặt hàng thành công')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/order-success.css') }}">
@endpush

@section('content')
    <div class="success-wrapper">
        <div class="col-main">
            <div class="success-header">
                <i class="fa-regular fa-circle-check success-icon"></i>
                <div class="success-title">
                    <h2>Đặt hàng thành công</h2>
                    <p>Mã đơn hàng #{{ $order->code }}</p>
                    <p>Cảm ơn bạn đã mua hàng!</p>
                </div>
            </div>
            <div class="order-info-box">
                <div class="info-section">
                    <h3 class="info-title">Thông tin đơn hàng</h3>
                    <div class="info-content">
                        <p><strong>Thông tin giao hàng</strong></p>
                        <p>{{ $order->receiver_name }}</p>
                        <p>{{ $order->receiver_phone }}</p>
                        <p>{{ $order->receiver_address }}</p>
                        <p>{{ $order->receiver_email }}</p>
                        @if ($order->note)
                            <p><strong>Ghi chú:</strong> {{ $order->note }}</p>
                        @endif
                    </div>
                </div>
                <div class="info-section">
                    <h3 class="info-title">Thanh toán khi nhận hàng (COD)</h3>
                </div>
            </div>
            <div class="action-area">
                <div class="need-help">
                    <i class="fa-regular fa-circle-question"></i> <a href="{{ route('orders.show', $order->code) }}">Theo dõi đơn hàng</a>
                </div>
                <a href="{{ route('home') }}" class="btn-continue">Tiếp tục mua hàng</a>
            </div>
        </div>
        <div class="col-sidebar">
            @foreach ($order->items as $item)
                <div class="sidebar-item">
                    <div class="item-thumb-wrap">
                        <img src="{{ $item->image_url ?? asset('assets/img/no-image.svg') }}" alt="" class="item-thumb">
                        <span class="item-qty-badge">{{ $item->quantity }}</span>
                    </div>
                    <div class="item-details">
                        <h4>{{ $item->product_name }}</h4>
                        <div class="item-variant">{{ $item->color }} / {{ $item->size }}</div>
                    </div>
                    <div class="item-row-price">@money($item->lineTotal())</div>
                </div>
            @endforeach
            <div class="price-summary">
                <div class="summary-row"><span>Tạm tính</span> <span>@money($order->subtotal)</span></div>
                <div class="summary-row"><span>Phí vận chuyển</span> <span>@if ($order->shipping_fee === 0) Miễn phí @else @money($order->shipping_fee) @endif</span></div>
                <div class="summary-row total"><span class="total-label">Tổng cộng</span> <span>@money($order->total)</span></div>
            </div>
        </div>
    </div>
@endsection
