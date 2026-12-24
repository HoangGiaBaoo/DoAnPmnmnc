<?php

namespace Tests\Feature;

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductVariant;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DatabaseSeedTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        // Nạp trong giao dịch của từng test, để dữ liệu mẫu không lọt sang test khác.
        $this->seed(DatabaseSeeder::class);
    }

    public function test_every_seeded_product_can_be_shown_and_bought(): void
    {
        $this->assertSame(28, Product::count());
        // Đồ án cũ: hai thắt lưng không có biến thể nên không mua được.
        $this->assertSame(0, Product::doesntHave('variants')->count());
        $this->assertSame(0, Product::doesntHave('images')->count());
        $this->assertSame(0, Product::whereColumn('sale_price', '>', 'original_price')->count());
        $this->assertSame(263, ProductVariant::count());
    }

    public function test_seeded_orders_have_consistent_totals_and_history(): void
    {
        foreach (Order::with(['items', 'histories'])->get() as $order) {
            $this->assertSame($order->items->sum(fn ($item) => $item->lineTotal()), $order->subtotal);
            $this->assertSame($order->subtotal + $order->shipping_fee, $order->total);
            $this->assertSame($order->status, $order->histories->last()->to_status);
            $this->assertSame($order->status === OrderStatus::Completed, $order->completed_at !== null);
        }
    }
}
