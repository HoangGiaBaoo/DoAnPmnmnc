<?php

namespace App\Providers;

use App\Models\Category;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Báo lỗi ngay khi quên eager loading (N+1), trừ khi chạy thật.
        Model::preventLazyLoading(! $this->app->isProduction());

        // @money(650000) in ra 650.000đ
        Blade::directive('money', fn (string $amount) => "<?php echo number_format($amount, 0, ',', '.').'đ'; ?>");

        // Menu lấy từ CSDL: thêm danh mục ở trang quản trị là menu có ngay.
        View::composer('partials.header', fn ($view) => $view->with(
            'menuCategories', Category::roots()->with('children')->get()
        ));
    }
}
