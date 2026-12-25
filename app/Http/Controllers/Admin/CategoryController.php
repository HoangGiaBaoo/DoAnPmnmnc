<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\CategoryRequest;
use App\Models\Category;
use App\Support\PublicImage;
use App\Support\UniqueSlug;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(): View
    {
        return view('admin.categories.index', [
            'categories' => Category::roots()->withCount('products')
                ->with(['children' => fn ($query) => $query->withCount('products')])->get(),
        ]);
    }

    public function create(): View
    {
        return $this->form(new Category(['sort_order' => 0]));
    }

    public function store(CategoryRequest $request): RedirectResponse
    {
        Category::create([...$request->validated(), 'slug' => UniqueSlug::make('categories', $request->validated('name'))]);

        return redirect()->route('admin.categories.index')->with('success', 'Đã thêm danh mục.');
    }

    public function edit(Category $category): View
    {
        return $this->form($category);
    }

    public function update(CategoryRequest $request, Category $category): RedirectResponse
    {
        // Giữ nguyên slug để link cũ không hỏng.
        $category->update($request->validated());

        return redirect()->route('admin.categories.index')->with('success', 'Đã cập nhật danh mục.');
    }

    public function destroy(Category $category): RedirectResponse
    {
        if ($category->children()->exists() || $category->products()->withTrashed()->exists()) {
            return back()->with('error', "Không xóa được \"$category->name\" vì còn sản phẩm (kể cả sản phẩm đã xóa) hoặc danh mục con.");
        }
        $category->delete();
        PublicImage::delete($category->image);

        return back()->with('success', 'Đã xóa danh mục.');
    }

    private function form(Category $category): View
    {
        return view('admin.categories.form', ['category' => $category, 'parents' => Category::roots()->whereKeyNot($category->id)->get()]);
    }
}
