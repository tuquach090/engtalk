<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Order;
use App\Models\Payment;
use Carbon\Carbon;

class ScanExpiredBankOrders extends Command
{
    // Tên lệnh để gọi trong scheduler
    protected $signature = 'orders:scan-expired-bank';

    protected $description = 'Quét và hủy các đơn chuyển khoản treo quá lâu';

    public function handle()
    {
        $timeoutHours = 30;
        $expiredTime = Carbon::now()->subMinutes($timeoutHours);
        $this->info("Bắt đầu quét đơn hàng Bank Transfer cũ hơn: " . $expiredTime->toDateTimeString());

        Order::where('status', Order::STATUS_PENDING)
            ->where('payment_method', Payment::METHOD_BANK)
            ->where('created_at', '<', $expiredTime)
            ->chunkById(100, function ($orders) {
                foreach ($orders as $order) {
                    try {
                        $order->update([
                            'status' => Order::STATUS_CANCELLED,
                            'cancel_reason' => 'Hệ thống tự động hủy do quá hạn thanh toán (30p)',
                            'cancelled_at' => now()
                        ]);

                        $this->info("Đã hủy đơn: " . $order->order_code);
                    } catch (\Exception $e) {
                        $this->error("Lỗi hủy đơn {$order->order_code}: " . $e->getMessage());
                    }
                }
            });

        $this->info('Hoàn tất quét.');
    }
}
