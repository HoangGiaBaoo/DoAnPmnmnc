@extends('layouts.app')

@section('title', $product->name)

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/chiTietSanPham.css') }}">
@endpush

@php
    $colors = $product->variants->pluck('color')->unique()->values();
    $sizes = $product->variants->sortBy('size_order')->pluck('size')->unique()->values();
    $inStock = $product->variants->sum('stock') > 0;
    // Chọn sẵn một biến thể còn hàng để khách bấm mua được ngay.
    $selected = $product->variants->firstWhere('stock', '>', 0) ?? $product->variants->first();
    $variantData = $product->variants->map(fn ($v) => [
        'id' => $v->id, 'color' => $v->color, 'size' => $v->size, 'stock' => $v->stock,
        'price' => $product->sale_price + $v->extra_price,
    ])->values();
    $shareUrl = urlencode(url()->current());
@endphp

@section('content')
    <nav class="breadcrumb" aria-label="Đường dẫn">
        <div class="breadcrumb-content">
            <a href="{{ route('home') }}">Trang chủ</a>
            <span>/</span>
            <a href="{{ route('products.category', $product->category) }}">{{ $product->category->name }}</a>
            <span>/</span>
            <span class="current">{{ $product->name }}</span>
        </div>
    </nav>

    <div class="container">
        <div class="product-container">
            <div class="product-images">
                <div class="main-image">
                    <img src="{{ $product->imageUrl() }}" alt="{{ $product->name }}" id="mainImg">
                </div>
                <div class="thumbnails">
                    @foreach ($product->images as $image)
                        <button type="button" @class(['thumbnail', 'active' => $loop->first]) data-image="{{ $image->url }}" aria-label="Xem ảnh {{ $loop->iteration }}">
                            <img src="{{ $image->url }}" alt="">
                        </button>
                    @endforeach
                </div>
            </div>

            <div class="product-info">
                <h1 class="product-title">{{ $product->name }}</h1>

                <div class="price-section">
                    <span class="current-price" id="currentPrice">@money($product->sale_price + ($selected->extra_price ?? 0))</span>
                    @if ($product->discountPercent() > 0)
                        <span class="old-price">@money($product->original_price)</span>
                        <span class="discount-badge">-{{ $product->discountPercent() }}%</span>
                    @endif
                </div>

                @if ($product->short_description)
                    <p class="short-description">{{ $product->short_description }}</p>
                @endif

                <form action="{{ Route::has('cart.store') ? route('cart.store') : '#' }}" method="POST" id="buyForm" data-variants='@json($variantData)'>
                    @csrf
                    <input type="hidden" name="product_variant_id" id="variantId" value="{{ $selected?->id }}">

                    <div class="option-section">
                        <span class="option-label">Màu sắc:</span>
                        <span class="option-value" id="selectedColor">{{ $selected?->color }}</span>
                        <div class="option-buttons" id="colorButtons">
                            @foreach ($colors as $color)
                                <button type="button" @class(['option-btn', 'active' => $color === $selected?->color]) data-value="{{ $color }}">{{ $color }}</button>
                            @endforeach
                        </div>
                    </div>

                    <div class="option-section">
                        <span class="option-label">Kích thước:</span>
                        <span class="option-value" id="selectedSize">{{ $selected?->size }}</span>
                        <div class="option-buttons" id="sizeButtons">
                            @foreach ($sizes as $size)
                                <button type="button" @class(['option-btn', 'active' => $size === $selected?->size]) data-value="{{ $size }}">{{ $size }}</button>
                            @endforeach
                        </div>
                    </div>

                    <div class="quantity-section">
                        <label class="option-label" for="quantity">Số lượng:</label>
                        <div class="quantity-controls">
                            <button type="button" class="qty-btn" data-change="-1" aria-label="Giảm">-</button>
                            <input type="number" class="qty-input" id="quantity" name="quantity" value="1" min="1" max="{{ config('shop.max_quantity_per_item') }}">
                            <button type="button" class="qty-btn" data-change="1" aria-label="Tăng">+</button>
                        </div>
                    </div>
                    <p class="stock-note" id="stockNote" aria-live="polite"></p>
                    @error('quantity') <p class="field-error">{{ $message }}</p> @enderror
                    @error('product_variant_id') <p class="field-error">{{ $message }}</p> @enderror

                    <div class="action-buttons">
                        <button type="submit" class="btn btn-cart" @disabled(! $inStock)>{{ $inStock ? 'Thêm vào giỏ hàng' : 'Hết hàng' }}</button>
                        <button type="submit" class="btn btn-buy" name="buy_now" value="1" @disabled(! $inStock)>Mua ngay</button>
                    </div>
                </form>

                <div class="share-section">
                    <span class="option-label">Chia sẻ:</span>
                    <div class="social-icons">
                        <a class="social-btn social-facebook" data-tooltip="Facebook" aria-label="Chia sẻ lên Facebook" target="_blank" rel="noopener" href="https://www.facebook.com/sharer/sharer.php?u={{ $shareUrl }}"><i class="fab fa-facebook-f"></i></a>
                        <a class="social-btn social-twitter" data-tooltip="Twitter" aria-label="Chia sẻ lên Twitter" target="_blank" rel="noopener" href="https://twitter.com/intent/tweet?url={{ $shareUrl }}"><i class="fab fa-twitter"></i></a>
                        <a class="social-btn social-pinterest" data-tooltip="Pinterest" aria-label="Chia sẻ lên Pinterest" target="_blank" rel="noopener" href="https://pinterest.com/pin/create/button/?url={{ $shareUrl }}&media={{ urlencode($product->imageUrl()) }}"><i class="fab fa-pinterest-p"></i></a>
                        <button type="button" class="social-btn social-link" id="copyLink" data-tooltip="Sao chép liên kết" aria-label="Sao chép liên kết"><i class="fas fa-link"></i></button>
                    </div>
                </div>

                <div class="features">
                    <div class="feature-item feature-shipping">
                        <div class="feature-icon">🚚</div>
                        <div class="feature-text"><div class="feature-title">Miễn phí giao hàng</div><div class="feature-desc">cho đơn hàng từ {{ config('shop.free_shipping_from') / 1000 }}K</div></div>
                    </div>
                    <div class="feature-item feature-authentic">
                        <div class="feature-icon">✓</div>
                        <div class="feature-text"><div class="feature-title">Sản phẩm chính hãng</div><div class="feature-desc">100%</div></div>
                    </div>
                    <div class="feature-item feature-hotline">
                        <div class="feature-icon">📞</div>
                        <div class="feature-text"><div class="feature-title">TỔNG ĐÀI 24/7</div><div class="feature-desc">{{ config('shop.hotline') }}</div></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="product-details">
            <div class="detail-tabs">
                <button type="button" class="tab-btn active" data-tab="description">Mô tả sản phẩm</button>
                <button type="button" class="tab-btn" data-tab="specs">Thông số kỹ thuật</button>
            </div>
            <div id="description" class="tab-content active">
                <h3>Chi tiết sản phẩm</h3>
                @if ($product->description)
                    {{-- Mô tả đã lọc thẻ HTML lúc lưu ở trang quản trị --}}
                    {!! $product->description !!}
                @else
                    <p>Đang cập nhật...</p>
                @endif
            </div>
            <div id="specs" class="tab-content">
                <h3>Thông số kỹ thuật</h3>
                <ul>
                    @foreach ([
                        'Mã sản phẩm' => $product->code, 'Tên sản phẩm' => $product->name, 'Danh mục' => $product->category->name,
                        'Chất liệu' => $product->material, 'Form dáng' => $product->fit_type, 'Xuất xứ' => $product->origin,
                    ] as $label => $value)
                        @if ($value)
                            <li><strong>{{ $label }}:</strong> {{ $value }}</li>
                        @endif
                    @endforeach
                </ul>
            </div>
        </div>

        @includeIf('reviews.section')

        @if ($relatedProducts->isNotEmpty())
            <section class="related-products">
                <h2>Sản phẩm liên quan</h2>
                <div class="featured-products-grid">
                    @foreach ($relatedProducts as $related)
                        @include('products._card', ['product' => $related])
                    @endforeach
                </div>
            </section>
        @endif
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('assets/js/product-detail.js') }}"></script>
@endpush
