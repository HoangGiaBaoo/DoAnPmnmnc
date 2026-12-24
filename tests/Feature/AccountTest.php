<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AccountTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_updates_profile_but_not_email_or_role(): void
    {
        $user = User::factory()->create(['email' => 'cu@example.com']);

        $this->actingAs($user)->put('/tai-khoan', [
            'name' => 'Tên Mới', 'phone' => '0987654321', 'address' => 'Hà Nội', 'gender' => 'female', 'birthday' => '1999-05-05',
            'email' => 'moi@example.com', 'role' => 'admin', 'is_active' => 0,
        ])->assertRedirect('/tai-khoan');

        $user->refresh();
        $this->assertSame('Tên Mới', $user->name);
        $this->assertSame('cu@example.com', $user->email);
        $this->assertFalse($user->isAdmin());
        $this->assertTrue($user->is_active);
        $this->get('/tai-khoan')->assertOk()->assertSee('05/05/1999')->assertSee('Nữ');
    }

    public function test_profile_shows_errors_and_keeps_input(): void
    {
        $this->actingAs(User::factory()->create())->from('/tai-khoan')
            ->followingRedirects()->put('/tai-khoan', ['name' => 'Tên Đang Gõ', 'phone' => 'abc'])
            ->assertSee('Số điện thoại phải có 10–11 chữ số')->assertSee('Tên Đang Gõ');
    }

    public function test_password_change_requires_current_password(): void
    {
        $user = User::factory()->create(['password' => 'matkhau1']);
        $new = ['password' => 'moi12345', 'password_confirmation' => 'moi12345'];

        $this->actingAs($user)->get('/tai-khoan/mat-khau')->assertOk();
        $this->put('/tai-khoan/mat-khau', ['current_password' => 'sai', ...$new])
            ->assertSessionHasErrors(['current_password' => 'Mật khẩu hiện tại không đúng.']);
        $this->put('/tai-khoan/mat-khau', ['current_password' => 'matkhau1', ...$new])->assertSessionHasNoErrors();
        $this->assertTrue(Hash::check('moi12345', $user->fresh()->password));
    }
}
