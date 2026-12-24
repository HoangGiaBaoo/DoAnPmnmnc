<?php

namespace App\Http\Controllers;

use App\Services\ChatService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/** Khung chat ở góc màn hình. Khách chỉ đọc và ghi vào cuộc trò chuyện của chính mình, không nhận id từ trình duyệt. */
class ChatController extends Controller
{
    public function index(Request $request, ChatService $chat): JsonResponse
    {
        return response()->json($chat->read($request->user(), asAdmin: false, afterId: $request->integer('after')));
    }

    public function store(Request $request, ChatService $chat): JsonResponse
    {
        abort_if($request->user()->isAdmin(), 403);
        $data = $request->validate(['body' => ['required', 'string', 'max:1000']], attributes: ['body' => 'nội dung']);

        return response()->json($chat->send($request->user(), $request->user(), $data['body']), 201);
    }
}
