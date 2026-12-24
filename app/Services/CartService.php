<?php

namespace App\Services;

use App\Exceptions\OrderException;
use App\Models\CartItem;
use App\Models\ProductVariant;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class CartService
{
    /**
     * Các dòng trong giỏ. Truyền $itemId khi khách bấm "Mua ngay" để chỉ thanh toán một món.
     *
     * @return Collection<int, CartItem>
     */
    public function items(User $user, ?int $itemId = null): Collection
    {
        return $user->cartItems()->with('variant.product.mainImage')
            ->when($itemId, fn ($query) => $query->whereKey($itemId))
            ->latest('id')->get();
    }

    /** Thêm vào giỏ. "Mua ngay" thì đặt đúng số lượng vừa chọn thay vì cộng dồn. */
    public function add(User $user, int $variantId, int $quantity, bool $replace = false): CartItem
    {
        return DB::transaction(function () use ($user, $variantId, $quantity, $replace) {
            // Khóa biến thể để bấm hai lần liên tiếp không tạo hai dòng hoặc cộng quá tồn.
            $variant = ProductVariant::with('product')->lockForUpdate()->find($variantId);
            if (! $variant?->isPurchasable()) {
                throw new OrderException('Sản phẩm này đã ngừng bán.');
            }

            $item = $user->cartItems()->firstOrNew(['product_variant_id' => $variant->id], ['quantity' => 0]);
            $inCart = $replace ? 0 : $item->quantity;
            $this->ensureAllowed($variant, $inCart + $quantity, $inCart);

            $item->fill(['quantity' => $inCart + $quantity])->save();

            return $item;
        });
    }

    public function update(CartItem $item, int $quantity): void
    {
        $this->ensureAllowed($item->variant, $quantity);
        $item->update(['quantity' => $quantity]);
    }

    /**
     * Tạm tính, phí ship, tổng. Nơi duy nhất tính tiền: giỏ, trang thanh toán và lúc đặt hàng đều gọi vào đây.
     *
     * @param  Collection<int, CartItem>  $items
     * @return array{subtotal: int, shipping_fee: int, total: int}
     */
    public function totals(Collection $items): array
    {
        $subtotal = $items->filter(fn (CartItem $item) => $item->variant->isPurchasable())
            ->sum(fn (CartItem $item) => $item->lineTotal());
        $shippingFee = $subtotal >= config('shop.free_shipping_from') ? 0 : config('shop.shipping_fee');

        return ['subtotal' => $subtotal, 'shipping_fee' => $shippingFee, 'total' => $subtotal + $shippingFee];
    }

    private function ensureAllowed(ProductVariant $variant, int $quantity, int $inCart = 0): void
    {
        if ($variant->stock === 0) {
            throw new OrderException('Màu và size này đã hết hàng.');
        }
        if ($quantity > $variant->stock) {
            throw new OrderException("Chỉ còn $variant->stock sản phẩm".($inCart ? ", trong giỏ của bạn đã có $inCart." : '.'));
        }
        if ($quantity > config('shop.max_quantity_per_item')) {
            throw new OrderException('Mỗi loại chỉ mua tối đa '.config('shop.max_quantity_per_item').' sản phẩm.');
        }
    }
}
