@extends('layouts.app')

@section('title', 'Thanh toán')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/checkout.css') }}">
@endpush

@section('content')
    <div class="checkout-container">
        <div class="col-left">
            <div class="checkout-header">
                <a href="{{ route('home') }}" class="logo">{{ config('shop.name') }}</a>
                <div class="breadcrumb">
                    <a href="{{ route('cart.index') }}">Giỏ hàng</a> <i class="fas fa-chevron-right"></i> <span>Thông tin giao hàng</span>
                </div>
            </div>

            <form action="{{ route('checkout.store') }}" method="POST" data-submit-once>
                @csrf
                <input type="hidden" name="item" value="{{ $itemId }}">
                <input type="hidden" name="expected_total" value="{{ $total }}">

                <h3>Thông tin giao hàng</h3>
                <div class="form-group">
                    <input type="text" name="receiver_name" placeholder="Họ và tên" aria-label="Họ và tên" class="inp-text" value="{{ old('receiver_name', $user->name) }}" maxlength="100" required>
                    @error('receiver_name') <p class="field-error">{{ $message }}</p> @enderror
                </div>
                <div class="form-row">
                    <div class="form-group half">
                        <input type="email" name="receiver_email" placeholder="Email" aria-label="Email" class="inp-text" value="{{ old('receiver_email', $user->email) }}" maxlength="100" required>
                        @error('receiver_email') <p class="field-error">{{ $message }}</p> @enderror
                    </div>
                    <div class="form-group half">
                        <input type="tel" name="receiver_phone" placeholder="Số điện thoại" aria-label="Số điện thoại" class="inp-text" value="{{ old('receiver_phone', $user->phone) }}" maxlength="11" required>
                        @error('receiver_phone') <p class="field-error">{{ $message }}</p> @enderror
                    </div>
                </div>
                <div class="form-group">
                    <input type="text" name="receiver_address" placeholder="Địa chỉ (số nhà, đường, phường/xã, tỉnh/thành)" aria-label="Địa chỉ" class="inp-text" value="{{ old('receiver_address', $user->address) }}" maxlength="255" required>
                    @error('receiver_address') <p class="field-error">{{ $message }}</p> @enderror
                </div>
                <div class="form-group">
                    <textarea name="note" placeholder="Ghi chú" aria-label="Ghi chú" class="inp-text" maxlength="500">{{ old('note', request()->string('note')->limit(500, '')) }}</textarea>
                    @error('note') <p class="field-error">{{ $message }}</p> @enderror
                </div>

                <h3>Phương thức vận chuyển</h3>
                <div class="shipping-method">
                    <label class="radio-box">
                        <span class="radio-left"><input type="radio" checked> <span>Giao hàng tận nơi</span></span>
                        <span class="price">@if ($shipping_fee === 0) Miễn phí @else @money($shipping_fee) @endif</span>
                    </label>
                </div>

                <h3>Phương thức thanh toán</h3>
                <div class="payment-method">
                    <label class="radio-box">
                        <span class="radio-left"><input type="radio" checked> <span>Thanh toán khi nhận hàng (COD)</span></span>
                    </label>
                </div>

                <div class="checkout-footer">
                    <a href="{{ route('cart.index') }}">Quay về giỏ hàng</a>
                    <button type="submit" class="btn-order">HOÀN TẤT ĐƠN HÀNG</button>
                </div>
            </form>
        </div>

        <div class="col-right">
            <div class="order-summary">
                @foreach ($items as $item)
                    <div class="item">
                        <div class="item-img">
                            <img src="{{ $item->variant->product->imageUrl() }}" alt="">
                            <span class="qty-badge">{{ $item->quantity }}</span>
                        </div>
                        <div class="item-info">
                            <div class="item-name">{{ $item->variant->product->name }}</div>
                            <div class="item-meta">{{ $item->variant->color }} / {{ $item->variant->size }}</div>
                        </div>
                        <div class="item-price">@money($item->lineTotal())</div>
                    </div>
                @endforeach

                <div class="pricing-line separator"><span>Tạm tính</span> <span>@money($subtotal)</span></div>
                <div class="pricing-line"><span>Phí vận chuyển</span> <span>@if ($shipping_fee === 0) Miễn phí @else @money($shipping_fee) @endif</span></div>
                <div class="pricing-line total"><span>Tổng cộng</span> <span class="total-price">@money($total)</span></div>
            </div>
        </div>
    </div>
@endsection
