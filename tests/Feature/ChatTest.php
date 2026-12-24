<?php

namespace Tests\Feature;

use App\Models\Message;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ChatTest extends TestCase
{
    use RefreshDatabase;

    private User $customer;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->customer = User::factory()->create();
        $this->admin = User::factory()->admin()->create();
    }

    private function as(User $user): static
    {
        $this->flushSession();

        return $this->actingAs($user);
    }

    public function test_guest_cannot_use_chat(): void
    {
        $this->getJson('/tin-nhan')->assertUnauthorized();
        $this->postJson('/tin-nhan', ['body' => 'Xin chào'])->assertUnauthorized();
        $this->get('/')->assertSee('Vui lòng đăng nhập để trò chuyện');
    }

    public function test_customer_and_any_admin_talk_to_each_other(): void
    {
        $this->as($this->customer)->postJson('/tin-nhan', ['body' => 'Còn size L không?'])->assertCreated()->assertJsonPath('mine', true);

        $other = User::factory()->admin()->create();
        $this->as($other)->get('/admin/tin-nhan')->assertOk()->assertSee($this->customer->name);
        $this->getJson("/admin/tin-nhan/{$this->customer->id}/noi-dung")->assertJsonPath('0.body', 'Còn size L không?')->assertJsonPath('0.mine', false);
        $this->assertNotNull(Message::sole()->read_at);
        $this->postJson("/admin/tin-nhan/{$this->customer->id}", ['body' => 'Dạ còn ạ'])->assertCreated()->assertJsonPath('mine', true);

        $this->as($this->customer)->getJson('/tin-nhan')->assertJsonCount(2)->assertJsonPath('1.body', 'Dạ còn ạ')->assertJsonPath('1.mine', false);
        $this->getJson('/tin-nhan?after='.Message::max('id'))->assertJsonCount(0);
    }

    public function test_customer_sees_only_his_own_conversation(): void
    {
        $this->as($this->customer)->postJson('/tin-nhan', ['body' => 'Bí mật']);

        $stranger = User::factory()->create();
        $this->as($stranger)->getJson("/tin-nhan?customer_id={$this->customer->id}&guestID={$this->customer->id}")->assertJsonCount(0);
        $this->getJson("/admin/tin-nhan/{$this->customer->id}/noi-dung")->assertForbidden();
        $this->postJson('/tin-nhan', ['body' => 'Mạo danh', 'customer_id' => $this->customer->id]);
        $this->assertSame($stranger->id, Message::latest('id')->first()->customer_id);
    }

    public function test_empty_or_long_message_is_rejected(): void
    {
        $this->as($this->customer)->postJson('/tin-nhan', ['body' => '   '])->assertUnprocessable()->assertJsonValidationErrors('body');
        $this->postJson('/tin-nhan', ['body' => str_repeat('a', 1001)])->assertUnprocessable();
        $this->assertDatabaseCount('messages', 0);
    }
}
