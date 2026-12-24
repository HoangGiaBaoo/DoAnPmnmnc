@extends('layouts.admin')

@section('title', 'Quản lý sản phẩm')

@section('actions')
    <a href="{{ route('admin.products.create') }}" class="btn btn-danger">+ Thêm sản phẩm</a>
@endsection

@section('content')
    <form method="GET" class="row g-2 mb-3">
        <div class="col-md-4">
            <input type="search" name="keyword" class="form-control" placeholder="Tìm tên hoặc mã sản phẩm..." aria-label="Từ khóa" value="{{ $keyword }}" maxlength="100">
        </div>
        <div class="col-md-3">
            <select name="category_id" class="form-select" aria-label="Danh mục">
                <option value="">Tất cả danh mục</option>
                @include('admin.products._category-options', ['selected' => $categoryId])
            </select>
        </div>
        <div class="col-md-2">
            <select name="status" class="form-select" aria-label="Trạng thái">
                @foreach (['' => 'Mọi trạng thái', 'active' => 'Đang bán', 'hidden' => 'Đang ẩn', 'sold_out' => 'Hết hàng', 'deleted' => 'Đã xóa'] as $value => $label)
                    <option value="{{ $value }}" @selected($status === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-6 col-md-2"><button class="btn btn-dark w-100"><i class="bi bi-search"></i> Tìm</button></div>
        <div class="col-6 col-md-1"><a href="{{ route('admin.products.index') }}" class="btn btn-secondary w-100">Reset</a></div>
    </form>

    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 text-center">
                <thead><tr><th>Mã</th><th>Ảnh</th><th>Tên SP</th><th>Danh mục</th><th>Giá</th><th>SL</th><th>Trạng thái</th><th>Phân loại</th><th>Hành động</th></tr></thead>
                <tbody>
                    @forelse ($products as $product)
                        <tr>
                            <td>{{ $product->code }}</td>
                            <td><img src="{{ $product->imageUrl() }}" alt="" class="thumb" loading="lazy"></td>
                            <td class="text-start">{{ $product->name }}</td>
                            <td>{{ $product->category->name }}</td>
                            <td class="text-nowrap">@money($product->sale_price)</td>
                            <td>{{ (int) $product->stock }}</td>
                            <td>
                                @if ($product->trashed())
                                    <span class="badge bg-dark">Đã xóa</span>
                                @elseif (! $product->is_active)
                                    <span class="badge bg-secondary">Đang ẩn</span>
                                @elseif ($product->stock > 0)
                                    <span class="badge bg-success">Đang bán</span>
                                @else
                                    <span class="badge bg-danger">Hết hàng</span>
                                @endif
                            </td>
                            <td><button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#variants{{ $product->id }}">Chi tiết</button></td>
                            <td class="text-nowrap">
                                @if ($product->trashed())
                                    <form action="{{ route('admin.products.restore', $product->id) }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <button class="btn btn-sm btn-outline-success">Khôi phục</button>
                                    </form>
                                @else
                                    <a href="{{ route('admin.products.edit', $product->id) }}" class="btn btn-sm btn-outline-dark" title="Sửa" aria-label="Sửa {{ $product->name }}"><i class="bi bi-pencil"></i></a>
                                    <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST" class="d-inline" data-confirm="Bạn chắc chắn muốn xóa &quot;{{ $product->name }}&quot;?">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger" title="Xóa" aria-label="Xóa {{ $product->name }}"><i class="bi bi-trash"></i></button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="9" class="text-muted">Không tìm thấy sản phẩm</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    {{ $products->onEachSide(1)->links('partials.pagination') }}

    @foreach ($products as $product)
        <div class="modal fade" id="variants{{ $product->id }}" tabindex="-1" aria-labelledby="variantsTitle{{ $product->id }}" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
                <div class="modal-content">
                    <div class="modal-header">
                        <h2 class="modal-title h5" id="variantsTitle{{ $product->id }}">{{ $product->name }}</h2>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Đóng"></button>
                    </div>
                    <div class="modal-body">
                        <table class="table table-bordered text-center">
                            <thead><tr><th>SKU</th><th>Màu</th><th>Size</th><th>Số lượng</th><th>Bán</th></tr></thead>
                            <tbody>
                                @foreach ($product->variants as $variant)
                                    <tr>
                                        <td>{{ $variant->sku }}</td><td>{{ $variant->color }}</td><td>{{ $variant->size }}</td>
                                        <td>{{ $variant->stock }}</td><td>{{ $variant->is_active ? 'Có' : 'Không' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
@endsection

@push('scripts')
    <script src="{{ asset('assets/vendor/bootstrap/bootstrap.bundle.min.js') }}"></script>
@endpush
