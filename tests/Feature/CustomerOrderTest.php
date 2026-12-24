<?php

namespace Tests\Feature;

use App\Enums\OrderStatus;
use App\Exceptions\OrderException;
use App\Models\Order;
use App\Models\ProductVariant;
use App\Models\User;
use App\Services\OrderService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CustomerOrderTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    private User $admin;

    private ProductVariant $variant;

    private Order $order;

    private const REASON = 'Tôi đặt nhầm màu áo';

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
        $this->admin = User::factory()->admin()->create();
        $this->variant = ProductVariant::factory()->create(['stock' => 10]);
        $this->user->cartItems()->create(['product_variant_id' => $this->variant->id, 'quantity' => 3]);
        $this->order = $this->service()->place($this->user, [
            'receiver_name' => 'An', 'receiver_phone' => '0912345678', 'receiver_email' => 'an@example.com', 'receiver_address' => '55 Giải Phóng',
        ], 600_000);
    }

    private function service(): OrderService
    {
        return app(OrderService::class);
    }

    public function test_cancelling_order_restores_stock_only_once(): void
    {
        $this->assertSame(7, $this->variant->fresh()->stock);

        $this->actingAs($this->user)->put("/don-hang/{$this->order->code}/huy", ['cancel_reason' => self::REASON])->assertSessionHas('success');
        $this->put("/don-hang/{$this->order->code}/huy", ['cancel_reason' => self::REASON])->assertSessionHas('error');

        $this->assertSame(10, $this->variant->fresh()->stock);
        $this->assertSame(OrderStatus::Cancelled, $this->order->fresh()->status);
        $this->assertSame(self::REASON, $this->order->fresh()->cancel_reason);
        $this->assertDatabaseCount('order_status_histories', 2);
    }

    public function test_cancel_requires_reason(): void
    {
        $this->actingAs($this->user)->put("/don-hang/{$this->order->code}/huy", ['cancel_reason' => 'ngắn'])
            ->assertSessionHasErrors(['cancel_reason' => 'Lý do hủy phải có ít nhất 10 ký tự.']);
        $this->assertSame(OrderStatus::Pending, $this->order->fresh()->status);
    }

    public function test_customer_cannot_cancel_order_being_shipped(): void
    {
        $this->service()->changeStatus($this->order, OrderStatus::Shipping, $this->admin);

        $this->actingAs($this->user)->get("/don-hang/{$this->order->code}")->assertOk()->assertDontSee('Xác nhận hủy');
        $this->put("/don-hang/{$this->order->code}/huy", ['cancel_reason' => self::REASON])->assertSessionHas('error');
        $this->assertSame(7, $this->variant->fresh()->stock);
    }

    public function test_order_of_another_customer_is_not_found(): void
    {
        $this->actingAs(User::factory()->create());

        $this->get("/don-hang/{$this->order->code}")->assertNotFound();
        $this->get("/don-hang/{$this->order->code}/thanh-cong")->assertNotFound();
        $this->put("/don-hang/{$this->order->code}/huy", ['cancel_reason' => self::REASON])->assertNotFound();
        $this->get('/don-hang')->assertOk()->assertDontSee($this->order->code);
    }

    public function test_order_list_filters_by_status(): void
    {
        $this->actingAs($this->user);

        $this->get('/don-hang')->assertSee($this->order->code);
        $this->get('/don-hang?status=pending')->assertSee($this->order->code);
        $this->get('/don-hang?status=completed')->assertDontSee($this->order->code);
        $this->get('/don-hang?status=linh-tinh')->assertOk();
    }

    public function test_admin_follows_status_flow_without_skipping(): void
    {
        $this->assertChangeIsRefused(OrderStatus::Completed);

        $this->service()->changeStatus($this->order, OrderStatus::Shipping, $this->admin);
        $this->assertChangeIsRefused(OrderStatus::Pending);
        $order = $this->service()->changeStatus($this->order, OrderStatus::Completed, $this->admin);
        $this->assertNotNull($order->completed_at);

        foreach (OrderStatus::cases() as $status) {
            $this->assertChangeIsRefused($status);
        }
        $this->assertSame(7, $this->variant->fresh()->stock);
    }

    private function assertChangeIsRefused(OrderStatus $to): void
    {
        $before = $this->order->fresh()->status;
        try {
            $this->service()->changeStatus($this->order, $to, $this->admin);
            $this->fail("Không được phép chuyển từ {$before->value} sang {$to->value}");
        } catch (OrderException) {
            $this->assertSame($before, $this->order->fresh()->status);
        }
    }
}
