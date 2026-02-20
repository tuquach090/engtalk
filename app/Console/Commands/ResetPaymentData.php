<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ResetPaymentData extends Command
{
    protected $signature = 'db:reset-payment';
    protected $description = 'Truncate toàn bộ bảng liên quan đến thanh toán';

    public function handle()
    {
        if (app()->environment('production')) {
            $this->error('KHÔNG THỂ CHẠY TRÊN PRODUCTION!');
            return;
        }

        if (!$this->confirm('Bạn có chắc chắn muốn XÓA SẠCH dữ liệu thanh toán không?')) {
            return;
        }

        Schema::disableForeignKeyConstraints();

        $tables = [
            'order_items',
            'order_histories',
            'transactions',
            'payments',
            'enrollments',
            'orders',
        ];

        foreach ($tables as $table) {
            if (Schema::hasTable($table)) {
                DB::table($table)->truncate();
                $this->info("Đã truncate bảng: $table");
            } else {
                $this->warn("Bảng không tồn tại: $table");
            }
        }

        Schema::enableForeignKeyConstraints();

        $this->info('HOÀN TẤT RESET DỮ LIỆU THANH TOÁN.');
    }
}
