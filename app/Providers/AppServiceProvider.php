<?php

namespace App\Providers;

use App\Enums\OrderStatus;
use App\Models\Category;
use App\Models\Message;
use App\Models\Order;
use App\Models\Review;
use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Messages\MailMessage;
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

        ResetPassword::toMailUsing(fn (User $user, string $token) => (new MailMessage)
            ->subject('Đặt lại mật khẩu - '.config('shop.name'))
            ->greeting("Chào $user->name,")
            ->line('Bạn vừa yêu cầu đặt lại mật khẩu. Liên kết có hiệu lực trong 60 phút.')
            ->action('Đặt lại mật khẩu', route('password.reset', ['token' => $token, 'email' => $user->email]))
            ->line('Nếu không phải bạn yêu cầu, hãy bỏ qua email này.')
            ->salutation(config('shop.name')));

        // Menu lấy từ CSDL: thêm danh mục ở trang quản trị là menu có ngay.
        View::composer('partials.header', fn ($view) => $view->with(
            'menuCategories', Category::roots()->with('children')->get()
        ));

        View::composer('partials.header-cart', fn ($view) => $view->with(
            'cartCount', (int) auth()->user()?->cartItems()->sum('quantity')
        ));

        // Số việc đang chờ, hiện cạnh menu quản trị.
        View::composer('layouts.admin', fn ($view) => $view->with('waiting', [
            'orders' => Order::where('status', OrderStatus::Pending)->count(),
            'reviews' => Review::where('is_approved', false)->count(),
            'messages' => Message::fromCustomer()->whereNull('read_at')->count(),
        ]));
    }
}
