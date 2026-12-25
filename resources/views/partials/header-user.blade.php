<li class="icon-list-item icon-user">
    <button type="button" class="icon-button" aria-label="Tài khoản">
        <i class="icon-list-icon fa-regular fa-user"></i>
    </button>
    @auth
        <div class="icon-wrap">
            <div class="icon-wrap-header">
                <p class="icon-txt">THÔNG TIN TÀI KHOẢN</p>
            </div>
            <ul class="icon-info">
                <li class="icon-info-name"><span>{{ auth()->user()->name }}</span></li>
                {{-- Quản trị viên chỉ thấy khung này ở trang báo lỗi --}}
                @if (auth()->user()->isAdmin())
                    <li class="icon-info-item"><a href="{{ route('admin.dashboard') }}">Trang quản trị</a></li>
                @else
                    <li class="icon-info-item"><a href="{{ route('account.show') }}">Tài khoản của tôi</a></li>
                @endif
                <li class="icon-info-item">
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit">Đăng xuất</button>
                    </form>
                </li>
            </ul>
        </div>
    @else
        <div class="icon-wrap icon-wrap-login">
            <div class="icon-wrap-header">
                <p class="icon-txt">ĐĂNG NHẬP TÀI KHOẢN</p>
            </div>
            <p class="login-subtitle">Nhập email và mật khẩu của bạn:</p>
            <form action="{{ route('login.store') }}" method="POST" class="login-form-dropdown">
                @csrf
                <div class="login-form-group">
                    <input type="email" name="email" class="login-input" placeholder="Email" aria-label="Email" autocomplete="email" required>
                </div>
                <div class="login-form-group">
                    <input type="password" name="password" class="login-input" placeholder="Mật khẩu" aria-label="Mật khẩu" autocomplete="current-password" required>
                </div>
                <button type="submit" class="btn-login-dropdown">ĐĂNG NHẬP</button>
                <div class="login-links">
                    <p>Khách hàng mới? <a href="{{ route('register') }}" class="login-link">Tạo tài khoản</a></p>
                    <p>Quên mật khẩu? <a href="{{ route('password.request') }}" class="login-link">Khôi phục mật khẩu</a></p>
                </div>
            </form>
        </div>
    @endauth
</li>
