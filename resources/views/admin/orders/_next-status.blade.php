{{-- Nút chuyển sang bước kế tiếp. Chỉ hiện bước hợp lệ; hủy đơn làm ở trang chi tiết vì cần lý do. --}}
@foreach ($order->status->nextStatuses() as $next)
    @if ($next !== App\Enums\OrderStatus::Cancelled)
        <form action="{{ route('admin.orders.status', $order->code) }}" method="POST" class="d-inline" data-confirm="Chuyển đơn #{{ $order->code }} sang &quot;{{ $next->label() }}&quot;?">
            @csrf
            @method('PUT')
            <input type="hidden" name="status" value="{{ $next->value }}">
            <button class="btn btn-sm btn-{{ $next->color() }}">{{ $next === App\Enums\OrderStatus::Shipping ? 'Giao hàng' : 'Hoàn thành' }}</button>
        </form>
    @endif
@endforeach
