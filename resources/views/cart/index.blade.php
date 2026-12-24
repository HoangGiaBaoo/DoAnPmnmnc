@extends('layouts.app')

@section('title', 'Giỏ hàng')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/cart.css') }}">
@endpush

@php
    $freeFrom = config('shop.free_shipping_from');
    $hasProblem = $items->contains(fn ($item) => $item->problem() !== null);
@endphp

@section('content')
    <div class="container cart-container">
        @if ($items->isEmpty())
            <div class="empty-state">
                <i class="fa-solid fa-cart-shopping empty-icon"></i>
                <h2>Giỏ hàng của bạn đang trống</h2>
                <p>Hãy chọn thêm sản phẩm để mua sắm nhé!</p>
                <a href="{{ route('products.index') }}" class="empty-action">Tiếp tục mua sắm</a>
            </div>
        @else
            <div class="cart-left">
                <div class="cart-heading">
                    <h2>Giỏ hàng của bạn</h2>
                    <span class="cart-summary-text">Bạn đang có <strong>{{ $items->sum('quantity') }} sản phẩm</strong> trong giỏ hàng</span>
                </div>

                <div class="shipping-progress-box">
                    @if ($subtotal >= $freeFrom)
                        <p>Bạn đã được <strong>MIỄN PHÍ VẬN CHUYỂN</strong></p>
                    @else
                        <p>Mua thêm <strong>@money($freeFrom - $subtotal)</strong> để được <strong>MIỄN PHÍ VẬN CHUYỂN</strong></p>
                    @endif
                    <div class="progress-bar-bg">
                        <div class="progress-bar-fill" style="width: {{ min(100, intdiv($subtotal * 100, $freeFrom)) }}%;">
                            <i class="fas fa-truck truck-icon"></i>
                        </div>
                    </div>
                </div>

                <div class="cart-items">
                    @foreach ($items as $item)
                        @php($product = $item->variant->product)
                        <div class="cart-item">
                            <div class="item-remove">
                                <form action="{{ route('cart.destroy', $item->id) }}" method="POST" data-confirm="Bạn có chắc muốn xóa sản phẩm này khỏi giỏ hàng?">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" title="Xóa sản phẩm" aria-label="Xóa sản phẩm"><i class="fas fa-times"></i></button>
                                </form>
                            </div>
                            <div class="item-image">
                                <img src="{{ $product?->imageUrl() ?? asset('assets/img/no-image.svg') }}" alt="">
                            </div>
                            <div class="item-info">
                                <h3>
                                    @if ($item->variant->isPurchasable())
                                        <a href="{{ route('products.show', $product) }}">{{ $product->name }}</a>
                                    @else
                                        {{ $product?->name ?? 'Sản phẩm đã ngừng bán' }}
                                    @endif
                                </h3>
                                <div class="item-variant">{{ $item->variant->color }} / {{ $item->variant->size }}</div>
                                @if ($product)
                                    <div class="item-price-mobile">@money($item->variant->price())</div>
                                @endif
                                @if ($item->problem())
                                    <p class="field-error">{{ $item->problem() }}</p>
                                @endif
                            </div>
                            @if ($item->variant->isPurchasable())
                                <div class="item-price">
                                    <div class="price-current">@money($item->lineTotal())</div>
                                </div>
                                <div class="item-qty">
                                    <form action="{{ route('cart.update', $item->id) }}" method="POST" class="qty-controls">
                                        @csrf
                                        @method('PUT')
                                        <button type="submit" class="qty-btn" name="quantity" value="{{ $item->quantity - 1 }}" aria-label="Giảm" @disabled($item->quantity <= 1)>-</button>
                                        <span class="qty-input">{{ $item->quantity }}</span>
                                        <button type="submit" class="qty-btn" name="quantity" value="{{ $item->quantity + 1 }}" aria-label="Tăng" @disabled($item->quantity >= $item->variant->stock)>+</button>
                                    </form>
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>

                <div class="cart-note">
                    <label for="orderNote">Ghi chú đơn hàng</label>
                    <textarea id="orderNote" name="note" form="checkoutLink" maxlength="500" placeholder="Ghi chú thêm về đơn hàng (ví dụ: giao giờ hành chính)..."></textarea>
                </div>
            </div>

            <div class="cart-right">
                <div class="order-summary">
                    <h3>Thông tin đơn hàng</h3>
                    <div class="summary-line total">
                        <span>Tổng tiền:</span>
                        <span class="total-price">@money($subtotal)</span>
                    </div>
                    <ul class="summary-notes">
                        <li>Phí vận chuyển sẽ được tính ở trang thanh toán.</li>
                        <li>Thanh toán khi nhận hàng (COD).</li>
                    </ul>
                    <form action="{{ route('checkout.create') }}" method="GET" id="checkoutLink">
                        <button type="submit" class="btn-checkout" @disabled($hasProblem)>Thanh toán</button>
                    </form>
                    @if ($hasProblem)
                        <p class="field-error">Vui lòng xử lý sản phẩm được báo đỏ trước khi thanh toán.</p>
                    @endif
                    <div class="policy-box">
                        <h4>Chính sách mua hàng:</h4>
                        <p>Miễn phí vận chuyển cho đơn từ <strong>@money($freeFrom)</strong>. Đơn dưới mức này phí vận chuyển là <strong>@money(config('shop.shipping_fee'))</strong>.</p>
                    </div>
                </div>
            </div>
        @endif
    </div>
@endsection
