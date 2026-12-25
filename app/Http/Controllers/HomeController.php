<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use App\Models\Category;
use App\Models\Collection;
use App\Models\Product;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        return view('home.index', [
            'banners' => Banner::ordered()->get(),
            'categories' => Category::whereNotNull('image')->orderBy('sort_order')->get(),
            // Giảm sâu nhất đứng trước.
            'saleProducts' => Product::active()->onSale()->forCard()
                ->orderByRaw('(original_price - sale_price) * 1.0 / original_price DESC')
                ->limit(20)->get(),
            'collections' => Collection::orderBy('sort_order')
                ->with(['products' => fn ($query) => $query->active()->forCard()->latest()->limit(10)])
                ->get(),
        ]);
    }
}
