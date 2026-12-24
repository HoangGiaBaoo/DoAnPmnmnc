<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserManagementTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private User $customer;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::factory()->admin()->create();
        $this->customer = User::factory()->create(['name' => 'Lê Cường', 'phone' => '0987654321']);
        $this->actingAs($this->admin);
    }

    private function save(User $user, array $override = [])
    {
        return $this->put("/admin/nguoi-dung/$user->id", ['name' => $user->name, 'phone' => '0912345678', 'role' => $user->role->value, 'is_active' => 1, ...$override]);
    }

    public function test_admin_locks_customer_and_customer_is_kicked_out(): void
    {
        $this->save($this->customer, ['is_active' => 0])->assertSessionHas('success');
        $this->assertFalse($this->customer->fresh()->is_active);

        $this->flushSession();
        $this->actingAs($this->customer->fresh())->get('/tai-khoan')->assertRedirect('/dang-nhap');
    }

    public function test_admin_can_promote_but_not_demote_or_lock_himself(): void
    {
        $this->save($this->customer, ['role' => 'admin']);
        $this->assertTrue($this->customer->fresh()->isAdmin());

        $this->save($this->admin, ['role' => 'customer'])->assertSessionHas('error');
        $this->save($this->admin, ['is_active' => 0])->assertSessionHas('error');
        $this->assertTrue($this->admin->fresh()->isAdmin());
        $this->assertTrue($this->admin->fresh()->is_active);
    }

    public function test_invalid_update_is_rejected(): void
    {
        $this->save($this->customer, ['name' => '', 'phone' => 'abc', 'role' => 'vua'])->assertSessionHasErrors(['name', 'phone', 'role']);
    }

    public function test_users_can_be_searched(): void
    {
        $this->get('/admin/nguoi-dung?keyword=0987654321')->assertOk()->assertSee('Lê Cường')->assertDontSee($this->admin->email);
        $this->get('/admin/nguoi-dung?status=locked')->assertSee('Không tìm thấy người dùng');
        $this->get("/admin/nguoi-dung/{$this->customer->id}")->assertOk()->assertSee('Chưa có đơn hàng nào.');
        $this->get('/admin/nguoi-dung/9999')->assertNotFound();
    }
}
