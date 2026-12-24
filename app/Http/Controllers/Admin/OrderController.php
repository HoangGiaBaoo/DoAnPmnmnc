<?php

namespace App\Http\Controllers\Admin;

use App\Enums\OrderStatus;
use App\Exceptions\OrderException;
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\OrderService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $keyword = trim($request->string('keyword')->limit(100, ''));
        $status = $request->enum('status', OrderStatus::class);
        $like = '%'.addcslashes(ltrim($keyword, '#'), '%_\\').'%';

        return view('admin.orders.index', [
            'keyword' => $keyword,
            'status' => $status,
            'orders' => Order::query()
                ->when($status, fn ($query) => $query->where('status', $status))
                ->when($keyword !== '', fn ($query) => $query->where(fn ($q) => $q
                    ->whereLike('code', $like)->orWhereLike('receiver_name', $like)->orWhereLike('receiver_phone', $like)))
                ->latest()->latest('id')->paginate(15)->withQueryString(),
        ]);
    }

    public function show(Order $order): View
    {
        return view('admin.orders.show', ['order' => $order->load(['items', 'histories.user', 'user'])]);
    }

    public function updateStatus(Request $request, Order $order, OrderService $orders): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', Rule::enum(OrderStatus::class)],
            'cancel_reason' => ['nullable', 'required_if:status,cancelled', 'string', 'min:10', 'max:500'],
        ], ['cancel_reason.required_if' => 'Vui lòng nhập lý do hủy.'], ['status' => 'trạng thái', 'cancel_reason' => 'lý do hủy']);

        $status = OrderStatus::from($data['status']);
        try {
            $orders->changeStatus($order, $status, $request->user(), $status === OrderStatus::Cancelled ? $data['cancel_reason'] : null);
        } catch (OrderException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', "Đơn #$order->code đã chuyển sang \"{$status->label()}\".");
    }
}
