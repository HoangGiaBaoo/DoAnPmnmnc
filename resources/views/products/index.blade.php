@extends('layouts.app')

@php
    $priceMax = config('shop.price_filter_max');
    $maxPrice = (int) ($filters['max_price'] ?? $priceMax);
    $color = $filters['color'] ?? null;
    $size = $filters['size'] ?? null;
    // Điều kiện đang bật, in thành thẻ bấm được để bỏ từng cái.
    $activeFilters = array_filter([
        'max_price' => $maxPrice < $priceMax ? 'Đến '.number_format($maxPrice, 0, ',', '.').'đ' : null,
        'size' => $size ? "Size $size" : null,
        'color' => $color ? "Màu $color" : null,
    ]);
    $colorsShown = config('shop.filter_colors_shown');
    $hiddenColors = max(0, $colors->count() - $colorsShown);
    // Màu đang chọn nằm trong phần ẩn thì mở sẵn, nếu không khách tưởng chưa chọn gì.
    $showAllColors = $color !== null && $colors->search($color) >= $colorsShown;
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
    <div class="list-page">
        <aside class="filter-panel" id="filterPanel">
            <div class="filter-header">
                <h2 class="filter-title"><i class="fa-solid fa-sliders" aria-hidden="true"></i> Bộ lọc</h2>
                <button type="button" id="btnResetAll" class="filter-reset" @if (! $activeFilters) hidden @endif>Xóa tất cả</button>
                {{-- Chỉ hiện trên điện thoại: bộ lọc thu gọn để thấy sản phẩm ngay --}}
                <button type="button" id="btnToggleFilter" class="filter-toggle" aria-expanded="false" aria-controls="filterForm" aria-label="Mở hoặc đóng bộ lọc"><i class="fa-solid fa-chevron-down" aria-hidden="true"></i></button>
            </div>

            <form id="filterForm" method="GET" action="{{ url()->current() }}">
                @isset($filters['q'])
                    <input type="hidden" name="q" value="{{ $filters['q'] }}">
                @endisset

                <details class="filter-group" open>
                    <summary>Mức giá</summary>
                    <div class="price-value" id="priceDisplay"></div>
                    <input type="range" name="max_price" min="0" max="{{ $priceMax }}" step="{{ config('shop.price_filter_step') }}" value="{{ $maxPrice }}" class="price-range" aria-label="Giá tối đa">
                    <div class="price-ends"><span>0đ</span><span>@money($priceMax)</span></div>
                </details>

                <details class="filter-group" open>
                    <summary>Size</summary>
                    <div class="size-list">
                        @foreach ($sizes as $value)
                            <label class="size-option">
                                <input type="radio" name="size" value="{{ $value }}" class="visually-hidden" @checked($value === $size)>
                                <span>{{ $value }}</span>
                            </label>
                        @endforeach
                    </div>
                </details>

                <details class="filter-group" open>
                    <summary>Màu sắc</summary>
                    <div @class(['color-list', 'show-all' => $showAllColors]) id="colorList">
                        @foreach ($colors as $value)
                            <label @class(['color-option', 'is-extra' => $loop->index >= $colorsShown])>
                                <input type="radio" name="color" value="{{ $value }}" class="visually-hidden" @checked($value === $color)>
                                <span>@include('products._swatch', ['color' => $value]) {{ $value }}</span>
                            </label>
                        @endforeach
                    </div>
                    @if ($hiddenColors > 0)
                        <button type="button" id="btnMoreColors" class="more-colors" aria-controls="colorList" aria-expanded="{{ $showAllColors ? 'true' : 'false' }}" data-more="Xem thêm {{ $hiddenColors }} màu" data-less="Thu gọn">{{ $showAllColors ? 'Thu gọn' : "Xem thêm $hiddenColors màu" }}</button>
                    @endif
                </details>
            </form>
        </aside>

        <main class="list-main" id="productContainer">
            <header class="list-header">
                <h1 class="list-title">{{ $title }} <span>{{ $products->total() }} sản phẩm</span></h1>
                <label class="sort-box">
                    <span>Sắp xếp</span>
                    <select name="sort" form="filterForm">
                        @foreach ($sortLabels as $value => $label)
                            <option value="{{ $value }}" @selected($value === ($filters['sort'] ?? 'newest'))>{{ $label }}</option>
                        @endforeach
                    </select>
                </label>
            </header>

            @if ($activeFilters)
                <div class="active-filters">
                    <span>Đang lọc:</span>
                    @foreach ($activeFilters as $name => $label)
                        <a href="{{ request()->fullUrlWithoutQuery([$name, 'page']) }}" class="active-filter" data-clear="{{ $name }}" aria-label="Bỏ lọc {{ $label }}">{{ $label }} <i class="fa-solid fa-xmark" aria-hidden="true"></i></a>
                    @endforeach
                </div>
            @endif

            <div class="product-grid">
                @forelse ($products as $product)
                    @php
                        $productColors = $product->variants->pluck('color')->unique();
                        $discount = $product->discountPercent();
                        $soldOut = $product->variants->sum('stock') === 0;
                    @endphp
                    <a href="{{ route('products.show', $product) }}" @class(['product-item', 'is-sold-out' => $soldOut])>
                        <div class="product-photo">
                            <img src="{{ $product->imageUrl() }}" alt="{{ $product->name }}" loading="lazy">
                            @if ($soldOut)
                                <span class="product-tag tag-sold-out">Hết hàng</span>
                            @elseif ($discount > 0)
                                <span class="product-tag">-{{ $discount }}%</span>
                            @endif
                        </div>
                        <div class="item-name">{{ $product->name }}</div>
                        <div class="product-price">
                            <span @class(['price-now', 'is-sale' => $discount > 0])>@money($product->sale_price)</span>
                            @if ($discount > 0)
                                <span class="price-old">@money($product->original_price)</span>
                            @endif
                        </div>
                        <div class="product-colors">
                            @foreach ($productColors->take(5) as $value)
                                @include('products._swatch', ['color' => $value])
                            @endforeach
                            @if ($productColors->count() > 5)
                                <span>+{{ $productColors->count() - 5 }}</span>
                            @endif
                        </div>
                    </a>
                @empty
                    <div class="empty-state">
                        <h2>Không tìm thấy sản phẩm</h2>
                        <p>{{ $activeFilters ? 'Hãy bỏ bớt điều kiện lọc.' : 'Danh mục này chưa có hàng hoặc từ khóa chưa đúng.' }}</p>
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
