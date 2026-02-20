<?php

namespace App\Widgets;

use App\Models\User;
use Illuminate\Support\Facades\View;

class TeachersWidget implements WidgetInterface
{
    public function render(array $params, $model = null): string
    {
        $limit = $params['limit'] ?? 4;

        // Lấy danh sách giáo viên
        $teachers = User::where('role', 'teacher')->take($limit)->get();

        if ($teachers->isEmpty()) return '';

        return View::make('widgets.teachers.default', compact('teachers'))->render();
    }
}
