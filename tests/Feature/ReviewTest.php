<?php

namespace Tests\Feature;

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Review;
use App\Models\User;
use App\Services\OrderService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReviewTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    private User $admin;

    private Product $product;

    private Order $order;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
        $this->admin = User::factory()->admin()->create();
        $variant = ProductVariant::factory()->create();
        $this->product = $variant->product;
        $this->user->cartItems()->create(['product_variant_id' => $variant->id, 'quantity' => 1]);
        $this->order = app(OrderService::class)->place($this->user, [
            'receiver_name' => 'An', 'receiver_phone' => '0912345678', 'receiver_email' => 'a@example.com', 'receiver_address' => '55 Giải Phóng',
        ], 230_000);
    }

    private function completeOrder(): void
    {
        app(OrderService::class)->changeStatus($this->order, OrderStatus::Shipping, $this->admin);
        app(OrderService::class)->changeStatus($this->order, OrderStatus::Completed, $this->admin);
    }

    private function review(array $data = ['rating' => 5, 'content' => 'Vải đẹp <b>lắm</b>'])
    {
        return $this->post("/san-pham/{$this->product->slug}/danh-gia", $data);
    }

    public function test_only_customer_who_received_the_product_can_review_once(): void
    {
        $this->review()->assertRedirect('/dang-nhap');
        $this->actingAs($this->user)->review()->assertSessionHas('error');
        $this->assertDatabaseCount('reviews', 0);

        $this->completeOrder();
        $this->get("/san-pham/{$this->product->slug}")->assertSee('Gửi đánh giá');
        $this->review(['rating' => 6])->assertSessionHasErrors('rating');
        $this->review([])->assertSessionHasErrors(['rating' => 'Vui lòng chọn số sao.']);
        $this->review()->assertSessionHas('success');
        $this->review()->assertSessionHas('error');
        $this->assertDatabaseCount('reviews', 1);
    }

    public function test_review_is_public_only_after_approval_and_is_escaped(): void
    {
        $this->completeOrder();
        $this->actingAs($this->user)->review();
        $this->get("/san-pham/{$this->product->slug}")->assertDontSee('Vải đẹp')->assertDontSee('Gửi đánh giá');

        $review = Review::sole();
        $this->put("/admin/danh-gia/$review->id", ['is_approved' => 1])->assertForbidden();

        $this->flushSession();
        $this->actingAs($this->admin)->get('/admin/danh-gia?status=pending')->assertOk()->assertSee('Chờ duyệt');
        $this->put("/admin/danh-gia/$review->id", ['is_approved' => 1])->assertSessionHas('success');
        $this->get("/san-pham/{$this->product->slug}")->assertSee('Vải đẹp &lt;b&gt;lắm&lt;/b&gt;', false)->assertSee('5,0');

        $this->delete("/admin/danh-gia/$review->id");
        $this->assertDatabaseCount('reviews', 0);
    }
}
