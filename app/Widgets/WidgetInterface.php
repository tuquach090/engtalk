<?php

namespace App\Widgets;

interface WidgetInterface
{
    /**
     * Hàm này nhận tham số và trả về HTML string
     */
    public function render(array $params, $model = null): string;
}
