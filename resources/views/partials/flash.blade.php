@foreach (['success' => 'fa-circle-check', 'error' => 'fa-circle-exclamation', 'info' => 'fa-circle-info'] as $type => $icon)
    @if (session($type))
        <div class="flash flash-{{ $type }}" role="status">
            <i class="fa-solid {{ $icon }}"></i>
            <span>{{ session($type) }}</span>
            <button type="button" class="flash-close" aria-label="Đóng thông báo">&times;</button>
        </div>
    @endif
@endforeach
