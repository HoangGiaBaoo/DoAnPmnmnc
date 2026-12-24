<?php

namespace Tests\Feature;

use App\Models\CartItem;
use App\Models\ProductVariant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CartTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    private ProductVariant $variant;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
        $this->variant = ProductVariant::factory()->create(['stock' => 3]);
    }

    private function add(int $quantity, array $more = [])
    {
        return $this->actingAs($this->user)->post('/gio-hang', ['product_variant_id' => $this->variant->id, 'quantity' => $quantity, ...$more]);
    }

    public function test_guest_must_login_to_use_cart(): void
    {
        $this->get('/gio-hang')->assertRedirect('/dang-nhap');
        $this->post('/gio-hang', ['product_variant_id' => $this->variant->id, 'quantity' => 1])->assertRedirect('/dang-nhap');
        $this->assertDatabaseCount('cart_items', 0);
    }

    public function test_adding_same_variant_twice_merges_into_one_line(): void
    {
        $this->add(1)->assertSessionHas('success');
        $this->add(2);

        $this->assertSame(3, CartItem::sole()->quantity);
        $this->get('/gio-hang')->assertOk()->assertSee('600.000đ');
    }

    public function test_quantity_cannot_exceed_stock(): void
    {
        $this->add(4)->assertSessionHas('error');
        $this->assertDatabaseCount('cart_items', 0);

        $this->add(2);
        $this->add(2)->assertSessionHas('error', 'Chỉ còn 3 sản phẩm, trong giỏ của bạn đã có 2.');
        $item = CartItem::sole();
        $this->put("/gio-hang/$item->id", ['quantity' => 4])->assertSessionHas('error');
        $this->assertSame(2, $item->fresh()->quantity);
    }

    public function test_invalid_quantity_is_rejected(): void
    {
        foreach ([0, -1, 'abc', 100] as $quantity) {
            $this->actingAs($this->user)->post('/gio-hang', ['product_variant_id' => $this->variant->id, 'quantity' => $quantity])
                ->assertSessionHasErrors('quantity');
        }
        $this->post('/gio-hang', ['product_variant_id' => 999, 'quantity' => 1])->assertSessionHas('error');
    }

    public function test_hidden_product_cannot_be_added_and_blocks_checkout(): void
    {
        $this->add(1);
        $this->variant->product->update(['is_active' => false]);

        $this->add(1)->assertSessionHas('error');
        $this->get('/gio-hang')->assertOk()->assertSee('Sản phẩm đã ngừng bán');
        $this->get('/thanh-toan')->assertRedirect('/gio-hang');

        $this->variant->product->delete();
        $this->get('/gio-hang')->assertOk()->assertSee('Sản phẩm đã ngừng bán');
    }

    public function test_other_customers_cart_line_is_not_found(): void
    {
        $this->add(1);
        $item = CartItem::sole();

        $this->flushSession();   // người khác, trình duyệt khác
        $this->actingAs(User::factory()->create());
        $this->put("/gio-hang/$item->id", ['quantity' => 2])->assertNotFound();
        $this->delete("/gio-hang/$item->id")->assertNotFound();
        $this->assertSame(1, $item->fresh()->quantity);

        $this->flushSession();
        $this->actingAs($this->user)->delete("/gio-hang/$item->id")->assertRedirect('/gio-hang');
        $this->assertDatabaseCount('cart_items', 0);
    }
}
