<?php

namespace Tests\Feature\Admin;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CategoryManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::factory()->admin()->create());
    }

    public function test_admin_creates_and_updates_category(): void
    {
        $root = Category::create(['name' => 'Áo', 'slug' => 'ao']);

        $this->post('/admin/danh-muc', ['name' => 'Áo Gile', 'parent_id' => $root->id, 'sort_order' => 3])->assertRedirect('/admin/danh-muc');
        $category = Category::firstWhere('slug', 'ao-gile');
        $this->assertSame($root->id, $category->parent_id);

        $this->put("/admin/danh-muc/$category->id", ['name' => 'Áo Gi-lê', 'parent_id' => '', 'sort_order' => 1])->assertSessionHasNoErrors();
        $this->assertSame(['Áo Gi-lê', 'ao-gile', null], [$category->fresh()->name, $category->fresh()->slug, $category->fresh()->parent_id]);
        $this->get('/admin/danh-muc')->assertSee('Áo Gi-lê');
    }

    public function test_invalid_category_is_rejected(): void
    {
        $root = Category::create(['name' => 'Áo', 'slug' => 'ao']);
        $child = Category::create(['name' => 'Polo', 'slug' => 'polo', 'parent_id' => $root->id]);

        $this->post('/admin/danh-muc', ['name' => 'Áo', 'sort_order' => 0])->assertSessionHasErrors(['name' => 'Tên danh mục đã được sử dụng.']);
        $this->post('/admin/danh-muc', ['name' => '', 'sort_order' => 'a'])->assertSessionHasErrors(['name', 'sort_order']);
        $this->post('/admin/danh-muc', ['name' => 'Cấp ba', 'parent_id' => $child->id, 'sort_order' => 0])->assertSessionHasErrors('parent_id');
        $this->post('/admin/danh-muc', ['name' => 'Ảnh lạ', 'image' => 'javascript:alert(1)', 'sort_order' => 0])->assertSessionHasErrors('image');
        $this->put("/admin/danh-muc/$root->id", ['name' => 'Áo', 'parent_id' => $root->id, 'sort_order' => 0])->assertSessionHasErrors('parent_id');
    }

    public function test_category_in_use_cannot_be_deleted(): void
    {
        $product = Product::factory()->create();
        $empty = Category::create(['name' => 'Trống', 'slug' => 'trong']);
        $product->delete();   // xóa mềm vẫn còn tham chiếu tới danh mục

        $this->delete("/admin/danh-muc/$product->category_id")->assertSessionHas('error');
        $this->delete("/admin/danh-muc/$empty->id")->assertSessionHas('success');
        $this->assertDatabaseCount('categories', 1);
    }
}
