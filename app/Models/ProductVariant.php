<?php

namespace App\Models;

use Database\Factories\ProductVariantFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductVariant extends Model
{
    /** @use HasFactory<ProductVariantFactory> */
    use HasFactory;

    protected $fillable = ['product_id', 'color', 'size', 'size_order', 'sku', 'stock', 'extra_price', 'is_active'];

    protected function casts(): array
    {
        return [
            'stock' => 'integer',
            'extra_price' => 'integer',
            'size_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /** Giá bán của biến thể. Đồ án cũ có cột phụ thu nhưng quên cộng vào giá. */
    public function price(): int
    {
        return $this->product->sale_price + $this->extra_price;
    }

    /** Còn bán được không: biến thể và sản phẩm đều đang bật, sản phẩm chưa bị xóa. */
    public function isPurchasable(): bool
    {
        return $this->is_active && $this->product !== null && $this->product->is_active;
    }
}
