<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProductRequest;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Collection;
use App\Models\Product;
use App\Services\ProductService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function __construct(private ProductService $products) {}

    public function index(Request $request): View
    {
        $keyword = trim($request->string('keyword')->limit(100, ''));
        $category = Category::find($request->integer('category_id'));
        $status = $request->string('status')->toString();

        $products = Product::query()
            ->with(['category', 'mainImage', 'variants'])->withSum('variants as stock', 'stock')
            ->when($keyword !== '', fn ($query) => $query->search($keyword))
            ->when($category, fn ($query) => $query->whereIn('category_id', $category->idsWithChildren()))
            ->when($status === 'active', fn ($query) => $query->where('is_active', true))
            ->when($status === 'hidden', fn ($query) => $query->where('is_active', false))
            ->when($status === 'sold_out', fn ($query) => $query->whereDoesntHave('variants', fn ($q) => $q->where('stock', '>', 0)))
            ->when($status === 'deleted', fn ($query) => $query->onlyTrashed())
            ->latest('id')->paginate(15)->withQueryString();

        return view('admin.products.index', [
            'products' => $products, 'keyword' => $keyword, 'categoryId' => $category?->id, 'status' => $status,
            'categories' => Category::roots()->with('children')->get(),
        ]);
    }

    public function create(): View
    {
        return $this->form(new Product(['is_active' => true, 'origin' => 'Việt Nam']));
    }

    public function store(ProductRequest $request): RedirectResponse
    {
        $product = $this->products->save(new Product, $request->validated());

        return redirect()->route('admin.products.index')->with('success', "Đã thêm sản phẩm \"$product->name\".");
    }

    public function edit(Product $product): View
    {
        return $this->form($product->load(['images', 'variants', 'collections']));
    }

    public function update(ProductRequest $request, Product $product): RedirectResponse
    {
        $this->products->save($product, $request->validated());

        return redirect()->route('admin.products.index')->with('success', "Đã cập nhật sản phẩm \"$product->name\".");
    }

    /** Xóa mềm: ẩn khỏi cửa hàng, đơn cũ vẫn xem được. */
    public function destroy(Product $product): RedirectResponse
    {
        $product->delete();

        return back()->with('success', "Đã xóa sản phẩm \"$product->name\". Có thể khôi phục ở bộ lọc \"Đã xóa\".");
    }

    public function restore(int $id): RedirectResponse
    {
        $product = Product::onlyTrashed()->findOrFail($id);
        $product->restore();

        return back()->with('success', "Đã khôi phục sản phẩm \"$product->name\".");
    }

    private function form(Product $product): View
    {
        return view('admin.products.form', [
            'product' => $product,
            'categories' => Category::roots()->with('children')->get(),
            'brands' => Brand::orderBy('name')->get(),
            'collections' => Collection::orderBy('sort_order')->get(),
        ]);
    }
}
