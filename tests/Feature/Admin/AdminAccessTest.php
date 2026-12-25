<?php

namespace Tests\Feature\Admin;

use App\Models\ProductVariant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class AdminAccessTest extends TestCase
{
    use RefreshDatabase;

    /** Quét mọi route admin.* nên trang thêm sau này quên bảo vệ là test đỏ ngay. */
    public function test_every_admin_route_requires_an_admin(): void
    {
        $routes = collect(Route::getRoutes()->getRoutesByName())->filter(fn ($route, $name) => str_starts_with($name, 'admin.'));
        $this->assertGreaterThan(5, $routes->count());

        foreach ($routes as $name => $route) {
            $middleware = $route->gatherMiddleware();
            $this->assertContains('auth', $middleware, $name);
            $this->assertContains('admin', $middleware, $name);
        }
    }

    /** Quét mọi route còn lại: trang cửa hàng thêm sau này quên chặn quản trị viên là test đỏ ngay. */
    public function test_every_shop_route_keeps_admins_out(): void
    {
        $shared = ['logout', 'account.password', 'account.password.update'];
        $routes = collect(Route::getRoutes()->getRoutesByName())
            ->filter(fn ($route) => in_array('web', $route->gatherMiddleware(), true))
            ->reject(fn ($route, $name) => str_starts_with($name, 'admin.') || in_array($name, $shared, true));
        $this->assertGreaterThan(20, $routes->count());

        foreach ($routes as $name => $route) {
            $this->assertContains('not-admin', $route->gatherMiddleware(), $name);
        }
    }

    public function test_admin_cannot_browse_or_buy(): void
    {
        $variant = ProductVariant::factory()->create();
        $admin = User::factory()->admin()->create();
        $this->actingAs($admin);

        foreach (['/', '/san-pham', "/san-pham/{$variant->product->slug}", '/gio-hang', '/thanh-toan', '/don-hang', '/tai-khoan'] as $url) {
            $this->get($url)->assertRedirect('/admin');
        }
        $this->post('/gio-hang', ['product_variant_id' => $variant->id, 'quantity' => 1])->assertForbidden();
        $this->post('/thanh-toan')->assertForbidden();
        $this->postJson('/tin-nhan', ['body' => 'Xin chào'])->assertForbidden();
        $this->assertDatabaseCount('cart_items', 0);
    }

    public function test_admin_can_still_change_password_and_log_out(): void
    {
        $this->actingAs(User::factory()->admin()->create(['password' => 'matkhau1']));

        $this->get('/tai-khoan/mat-khau')->assertOk()->assertSee('Menu quản trị');
        $this->put('/tai-khoan/mat-khau', ['current_password' => 'matkhau1', 'password' => 'matkhau2', 'password_confirmation' => 'matkhau2'])
            ->assertSessionHas('success');
        $this->post('/dang-xuat')->assertRedirect('/');
        $this->get('/')->assertOk();
    }

    public function test_guest_is_sent_to_login_and_customer_gets_403(): void
    {
        $this->get('/admin')->assertRedirect('/dang-nhap');
        $this->actingAs(User::factory()->create())->get('/admin')->assertForbidden();
        $this->get('/admin/danh-muc')->assertForbidden();
        $this->post('/admin/danh-muc', ['name' => 'X'])->assertForbidden();
    }

    public function test_admin_lands_on_dashboard_after_login(): void
    {
        $admin = User::factory()->admin()->create(['password' => 'matkhau1']);

        $this->post('/dang-nhap', ['email' => $admin->email, 'password' => 'matkhau1'])->assertRedirect('/admin');
        $this->get('/admin')->assertOk()->assertSee('Doanh thu theo tháng');
    }
}
