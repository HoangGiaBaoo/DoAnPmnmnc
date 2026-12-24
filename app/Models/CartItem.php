<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CartItem extends Model
{
    protected $fillable = ['user_id', 'product_variant_id', 'quantity'];

    protected function casts(): array
    {
        return ['quantity' => 'integer'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function variant(): BelongsTo
    {
        return $this->belongsTo(ProductVariant::class, 'product_variant_id');
    }

    public function lineTotal(): int
    {
        return $this->variant->price() * $this->quantity;
    }

    /** Lý do dòng này chưa đặt hàng được, null nếu ổn. Tồn kho có thể đổi sau khi khách bỏ vào giỏ. */
    public function problem(): ?string
    {
        return match (true) {
            ! $this->variant->isPurchasable() => 'Sản phẩm đã ngừng bán, vui lòng xóa khỏi giỏ.',
            $this->variant->stock === 0 => 'Đã hết hàng, vui lòng xóa khỏi giỏ.',
            $this->quantity > $this->variant->stock => "Chỉ còn {$this->variant->stock} sản phẩm, vui lòng giảm số lượng.",
            default => null,
        };
    }
}
