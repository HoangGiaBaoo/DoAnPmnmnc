<?php

namespace Database\Seeders;

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Models\ProductVariant;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class OrderSeeder extends Seeder
{
    /** Dữ liệu mẫu: 60 đơn trong 6 tháng gần đây. Cố định seed để máy nào chạy cũng ra số giống nhau. */
    public function run(): void
    {
        mt_srand(2026);
        $customers = User::where('role', 'customer')->get();
        $variants = ProductVariant::with('product.mainImage')->orderBy('id')->get();

        for ($i = 1; $i <= 60; $i++) {
            $createdAt = now()->subDays((int) ((60 - $i) * 3))->setTime(mt_rand(8, 20), mt_rand(0, 59));
            if ($createdAt->isFuture()) {
                $createdAt = now()->subMinutes(10);
            }
            $this->createOrder($i, $customers[mt_rand(0, $customers->count() - 1)], $variants, $createdAt);
        }

        $this->createReviews();
    }

    private function createOrder(int $number, User $customer, $variants, Carbon $createdAt): void
    {
        $items = [];
        for ($j = mt_rand(1, 3); $j > 0; $j--) {
            $variant = $variants[mt_rand(0, $variants->count() - 1)];
            $items[$variant->id] = [
                'product_id' => $variant->product_id,
                'product_variant_id' => $variant->id,
                'product_name' => $variant->product->name,
                'sku' => $variant->sku,
                'color' => $variant->color,
                'size' => $variant->size,
                'image_url' => $variant->product->imageUrl(),
                'unit_price' => $variant->price(),
                'quantity' => mt_rand(1, 2),
            ];
        }

        // Đơn gần đây còn đang xử lý, đơn cũ đã xong hoặc đã hủy.
        $status = match (true) {
            $number > 56 => OrderStatus::Pending,
            $number > 52 => OrderStatus::Shipping,
            $number % 9 === 0 => OrderStatus::Cancelled,
            default => OrderStatus::Completed,
        };

        $subtotal = collect($items)->sum(fn ($item) => $item['unit_price'] * $item['quantity']);
        $shippingFee = $subtotal >= config('shop.free_shipping_from') ? 0 : config('shop.shipping_fee');
        $finishedAt = $createdAt->copy()->addDays(2);

        $order = new Order([
            'code' => 'DH'.$createdAt->format('ymd').str_pad((string) $number, 4, '0', STR_PAD_LEFT),
            'user_id' => $customer->id,
            'receiver_name' => $customer->name,
            'receiver_phone' => $customer->phone,
            'receiver_email' => $customer->email,
            'receiver_address' => $customer->address,
            'subtotal' => $subtotal,
            'shipping_fee' => $shippingFee,
            'total' => $subtotal + $shippingFee,
            'status' => $status,
            'cancel_reason' => $status === OrderStatus::Cancelled ? 'Khách muốn đổi sang mẫu khác' : null,
            'completed_at' => $status === OrderStatus::Completed ? $finishedAt : null,
        ]);
        $order->created_at = $createdAt;
        $order->save();
        $order->items()->createMany($items);

        $this->addHistory($order, null, OrderStatus::Pending, $createdAt);
        if ($status === OrderStatus::Cancelled) {
            $this->addHistory($order, OrderStatus::Pending, $status, $finishedAt);
        } elseif ($status !== OrderStatus::Pending) {
            $this->addHistory($order, OrderStatus::Pending, OrderStatus::Shipping, $createdAt->copy()->addDay());
            if ($status === OrderStatus::Completed) {
                $this->addHistory($order, OrderStatus::Shipping, $status, $finishedAt);
            }
        }
    }

    private function addHistory(Order $order, ?OrderStatus $from, OrderStatus $to, Carbon $at): void
    {
        $history = $order->histories()->make(['from_status' => $from, 'to_status' => $to]);
        $history->created_at = $at;
        $history->save();
    }

    /** Chỉ khách có đơn hoàn thành mới có đánh giá, đúng quy tắc của trang web. */
    private function createReviews(): void
    {
        $samples = [
            [5, 'Vải đẹp, đường may chắc chắn, mặc vừa người.'],
            [4, 'Hàng đúng mô tả, giao nhanh. Màu ngoài đời đậm hơn ảnh một chút.'],
            [5, 'Mua lần thứ hai rồi, vẫn rất ưng.'],
            [3, 'Chất ổn nhưng form hơi rộng, nên lùi một size.'],
        ];

        $bought = Order::where('status', OrderStatus::Completed)->with('items')->get()
            ->flatMap(fn ($order) => $order->items->map(fn ($item) => [$item->product_id, $order->user_id]))
            ->unique(fn ($pair) => implode('-', $pair))->values();

        foreach ($bought->take(24) as $i => [$productId, $userId]) {
            [$rating, $content] = $samples[$i % count($samples)];
            Review::create([
                'product_id' => $productId,
                'user_id' => $userId,
                'rating' => $rating,
                'content' => $content,
                'is_approved' => $i % 6 !== 5,
            ]);
        }
    }
}
