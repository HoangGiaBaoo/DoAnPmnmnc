<?php

namespace App\Http\Controllers;

use App\Enums\OrderStatus;
use App\Exceptions\OrderException;
use App\Models\Order;
use App\Services\OrderService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->enum('status', OrderStatus::class);

        return view('orders.index', [
            'status' => $status,
            'orders' => $request->user()->orders()
                ->when($status, fn ($query) => $query->where('status', $status))
                ->latest()->latest('id')->paginate(10)->withQueryString(),
        ]);
    }

    public function show(Request $request, string $code): View
    {
        return view('orders.show', ['order' => $this->find($request, $code)]);
    }

    public function success(Request $request, string $code): View
    {
        return view('orders.success', ['order' => $this->find($request, $code)]);
    }

    public function cancel(Request $request, string $code, OrderService $orders): RedirectResponse
    {
        $order = $this->find($request, $code);
        $data = $request->validate(
            ['cancel_reason' => ['required', 'string', 'min:10', 'max:500']],
            attributes: ['cancel_reason' => 'lý do hủy'],
        );

        try {
            $orders->changeStatus($order, OrderStatus::Cancelled, $request->user(), $data['cancel_reason']);
        } catch (OrderException $e) {
            return redirect()->route('orders.show', $code)->with('error', $e->getMessage());
        }

        return redirect()->route('orders.show', $code)->with('success', 'Đơn hàng đã được hủy thành công!');
    }

    /** Chỉ tìm trong đơn của chính người đang đăng nhập: gõ mã đơn của người khác sẽ ra 404. */
    private function find(Request $request, string $code): Order
    {
        return $request->user()->orders()->with(['items.product', 'histories'])->where('code', $code)->firstOrFail();
    }
}
