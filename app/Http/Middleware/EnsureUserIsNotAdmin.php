<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/** Cửa hàng chỉ dành cho khách. Quản trị viên không mua hàng nên bị đưa về trang quản trị. */
class EnsureUserIsNotAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user()?->isAdmin()) {
            return $next($request);
        }

        // Chỉ chuyển hướng khi mở trang. Gửi form (thêm giỏ, đặt hàng...) thì từ chối hẳn.
        abort_unless($request->isMethod('GET') && ! $request->expectsJson(), 403);

        return redirect()->route('admin.dashboard');
    }
}
