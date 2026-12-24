<?php

namespace App\Http\Controllers\Admin;

use App\Enums\OrderStatus;
use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $keyword = trim($request->string('keyword')->limit(100, ''));
        $role = $request->enum('role', UserRole::class);
        $locked = $request->string('status')->toString() === 'locked';
        $like = '%'.addcslashes($keyword, '%_\\').'%';

        return view('admin.users.index', [
            'keyword' => $keyword, 'role' => $role, 'locked' => $locked,
            'users' => User::withCount('orders')
                ->when($keyword !== '', fn ($query) => $query->where(fn ($q) => $q
                    ->whereLike('name', $like)->orWhereLike('email', $like)->orWhereLike('phone', $like)))
                ->when($role, fn ($query) => $query->where('role', $role))
                ->when($locked, fn ($query) => $query->where('is_active', false))
                ->latest('id')->paginate(15)->withQueryString(),
        ]);
    }

    public function show(User $user): View
    {
        return view('admin.users.show', [
            'user' => $user,
            'orders' => $user->orders()->latest()->latest('id')->paginate(10),
            'orderCount' => $user->orders()->count(),
            'spent' => (int) $user->orders()->where('status', OrderStatus::Completed)->sum('total'),
        ]);
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'phone' => ['nullable', 'string', 'regex:/^0[0-9]{9,10}$/'],
            'address' => ['nullable', 'string', 'max:255'],
            'role' => ['required', Rule::enum(UserRole::class)],
            'is_active' => ['required', 'boolean'],
        ], attributes: ['role' => 'vai trò', 'is_active' => 'trạng thái']);

        // Tự khóa hoặc tự hạ quyền thì có thể không còn ai vào được trang quản trị.
        if ($user->is($request->user()) && ($data['role'] !== UserRole::Admin->value || ! $data['is_active'])) {
            return back()->with('error', 'Bạn không thể tự khóa hoặc tự hạ quyền tài khoản của mình.');
        }

        // role và is_active không nằm trong $fillable nên phải gán rõ ràng ở đây.
        $user->fill($data)->forceFill(['role' => $data['role'], 'is_active' => $data['is_active']])->save();

        return back()->with('success', "Đã cập nhật tài khoản \"$user->name\".");
    }
}
