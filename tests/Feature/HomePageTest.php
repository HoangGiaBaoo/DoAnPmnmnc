<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Collection;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomePageTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_works_with_empty_database(): void
    {
        $this->get('/')->assertOk();
    }

    public function test_home_page_shows_menu_sale_and_collection_products(): void
    {
        $parent = Category::create(['name' => 'Áo Thu', 'slug' => 'ao-thu']);
        Category::create(['name' => 'Áo Polo', 'slug' => 'ao-polo', 'parent_id' => $parent->id]);
        $product = ProductVariant::factory()->create()->product;
        $hidden = Product::factory()->create(['is_active' => false]);
        $collection = Collection::create(['name' => 'Đồ Thu Đông', 'slug' => 'do-thu-dong']);
        $collection->products()->attach([$product->id, $hidden->id]);

        $this->get('/')->assertOk()
            ->assertSee('Áo Polo')
            ->assertSee('Đồ Thu Đông')
            ->assertSee($product->name)
            ->assertDontSee($hidden->name);
    }

    public function test_newsletter_rejects_invalid_and_duplicate_email(): void
    {
        $this->post('/nhan-tin', ['newsletter_email' => 'khong-phai-email'])->assertSessionHasErrors('newsletter_email');
        $this->post('/nhan-tin', ['newsletter_email' => 'a@example.com'])->assertSessionHas('success');
        $this->post('/nhan-tin', ['newsletter_email' => 'a@example.com'])->assertSessionHasErrors('newsletter_email');

        $this->assertDatabaseCount('newsletter_subscribers', 1);
    }
}
