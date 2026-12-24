{{-- Thẻ sản phẩm dùng ở trang chủ và phần sản phẩm liên quan --}}
@php($discount = $product->discountPercent())
<a href="{{ route('products.show', $product) }}" class="featured-product-item">
    <div class="featured-product-img-container">
        <img src="{{ $product->imageUrl() }}" alt="{{ $product->name }}" class="featured-product-img" loading="lazy">
        @if ($discount > 0)
            <span class="featured-discount-label">-{{ $discount }}%</span>
        @endif
        @if ($discount >= 25)
            <div class="featured-gift-badge" title="Giảm giá sâu">🎁</div>
        @endif
    </div>
    <div class="featured-product-details">
        <div class="featured-product-variants">
            <span>+{{ $product->variants->unique('color')->count() }} Màu sắc</span>
            <span>+{{ $product->variants->unique('size')->count() }} Kích thước</span>
        </div>
        <div class="featured-product-title">{{ $product->name }}</div>
        <div class="featured-product-pricing">
            @if ($discount > 0)
                <span class="featured-price-sale">@money($product->sale_price)</span>
                <span class="featured-price-original">@money($product->original_price)</span>
            @else
                <span class="featured-price-regular">@money($product->sale_price)</span>
            @endif
        </div>
    </div>
</a>
