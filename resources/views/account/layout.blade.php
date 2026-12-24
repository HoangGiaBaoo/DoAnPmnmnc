@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/account.css') }}">
@endpush

@section('content')
    <h1 class="page-title">Tài khoản của bạn</h1>
    <div class="account-container">
        <aside class="account-sidebar">
            <div class="sidebar-title">Tài khoản</div>
            <ul class="sidebar-menu">
                <li><a href="{{ route('account.show') }}" @class(['sidebar-item', 'active' => request()->routeIs('account.show')])><span>○</span> Thông tin tài khoản</a></li>
                <li><a href="{{ route('account.password') }}" @class(['sidebar-item', 'active' => request()->routeIs('account.password')])><span>○</span> Đổi mật khẩu</a></li>
                @if (Route::has('orders.index'))
                    <li><a href="{{ route('orders.index') }}" @class(['sidebar-item', 'active' => request()->routeIs('orders.*')])><span>○</span> Đơn mua</a></li>
                @endif
                <li>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="sidebar-item"><span>○</span> Đăng xuất</button>
                    </form>
                </li>
            </ul>
        </aside>
        <div class="account-content">
            @yield('account')
        </div>
    </div>
@endsection
