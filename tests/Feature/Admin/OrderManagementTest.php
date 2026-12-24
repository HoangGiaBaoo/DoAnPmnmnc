<?php

namespace Tests\Feature\Admin;

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Models\ProductVariant;
use App\Models\User;
use App\Services\OrderService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderManagementTest extends TestCase
{
    use RefreshDatabase;

    private ProductVariant $variant;

    private Order $order;

    protected function setUp(): void
    {
        parent::setUp();
        $customer = User::factory()->create();
        $this->variant = ProductVariant::factory()->create(['stock' => 10]);
        $customer->cartItems()->create(['product_variant_id' => $this->variant->id, 'quantity' => 4]);
        $this->order = app(OrderService::class)->place($customer, [
            'receiver_name' => 'Trần Bình', 'receiver_phone' => '0912345678', 'receiver_email' => 'b@example.com', 'receiver_address' => '1 Giải Phóng',
        ], 800_000);
        $this->actingAs(User::factory()->admin()->create(['name' => 'Quản Trị']));
    }

    private function changeTo(string $status, array $more = [])
    {
        return $this->put("/admin/don-hang/{$this->order->code}/trang-thai", ['status' => $status, ...$more]);
    }

    public function test_admin_ships_then_completes_order(): void
    {
        $this->changeTo('shipping')->assertSessionHas('success');
        $this->changeTo('completed')->assertSessionHas('success');

        $order = $this->order->fresh();
        $this->assertSame(OrderStatus::Completed, $order->status);
        $this->assertNotNull($order->completed_at);
        $this->get("/admin/don-hang/$order->code")->assertOk()->assertSee('Quản Trị')->assertDontSee('Hủy đơn và hoàn kho');
    }

    public function test_status_cannot_skip_or_go_back(): void
    {
        $this->changeTo('completed')->assertSessionHas('error');
        $this->changeTo('shipping');
        $this->changeTo('pending')->assertSessionHas('error');
        $this->changeTo('bay')->assertSessionHasErrors('status');
        $this->assertSame(OrderStatus::Shipping, $this->order->fresh()->status);
    }

    public function test_failed_delivery_is_cancelled_with_reason_and_stock_returns(): void
    {
        $this->changeTo('shipping');
        $this->changeTo('cancelled')->assertSessionHasErrors(['cancel_reason' => 'Vui lòng nhập lý do hủy.']);
        $this->assertSame(6, $this->variant->fresh()->stock);

        $this->changeTo('cancelled', ['cancel_reason' => 'Khách không nghe máy ba lần'])->assertSessionHas('success');
        $this->assertSame(10, $this->variant->fresh()->stock);
        $this->changeTo('cancelled', ['cancel_reason' => 'Khách không nghe máy ba lần'])->assertSessionHas('error');
        $this->assertSame(10, $this->variant->fresh()->stock);
    }

    public function test_orders_can_be_searched_and_filtered(): void
    {
        foreach (['#'.$this->order->code, 'Bình', '0912345678'] as $keyword) {
            $this->get('/admin/don-hang?keyword='.urlencode($keyword))->assertOk()->assertSee($this->order->code.'</td>', false);
        }
        $this->get('/admin/don-hang?keyword=khongco')->assertSee('Không có đơn hàng');
        $this->get('/admin/don-hang?status=completed')->assertSee('Không có đơn hàng');
    }
}
