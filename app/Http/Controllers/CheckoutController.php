<?php

namespace App\Http\Controllers;

use App\Exceptions\OrderException;
use App\Http\Requests\CheckoutRequest;
use App\Models\CartItem;
use App\Services\CartService;
use App\Services\OrderService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function __construct(private CartService $cart, private OrderService $orders) {}

    public function create(Request $request): View|RedirectResponse
    {
        $itemId = $request->integer('item') ?: null;
        $items = $this->cart->items($request->user(), $itemId);

        if ($items->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Giỏ hàng của bạn đang trống.');
        }
        if ($items->contains(fn (CartItem $item) => $item->problem() !== null)) {
            return redirect()->route('cart.index')->with('error', 'Có sản phẩm hết hàng hoặc không đủ số lượng, vui lòng xem lại giỏ hàng.');
        }

        return view('checkout.create', [
            'user' => $request->user(),
            'items' => $items,
            'itemId' => $itemId,
            ...$this->cart->totals($items),
        ]);
    }

    public function store(CheckoutRequest $request): RedirectResponse
    {
        try {
            $order = $this->orders->place(
                $request->user(), $request->receiver(), $request->integer('expected_total'), $request->integer('item') ?: null,
            );
        } catch (OrderException $e) {
            return redirect()->route('cart.index')->with('error', $e->getMessage());
        }

        return redirect()->route('orders.success', $order->code);
    }
}
