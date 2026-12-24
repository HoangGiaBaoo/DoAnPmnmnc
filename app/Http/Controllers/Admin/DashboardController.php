<?php

namespace App\Http\Controllers\Admin;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\User;
use App\Services\ReportService;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(ReportService $reports): View
    {
        return view('admin.dashboard', [
            'revenue' => $reports->summary()['revenue'],
            'orderCount' => Order::count(),
            'productCount' => Product::count(),
            'customerCount' => User::where('role', UserRole::Customer)->count(),
            'monthlyRevenue' => $reports->monthlyRevenue(),
            'latestOrders' => Order::latest()->latest('id')->limit(6)->get(),
            'lowStock' => ProductVariant::with('product')->whereHas('product', fn ($query) => $query->active())
                ->where('is_active', true)->where('stock', '<=', config('shop.low_stock_threshold'))
                ->orderBy('stock')->limit(8)->get(),
        ]);
    }
}
