<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function store(Request $request, Product $product): RedirectResponse
    {
        abort_unless($product->is_active, 404);
        $back = redirect()->route('products.show', $product)->withFragment('reviews');

        $data = $request->validate([
            'rating' => ['required', 'integer', 'between:1,5'],
            'content' => ['nullable', 'string', 'max:1000'],
        ], ['rating.required' => 'Vui lòng chọn số sao.'], ['rating' => 'số sao', 'content' => 'nội dung']);

        // Kiểm ở server, không chỉ ẩn form: ai cũng tự gửi được yêu cầu POST.
        if (! $product->canBeReviewedBy($request->user())) {
            return $back->with('error', 'Bạn chỉ đánh giá được sản phẩm đã nhận hàng, mỗi sản phẩm một lần.');
        }

        $product->reviews()->createOrFirst(['user_id' => $request->user()->id], $data);

        return $back->with('success', 'Cảm ơn bạn! Đánh giá sẽ hiển thị sau khi được duyệt.');
    }
}
