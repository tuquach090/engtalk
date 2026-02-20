<?php

namespace App\Helpers;

use App\Widgets\RegisterWidgets;
use App\Widgets\WidgetInterface;

class ShortcodeHelper
{

    public static function parse($content, $model = null)
    {
        // Lấy danh sách các Widget hỗ trợ
        $registeredWidgets = RegisterWidgets::all();

        // Lọc bỏ comment code
        $content = preg_replace('/\{\{--(.*?)--\}\}/s', '', $content);

        return preg_replace_callback('/\[\[widget:([a-z0-9_]+)(.*?)\]\]/i', function ($matches) use ($model, $registeredWidgets) {
            $widgetName = $matches[1];

            // Parse params từ chuỗi
            $params = self::parseParams($matches[2]);

            // Gán tên widget vào params để TimeWidget biết loại (Config thì để trong array)
            $params['widget_name'] = $widgetName;

            if (array_key_exists($widgetName, $registeredWidgets)) {
                $widgetClass = $registeredWidgets[$widgetName];

                if (class_exists($widgetClass)) {
                    $widgetInstance = new $widgetClass();
                    if ($widgetInstance instanceof WidgetInterface) {
                        return $widgetInstance->render($params, $model);
                    }
                }
            }
            return '';
        }, $content);
    }

    private static function parseParams($string)
    {
        $attributes = [];
        if (preg_match_all('/(\w+)="([^"]*)"/', $string, $matches, PREG_SET_ORDER)) {
            foreach ($matches as $match) {
                $attributes[$match[1]] = $match[2];
            }
        }
        return $attributes;
    }
}
