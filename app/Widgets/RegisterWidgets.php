<?php

namespace App\Widgets;

class RegisterWidgets
{
    // Danh sách đăng ký
    protected static $registeredWidgets = [
        'courses'       => \App\Widgets\CoursesWidget::class,
        'teachers'      => \App\Widgets\TeachersWidget::class,
        'created_at'    => \App\Widgets\TimeWidget::class,
        'updated_at'    => \App\Widgets\TimeWidget::class,

        // Cả 2 cái này đều trỏ về FormWidget
        'form_start'    => \App\Widgets\FormWidget::class,
        'form_end'      => \App\Widgets\FormWidget::class
    ];

    /**
     * Hàm Static để lấy danh sách
     */
    public static function all()
    {
        return self::$registeredWidgets;
    }
}
