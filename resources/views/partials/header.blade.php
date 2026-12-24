<header id="header">
    <div class="header-top">
        <div class="grid">
            <div class="header-top-info">
                <div class="header-top-item">
                    <p class="header-top-hotline header-top-item--separate">Hotline mua hàng: <span>{{ config('shop.hotline') }}</span>
                        (8:30-21:30, Tất cả các ngày trong tuần)</p>
                    <a href="mailto:{{ config('shop.email') }}" class="header-top-contact">Liên hệ</a>
                </div>
                @if (Route::has('orders.index'))
                    <div class="header-top-item">
                        <a href="{{ route('orders.index') }}" class="header-top-link">
                            <i class="fa-solid fa-bell"></i>
                            Đơn hàng của tôi
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
    <div class="grid">
        <div class="navbar">
            <div class="navbar__logo">
                <a href="{{ url('/') }}"><img class="logo-img" src="{{ asset('assets/img/logo.png') }}" alt="{{ config('shop.name') }}"></a>
            </div>
            <button type="button" class="menu-toggle" aria-label="Mở menu" aria-expanded="false">
                <i class="fa-solid fa-bars"></i>
            </button>
            <ul class="menu" id="mainMenu">
                <li><a href="{{ route('products.new') }}">Sản phẩm mới</a></li>
                <li><a href="{{ route('products.sale') }}">Danh mục sale</a></li>
                @foreach ($menuCategories as $category)
                    <li @class(['has-dropdown' => $category->children->isNotEmpty()])>
                        <a href="{{ route('products.category', $category) }}">
                            {{ $category->name }}
                            @if ($category->children->isNotEmpty())
                                <i class="dropdown-icon fa-solid fa-angle-down"></i>
                            @endif
                        </a>
                        @if ($category->children->isNotEmpty())
                            <ul class="dropdown">
                                @foreach ($category->children as $child)
                                    <li><a href="{{ route('products.category', $child) }}">{{ $child->name }}</a></li>
                                @endforeach
                            </ul>
                        @endif
                    </li>
                @endforeach
            </ul>
            <ul class="icon-list">
                <li class="icon-list-item">
                    <button type="button" class="icon-button nav-search" aria-label="Tìm kiếm">
                        <i class="icon-list-icon fa-solid fa-magnifying-glass"></i>
                    </button>
                </li>
                @includeIf('partials.header-user')
                @includeIf('partials.header-cart')
            </ul>
        </div>
    </div>
</header>
