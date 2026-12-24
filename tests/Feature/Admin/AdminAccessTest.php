<?php

namespace Tests\Feature\Admin;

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
