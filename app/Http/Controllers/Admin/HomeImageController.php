<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\HomeImageRequest;
use App\Models\Banner;
use App\Models\Category;
use App\Support\PublicImage;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/** Một chỗ để đổi các ảnh ở trang chủ. */
class HomeImageController extends Controller
{
    public function index(): View
    {
        return view('admin.images.index', [
            'banners' => Banner::ordered()->get(),
            // Danh mục đang hiện ở trang chủ đứng trước, theo đúng thứ tự hiển thị.
            'categories' => Category::with('parent')->orderByRaw('image IS NULL')->orderBy('sort_order')->get(),
            'maxKb' => PublicImage::maxKilobytes(),
        ]);
    }

    public function storeBanner(HomeImageRequest $request): RedirectResponse
    {
        Banner::create([
            'image' => PublicImage::store($request->file('image'), 'banners'),
            'sort_order' => Banner::max('sort_order') + 1,
        ]);

        return $this->back('Đã thêm ảnh banner.');
    }

    public function updateBanner(HomeImageRequest $request, Banner $banner): RedirectResponse
    {
        $oldImage = $banner->image;
        $banner->sort_order = $request->integer('sort_order', $banner->sort_order);
        if ($request->hasFile('image')) {
            $banner->image = PublicImage::store($request->file('image'), 'banners');
        }
        $banner->save();

        // Lưu CSDL xong mới xóa ảnh cũ: lỗi giữa chừng thì trang chủ vẫn còn ảnh để hiện.
        if ($banner->wasChanged('image')) {
            PublicImage::delete($oldImage);
        }

        return $this->back('Đã cập nhật ảnh banner.');
    }

    public function destroyBanner(Banner $banner): RedirectResponse
    {
        if (Banner::count() === 1) {
            return redirect()->route('admin.images.index')->with('error', 'Trang chủ cần ít nhất một ảnh banner. Hãy đổi ảnh này thay vì xóa.');
        }
        $banner->delete();
        PublicImage::delete($banner->image);

        return $this->back('Đã xóa ảnh banner.');
    }

    public function updateCategory(HomeImageRequest $request, Category $category): RedirectResponse
    {
        $oldImage = $category->image;
        $category->update(['image' => PublicImage::store($request->file('image'), 'categories')]);
        PublicImage::delete($oldImage);

        return $this->back("Đã đổi ảnh danh mục \"$category->name\".");
    }

    /** Gỡ ảnh thì danh mục không hiện ở băng chuyền trang chủ nữa, sản phẩm vẫn còn nguyên. */
    public function destroyCategory(Category $category): RedirectResponse
    {
        $oldImage = $category->image;
        $category->update(['image' => null]);
        PublicImage::delete($oldImage);

        return $this->back("Đã gỡ ảnh danh mục \"$category->name\" khỏi trang chủ.");
    }

    private function back(string $message): RedirectResponse
    {
        return redirect()->route('admin.images.index')->with('success', $message);
    }
}
