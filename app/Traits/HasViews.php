<?php

namespace App\Traits;

use Illuminate\Support\Facades\Session;

trait HasViews
{
    /**
     * Hàm tăng view dựa theo Session
     */
    public function logView()
    {
        // Tạo key duy nhất: tên_model + id (Ví dụ: course_15)
        $key = 'viewed_' . class_basename($this) . '_' . $this->id;

        // Kiểm tra session xem đã xem chưa
        if (!Session::has($key)) {
            // Tăng cột views trong DB lên 1
            $this->timestamps = false;
            $this->increment('views');
            $this->timestamps = true;
            // Lưu vào session để chặn spam F5 (tồn tại đến khi đóng trình duyệt)
            Session::put($key, now());
        }
    }
}
