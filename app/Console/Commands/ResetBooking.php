<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ResetBooking extends Command
{
    protected $signature = 'db:reset-booking';
    protected $description = 'Truncate toàn bộ bảng liên quan đến đặt lịch học';

    public function handle()
    {
        if (app()->environment('production')) {
            $this->error('KHÔNG THỂ CHẠY TRÊN PRODUCTION!');
            return;
        }

        if (!$this->confirm('Bạn có chắc chắn muốn XÓA SẠCH dữ liệu đặt lịch không?')) {
            return;
        }

        Schema::disableForeignKeyConstraints();

        $tables = [
            'bookings',
            'schedules',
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

        $this->info('HOÀN TẤT RESET DỮ LIỆU ĐẶT LỊCH.');
    }
}
