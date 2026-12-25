<?php

namespace Tests\Feature\Admin;

use App\Models\Category;
use App\Models\Collection;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\User;
use App\Support\HtmlCleaner;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::factory()->admin()->create());
    }

    /** @return array<string, mixed> */
    private function form(array $override = []): array
    {
        return [
            'code' => 'sp-001', 'name' => 'Áo Gile Len', 'original_price' => 500_000, 'sale_price' => 400_000, 'is_active' => 1,
            'category_id' => Category::firstOrCreate(['slug' => 'ao-len'], ['name' => 'Áo Len'])->id,
            'description' => '<p onclick="x()">Mềm</p><script>alert(1)</script>',
            'images' => ['https://example.com/1.jpg', '', 'https://example.com/2.jpg'], 'main_image' => 2,
            'variants' => [
                ['sku' => '', 'color' => 'Đen', 'size' => 'M', 'extra_price' => 0, 'stock' => 5, 'is_active' => 1],
                ['sku' => 'RIENG-1', 'color' => 'Đen', 'size' => 'XL', 'extra_price' => 20_000, 'stock' => 3, 'is_active' => 1],
                ['sku' => '', 'color' => '', 'size' => 'M', 'extra_price' => 0, 'stock' => 0],
            ], ...$override,
        ];
    }

    public function test_admin_creates_product_with_images_variants_and_collections(): void
    {
        $collection = Collection::create(['name' => 'Đồ Thu Đông', 'slug' => 'do-thu-dong']);

        $this->post('/admin/san-pham', $this->form(['collections' => [$collection->id]]))->assertSessionHasNoErrors()->assertRedirect('/admin/san-pham');

        $product = Product::sole();
        $this->assertSame(['SP-001', 'ao-gile-len'], [$product->code, $product->slug]);
        $this->assertSame('https://example.com/2.jpg', $product->mainImage->url);
        $this->assertSame(2, $product->images()->count());
        $this->assertSame(['SP-001-DEN-M', 'RIENG-1'], $product->variants()->reorder('id')->pluck('sku')->all());
        $this->assertSame('<p>Mềm</p>', $product->description);
        $this->assertSame(1, $product->collections()->count());

        auth()->logout();   // xem như khách, quản trị viên không vào được cửa hàng
        $this->get('/san-pham/ao-gile-len')->assertOk()->assertSee('400.000đ');
    }

    public function test_invalid_product_is_rejected_with_clear_messages(): void
    {
        Product::factory()->create(['code' => 'TRUNG']);
        ProductVariant::factory()->create(['sku' => 'DACO']);

        $row = $this->form()['variants'][0];
        foreach ([
            [['code' => 'trung'], 'code'], [['code' => ''], 'code'], [['name' => ''], 'name'], [['category_id' => 999], 'category_id'],
            [['sale_price' => 600_000], 'sale_price'], [['original_price' => -1], 'original_price'], [['original_price' => 'abc'], 'original_price'],
            [['images' => ['', '']], 'images'], [['images' => ['javascript:alert(1)']], 'images.0'],
            [['variants' => []], 'variants'], [['variants' => [$row, $row]], 'variants.1.color'],
            [['variants' => [[...$row, 'sku' => 'DACO']]], 'variants.0.sku'], [['variants' => [[...$row, 'stock' => -1]]], 'variants.0.stock'],
            [['variants' => [[...$row, 'size' => 'KHONGLO']]], 'variants.0.size'],
        ] as [$override, $field]) {
            $this->post('/admin/san-pham', $this->form($override))->assertSessionHasErrors($field);
        }
        $this->assertDatabaseCount('products', 2);

        $this->from('/admin/san-pham/create')->followingRedirects()->post('/admin/san-pham', $this->form(['sale_price' => 600_000]))
            ->assertSee('Giá bán không được lớn hơn giá gốc.')->assertSee('Áo Gile Len')->assertSee('RIENG-1');
    }

    public function test_editing_stock_keeps_sales_made_while_form_was_open(): void
    {
        $variant = ProductVariant::factory()->create(['stock' => 10]);
        $product = $variant->product;
        $this->get("/admin/san-pham/$product->id/edit")->assertOk();
        $variant->decrement('stock', 3);   // khách mua 3 cái trong lúc quản trị đang sửa

        $row = ['id' => $variant->id, 'color' => 'Đen', 'size' => 'M', 'extra_price' => 0, 'old_stock' => 10, 'is_active' => 1];
        $this->put("/admin/san-pham/$product->id", $this->form(['variants' => [[...$row, 'stock' => 15]]]))->assertSessionHasNoErrors();
        $this->assertSame(12, $variant->fresh()->stock);

        $this->put("/admin/san-pham/$product->id", $this->form(['variants' => [[...$row, 'old_stock' => 20, 'stock' => 0]]]))
            ->assertSessionHasErrors('variants.0.stock');
        $this->assertSame(12, $variant->fresh()->stock);
    }

    public function test_variant_of_another_product_cannot_be_hijacked(): void
    {
        $other = ProductVariant::factory()->create();
        $product = ProductVariant::factory()->create()->product;

        $this->put("/admin/san-pham/$product->id", $this->form(['variants' => [
            ['id' => $other->id, 'color' => 'Đỏ', 'size' => 'S', 'extra_price' => 0, 'stock' => 99, 'is_active' => 1],
        ]]))->assertSessionHasErrors('variants.0.id');
        $this->assertSame(10, $other->fresh()->stock);
    }

    public function test_deleted_product_disappears_from_shop_and_can_be_restored(): void
    {
        $product = ProductVariant::factory()->create()->product;

        $this->delete("/admin/san-pham/$product->id")->assertSessionHas('success');
        $this->get("/san-pham/$product->slug")->assertNotFound();
        $this->get('/admin/san-pham?status=deleted')->assertOk()->assertSee($product->name);

        $this->put("/admin/san-pham/$product->id/khoi-phuc")->assertSessionHas('success');
        auth()->logout();
        $this->get("/san-pham/$product->slug")->assertOk();
    }

    public function test_description_cleaner_leaves_only_safe_tags(): void
    {
        $this->assertSame("<p>dòng 1<br>\ndòng 2</p>", HtmlCleaner::clean("dòng 1\ndòng 2"));
        $this->assertSame('<ul><li>A &amp; B</li></ul>', HtmlCleaner::clean('<ul class="x"><li>A &amp; B</li></ul>'));
        $this->assertNull(HtmlCleaner::clean('  '));

        foreach (['<img src=x onerror=alert(1)>', '<p onclick=alert(1)', '<a href="javascript:alert(1)">x</a>', '<svg/onload=alert(1)>', '<scr<script>ipt>alert(1)</script>'] as $attack) {
            $clean = HtmlCleaner::clean($attack);
            $this->assertDoesNotMatchRegularExpression('/<(?!\/?(p|br|strong|b|em|i|u|ul|ol|li|h3|h4)>)/i', $clean, $attack);
        }
    }
}
