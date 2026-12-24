@extends('layouts.app')

@section('title', "Đơn hàng #$order->code")

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/order-detail.css') }}">
@endpush

@section('content')
    <div class="order-detail-container">
        <a href="{{ route('orders.index') }}" class="back-link"><i class="fas fa-arrow-left"></i> <span>Quay lại đơn hàng</span></a>

        <div class="order-header">
            <div class="order-title">
                <h1>Đơn hàng #{{ $order->code }}</h1>
                <span class="order-status-badge status-{{ $order->status->value }}"><i class="fas {{ $order->status->icon() }}"></i> {{ $order->status->label() }}</span>
            </div>
            <div class="order-info-grid">
                <div class="info-item">
                    <span class="info-label">Ngày đặt hàng</span>
                    <span class="info-value">{{ $order->created_at->format('d/m/Y H:i') }}</span>
                </div>
                <div class="info-item">
                    <span class="info-label">Phương thức thanh toán</span>
                    <span class="info-value">Thanh toán khi nhận hàng (COD)</span>
                </div>
                @if ($order->cancel_reason)
                    <div class="info-item">
                        <span class="info-label">Lý do hủy</span>
                        <span class="info-value">{{ $order->cancel_reason }}</span>
                    </div>
                @endif
            </div>
            @if ($order->canBeCancelledByCustomer())
                <div class="cancel-order-section">
                    <button type="button" class="btn-cancel-order" id="openCancel"><i class="fas fa-times-circle"></i> <span>Hủy đơn hàng</span></button>
                </div>
            @endif
        </div>

        <div class="receiver-section">
            <h2 class="section-title"><i class="fas fa-history"></i> Theo dõi đơn hàng</h2>
            <ol class="order-timeline">
                @foreach ($order->histories as $history)
                    <li>
                        <time>{{ $history->created_at->format('d/m/Y H:i') }}</time>
                        <strong>{{ $history->to_status->label() }}</strong>
                    </li>
                @endforeach
            </ol>
        </div>

        <div class="receiver-section">
            <h2 class="section-title"><i class="fas fa-map-marker-alt"></i> Thông tin người nhận</h2>
            <div class="receiver-info">
                @foreach ([
                    'Người nhận' => $order->receiver_name, 'Số điện thoại' => $order->receiver_phone,
                    'Email' => $order->receiver_email, 'Địa chỉ' => $order->receiver_address,
                ] as $label => $value)
                    <div class="receiver-row">
                        <span class="receiver-label">{{ $label }}:</span>
                        <span class="receiver-value">{{ $value }}</span>
                    </div>
                @endforeach
            </div>
            @if ($order->note)
                <div class="note-section">
                    <div class="note-label">Ghi chú đơn hàng:</div>
                    <div class="note-content">{{ $order->note }}</div>
                </div>
            @endif
        </div>

        <div class="products-section">
            <h2 class="section-title"><i class="fas fa-box"></i> Sản phẩm đã đặt</h2>
            @foreach ($order->items as $item)
                <div class="product-item">
                    <div class="product-image">
                        <img src="{{ $item->image_url ?? asset('assets/img/no-image.svg') }}" alt="">
                    </div>
                    <div class="product-info">
                        <div class="product-name">
                            @if ($item->product?->is_active)
                                <a href="{{ route('products.show', $item->product) }}">{{ $item->product_name }}</a>
                            @else
                                {{ $item->product_name }}
                            @endif
                        </div>
                        <div class="product-variant">
                            <span><strong>Màu:</strong> {{ $item->color }}</span>
                            <span><strong>Size:</strong> {{ $item->size }}</span>
                        </div>
                        <div class="product-quantity">Số lượng: {{ $item->quantity }}</div>
                    </div>
                    <div class="product-price">
                        <div class="unit-price">@money($item->unit_price)</div>
                        <div class="total-price">@money($item->lineTotal())</div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="payment-section">
            <h2 class="section-title"><i class="fas fa-file-invoice-dollar"></i> Thanh toán</h2>
            <div class="payment-summary">
                <div class="summary-row"><span class="summary-label">Tổng tiền hàng:</span> <span class="summary-value">@money($order->subtotal)</span></div>
                <div class="summary-row"><span class="summary-label">Phí vận chuyển:</span> <span class="summary-value">@if ($order->shipping_fee === 0) Miễn phí @else @money($order->shipping_fee) @endif</span></div>
                <div class="summary-row total"><span class="summary-label">Tổng thanh toán:</span> <span class="summary-value">@money($order->total)</span></div>
            </div>
        </div>
    </div>

    @if ($order->canBeCancelledByCustomer())
        <div id="cancelModal" @class(['modal', 'show' => $errors->has('cancel_reason')]) role="dialog" aria-modal="true" aria-labelledby="cancelTitle">
            <div class="modal-content">
                <div class="modal-header">
                    <h2 id="cancelTitle">Xác nhận hủy đơn hàng</h2>
                    <button type="button" class="close" data-close aria-label="Đóng">&times;</button>
                </div>
                <form method="POST" action="{{ route('orders.cancel', $order->code) }}" data-submit-once>
                    @csrf
                    @method('PUT')
                    <div class="modal-body">
                        <div class="form-group">
                            <label for="cancelReason">Lý do hủy đơn hàng: <span class="required">*</span></label>
                            <textarea id="cancelReason" name="cancel_reason" minlength="10" maxlength="500" required placeholder="Ít nhất 10 ký tự (ví dụ: Đặt nhầm sản phẩm, muốn đổi địa chỉ giao hàng...)">{{ old('cancel_reason') }}</textarea>
                            @error('cancel_reason') <p class="field-error">{{ $message }}</p> @enderror
                        </div>
                        <p class="form-hint"><i class="fas fa-info-circle"></i> Đơn hàng đã hủy sẽ không thể khôi phục lại.</p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-close>Đóng</button>
                        <button type="submit" class="btn btn-danger"><i class="fas fa-check"></i> Xác nhận hủy</button>
                    </div>
                </form>
            </div>
        </div>
    @endif
@endsection

@push('scripts')
    <script>
        (function () {
            const modal = document.getElementById('cancelModal');
            if (!modal) return;
            document.getElementById('openCancel').addEventListener('click', () => {
                modal.classList.add('show');
                document.getElementById('cancelReason').focus();
            });
            modal.addEventListener('click', (e) => {
                if (e.target === modal || 'close' in e.target.dataset) modal.classList.remove('show');
            });
            document.addEventListener('keydown', (e) => e.key === 'Escape' && modal.classList.remove('show'));
        })();
    </script>
@endpush
