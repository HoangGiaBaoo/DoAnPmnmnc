<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductListTest extends TestCase
{
    use RefreshDatabase;

    /** @param array<int, array{0: string, 1: string, 2?: int}> $variants */
    private function product(string $name, int $price, array $variants = [['Đen', 'M']]): Product
    {
        $product = Product::factory()->create(['name' => $name, 'original_price' => $price, 'sale_price' => $price]);
        foreach ($variants as $variant) {
            ProductVariant::factory()->for($product)->create([
                'color' => $variant[0], 'size' => $variant[1], 'stock' => $variant[2] ?? 10,
            ]);
        }

        return $product;
    }

    public function test_price_color_and_size_filters_combine(): void
    {
        $this->product('Ao dung', 200_000, [['Đen', 'M'], ['Trắng', 'L']]);
        $this->product('Ao dat', 900_000, [['Đen', 'M']]);
        $this->product('Ao khac mau', 200_000, [['Trắng', 'M']]);
        // Có màu Đen và có size M nhưng không có biến thể Đen + M.
        $this->product('Ao lech bien the', 200_000, [['Đen', 'L'], ['Trắng', 'M']]);
        $this->product('Ao het hang', 200_000, [['Đen', 'M', 0]]);

        $this->get('/san-pham?max_price=500000&color=Đen&size=M')->assertOk()
            ->assertSee('Ao dung')
            ->assertDontSee('Ao dat')
            ->assertDontSee('Ao khac mau')
            ->assertDontSee('Ao lech bien the')
            ->assertDontSee('Ao het hang');
    }

    public function test_each_active_filter_has_a_link_that_removes_only_itself(): void
    {
        $this->product('Ao dung', 200_000, [['Đen', 'M']]);

        $this->get('/san-pham?max_price=500000&color=Đen&size=M&page=1')->assertOk()
            ->assertSee('san-pham?max_price=500000&amp;color=%C4%90en" class="active-filter" data-clear="size"', false)
            ->assertSee('san-pham?color=%C4%90en&amp;size=M" class="active-filter" data-clear="max_price"', false);
        $this->get('/san-pham')->assertOk()->assertDontSee('class="active-filter"', false);
    }

    public function test_filter_lists_colors_with_most_products_first(): void
    {
        // Áo có hai size cùng màu Be chỉ tính là một sản phẩm.
        $this->product('Ao mot', 200_000, [['Be', 'M'], ['Be', 'L'], ['Đen', 'M']]);
        $this->product('Ao hai', 200_000, [['Đen', 'M']]);

        $this->get('/san-pham')->assertSeeInOrder(['value="Đen"', 'value="Be"'], false);
    }

    public function test_sorting_by_price(): void
    {
        $this->product('San pham B', 500_000);
        $this->product('San pham A', 100_000);

        $this->get('/san-pham?sort=price_asc')->assertSeeInOrder(['San pham A', 'San pham B']);
        $this->get('/san-pham?sort=price_desc')->assertSeeInOrder(['San pham B', 'San pham A']);
    }

    public function test_invalid_filter_values_are_ignored(): void
    {
        $this->product('Ao polo', 200_000);

        foreach (['sort=password', 'max_price=abc', 'color[]=x', 'q[]=x', 'page=-1', 'q=%E1o', 'color=%E1', "sort=price_asc'--"] as $query) {
            $this->get("/san-pham?$query")->assertOk()->assertSee('Ao polo');
        }
    }

    public function test_parent_category_includes_products_of_children(): void
    {
        $parent = Category::create(['name' => 'Ao thu', 'slug' => 'ao-thu']);
        $child = Category::create(['name' => 'Ao polo', 'slug' => 'ao-polo', 'parent_id' => $parent->id]);
        $this->product('Polo den', 200_000)->update(['category_id' => $child->id]);
        $this->product('Quan jean', 200_000);

        $this->get('/danh-muc/ao-thu')->assertOk()->assertSee('Polo den')->assertDontSee('Quan jean');
        $this->get('/danh-muc/khong-co')->assertNotFound();
    }

    public function test_search_matches_words_and_escapes_wildcards(): void
    {
        $this->product('Áo khoác dạ dài', 200_000);
        $this->product('Quần kaki', 200_000);

        // SQLite chỉ gộp hoa/thường cho chữ không dấu nên ở đây gõ đúng hoa thường; MySQL gộp cả chữ có dấu.
        $this->get('/san-pham?q='.urlencode('Áo dài'))->assertSee('Áo khoác dạ dài')->assertDontSee('Quần kaki</div>', false);
        $this->get('/san-pham?q=%25')->assertSee('Không tìm thấy sản phẩm');
        $this->get('/san-pham?q='.urlencode('<script>alert(1)</script>'))->assertDontSee('<script>alert(1)</script>', false);
    }

    public function test_search_suggestions_return_four_items_and_total(): void
    {
        foreach (range(1, 6) as $i) {
            $this->product("Polo $i", 200_000);
        }

        $this->getJson('/tim-kiem/goi-y?q=polo')->assertOk()
            ->assertJsonPath('total', 6)->assertJsonCount(4, 'products')
            ->assertJsonPath('products.0.price', '200.000đ');
        $this->getJson('/tim-kiem/goi-y')->assertJsonPath('total', 0);
    }

    public function test_list_is_paginated_and_keeps_filters(): void
    {
        config(['shop.products_per_page' => 2]);
        foreach (range(1, 3) as $i) {
            $this->product("Polo $i", 200_000);
        }

        $this->get('/san-pham?sort=name_asc')->assertSee('Polo 1')->assertDontSee('Polo 3')->assertSee('sort=name_asc&amp;page=2', false);
        $this->get('/san-pham?sort=name_asc&page=2')->assertSee('Polo 3')->assertDontSee('Polo 1');
    }

    public function test_product_detail_shows_product_and_hides_inactive_ones(): void
    {
        $product = $this->product('Ao polo den', 200_000);
        $hidden = $this->product('Ao an', 200_000);
        $hidden->update(['is_active' => false]);
        $deleted = $this->product('Ao da xoa', 200_000);
        $deleted->delete();

        $this->get("/san-pham/$product->slug")->assertOk()->assertSee('Ao polo den')->assertSee('200.000đ');
        $this->get("/san-pham/$hidden->slug")->assertNotFound();
        $this->get("/san-pham/$deleted->slug")->assertNotFound();
        $this->get('/san-pham/khong-ton-tai')->assertNotFound();
    }
}
