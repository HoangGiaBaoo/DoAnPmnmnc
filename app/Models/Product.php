<?php

namespace App\Models;

use App\Enums\OrderStatus;
use Database\Factories\ProductFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    /** @use HasFactory<ProductFactory> */
    use HasFactory, SoftDeletes;

    /** Kiểu sắp xếp cho phép trên URL => [cột, chiều]. */
    public const SORTS = [
        'newest' => ['created_at', 'desc'],
        'oldest' => ['created_at', 'asc'],
        'price_asc' => ['sale_price', 'asc'],
        'price_desc' => ['sale_price', 'desc'],
        'name_asc' => ['name', 'asc'],
        'name_desc' => ['name', 'desc'],
    ];

    protected $fillable = [
        'category_id', 'brand_id', 'code', 'name', 'slug', 'original_price', 'sale_price',
        'material', 'fit_type', 'origin', 'short_description', 'description', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'original_price' => 'integer',
            'sale_price' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class);
    }

    public function collections(): BelongsToMany
    {
        return $this->belongsToMany(Collection::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class)->orderBy('sort_order')->orderBy('id');
    }

    /** Ảnh đại diện: ảnh có sort_order nhỏ nhất. */
    public function mainImage(): HasOne
    {
        return $this->hasOne(ProductImage::class)->ofMany(['sort_order' => 'min', 'id' => 'min']);
    }

    public function variants(): HasMany
    {
        return $this->hasMany(ProductVariant::class)->orderBy('color')->orderBy('size_order');
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function scopeActive(Builder $query): void
    {
        $query->where('products.is_active', true);
    }

    public function scopeOnSale(Builder $query): void
    {
        $query->whereColumn('sale_price', '<', 'original_price');
    }

    public function scopeSearch(Builder $query, string $keyword): void
    {
        // Mỗi từ phải có trong tên hoặc mã. % và _ được coi là chữ thường, không phải ký tự đại diện.
        foreach (preg_split('/\s+/u', $keyword, -1, PREG_SPLIT_NO_EMPTY) as $word) {
            $like = '%'.addcslashes($word, '%_\\').'%';
            $query->where(fn (Builder $q) => $q->whereLike('name', $like)->orWhereLike('code', $like));
        }
    }

    /**
     * Lọc theo giá, màu, size và sắp xếp.
     *
     * @param  array<string, mixed>  $filters
     */
    public function scopeFilter(Builder $query, array $filters): void
    {
        $maxPrice = (int) ($filters['max_price'] ?? config('shop.price_filter_max'));
        if ($maxPrice < config('shop.price_filter_max')) {
            $query->where('sale_price', '<=', $maxPrice);
        }

        // Màu và size phải cùng nằm trên một biến thể còn hàng.
        if (isset($filters['color']) || isset($filters['size'])) {
            $query->whereHas('variants', fn (Builder $q) => $q
                ->where('is_active', true)->where('stock', '>', 0)
                ->when($filters['color'] ?? null, fn (Builder $v, $color) => $v->where('color', $color))
                ->when($filters['size'] ?? null, fn (Builder $v, $size) => $v->where('size', $size)));
        }

        [$column, $direction] = self::SORTS[$filters['sort'] ?? 'newest'];
        $query->orderBy($column, $direction)->orderBy('products.id', $direction);
    }

    /** Nạp sẵn những gì một thẻ sản phẩm cần, tránh truy vấn N+1 khi in danh sách. */
    public function scopeForCard(Builder $query): void
    {
        $query->with(['mainImage', 'variants' => fn ($q) => $q->where('is_active', true)]);
    }

    public function discountPercent(): int
    {
        if ($this->original_price <= $this->sale_price) {
            return 0;
        }

        return (int) round(($this->original_price - $this->sale_price) / $this->original_price * 100);
    }

    public function imageUrl(): string
    {
        return $this->mainImage->url ?? asset('assets/img/no-image.svg');
    }

    /** Chỉ người đã nhận hàng (đơn Hoàn thành) và chưa đánh giá mới được đánh giá. */
    public function canBeReviewedBy(?User $user): bool
    {
        return $user !== null
            && $user->orders()->where('status', OrderStatus::Completed)
                ->whereHas('items', fn (Builder $query) => $query->where('product_id', $this->id))->exists()
            && ! $this->reviews()->where('user_id', $user->id)->exists();
    }
}
