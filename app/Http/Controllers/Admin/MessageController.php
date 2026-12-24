<?php

namespace App\Http\Controllers\Admin;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\ChatService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MessageController extends Controller
{
    public function index(?User $customer = null): View
    {
        abort_if($customer?->isAdmin(), 404);

        return view('admin.messages.index', [
            'current' => $customer,
            // Khách có tin chưa đọc đứng trước, rồi tới cuộc trò chuyện mới nhất.
            'customers' => User::where('role', UserRole::Customer)->whereHas('messages')
                ->withMax('messages as last_message_at', 'created_at')
                ->withCount(['messages as unread_count' => fn ($query) => $query->fromCustomer()->whereNull('read_at')])
                ->orderByDesc('unread_count')->orderByDesc('last_message_at')->limit(100)->get(),
        ]);
    }

    public function messages(Request $request, User $customer, ChatService $chat): JsonResponse
    {
        abort_if($customer->isAdmin(), 404);

        return response()->json($chat->read($customer, asAdmin: true, afterId: $request->integer('after')));
    }

    public function store(Request $request, User $customer, ChatService $chat): JsonResponse
    {
        abort_if($customer->isAdmin(), 404);
        $data = $request->validate(['body' => ['required', 'string', 'max:1000']], attributes: ['body' => 'nội dung']);

        return response()->json($chat->send($customer, $request->user(), $data['body']), 201);
    }
}
