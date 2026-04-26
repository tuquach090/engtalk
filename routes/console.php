<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Hẹn giờ cho Command các khóa học đã mua nhưng chưa thanh toán sẽ bị hủy sau 30 phút nếu không thanh toán
Schedule::command('orders:scan-expired')
    ->everyMinute()
    ->withoutOverlapping();


// Hẹn giờ cho Command dọn dẹp ca học chạy mỗi 5 phút một lần
Schedule::command('booking:complete-past')
    ->everyFiveMinutes()
    ->withoutOverlapping();
