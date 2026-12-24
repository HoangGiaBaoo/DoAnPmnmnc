<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    /** @return array<string, string> */
    private function form(array $override = []): array
    {
        return [
            'name' => 'Nguyễn Văn An', 'phone' => '0912345678', 'email' => 'an@example.com',
            'gender' => 'male', 'birthday' => '2000-01-01',
            'password' => 'matkhau1', 'password_confirmation' => 'matkhau1', ...$override,
        ];
    }

    public function test_customer_can_register_with_hashed_password(): void
    {
        $this->post('/dang-ky', $this->form())->assertRedirect('/');

        $user = User::sole();
        $this->assertAuthenticatedAs($user);
        $this->assertNotSame('matkhau1', $user->password);
        $this->assertTrue(Hash::check('matkhau1', $user->password));
    }

    public function test_registration_cannot_grant_admin_role(): void
    {
        $this->post('/dang-ky', $this->form(['role' => 'admin']));

        $this->assertFalse(User::sole()->isAdmin());
    }

    public function test_registration_reports_invalid_fields(): void
    {
        User::factory()->create(['email' => 'an@example.com']);

        $this->post('/dang-ky', $this->form())->assertSessionHasErrors(['email' => 'Email đã được sử dụng.']);
        $this->post('/dang-ky', $this->form(['email' => 'sai']))->assertSessionHasErrors(['email' => 'Email không đúng định dạng.']);
        $this->post('/dang-ky', $this->form(['phone' => '123']))->assertSessionHasErrors('phone');
        $this->post('/dang-ky', $this->form(['password_confirmation' => 'khac']))->assertSessionHasErrors('password');
        $this->post('/dang-ky', $this->form(['birthday' => '2999-01-01']))->assertSessionHasErrors('birthday');
        $this->post('/dang-ky', [])->assertSessionHasErrors(['name' => 'Vui lòng nhập họ và tên.', 'phone', 'email', 'password']);
        $this->assertDatabaseCount('users', 1);
    }

    public function test_login_returns_to_the_page_user_wanted(): void
    {
        $user = User::factory()->create(['password' => 'matkhau1']);

        $this->get('/tai-khoan')->assertRedirect('/dang-nhap');
        $this->post('/dang-nhap', ['email' => $user->email, 'password' => 'matkhau1'])->assertRedirect('/tai-khoan');
        $this->post('/dang-xuat')->assertRedirect('/');
        $this->assertGuest();
    }

    public function test_quick_login_stays_on_current_page_and_ignores_return_url(): void
    {
        $user = User::factory()->create(['password' => 'matkhau1']);

        $this->get('/san-pham');
        $this->post('/dang-nhap', ['email' => $user->email, 'password' => 'matkhau1', 'returnUrl' => 'https://evil.example'])
            ->assertRedirect('/san-pham');
    }

    public function test_login_is_locked_after_five_wrong_attempts(): void
    {
        $user = User::factory()->create(['password' => 'matkhau1']);

        foreach (range(1, 5) as $i) {
            $this->post('/dang-nhap', ['email' => $user->email, 'password' => 'sai'])
                ->assertRedirect('/dang-nhap')
                ->assertSessionHasErrors(['email' => 'Email hoặc mật khẩu không chính xác.']);
        }

        $this->post('/dang-nhap', ['email' => $user->email, 'password' => 'matkhau1'])->assertSessionHasErrors('email');
        $this->assertGuest();

        $this->travel(61)->seconds();
        $this->post('/dang-nhap', ['email' => $user->email, 'password' => 'matkhau1']);
        $this->assertAuthenticated();
    }

    public function test_locked_account_cannot_login_and_is_kicked_out(): void
    {
        $user = User::factory()->locked()->create(['password' => 'matkhau1']);
        $this->post('/dang-nhap', ['email' => $user->email, 'password' => 'matkhau1'])->assertSessionHasErrors('email');
        $this->assertGuest();

        $this->actingAs($user)->get('/tai-khoan')->assertRedirect('/dang-nhap');
        $this->assertGuest();
    }

    public function test_password_can_be_reset_by_email_link_only_once(): void
    {
        Notification::fake();
        $user = User::factory()->create();

        $this->post('/quen-mat-khau', ['email' => $user->email])->assertSessionHas('success');
        $token = null;
        Notification::assertSentTo($user, ResetPassword::class, function ($notification) use (&$token) {
            $token = $notification->token;

            return true;
        });

        $this->get("/dat-lai-mat-khau/$token?email=$user->email")->assertOk();
        $data = ['token' => $token, 'email' => $user->email, 'password' => 'moi12345', 'password_confirmation' => 'moi12345'];
        $this->post('/dat-lai-mat-khau', $data)->assertRedirect('/dang-nhap');
        $this->assertTrue(Hash::check('moi12345', $user->fresh()->password));

        $this->post('/dat-lai-mat-khau', $data)->assertSessionHasErrors('email');
    }

    public function test_forgot_password_does_not_reveal_unknown_email(): void
    {
        Notification::fake();

        $this->post('/quen-mat-khau', ['email' => 'khongco@example.com'])->assertSessionHas('success')->assertSessionHasNoErrors();
        Notification::assertNothingSent();
    }
}
