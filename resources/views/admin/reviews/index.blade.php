@extends('layouts.admin')

@section('title', 'Quản lý đánh giá')

@section('content')
    <div class="btn-group mb-3" role="group" aria-label="Lọc đánh giá">
        @foreach (['' => 'Tất cả', 'pending' => 'Chờ duyệt', 'approved' => 'Đã duyệt'] as $value => $label)
            <a href="{{ route('admin.reviews.index', array_filter(['status' => $value])) }}" @class(['btn', 'btn-dark' => $status === $value, 'btn-outline-dark' => $status !== $value])>{{ $label }}</a>
        @endforeach
    </div>
    <div class="table-responsive">
        <table class="table table-bordered align-middle">
            <thead><tr><th>Sản phẩm</th><th>Khách hàng</th><th>Số sao</th><th>Nội dung</th><th>Ngày</th><th>Trạng thái</th><th>Hành động</th></tr></thead>
            <tbody>
                @forelse ($reviews as $review)
                    <tr>
                        <td>{{ $review->product->name }}</td>
                        <td>{{ $review->user->name }}</td>
                        <td class="text-center text-nowrap"><span class="text-warning">★</span> {{ $review->rating }}</td>
                        <td>{{ $review->content }}</td>
                        <td class="text-nowrap">{{ $review->created_at->format('d/m/Y') }}</td>
                        <td class="text-center"><span class="badge text-bg-{{ $review->is_approved ? 'success' : 'warning' }}">{{ $review->is_approved ? 'Đã duyệt' : 'Chờ duyệt' }}</span></td>
                        <td class="text-center text-nowrap">
                            <form action="{{ route('admin.reviews.update', $review) }}" method="POST" class="d-inline">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="is_approved" value="{{ $review->is_approved ? 0 : 1 }}">
                                <button class="btn btn-sm btn-{{ $review->is_approved ? 'outline-secondary' : 'success' }}">{{ $review->is_approved ? 'Ẩn' : 'Duyệt' }}</button>
                            </form>
                            <form action="{{ route('admin.reviews.destroy', $review) }}" method="POST" class="d-inline" data-confirm="Xóa đánh giá này?">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger" title="Xóa" aria-label="Xóa đánh giá"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-muted">Không có đánh giá</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $reviews->onEachSide(1)->links('partials.pagination') }}
@endsection
