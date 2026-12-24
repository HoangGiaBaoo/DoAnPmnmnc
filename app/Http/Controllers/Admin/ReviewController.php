<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReviewController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->string('status')->toString();

        return view('admin.reviews.index', [
            'status' => $status,
            'reviews' => Review::with(['product', 'user'])
                ->when($status === 'pending', fn ($query) => $query->where('is_approved', false))
                ->when($status === 'approved', fn ($query) => $query->approved())
                ->orderBy('is_approved')->latest()->paginate(15)->withQueryString(),
        ]);
    }

    /** Duyệt hoặc ẩn đánh giá. */
    public function update(Request $request, Review $review): RedirectResponse
    {
        $data = $request->validate(['is_approved' => ['required', 'boolean']]);
        $review->update($data);

        return back()->with('success', $review->is_approved ? 'Đã duyệt đánh giá.' : 'Đã ẩn đánh giá.');
    }

    public function destroy(Review $review): RedirectResponse
    {
        $review->delete();

        return back()->with('success', 'Đã xóa đánh giá.');
    }
}
