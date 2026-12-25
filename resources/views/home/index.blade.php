@extends('layouts.app')

@section('content')
    <div class="banner-slider">
        <div class="slides">
            @foreach ($banners as $banner)
                <img src="{{ asset($banner->image) }}" class="slide" alt="Bộ sưu tập {{ config('shop.name') }} {{ $loop->iteration }}">
            @endforeach
        </div>
        <button type="button" class="arrow left" id="prevBtn" aria-label="Ảnh trước">&#10094;</button>
        <button type="button" class="arrow right" id="nextBtn" aria-label="Ảnh sau">&#10095;</button>
        <div class="dots">
            @foreach ($banners as $banner)
                <span @class(['dot', 'active' => $loop->first])></span>
            @endforeach
        </div>
    </div>

    <section class="product-category-section">
        <div class="section-header">
            <h2 class="section-title">DANH MỤC SẢN PHẨM</h2>
            <div class="navigation-arrows">
                <button type="button" class="nav-arrow" id="prevBtn-cate" aria-label="Danh mục trước" disabled><i class="fas fa-chevron-left"></i></button>
                <button type="button" class="nav-arrow" id="nextBtn-cate" aria-label="Danh mục sau"><i class="fas fa-chevron-right"></i></button>
            </div>
        </div>
        <div class="categories-container">
            <div class="categories-wrapper" id="categoriesWrapper">
                @foreach ($categories as $category)
                    <a href="{{ route('products.category', $category) }}" class="category-card">
                        <div class="category-image-wrapper">
                            <img src="{{ asset($category->image) }}" alt="{{ $category->name }}" class="category-image" loading="lazy">
                            <div class="category-info">
                                <span class="category-name">{{ $category->name }}</span>
                                <div class="category-arrow"><i class="fas fa-arrow-right"></i></div>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    @if ($saleProducts->isNotEmpty())
        <section class="promo-section">
            <div class="grid">
                <div class="section-header-promo">
                    <h2 class="section-title-promo">Sản phẩm khuyến mãi</h2>
                    <div class="nav-arrows-promo">
                        <button type="button" class="nav-arrow-promo" id="scrollLeft" aria-label="Cuộn trái">←</button>
                        <button type="button" class="nav-arrow-promo" id="scrollRight" aria-label="Cuộn phải">→</button>
                    </div>
                </div>
                <div class="products-container" id="productsContainer">
                    <div class="products-grid">
                        @foreach ($saleProducts as $product)
                            <a href="{{ route('products.show', $product) }}" class="product-card">
                                <div class="product-image-wrapper">
                                    <img src="{{ $product->imageUrl() }}" alt="{{ $product->name }}" class="product-image" loading="lazy">
                                    <span class="discount-badge-promo">-{{ $product->discountPercent() }}%</span>
                                </div>
                                <div class="product-info">
                                    <div class="product-variants">
                                        <span>+{{ $product->variants->unique('color')->count() }} Màu sắc</span>
                                        <span>+{{ $product->variants->unique('size')->count() }} Kích thước</span>
                                    </div>
                                    <div class="product-name">{{ $product->name }}</div>
                                    <div class="product-prices">
                                        <span class="sale-price">@money($product->sale_price)</span>
                                        <span class="original-price">@money($product->original_price)</span>
                                    </div>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>
            <a href="{{ route('products.sale') }}" class="view-all-btn">Xem tất cả sản phẩm khuyến mãi</a>
        </section>
    @endif

    <div class="a1-wrap">
        <img src="{{ asset('assets/img/a1.jpg') }}" alt="Bộ sưu tập mới" class="a1-img" loading="lazy">
    </div>

    <section class="featured-category-wrapper">
        <div class="grid">
            <nav class="featured-cat-nav">
                @foreach ($collections as $collection)
                    <button type="button" @class(['featured-cat-tab-btn', 'is-active' => $loop->first]) data-target="{{ $collection->slug }}">{{ $collection->name }}</button>
                @endforeach
            </nav>
            @foreach ($collections as $collection)
                <div class="collection-panel" id="{{ $collection->slug }}" @if (! $loop->first) hidden @endif>
                    <div class="featured-products-grid">
                        @forelse ($collection->products as $product)
                            @include('products._card')
                        @empty
                            <div class="featured-loading-state">Bộ sưu tập này chưa có sản phẩm</div>
                        @endforelse
                    </div>
                    <a href="{{ route('products.collection', $collection) }}" class="featured-view-all-cta">Xem tất cả {{ $collection->name }}</a>
                </div>
            @endforeach
        </div>
    </section>

    <div class="footer-top">
        @foreach ([
            ['fa-solid fa-truck-fast', 'Miễn phí vận chuyển', 'Áp dụng cho mọi đơn hàng từ '.(config('shop.free_shipping_from') / 1000).'k'],
            ['fa-solid fa-rotate', 'Đổi hàng dễ dàng', '7 ngày đổi hàng vì bất kì lí do gì'],
            ['fa-solid fa-phone-volume', 'Hỗ trợ nhanh chóng', 'HOTLINE 24/7 : '.config('shop.hotline')],
            ['fa-regular fa-credit-card', 'Thanh toán tiện lợi', 'Thanh toán khi nhận hàng (COD)'],
        ] as [$icon, $title, $text])
            <div class="footer-item">
                <div class="icon"><i class="{{ $icon }}" style="font-size: 24px;"></i></div>
                <div class="text"><h3>{{ $title }}</h3><p>{{ $text }}</p></div>
            </div>
        @endforeach
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('assets/js/home.js') }}"></script>
@endpush
