<?php

namespace Tests\Feature\Admin;

use App\Models\Banner;
use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class HomeImageTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
        $this->actingAs(User::factory()->admin()->create());
    }

    /** Tệp thật trên đĩa: UploadedFile::fake() đoán loại tệp theo tên nên không thử được tệp đội lốt ảnh. */
    private function upload(string $name, string $content): UploadedFile
    {
        $path = tempnam(sys_get_temp_dir(), 'anh');
        file_put_contents($path, $content);

        return new UploadedFile($path, $name, test: true);
    }

    /** Ảnh PNG 1x1 hợp lệ. */
    private function png(string $name = 'anh.png'): UploadedFile
    {
        return $this->upload($name, base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg=='));
    }

    private function assertStored(string $image): void
    {
        $this->assertStringStartsWith('storage/', $image);
        Storage::disk('public')->assertExists(substr($image, 8));
    }

    public function test_home_page_shows_banners_in_chosen_order(): void
    {
        $this->assertSame(4, Banner::count());   // migration đưa sẵn 4 ảnh cũ vào
        $last = Banner::ordered()->get()->last();
        $this->put("/admin/anh-trang-chu/banner/$last->id", ['sort_order' => 1])->assertSessionHasNoErrors();
        Banner::whereKeyNot($last->id)->increment('sort_order');

        auth()->logout();
        $this->get('/')->assertSeeInOrder(['slide_4_img.jpg', 'slide_1_img.jpg', 'slide_2_img.jpg', 'slide_3_img.jpg']);
    }

    public function test_admin_adds_replaces_and_deletes_banner(): void
    {
        $this->post('/admin/anh-trang-chu/banner', ['image' => $this->png()])->assertRedirect('/admin/anh-trang-chu')->assertSessionHas('success');
        $banner = Banner::latest('id')->first();
        $this->assertSame(5, $banner->sort_order);
        $this->assertStored($first = $banner->image);
        $this->assertStringEndsWith('.png', $first);

        $this->put("/admin/anh-trang-chu/banner/$banner->id", ['image' => $this->png(), 'sort_order' => 2])->assertSessionHasNoErrors();
        $this->assertStored($second = $banner->fresh()->image);
        Storage::disk('public')->assertMissing(substr($first, 8));

        $this->delete("/admin/anh-trang-chu/banner/$banner->id")->assertSessionHas('success');
        Storage::disk('public')->assertMissing(substr($second, 8));
        $this->assertSame(4, Banner::count());
    }

    public function test_last_banner_cannot_be_deleted(): void
    {
        $banner = Banner::first();
        Banner::whereKeyNot($banner->id)->delete();

        $this->delete("/admin/anh-trang-chu/banner/$banner->id")->assertSessionHas('error');
        $this->assertSame(1, Banner::count());
    }

    public function test_category_appears_on_home_page_only_while_it_has_an_image(): void
    {
        $category = Category::create(['name' => 'Áo Khoác', 'slug' => 'ao-khoac']);
        $url = "/admin/anh-trang-chu/danh-muc/$category->id";

        $this->put($url)->assertSessionHasErrors(['image' => 'Vui lòng chọn ảnh.']);
        $this->put($url, ['image' => $this->png()])->assertRedirect('/admin/anh-trang-chu')->assertSessionHas('success');
        $this->assertStored($image = $category->fresh()->image);
        $this->get('/admin/anh-trang-chu')->assertOk()->assertSee($image);
        auth()->logout();
        $this->get('/')->assertSee($image);

        $this->flushSession();
        $this->actingAs(User::factory()->admin()->create())->delete($url)->assertSessionHas('success');
        Storage::disk('public')->assertMissing(substr($image, 8));
        auth()->logout();
        $this->get('/')->assertDontSee('category-card');
    }

    public function test_images_shipped_with_the_code_are_never_deleted(): void
    {
        $category = Category::create(['name' => 'Áo Khoác', 'slug' => 'ao-khoac', 'image' => 'assets/img/home_category_1_img.jpg']);

        $this->put("/admin/anh-trang-chu/danh-muc/$category->id", ['image' => $this->png()])->assertSessionHasNoErrors();
        $this->assertFileExists(public_path('assets/img/home_category_1_img.jpg'));
    }

    public function test_only_real_images_within_size_limit_are_accepted(): void
    {
        $url = '/admin/anh-trang-chu/banner';
        $this->post($url)->assertSessionHasErrors(['image' => 'Vui lòng chọn ảnh.']);
        $this->post($url, ['image' => UploadedFile::fake()->create('to.jpg', 6000, 'image/jpeg')])->assertSessionHasErrors('image');

        // Mã PHP hoặc SVG có script đội lốt đuôi ảnh
        foreach (['<?php system($_GET["c"]);', '<svg xmlns="http://www.w3.org/2000/svg" onload="alert(1)"/>'] as $attack) {
            $this->post($url, ['image' => $this->upload('anh.jpg', $attack)])->assertSessionHasErrors('image');
        }
        // Ảnh thật nhưng đặt đuôi .php
        $this->post($url, ['image' => $this->png('shell.php')])->assertSessionHasErrors('image');

        $this->assertSame([], Storage::disk('public')->allFiles());
        $this->assertSame(4, Banner::count());
    }
}
