<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\Setting; // Model của bảng settings
use Illuminate\Support\Facades\Auth;

class CheckMaintenanceMode
{
    public function handle(Request $request, Closure $next)
    {
        // 1. Lấy trạng thái bảo trì từ DB (hoặc Cache)
        $isMaintenance = Setting::where('setting_key', 'maintenance_mode')->value('setting_value');

        // 2. Nếu ĐANG BẬT bảo trì
        if ($isMaintenance == 'on') {

            // 3. Logic ngoại lệ (QUAN TRỌNG):
            // - Nếu là route admin thì cho qua
            // - Nếu user đang login và là admin thì cho qua

            if ($request->is('admin/*') || $request->is('login')) {
                return $next($request);
            }

            if (Auth::check() && Auth::user()->type == 'admin') {
                return $next($request);
            }

            // 4. Nếu là khách thường -> Chặn và hiện view bảo trì
            $message = Setting::where('setting_key', 'maintenance_message')->value('setting_value');
            return abort(503, $message);;
        }

        return $next($request);
    }
}
