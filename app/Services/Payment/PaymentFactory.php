<?php

namespace App\Services\Payment;

use App\Models\Payment;
use Exception;

class PaymentFactory
{
    public static function make($paymentMethodId): PaymentInterface
    {
        $methods = Payment::listMethod();
        if (isset($methods[$paymentMethodId])) {
            $serviceClass = $methods[$paymentMethodId]['service'];
            if (class_exists($serviceClass)) {
                return new $serviceClass();
            }
        }

        // Nếu không tìm thấy hoặc services không tồn tại
        throw new \Exception("Phương thức thanh toán không hỗ trợ hoặc chưa được cấu hình.");
    }

    public static function isValid(?string $method): bool
    {
        if (empty($method)) {
            return false;
        }
        $methods = Payment::listMethod();
        return array_key_exists($method, $methods);
    }
}
