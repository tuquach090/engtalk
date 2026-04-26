<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Route;

class AutoCheckPermission
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */

    // Danh sách các quyền/route KHÔNG CẦN kiểm tra (Được phép truy cập tự do)
    private $exceptPermissions = [
        'profile',        // Xem trang cá nhân
        'profile.update', // Cập nhật trang cá nhân
        'chat',           // Nhắn tin
    ];

    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        // 1. Nếu là SUPERADMIN thì cho phép toàn quyền
        if ($user->hasRole('SUPERADMIN')) {
            return $next($request);
        }

        $routeName = Route::currentRouteName();
        $permissionSlug = str_replace('admin.', '', $routeName);

        // 2. Kiểm tra xem quyền này có nằm trong danh sách được bỏ qua (ngoại lệ) không
        if ($this->shouldPassThrough($permissionSlug)) {
            return $next($request);
        }

        // 3. Chuẩn hóa tên quyền (quy đổi store -> create, update -> edit)
        $permissionSlug = $this->normalizePermission($permissionSlug);

        // 4. Kiểm tra quyền thực sự trong cơ sở dữ liệu
        if (! $request->user()->hasPermission($permissionSlug)) {
            abort(403, 'Bạn không có quyền truy cập chức năng này (' . $permissionSlug . ')');
        }

        return $next($request);
    }

    /**
     * Kiểm tra xem quyền có nằm trong danh sách ngoại lệ không
     */
    private function shouldPassThrough($slug): bool
    {
        return in_array($slug, $this->exceptPermissions);
    }

    private function normalizePermission($slug)
    {
        $slug = str_replace('.store', '.create', $slug);
        $slug = str_replace('.update', '.edit', $slug);
        return $slug;
    }
}
