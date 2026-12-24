@extends('layouts.admin')

@section('title', $product->exists ? 'Sửa sản phẩm' : 'Thêm sản phẩm')

@php
    // Có lỗi thì lấy lại những gì vừa gõ, không thì lấy từ CSDL.
    $images = old('images', $product->images->pluck('url')->all()) ?: [];
    $images = array_replace(array_fill(0, 5, ''), $images);
    $mainImage = (int) old('main_image', 0);
    $emptyVariant = ['is_active' => true];
    $variants = old('variants', $product->variants->toArray()) ?: [$emptyVariant];
    $selectedCollections = old('collections', $product->collections->pluck('id')->all());
@endphp

@section('content')
    <form action="{{ $product->exists ? route('admin.products.update', $product->id) : route('admin.products.store') }}" method="POST">
        @csrf
        @if ($product->exists)
            @method('PUT')
        @endif

        <div class="card p-4 mb-4 shadow-sm">
            <h2 class="h5 mb-3">1. Thông tin sản phẩm</h2>
            <div class="row g-3">
                <div class="col-md-3">
                    <label class="form-label fw-bold" for="code">Mã SP <span class="text-danger">*</span></label>
                    <input type="text" id="code" name="code" class="form-control" value="{{ old('code', $product->code) }}" maxlength="50" required placeholder="VD: SP001">
                    @error('code') <div class="invalid-text">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-9">
                    <label class="form-label fw-bold" for="name">Tên sản phẩm <span class="text-danger">*</span></label>
                    <input type="text" id="name" name="name" class="form-control" value="{{ old('name', $product->name) }}" maxlength="255" required placeholder="VD: Áo Polo Nam Cao Cấp">
                    @error('name') <div class="invalid-text">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-bold" for="original_price">Giá gốc (đ) <span class="text-danger">*</span></label>
                    <input type="number" id="original_price" name="original_price" class="form-control" value="{{ old('original_price', $product->original_price) }}" min="1000" required>
                    @error('original_price') <div class="invalid-text">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-bold text-success" for="sale_price">Giá bán (đ) <span class="text-danger">*</span></label>
                    <input type="number" id="sale_price" name="sale_price" class="form-control" value="{{ old('sale_price', $product->sale_price) }}" min="1000" required>
                    @error('sale_price') <div class="invalid-text">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-bold" for="category_id">Danh mục <span class="text-danger">*</span></label>
                    <select id="category_id" name="category_id" class="form-select" required>
                        <option value="">-- Chọn danh mục --</option>
                        @include('admin.products._category-options', ['selected' => old('category_id', $product->category_id)])
                    </select>
                    @error('category_id') <div class="invalid-text">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-3">
                    <label class="form-label" for="brand_id">Thương hiệu</label>
                    <select id="brand_id" name="brand_id" class="form-select">
                        <option value="">-- Không chọn --</option>
                        @foreach ($brands as $brand)
                            <option value="{{ $brand->id }}" @selected((int) old('brand_id', $product->brand_id) === $brand->id)>{{ $brand->name }}</option>
                        @endforeach
                    </select>
                    @error('brand_id') <div class="invalid-text">{{ $message }}</div> @enderror
                </div>
                @foreach (['material' => ['Chất liệu', 100, 'VD: Cotton 100%'], 'fit_type' => ['Form dáng', 50, 'VD: Regular fit'], 'origin' => ['Xuất xứ', 100, 'VD: Việt Nam']] as $field => [$label, $max, $hint])
                    <div class="col-md-4">
                        <label class="form-label" for="{{ $field }}">{{ $label }}</label>
                        <input type="text" id="{{ $field }}" name="{{ $field }}" class="form-control" value="{{ old($field, $product->$field) }}" maxlength="{{ $max }}" placeholder="{{ $hint }}">
                        @error($field) <div class="invalid-text">{{ $message }}</div> @enderror
                    </div>
                @endforeach
                <div class="col-12">
                    <label class="form-label" for="short_description">Mô tả ngắn</label>
                    <textarea id="short_description" name="short_description" class="form-control" rows="2" maxlength="500">{{ old('short_description', $product->short_description) }}</textarea>
                    @error('short_description') <div class="invalid-text">{{ $message }}</div> @enderror
                </div>
                <div class="col-12">
                    <label class="form-label" for="description">Mô tả chi tiết</label>
                    <textarea id="description" name="description" class="form-control" rows="6">{{ old('description', $product->description) }}</textarea>
                    <div class="form-text">Dùng được các thẻ &lt;p&gt; &lt;strong&gt; &lt;ul&gt; &lt;li&gt; &lt;h3&gt;. Thẻ khác sẽ hiện thành chữ thường.</div>
                    @error('description') <div class="invalid-text">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-8">
                    <span class="form-label d-block">Bộ sưu tập ở trang chủ</span>
                    @foreach ($collections as $collection)
                        <label class="form-check form-check-inline">
                            <input type="checkbox" class="form-check-input" name="collections[]" value="{{ $collection->id }}" @checked(in_array($collection->id, $selectedCollections))>
                            {{ $collection->name }}
                        </label>
                    @endforeach
                </div>
                <div class="col-md-4">
                    <label class="form-check form-switch mt-4">
                        <input type="checkbox" class="form-check-input" name="is_active" value="1" @checked(old('_token') ? old('is_active') : $product->is_active)>
                        Đang bán (tắt để ẩn khỏi cửa hàng)
                    </label>
                </div>
            </div>
        </div>

        <div class="card p-4 mb-4 shadow-sm">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2 class="h5 m-0">2. Hình ảnh sản phẩm</h2>
                <small class="text-muted">Dán đường dẫn ảnh, chọn một ảnh chính</small>
            </div>
            @foreach ($images as $i => $url)
                <div class="input-group mb-2">
                    <span class="input-group-text">Ảnh {{ $loop->iteration }}</span>
                    <input type="url" name="images[{{ $i }}]" class="form-control" value="{{ $url }}" maxlength="500" placeholder="https://example.com/anh.jpg" aria-label="Đường dẫn ảnh {{ $loop->iteration }}">
                    <label class="input-group-text">
                        <input class="form-check-input mt-0 me-2" type="radio" name="main_image" value="{{ $i }}" @checked($mainImage === $i)> Ảnh chính
                    </label>
                </div>
                @error("images.$i") <div class="invalid-text mb-2">{{ $message }}</div> @enderror
            @endforeach
            @error('images') <div class="invalid-text">{{ $message }}</div> @enderror
        </div>

        <div class="card p-4 mb-4 shadow-sm">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2 class="h5 m-0">3. Phân loại (Màu / Size / SKU)</h2>
                <button type="button" class="btn btn-success btn-sm fw-bold" id="addVariant">+ Thêm biến thể</button>
            </div>
            @error('variants') <div class="invalid-text mb-2">{{ $message }}</div> @enderror
            <div class="table-responsive">
                <table class="table table-bordered text-center align-middle">
                    <thead><tr><th>Mã SKU</th><th>Màu sắc *</th><th>Size</th><th>Giá thêm (đ)</th><th>Tồn kho</th><th>Bán</th><th>Bỏ</th></tr></thead>
                    <tbody id="variantRows">
                        @foreach ($variants as $i => $row)
                            @include('admin.products._variant-row')
                        @endforeach
                    </tbody>
                </table>
            </div>
            <small class="text-muted">Phân loại đã lưu chỉ tắt "Bán" chứ không xóa, để đơn cũ khi hủy còn chỗ hoàn kho.</small>
            <template id="variantTemplate">@include('admin.products._variant-row', ['i' => '__i__', 'row' => $emptyVariant])</template>
        </div>

        <button type="submit" class="btn btn-danger btn-lg">{{ $product->exists ? 'Lưu thay đổi' : 'Thêm sản phẩm' }}</button>
        <a href="{{ route('admin.products.index') }}" class="btn btn-secondary btn-lg">Quay lại</a>
    </form>
@endsection

@push('scripts')
    <script>
        (function () {
            const rows = document.getElementById('variantRows');
            const template = document.getElementById('variantTemplate').innerHTML;
            let next = {{ max(array_keys($variants)) + 1 }};
            document.getElementById('addVariant').addEventListener('click', () => {
                rows.insertAdjacentHTML('beforeend', template.replaceAll('__i__', next++));
                rows.lastElementChild.querySelector('input[aria-label="Màu"]').focus();
            });
            rows.addEventListener('click', (e) => 'removeRow' in e.target.dataset && e.target.closest('tr').remove());
        })();
    </script>
@endpush
