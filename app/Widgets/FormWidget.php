<?php

namespace App\Widgets;

use Illuminate\Support\Facades\Route;

class FormWidget implements WidgetInterface
{
    public function render(array $params, $model = null): string
    {
        // 1. Xác định loại thẻ: 'start' (mở) hay 'end' (đóng)
        // Mặc định là 'start' nếu không truyền
        $type = $params['type'] ?? 'start';


        // TRƯỜNG HỢP: THẺ ĐÓNG

        if ($type === 'end' || $type === 'close') {
            // Chỉ trả về thẻ đóng, bỏ qua mọi params khác
            return '</form>';
        }


        // TRƯỜNG HỢP: THẺ MỞ

        // 1. Xử lý Action (URL submit)
        // Nếu có param 'action' thì dùng, nếu không thì dùng route mặc định
        $action = $params['action'] ?? '';

        if (empty($action) && Route::has('pages.store')) {
            $slug = $params['slug'] ?? null;
            if (empty($slug) && $model && !empty($model->slug)) {
                $slug = $model->slug;
            }
            if (empty($slug)) {
                $slug = request()->route('slug');
            }
            $slug = $slug ?? 'home';
            $action = route('pages.store', ['slug' => $slug]);
        }

        // 2. Xử lý các attributes cơ bản
        $method = strtoupper($params['method'] ?? 'POST');
        $class  = $params['class'] ?? ''; // Mặc định rỗng hoặc tùy chỉnh class CSS
        $id     = $params['id'] ?? null;
        $enctype = $params['enctype'] ?? null; // Dùng khi upload file: multipart/form-data

        // 3. Xây dựng chuỗi Attributes
        $attributes = "action=\"{$action}\" method=\"{$method}\"";

        if (!empty($class)) {
            $attributes .= " class=\"{$class}\"";
        }

        if (!empty($id)) {
            $attributes .= " id=\"{$id}\"";
        }

        if (!empty($enctype)) {
            $attributes .= " enctype=\"{$enctype}\"";
        }

        // 4. Tạo CSRF Token Input (Bắt buộc với Laravel Form POST)
        // Vì không dùng Blade @csrf nên phải tự viết HTML
        $csrfToken = csrf_token();
        $csrfInput = "<input type=\"hidden\" name=\"_token\" value=\"{$csrfToken}\">";
        $honeypotHtml = "";
        if (class_exists(\Spatie\Honeypot\Honeypot::class)) {
            // Render view của gói ra chuỗi HTML
            $honeypotHtml = view('honeypot::honeypotFormFields')->render();
        }
        // 5. Trả về chuỗi HTML
        return "<form {$attributes}>{$csrfInput}{$honeypotHtml}";
    }
}
