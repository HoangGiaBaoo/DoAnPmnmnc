<?php

namespace App\Models;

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
}
