<footer id="footer">
    <div class="footer-main">
        <div class="footer-column">
            <h4>Thời trang nam {{ config('shop.name') }}</h4>
            <p>Hệ thống thời trang cho phái mạnh hàng đầu Việt Nam, hướng tới phong cách nam tính, lịch lãm và trẻ trung.</p>
            <div class="social-icons">
                @foreach (['facebook-f' => 'Facebook', 'twitter' => 'Twitter', 'instagram' => 'Instagram', 'tiktok' => 'TikTok', 'youtube' => 'Youtube'] as $icon => $name)
                    <a title="{{ $name }}"><i class="fa-brands fa-{{ $icon }}"></i></a>
                @endforeach
            </div>
            <h5>Phương thức thanh toán</h5>
            <div class="payment-icons">
                @foreach (['vnpay' => 'VNPay', 'zalopay' => 'ZaloPay', 'moca' => 'Moca', 'kredio' => 'Kredivo', 'napas' => 'Napas', 'visa' => 'Visa'] as $file => $name)
                    <img src="{{ asset("assets/img/$file.png") }}" alt="{{ $name }}">
                @endforeach
            </div>
        </div>
        <div class="footer-column">
            <h4>Thông tin liên hệ</h4>
            <p><b>Địa chỉ:</b> {{ config('shop.address') }}</p>
            <p><b>Điện thoại:</b> {{ config('shop.hotline') }}</p>
            <p><b>Fax:</b> {{ config('shop.fax') }}</p>
            <p><b>Email:</b> {{ config('shop.email') }}</p>
            <h5>Phương thức vận chuyển</h5>
            <div class="shipping-icons">
                @foreach (['GHN' => 'GHN Express', 'ninja' => 'Ninja Van', 'ahamove' => 'Ahamove', 'jt' => 'JT Express'] as $file => $name)
                    <img src="{{ asset("assets/img/$file.png") }}" alt="{{ $name }}">
                @endforeach
            </div>
        </div>
        <div class="footer-column">
            <h4>Nhóm liên kết</h4>
            <ul>
                <li><a href="{{ route('products.index') }}">Tất cả sản phẩm</a></li>
                <li><a href="{{ route('products.new') }}">Sản phẩm mới</a></li>
                <li><a href="{{ route('products.sale') }}">Sản phẩm khuyến mãi</a></li>
                <li><a href="mailto:{{ config('shop.email') }}">Liên hệ</a></li>
            </ul>
        </div>
        <div class="footer-column newsletter" id="newsletter">
            <h4>Đăng ký nhận tin</h4>
            <p>Để cập nhật những sản phẩm mới, nhận thông tin ưu đãi đặc biệt và thông tin giảm giá khác.</p>
            <form action="{{ route('newsletter.store') }}" method="POST">
                @csrf
                <input type="email" name="newsletter_email" value="{{ old('newsletter_email') }}" placeholder="Nhập email của bạn" aria-label="Email nhận tin" maxlength="100" required>
                <button type="submit">ĐĂNG KÝ</button>
            </form>
            @error('newsletter_email')
                <p class="field-error">{{ $message }}</p>
            @enderror
            <img src="{{ asset('assets/img/bocongthuong.png') }}" alt="Đã thông báo Bộ Công Thương" class="cert">
        </div>
    </div>
    <div class="footer-bottom">
        <p>Copyright © {{ date('Y') }} {{ config('shop.name') }}. Powered by Nhóm 1</p>
    </div>
</footer>
