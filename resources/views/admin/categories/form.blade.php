@extends('layouts.admin')

@section('title', $category->exists ? 'Sửa danh mục' : 'Thêm danh mục')

@section('content')
    <form action="{{ $category->exists ? route('admin.categories.update', $category->id) : route('admin.categories.store') }}" method="POST" class="card shadow-sm p-4" style="max-width: 700px;">
        @csrf
        @if ($category->exists)
            @method('PUT')
        @endif
        <div class="mb-3">
            <label class="form-label fw-bold" for="name">Tên danh mục <span class="text-danger">*</span></label>
            <input type="text" id="name" name="name" class="form-control" value="{{ old('name', $category->name) }}" maxlength="100" required>
            @error('name') <div class="invalid-text">{{ $message }}</div> @enderror
        </div>
        <div class="mb-3">
            <label class="form-label fw-bold" for="parent_id">Danh mục cha</label>
            <select id="parent_id" name="parent_id" class="form-select">
                <option value="">-- Là danh mục gốc --</option>
                @foreach ($parents as $parent)
                    <option value="{{ $parent->id }}" @selected((int) old('parent_id', $category->parent_id) === $parent->id)>{{ $parent->name }}</option>
                @endforeach
            </select>
            @error('parent_id') <div class="invalid-text">{{ $message }}</div> @enderror
        </div>
        <div class="mb-3">
            <label class="form-label" for="image">Ảnh ở trang chủ</label>
            <input type="text" id="image" name="image" class="form-control" value="{{ old('image', $category->image) }}" maxlength="255" placeholder="https://... hoặc assets/img/...">
            <div class="form-text">Để trống thì danh mục không hiện ở băng chuyền trang chủ.</div>
            @error('image') <div class="invalid-text">{{ $message }}</div> @enderror
        </div>
        <div class="mb-4">
            <label class="form-label" for="sort_order">Thứ tự hiển thị</label>
            <input type="number" id="sort_order" name="sort_order" class="form-control" value="{{ old('sort_order', $category->sort_order) }}" min="0" max="999" required>
            @error('sort_order') <div class="invalid-text">{{ $message }}</div> @enderror
        </div>
        <div>
            <button type="submit" class="btn btn-danger">Lưu</button>
            <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">Quay lại</a>
        </div>
    </form>
@endsection
