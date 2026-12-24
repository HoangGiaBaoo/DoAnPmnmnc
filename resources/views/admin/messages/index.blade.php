@extends('layouts.admin')

@section('title', 'Hỗ trợ trực tuyến')

@section('content')
    <div class="chat-container">
        <div class="user-sidebar">
            <div class="p-3 fw-bold border-bottom">Hội thoại khách hàng</div>
            <div class="user-list">
                @forelse ($customers as $customer)
                    <a href="{{ route('admin.messages.show', $customer) }}" @class(['user-item', 'active' => $customer->is($current)])>
                        <span>
                            <strong>{{ $customer->name }}</strong>
                            <small class="d-block opacity-75">Cập nhật: {{ Illuminate\Support\Carbon::parse($customer->last_message_at)->format('H:i d/m') }}</small>
                        </span>
                        @if ($customer->unread_count > 0 && ! $customer->is($current))
                            <span class="badge rounded-pill bg-danger">{{ $customer->unread_count }}</span>
                        @endif
                    </a>
                @empty
                    <div class="p-3 text-muted text-center">Chưa có tin nhắn nào.</div>
                @endforelse
            </div>
        </div>
        @if ($current)
            <div class="chat-main">
                <div class="p-3 border-bottom fw-bold">Đang trả lời: <a href="{{ route('admin.users.show', $current) }}">{{ $current->name }}</a></div>
                <div id="chat-logs" data-chat-url="{{ route('admin.messages.messages', $current) }}" aria-live="polite"></div>
                <form id="chat-input-box" action="{{ route('admin.messages.store', $current) }}" method="POST">
                    @csrf
                    <input type="text" name="body" placeholder="Nhập tin nhắn trả lời..." aria-label="Tin nhắn trả lời" maxlength="1000" autocomplete="off" required autofocus>
                    <button type="submit" aria-label="Gửi"><i class="bi bi-send-fill"></i></button>
                </form>
            </div>
        @else
            <div class="chat-main justify-content-center align-items-center text-muted">
                <i class="bi bi-chat-left-dots fs-1"></i>
                <p>Chọn một khách hàng để bắt đầu trả lời</p>
            </div>
        @endif
    </div>
@endsection

@if ($current)
    @push('scripts')
        <script src="{{ asset('assets/js/chat.js') }}"></script>
    @endpush
@endif
