<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Collection;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProductController extends Controller
{
    /** Tất cả sản phẩm, cũng là trang kết quả tìm kiếm khi có ?q= */
    public function index(Request $request): View
    {
        $keyword = $this->filters($request)['q'] ?? null;

        return $this->list(
            $request,
            Product::active()->when($keyword, fn (Builder $query) => $query->search($keyword)),
            $keyword ? "Kết quả tìm kiếm cho \"$keyword\"" : 'Tất cả sản phẩm',
        );
    }

    public function new(Request $request): View
    {
        // Lấy theo số lượng, không theo "7 ngày gần nhất" như bản cũ (tuần nào không nhập hàng là trang trống).
        $ids = Product::active()->latest()->latest('id')->limit(config('shop.new_products_limit'))->pluck('id');

        return $this->list($request, Product::active()->whereIn('products.id', $ids), 'Sản phẩm mới');
    }

    public function sale(Request $request): View
    {
        return $this->list($request, Product::active()->onSale(), 'Danh mục sale');
    }

    public function category(Request $request, Category $category): View
    {
        return $this->list(
            $request,
            Product::active()->whereIn('category_id', $category->idsWithChildren()),
            $category->name,
        );
    }

    public function collection(Request $request, Collection $collection): View
    {
        return $this->list(
            $request,
            Product::active()->whereHas('collections', fn ($query) => $query->whereKey($collection->id)),
            $collection->name,
        );
    }

    public function show(Request $request, Product $product): View
    {
        abort_unless($product->is_active, 404);

        $product->load(['category', 'images', 'mainImage', 'variants' => fn ($query) => $query->where('is_active', true)]);

        return view('products.show', [
            'product' => $product,
            'reviews' => $product->reviews()->with('user')->latest()->limit(20)->get(),
            'reviewCount' => $product->reviews()->count(),
            'averageRating' => round((float) $product->reviews()->avg('rating'), 1),
            'canReview' => $product->canBeReviewedBy($request->user()),
            'relatedProducts' => Product::active()->forCard()
                ->where('category_id', $product->category_id)->whereKeyNot($product->id)
                ->latest()->limit(5)->get(),
        ]);
    }

    /** Gợi ý khi gõ ở ô tìm kiếm: 4 sản phẩm đầu và tổng số kết quả. */
    public function suggest(Request $request): JsonResponse
    {
        $keyword = $this->filters($request)['q'] ?? '';
        if ($keyword === '') {
            return response()->json(['total' => 0, 'products' => []]);
        }

        $query = Product::active()->search($keyword);

        return response()->json([
            'total' => $query->count(),
            'products' => $query->with('mainImage')->orderBy('name')->limit(4)->get()->map(fn (Product $product) => [
                'name' => $product->name,
                'price' => number_format($product->sale_price, 0, ',', '.').'đ',
                'image' => $product->imageUrl(),
                'url' => route('products.show', $product),
            ]),
        ]);
    }

    private function list(Request $request, Builder $scope, string $title): View
    {
        $filters = $this->filters($request);

        // Màu và size để chọn lấy từ cả nhóm sản phẩm, không phụ thuộc bộ lọc đang bật.
        $variants = ProductVariant::where('is_active', true)
            ->whereIn('product_id', $scope->clone()->select('products.id'))
            ->get(['product_id', 'color', 'size', 'size_order']);

        return view('products.index', [
            'title' => $title,
            'filters' => $filters,
            // Màu có nhiều sản phẩm nhất đứng trước, vì bộ lọc chỉ hiện sẵn một số màu đầu.
            'colors' => $variants->unique(fn ($variant) => $variant->product_id.'|'.$variant->color)
                ->countBy('color')->sortDesc()->keys(),
            'sizes' => $variants->sortBy('size_order')->pluck('size')->unique()->values(),
            'products' => $scope->filter($filters)->forCard()
                ->paginate(config('shop.products_per_page'))
                ->withQueryString(),
        ]);
    }

    /**
     * Tham số lọc hợp lệ trên URL. Giá trị sai (chữ thay số, mảng thay chuỗi) bị bỏ qua chứ không báo lỗi.
     *
     * @return array<string, mixed>
     */
    private function filters(Request $request): array
    {
        $validator = Validator::make($request->query(), [
            'q' => ['string', 'max:100'],
            'color' => ['string', 'max:50'],
            'size' => ['string', 'max:20'],
            'max_price' => ['integer', 'min:0', 'max:'.config('shop.price_filter_max')],
            'sort' => ['string', Rule::in(array_keys(Product::SORTS))],
        ]);

        return collect($validator->valid())
            ->only(['q', 'color', 'size', 'max_price', 'sort'])
            // Chuỗi sai mã UTF-8 (gõ tay vào URL) làm CSDL báo lỗi nên bỏ luôn.
            ->reject(fn ($value) => is_string($value) && ! mb_check_encoding($value, 'UTF-8'))
            ->map(fn ($value) => is_string($value) ? trim($value) : $value)
            ->filter(fn ($value) => $value !== null && $value !== '')
            ->all();
    }
}
