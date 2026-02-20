<?php

namespace App\Helpers;

class NumberHelper
{
    public static function formatCurrency($currency, $suffix = 'đ')
    {
        if (!empty($currency)) {
            return number_format($currency, 0, ',', ".") . $suffix;
        }

        return 0 . $suffix;
    }
}
