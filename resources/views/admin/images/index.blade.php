@extends('layouts.admin')

@section('title', 'Ảnh trang chủ')

@section('content')
    <p class="text-muted">Nhận ảnh JPG, PNG, WebP, tối đa {{ round($maxKb / 1024, 1) }} MB mỗi ảnh. Lưu xong là trang chủ đổi ngay.</p>

    <section class="card shadow-sm p-3 mb-4">
        <h2 class="h5">Banner trượt đầu trang</h2>
        <p class="form-text mt-0">Nên dùng ảnh ngang 1920 × 750. Số thứ tự nhỏ hiện trước.</p>
        <div class="row g-3">
            @foreach ($banners as $banner)
                @php $form = "banner-$banner->id"; @endphp
                <div class="col-12 col-md-6 col-xl-4">
                    <div class="image-card">
                        <img src="{{ asset($banner->image) }}" alt="Banner {{ $loop->iteration }}" class="image-wide">
                        <form action="{{ route('admin.images.banners.update', $banner) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            {{-- Trang có nhiều form giống nhau: nhớ form nào vừa gửi để báo lỗi đúng chỗ --}}
                            <input type="hidden" name="form" value="{{ $form }}">
                            <input type="file" name="image" class="form-control form-control-sm" accept="image/jpeg,image/png,image/webp" data-max-kb="{{ $maxKb }}" aria-label="Ảnh mới cho banner {{ $loop->iteration }}">
                            @if (old('form') === $form)
                                @error('image') <div class="invalid-text">{{ $message }}</div> @enderror
                                @error('sort_order') <div class="invalid-text">{{ $message }}</div> @enderror
                            @endif
                            <div class="d-flex align-items-center gap-2 mt-2">
                                <label class="form-label mb-0 text-nowrap" for="{{ $form }}-order">Thứ tự</label>
                                <input type="number" id="{{ $form }}-order" name="sort_order" class="form-control form-control-sm" style="width: 80px;" value="{{ old('form') === $form ? old('sort_order') : $banner->sort_order }}" min="1" max="999" required>
                                <button class="btn btn-sm btn-danger">Lưu</button>
                                <button class="btn btn-sm btn-outline-danger ms-auto" form="{{ $form }}-delete">Xóa</button>
                            </div>
                        </form>
                        <form action="{{ route('admin.images.banners.destroy', $banner) }}" method="POST" id="{{ $form }}-delete" data-confirm="Xóa ảnh banner này?">
                            @csrf
                            @method('DELETE')
                        </form>
                    </div>
                </div>
            @endforeach

            <div class="col-12 col-md-6 col-xl-4">
                <div class="image-card">
                    <img src="{{ asset('assets/img/no-image.svg') }}" alt="Xem trước ảnh mới" class="image-wide">
                    <form action="{{ route('admin.images.banners.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="form" value="banner-new">
                        <input type="file" name="image" class="form-control form-control-sm" accept="image/jpeg,image/png,image/webp" data-max-kb="{{ $maxKb }}" aria-label="Ảnh banner mới" required>
                        @if (old('form') === 'banner-new')
                            @error('image') <div class="invalid-text">{{ $message }}</div> @enderror
                        @endif
                        <button class="btn btn-sm btn-dark mt-2">+ Thêm banner</button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <section class="card shadow-sm p-3">
        <h2 class="h5">Ảnh danh mục sản phẩm</h2>
        <p class="form-text mt-0">Nên dùng ảnh dọc 800 × 1200. Danh mục chưa có ảnh thì không hiện ở mục "Danh mục sản phẩm" ngoài trang chủ.</p>
        <div class="row g-3">
            @foreach ($categories as $category)
                @php $form = "category-$category->id"; @endphp
                <div class="col-6 col-md-4 col-xl-3">
                    <div class="image-card">
                        <img src="{{ asset($category->image ?? 'assets/img/no-image.svg') }}" alt="{{ $category->name }}" class="image-tall" loading="lazy">
                        <div class="fw-bold">{{ $category->name }}</div>
                        <div class="form-text mt-0 mb-2">{{ $category->parent?->name ?? 'Danh mục gốc' }}</div>
                        <form action="{{ route('admin.images.categories.update', $category->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            <input type="hidden" name="form" value="{{ $form }}">
                            <input type="file" name="image" class="form-control form-control-sm" accept="image/jpeg,image/png,image/webp" data-max-kb="{{ $maxKb }}" aria-label="Ảnh mới cho danh mục {{ $category->name }}" required>
                            @if (old('form') === $form)
                                @error('image') <div class="invalid-text">{{ $message }}</div> @enderror
                            @endif
                            <div class="d-flex gap-2 mt-2">
                                <button class="btn btn-sm btn-danger">Lưu</button>
                                @if ($category->image)
                                    <button class="btn btn-sm btn-outline-danger ms-auto" form="{{ $form }}-delete">Gỡ ảnh</button>
                                @endif
                            </div>
                        </form>
                        @if ($category->image)
                            <form action="{{ route('admin.images.categories.destroy', $category->id) }}" method="POST" id="{{ $form }}-delete" data-confirm="Gỡ ảnh thì danh mục &quot;{{ $category->name }}&quot; không hiện ở trang chủ nữa. Tiếp tục?">
                                @csrf
                                @method('DELETE')
                            </form>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </section>
@endsection
