<?php

namespace App\Helpers;

class MenuHelper
{
    public static function formatMenuItems($menuItems)
    {
        $dataMenuItems = [];
        if ($menuItems) {
            foreach ($menuItems as $key => $item) {
                foreach ($item as $index => $value) {
                    $dataMenuItems[$index][$key] = $value;
                    $dataMenuItems[$index]['order'] = $index;
                }
            }
        }
        return $dataMenuItems;
    }
}
