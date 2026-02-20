<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;

class RouteHelper
{
    public static function getSystemRoutes()
    {
        $routes = collect(Route::getRoutes()->getRoutes())
            ->filter(fn($r) => isset($r->getAction()['is_menu']))
            ->map(function ($r) {
                $a = $r->getAction();
                return [
                    'route_name'       => $r->getName(),
                    'name'             => $a['menu_label'],
                    'slug'             => $r->uri(),
                    'group'            => $a['menu_group'] ?? 'Khác',
                    'model_class'      => $a['menu_model'] ?? null,
                    'only_model_class' => $a['only_model_class'] ?? false,
                ];
            });

        $grouped = $routes->groupBy('group');

        $finalData = $grouped->map(function ($groupRoutes) {
            $firstRoute     = $groupRoutes->first();
            $modelClass     = $firstRoute['model_class'] ?? null;
            $onlyModelClass = $firstRoute['only_model_class'] ?? false;
            $parentUri      = $firstRoute['slug'] ?? '';
            $groupData = $groupRoutes->toArray();

            if ($modelClass && class_exists($modelClass)) {
                $modelData = self::fetchModelData($modelClass, $firstRoute['route_name'], $parentUri, $onlyModelClass);
                if ($onlyModelClass) {
                    return [
                        'list' => $modelData
                    ];
                }
                $groupData['list'] = $modelData;
            }

            return $groupData;
        });

        return $finalData->toArray();
    }

    /**
     * Hàm tự động query và format dữ liệu từ Model
     */
    protected static function fetchModelData($modelClass, $routeName, $parentUri, $isOnlyModel)
    {
        $instance = new $modelClass;
        $query = $modelClass::query();

        if (method_exists($instance, 'scopeActive')) {
            $query->active();
        } elseif (method_exists($instance, 'scopePublish')) {
            $query->publish();
        }
        $items = $query->get();

        return $items->map(function ($item) use ($modelClass, $routeName, $parentUri, $isOnlyModel) {
            $label = $item->name ?? $item->title ?? 'No Name';

            $type = Str::lower(class_basename($modelClass));
            $itemSlug = $item->slug ?? $item->profile->slug ?? $item->id;
            if ($isOnlyModel) {
                $finalSlug = $item->slug;
            } else {
                $finalSlug = rtrim($parentUri, '/') . '/' . $itemSlug;
            }
            return [
                'route_name' => $routeName,
                'id'    => $item->id,
                'name'  => $label,
                'slug'  => $finalSlug,
                'type'  => $type,
                'value' => $item->id,
            ];
        })->toArray();
    }
}
