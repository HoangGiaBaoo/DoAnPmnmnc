<?php

namespace App\Services;

use App\Models\Message;
use App\Models\User;

/** Mỗi khách có một cuộc trò chuyện với cửa hàng; quản trị viên nào cũng trả lời được. */
class ChatService
{
    /**
     * Tin nhắn mới hơn $afterId, đồng thời đánh dấu đã đọc các tin do phía bên kia gửi.
     *
     * @return array<int, array{id: int, body: string, mine: bool, time: string}>
     */
    public function read(User $customer, bool $asAdmin, int $afterId = 0): array
    {
        $unread = $customer->messages()->whereNull('read_at');
        ($asAdmin ? $unread->fromCustomer() : $unread->fromAdmin())->update(['read_at' => now()]);

        // Lấy 100 tin mới nhất rồi đảo lại cho đúng thứ tự thời gian.
        return $customer->messages()->where('id', '>', $afterId)->latest('id')->limit(100)->get()->reverse()
            ->map(fn (Message $message) => $this->format($message, $asAdmin))->values()->all();
    }

    /** @return array{id: int, body: string, mine: bool, time: string} */
    public function send(User $customer, User $sender, string $body): array
    {
        $message = $customer->messages()->create(['sender_id' => $sender->id, 'body' => $body]);

        return $this->format($message, $sender->isNot($customer));
    }

    private function format(Message $message, bool $asAdmin): array
    {
        return [
            'id' => $message->id,
            'body' => $message->body,
            'mine' => $message->isFromCustomer() !== $asAdmin,
            'time' => $message->created_at->format($message->created_at->isToday() ? 'H:i' : 'd/m H:i'),
        ];
    }
}
