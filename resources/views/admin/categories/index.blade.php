@extends('layouts.admin')

@section('title', 'Quản lý danh mục')

@section('actions')
    <a href="{{ route('admin.categories.create') }}" class="btn btn-danger">+ Thêm danh mục</a>
@endsection

@section('content')
    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead><tr><th>Tên danh mục</th><th>Đường dẫn</th><th>Thứ tự</th><th>Sản phẩm</th><th>Hành động</th></tr></thead>
                <tbody>
                    @forelse ($categories as $root)
                        @foreach ([$root, ...$root->children] as $category)
                            <tr>
                                <td @class(['fw-bold' => $loop->first, 'ps-5' => ! $loop->first])>{{ $category->name }}</td>
                                <td><a href="{{ route('products.category', $category) }}" target="_blank" rel="noopener">/danh-muc/{{ $category->slug }}</a></td>
                                <td class="text-center">{{ $category->sort_order }}</td>
                                <td class="text-center">{{ $category->products_count }}</td>
                                <td class="text-center text-nowrap">
                                    <a href="{{ route('admin.categories.edit', $category->id) }}" class="btn btn-sm btn-outline-dark" title="Sửa" aria-label="Sửa {{ $category->name }}"><i class="bi bi-pencil"></i></a>
                                    <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST" class="d-inline" data-confirm="Xóa danh mục &quot;{{ $category->name }}&quot;?">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger" title="Xóa" aria-label="Xóa {{ $category->name }}"><i class="bi bi-trash"></i></button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    @empty
                        <tr><td colspan="5" class="text-center text-muted">Chưa có danh mục</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
