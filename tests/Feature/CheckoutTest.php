<?php

namespace Tests\Feature;

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CheckoutTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
        $this->actingAs($this->user);
    }

    private function variant(int $price, int $stock = 10, int $extra = 0): ProductVariant
    {
        $product = Product::factory()->create(['original_price' => $price, 'sale_price' => $price]);

        return ProductVariant::factory()->for($product)->create(['stock' => $stock, 'extra_price' => $extra]);
    }

    private function addToCart(ProductVariant $variant, int $quantity): int
    {
        return $this->user->cartItems()->create(['product_variant_id' => $variant->id, 'quantity' => $quantity])->id;
    }

    private function checkout(int $expectedTotal, array $more = [])
    {
        return $this->post('/thanh-toan', [
            'receiver_name' => 'Nguyễn Văn An', 'receiver_phone' => '0912345678', 'receiver_email' => 'an@example.com',
            'receiver_address' => '55 Giải Phóng, Hà Nội', 'expected_total' => $expectedTotal, ...$more,
        ]);
    }

    public function test_order_snapshots_items_reduces_stock_and_empties_cart(): void
    {
        $variant = $this->variant(200_000, stock: 5, extra: 10_000);
        $this->addToCart($variant, 2);

        $this->get('/thanh-toan')->assertOk()->assertSee('450.000đ');
        $response = $this->checkout(450_000);

        $order = Order::sole();
        $response->assertRedirect("/don-hang/$order->code/thanh-cong");
        $this->assertMatchesRegularExpression('/^DH\d{10}$/', $order->code);
        $this->assertSame([420_000, 30_000, 450_000], [$order->subtotal, $order->shipping_fee, $order->total]);
        $this->assertSame(OrderStatus::Pending, $order->histories->sole()->to_status);

        $item = $order->items->sole();
        $this->assertSame([$variant->product->name, 210_000, 2], [$item->product_name, $item->unit_price, $item->quantity]);
        $this->assertSame(3, $variant->fresh()->stock);
        $this->assertDatabaseCount('cart_items', 0);

        // Sửa giá, xóa sản phẩm sau đó: đơn cũ không đổi.
        $variant->product->update(['sale_price' => 1000]);
        $variant->product->delete();
        $this->get("/don-hang/$order->code")->assertOk()->assertSee('450.000đ')->assertSee($item->product_name);
    }

    public function test_shipping_is_free_from_exactly_500000(): void
    {
        $this->addToCart($this->variant(499_999), 1);
        $this->checkout(529_999);
        $this->addToCart($this->variant(500_000), 1);
        $this->checkout(500_000);

        $this->assertSame([30_000, 0], Order::orderBy('id')->pluck('shipping_fee')->all());
        $this->assertSame([529_999, 500_000], Order::orderBy('id')->pluck('total')->all());
    }

    public function test_tampered_price_does_not_change_order(): void
    {
        $variant = $this->variant(200_000);
        $this->addToCart($variant, 1);

        $this->checkout(1)->assertRedirect('/gio-hang')->assertSessionHas('error');
        $this->assertDatabaseCount('orders', 0);

        $this->checkout(230_000, ['subtotal' => 1, 'total' => 1, 'shipping_fee' => 0, 'unit_price' => 1, 'user_id' => 999, 'status' => 'completed']);
        $order = Order::sole();
        $this->assertSame([200_000, 230_000, $this->user->id, OrderStatus::Pending], [$order->subtotal, $order->total, $order->user_id, $order->status]);
    }

    public function test_order_with_many_products_keeps_each_line(): void
    {
        $a = $this->variant(200_000, stock: 5);
        $b = $this->variant(150_000, stock: 5);
        $a->product->images()->create(['url' => 'https://example.com/a.jpg', 'sort_order' => 1]);
        $this->addToCart($a, 1);
        $this->addToCart($b, 3);

        $this->checkout(650_000)->assertSessionMissing('error');

        $order = Order::sole();
        $this->assertSame(650_000, $order->items->sum(fn ($item) => $item->lineTotal()));
        $this->assertSame('https://example.com/a.jpg', $order->items->firstWhere('product_variant_id', $a->id)->image_url);
        $this->assertSame([4, 2], [$a->fresh()->stock, $b->fresh()->stock]);
        $this->get("/don-hang/$order->code/thanh-cong")->assertOk()->assertSee('Miễn phí');
    }

    public function test_out_of_stock_item_rolls_back_everything(): void
    {
        $ok = $this->variant(200_000, stock: 5);
        $short = $this->variant(300_000, stock: 2);
        $this->addToCart($ok, 1);
        $this->addToCart($short, 2);
        $short->update(['stock' => 1]);   // người khác vừa mua mất

        $this->checkout(800_000)->assertRedirect('/gio-hang')->assertSessionHas('error');

        $this->assertDatabaseCount('orders', 0);
        $this->assertDatabaseCount('order_items', 0);
        $this->assertDatabaseCount('cart_items', 2);
        $this->assertSame([5, 1], [$ok->fresh()->stock, $short->fresh()->stock]);
    }

    public function test_submitting_twice_creates_one_order(): void
    {
        $variant = $this->variant(500_000, stock: 5);
        $this->addToCart($variant, 1);

        $this->checkout(500_000);
        $this->checkout(500_000)->assertSessionHas('error');

        $this->assertDatabaseCount('orders', 1);
        $this->assertSame(4, $variant->fresh()->stock);
    }

    public function test_buy_now_orders_only_that_item(): void
    {
        $other = $this->variant(700_000);
        $this->addToCart($other, 1);
        $variant = $this->variant(600_000);

        $response = $this->post('/gio-hang', ['product_variant_id' => $variant->id, 'quantity' => 2, 'buy_now' => 1]);
        $itemId = $this->user->cartItems()->where('product_variant_id', $variant->id)->value('id');
        $response->assertRedirect("/thanh-toan?item=$itemId");
        $this->get("/thanh-toan?item=$itemId")->assertOk()->assertSee($variant->product->name)->assertDontSee($other->product->name);

        $this->checkout(1_200_000, ['item' => $itemId]);
        $this->assertSame($variant->id, Order::sole()->items->sole()->product_variant_id);
        $this->assertSame($other->id, $this->user->cartItems()->sole()->product_variant_id);
    }

    public function test_invalid_receiver_is_reported_and_nothing_is_saved(): void
    {
        $this->addToCart($this->variant(200_000), 1);

        $this->checkout(230_000, ['receiver_name' => '', 'receiver_phone' => 'abc', 'receiver_email' => 'sai', 'receiver_address' => 'HN'])
            ->assertSessionHasErrors(['receiver_name' => 'Vui lòng nhập họ và tên.', 'receiver_phone', 'receiver_email', 'receiver_address']);
        $this->assertDatabaseCount('orders', 0);
    }

    public function test_empty_cart_cannot_checkout(): void
    {
        $this->get('/thanh-toan')->assertRedirect('/gio-hang');
        $this->checkout(0)->assertRedirect('/gio-hang');
        $this->assertDatabaseCount('orders', 0);
    }
}
