{{-- Khung chat hỗ trợ, quản trị viên trả lời ở trang riêng nên không hiện --}}
@unless (auth()->user()?->isAdmin())
    <link rel="stylesheet" href="{{ asset('assets/css/chat.css') }}">
    <div id="chat-wrapper">
        <div id="chat-panel" role="dialog" aria-label="Chat hỗ trợ">
            <div id="chat-header">{{ config('shop.name') }} SUPPORT</div>
            @auth
                <div id="chat-logs" data-chat-url="{{ route('chat.index') }}" aria-live="polite"></div>
                <form id="chat-input-box" action="{{ route('chat.store') }}" method="POST">
                    @csrf
                    <input type="text" name="body" placeholder="Hỏi về sản phẩm..." aria-label="Tin nhắn" maxlength="1000" autocomplete="off" required>
                    <button type="submit" aria-label="Gửi"><i class="fa-solid fa-paper-plane"></i></button>
                </form>
            @else
                <div class="chat-guest">
                    <p>Vui lòng đăng nhập để trò chuyện với cửa hàng.</p>
                    <a href="{{ route('login') }}">Đăng nhập</a>
                </div>
            @endauth
        </div>
        <button type="button" id="chat-btn" aria-label="Mở chat hỗ trợ" aria-expanded="false">💬</button>
    </div>
    <script src="{{ asset('assets/js/chat.js') }}" defer></script>
@endunless
