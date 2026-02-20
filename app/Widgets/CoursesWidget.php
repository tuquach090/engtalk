<?php

namespace App\Widgets;

use App\Models\Course;
use Illuminate\Support\Facades\View;

class CoursesWidget implements WidgetInterface
{
    public function render(array $params, $model = null): string
    {
        $limit = $params['limit'] ?? 3;

        $courses = Course::publish()
            ->where('featured_level', Course::LEVEL_HOT)
            ->latest()
            ->take($limit)
            ->get();

        if ($courses->isEmpty()) return '';

        return View::make('vendor.widgets.courses.default', compact('courses'))->render();
    }
}
