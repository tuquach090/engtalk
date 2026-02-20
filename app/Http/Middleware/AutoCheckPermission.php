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

    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user->hasRole('SUPERADMIN')) {
            return $next($request);
        }
        $routeName = Route::currentRouteName();
        $permissionSlug = str_replace('admin.', '', $routeName);
        $permissionSlug = $this->normalizePermission($permissionSlug);

        // dd($permissionSlug);
        if (! $request->user()->hasPermission($permissionSlug)) {
            abort(403, 'Bạn không có quyền truy cập chức năng này (' . $permissionSlug . ')');
        }

        return $next($request);
    }

    private function normalizePermission($slug)
    {
        $slug = str_replace('.store', '.create', $slug);
        $slug = str_replace('.update', '.edit', $slug);
        return $slug;
    }
}
