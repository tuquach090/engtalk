<?php

namespace App\Widgets;

use Carbon\Carbon;

class TimeWidget implements WidgetInterface
{
    public function render(array $params, $model = null): string
    {
        // 1. Kiểm tra Model (Giờ là tham số trực tiếp, dễ check hơn)
        if (!$model) {
            return date($params['format'] ?? 'd/m/Y');
        }

        // 2. Lấy tên widget từ params (Helper vẫn cần gửi cái này để biết là created hay updated)
        $type = $params['widget_name'] ?? 'created_at';
        $column = ($type === 'updated_at') ? 'updated_at' : 'created_at';

        // 3. Check cột tồn tại
        if (empty($model->$column)) {
            return '';
        }

        // 4. Xử lý hiển thị
        $format = $params['format'] ?? 'd/m/Y';

        $icon = ($type === 'updated_at')
            ? '<i class="fa-solid fa-pen-to-square mr-1"></i>'
            : '<i class="fa-regular fa-clock mr-1"></i>';

        $colorClass = ($type === 'updated_at') ? 'text-orange-600' : 'text-gray-500';

        return sprintf(
            '<span class="widget-time %s text-sm font-medium">%s %s</span>',
            $colorClass,
            $icon,
            Carbon::parse($model->$column)->format($format)
        );
    }
}
