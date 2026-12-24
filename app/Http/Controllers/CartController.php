<?php

namespace App\Http\Controllers;

use App\Exceptions\OrderException;
use App\Services\CartService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    public function __construct(private CartService $cart) {}

    public function index(Request $request): View
    {
        $items = $this->cart->items($request->user());

        return view('cart.index', ['items' => $items, ...$this->cart->totals($items)]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'product_variant_id' => ['required', 'integer'],
            'quantity' => ['required', 'integer', 'min:1', 'max:'.config('shop.max_quantity_per_item')],
        ], ['product_variant_id.required' => 'Vui lòng chọn màu và size.']);

        $buyNow = $request->boolean('buy_now');
        try {
            $item = $this->cart->add($request->user(), $data['product_variant_id'], $data['quantity'], replace: $buyNow);
        } catch (OrderException $e) {
            return back()->with('error', $e->getMessage())->withInput();
        }

        return $buyNow
            ? redirect()->route('checkout.create', ['item' => $item->id])
            : back()->with('success', 'Đã thêm sản phẩm vào giỏ hàng.');
    }

    public function update(Request $request, int $itemId): RedirectResponse
    {
        $data = $request->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:'.config('shop.max_quantity_per_item')],
        ]);

        // Lấy qua giỏ của chính người dùng: id dòng giỏ của người khác sẽ ra 404.
        $item = $request->user()->cartItems()->with('variant')->findOrFail($itemId);
        try {
            $this->cart->update($item, $data['quantity']);
        } catch (OrderException $e) {
            return redirect()->route('cart.index')->with('error', $e->getMessage());
        }

        return redirect()->route('cart.index');
    }

    public function destroy(Request $request, int $itemId): RedirectResponse
    {
        $request->user()->cartItems()->findOrFail($itemId)->delete();

        return redirect()->route('cart.index')->with('success', 'Đã xóa sản phẩm khỏi giỏ hàng.');
    }
}
