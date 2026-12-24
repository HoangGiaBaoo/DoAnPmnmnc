<?php

namespace App\Services;

use App\Enums\OrderStatus;
use App\Exceptions\OrderException;
use App\Models\Order;
use App\Models\ProductVariant;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/** Nơi duy nhất tạo đơn, đổi trạng thái đơn và trừ/hoàn tồn kho. */
class OrderService
{
    public function __construct(private CartService $cart) {}

    /**
     * Đặt hàng: lỗi ở bước nào thì hoàn lại hết (không tạo đơn, không trừ kho, giỏ còn nguyên).
     *
     * @param  array<string, string|null>  $receiver  receiver_name, receiver_phone, receiver_email, receiver_address, note
     * @param  int  $expectedTotal  tổng tiền khách đang thấy, để không thu khác số đã hiện
     */
    public function place(User $user, array $receiver, int $expectedTotal, ?int $cartItemId = null): Order
    {
        return DB::transaction(function () use ($user, $receiver, $expectedTotal, $cartItemId) {
            // Khóa giỏ: bấm "Đặt hàng" hai lần thì lần sau phải đợi, rồi thấy giỏ đã trống.
            $user->cartItems()->lockForUpdate()->get();
            $items = $this->cart->items($user, $cartItemId);
            if ($items->isEmpty()) {
                throw new OrderException('Giỏ hàng trống hoặc đơn đã được đặt trước đó.');
            }

            // Khóa theo thứ tự id để hai đơn mua cùng các món không chờ chéo nhau (deadlock).
            $variants = ProductVariant::with('product.mainImage')->whereKey($items->pluck('product_variant_id'))
                ->orderBy('id')->lockForUpdate()->get()->keyBy('id');

            foreach ($items as $item) {
                $item->setRelation('variant', $variants[$item->product_variant_id]);
                if ($problem = $item->problem()) {
                    throw new OrderException(($item->variant->product?->name ?? 'Một sản phẩm').": $problem");
                }
            }

            $totals = $this->cart->totals($items);
            if ($totals['total'] !== $expectedTotal) {
                throw new OrderException('Giá sản phẩm vừa thay đổi. Vui lòng kiểm tra lại giỏ hàng trước khi đặt.');
            }

            $order = $user->orders()->create([...$receiver, ...$totals, 'code' => Str::random(20), 'status' => OrderStatus::Pending]);
            $order->update(['code' => 'DH'.now()->format('ymd').str_pad((string) $order->id, 4, '0', STR_PAD_LEFT)]);

            foreach ($items as $item) {
                $variant = $item->variant;
                // Chụp lại thông tin lúc mua: sau này sửa giá hay xóa sản phẩm, đơn cũ vẫn đúng.
                $order->items()->create([
                    'product_id' => $variant->product_id,
                    'product_variant_id' => $variant->id,
                    'product_name' => $variant->product->name,
                    'sku' => $variant->sku,
                    'color' => $variant->color,
                    'size' => $variant->size,
                    'image_url' => $variant->product->mainImage?->url,
                    'unit_price' => $variant->price(),
                    'quantity' => $item->quantity,
                ]);
                $variant->decrement('stock', $item->quantity);
                $item->delete();
            }

            $order->histories()->create(['user_id' => $user->id, 'to_status' => OrderStatus::Pending, 'note' => 'Khách đặt hàng']);

            return $order;
        });
    }

    /** Đổi trạng thái. Khách chỉ được hủy đơn đang chờ xác nhận; quản trị viên đi theo luồng trạng thái. */
    public function changeStatus(Order $order, OrderStatus $to, User $actor, ?string $note = null): Order
    {
        return DB::transaction(function () use ($order, $to, $actor, $note) {
            // Khóa rồi mới kiểm: bấm hủy hai lần liên tiếp cũng chỉ hoàn kho một lần.
            $order = Order::lockForUpdate()->findOrFail($order->id);
            $from = $order->status;

            $allowed = $from->canChangeTo($to)
                && ($actor->isAdmin() || ($to === OrderStatus::Cancelled && $order->canBeCancelledByCustomer()));
            if (! $allowed) {
                throw new OrderException("Đơn hàng đang ở trạng thái \"{$from->label()}\", không thể chuyển sang \"{$to->label()}\".");
            }

            if ($to === OrderStatus::Cancelled) {
                $this->restoreStock($order);
            }

            $order->update([
                'status' => $to,
                'cancel_reason' => $to === OrderStatus::Cancelled ? $note : null,
                'completed_at' => $to === OrderStatus::Completed ? now() : null,
            ]);
            $order->histories()->create(['user_id' => $actor->id, 'from_status' => $from, 'to_status' => $to, 'note' => $note]);

            return $order;
        });
    }

    private function restoreStock(Order $order): void
    {
        // Biến thể đã bị xóa thì không còn chỗ để cộng lại.
        foreach ($order->items()->whereNotNull('product_variant_id')->orderBy('product_variant_id')->get() as $item) {
            ProductVariant::whereKey($item->product_variant_id)->increment('stock', $item->quantity);
        }
    }
}
