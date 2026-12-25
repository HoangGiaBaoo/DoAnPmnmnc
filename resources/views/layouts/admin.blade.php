<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title') - Quản trị {{ config('shop.name') }}</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendor/bootstrap/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendor/bootstrap-icons/bootstrap-icons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/admin.css') }}">
</head>
<body>
    @php
        // [tên route, nhóm route đang mở, biểu tượng, nhãn, số việc đang chờ]
        $menu = [
            ['admin.dashboard', 'admin.dashboard', 'bi-speedometer2', 'Dashboard', 0],
            ['admin.products.index', 'admin.products.*', 'bi-box-seam', 'Sản phẩm', 0],
            ['admin.categories.index', 'admin.categories.*', 'bi-tags', 'Danh mục', 0],
            ['admin.images.index', 'admin.images.*', 'bi-images', 'Ảnh trang chủ', 0],
            ['admin.orders.index', 'admin.orders.*', 'bi-bag-check', 'Đơn hàng', $waiting['orders']],
            ['admin.users.index', 'admin.users.*', 'bi-people', 'Người dùng', 0],
            ['admin.reports.index', 'admin.reports.*', 'bi-bar-chart', 'Thống kê', 0],
            ['admin.messages.index', 'admin.messages.*', 'bi-chat-dots', 'Tin nhắn hỗ trợ', $waiting['messages']],
        ];
    @endphp
    <nav class="sidebar" id="sidebar" aria-label="Menu quản trị">
        <div class="sidebar-logo"><img src="{{ asset('assets/img/logo.png') }}" alt="{{ config('shop.name') }}"></div>
        @foreach ($menu as [$route, $pattern, $icon, $label, $count])
            @if (Route::has($route))
                <a href="{{ route($route) }}" @class(['active' => request()->routeIs($pattern)])>
                    <i class="bi {{ $icon }} me-2"></i>{{ $label }}
                    @if ($count > 0)
                        <span class="badge rounded-pill bg-danger float-end">{{ $count }}</span>
                    @endif
                </a>
            @endif
        @endforeach
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit"><i class="bi bi-box-arrow-right me-2"></i>Đăng xuất</button>
        </form>
    </nav>

    <main class="main">
        <div class="header">
            <button type="button" class="btn btn-dark d-lg-none me-2" id="sidebarToggle" aria-label="Mở menu"><i class="bi bi-list"></i></button>
            <h1 class="h4 mb-0 me-auto">@yield('title')</h1>
            @yield('actions')
            <span class="d-none d-md-inline ms-3">Xin chào, <strong>{{ auth()->user()->name }}</strong></span>
            <a href="{{ route('account.password') }}" class="btn btn-sm btn-outline-secondary ms-2" title="Đổi mật khẩu" aria-label="Đổi mật khẩu"><i class="bi bi-key"></i></a>
        </div>

        @foreach (['success' => 'success', 'error' => 'danger'] as $type => $color)
            @if (session($type))
                <div class="alert alert-{{ $color }}" role="status">{{ session($type) }}</div>
            @endif
        @endforeach
        @if ($errors->isNotEmpty())
            <div class="alert alert-danger">Dữ liệu chưa hợp lệ, vui lòng xem lại các ô được báo lỗi.</div>
        @endif

        @yield('content')
    </main>

    <script src="{{ asset('assets/js/admin.js') }}"></script>
    @stack('scripts')
</body>
</html>
