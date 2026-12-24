@extends('layouts.app')

@php
    $priceMax = config('shop.price_filter_max');
    $maxPrice = (int) ($filters['max_price'] ?? $priceMax);
    $color = $filters['color'] ?? null;
    $size = $filters['size'] ?? null;
    $hasFilter = $color || $size || $maxPrice < $priceMax;
    $sortLabels = [
        'newest' => 'Mới nhất', 'oldest' => 'Cũ nhất',
        'price_asc' => 'Giá: Tăng dần', 'price_desc' => 'Giá: Giảm dần',
        'name_asc' => 'Tên: A-Z', 'name_desc' => 'Tên: Z-A',
    ];
@endphp

@section('title', $title)

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/product_list.css') }}">
@endpush

@section('content')
    <div class="main-container">
        <aside class="left">
            <div class="filter-header-flex">
                <h2 class="filter-title">Bộ lọc</h2>
                <button type="button" id="btnResetAll" class="reset-all-link" @if (! $hasFilter) hidden @endif>Xóa tất cả</button>
            </div>
            <form id="filterForm" method="GET" action="{{ url()->current() }}">
                @isset($filters['q'])
                    <input type="hidden" name="q" value="{{ $filters['q'] }}">
                @endisset

                <section class="filter-section">
                    <details open>
                        <summary class="filter-heading">Khoảng giá <span class="toggle-icon"></span></summary>
                        <div class="filter-content">
                            <div class="price-inputs">
                                <span>0đ</span>
                                <span id="priceDisplay">@money($maxPrice)</span>
                            </div>
                            <input type="range" name="max_price" min="0" max="{{ $priceMax }}" step="{{ config('shop.price_filter_step') }}" value="{{ $maxPrice }}" class="price-range-input" aria-label="Giá tối đa">
                        </div>
                    </details>
                </section>

                <section class="filter-section">
                    <details open>
                        <summary class="filter-heading">Màu sắc <span class="toggle-icon"></span></summary>
                        <div class="filter-content">
                            <ul class="filter-checkbox-list">
                                @foreach ($colors as $value)
                                    <li>
                                        <label @class(['filter-link', 'active' => $value === $color])>
                                            <input type="radio" name="color" value="{{ $value }}" class="visually-hidden" @checked($value === $color)>
                                            {{ $value }}
                                        </label>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </details>
                </section>

                <section class="filter-section">
                    <details open>
                        <summary class="filter-heading">Size <span class="toggle-icon"></span></summary>
                        <div class="filter-content">
                            <div class="size-picker-grid">
                                @foreach ($sizes as $value)
                                    <label @class(['size-box', 'active' => $value === $size])>
                                        <input type="radio" name="size" value="{{ $value }}" class="visually-hidden" @checked($value === $size)>
                                        {{ $value }}
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    </details>
                </section>
            </form>
        </aside>

        <main class="right" id="productContainer">
            <header class="content-header">
                <h1 class="product-count">{{ $title }} <span>{{ $products->total() }} sản phẩm</span></h1>
                <div class="sort-options">
                    <select name="sort" form="filterForm" aria-label="Sắp xếp">
                        @foreach ($sortLabels as $value => $label)
                            <option value="{{ $value }}" @selected($value === ($filters['sort'] ?? 'newest'))>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
            </header>

            <div class="product-grid">
                @forelse ($products as $product)
                    <a href="{{ route('products.show', $product) }}" class="product-link">
                        <div class="product-item">
                            <div class="product-image-container">
                                <img src="{{ $product->imageUrl() }}" alt="{{ $product->name }}" loading="lazy">
                                @if ($product->variants->sum('stock') === 0)
                                    <div class="discount-tag sold-out-tag">Hết hàng</div>
                                @elseif ($product->discountPercent() > 0)
                                    <div class="discount-tag">-{{ $product->discountPercent() }}%</div>
                                @endif
                            </div>
                            <div class="product-info">
                                <div class="product-name">{{ $product->name }}</div>
                                <div class="product-price">
                                    <span class="current-price">@money($product->sale_price)</span>
                                    @if ($product->discountPercent() > 0)
                                        <span class="original-price">@money($product->original_price)</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </a>
                @empty
                    <div class="empty-state">
                        <h2>Không tìm thấy sản phẩm</h2>
                        <p>{{ $hasFilter ? 'Hãy bỏ bớt điều kiện lọc.' : 'Danh mục này chưa có hàng hoặc từ khóa chưa đúng.' }}</p>
                        <a href="{{ route('products.index') }}" class="empty-action">Xem tất cả sản phẩm</a>
                    </div>
                @endforelse
            </div>

            {{ $products->onEachSide(1)->links('partials.pagination') }}
        </main>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('assets/js/product-list.js') }}"></script>
@endpush
