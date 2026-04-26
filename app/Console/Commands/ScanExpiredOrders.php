<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Order;
use App\Models\Payment;
use Carbon\Carbon;
use App\Services\OrderService;

class ScanExpiredOrders extends Command
{

    protected $signature = 'orders:scan-expired';

    protected $description = 'Quét và hủy tất cả các đơn hàng treo quá lâu (Bank, VNPAY, MoMo)';

    public function handle(OrderService $orderService)
    {
        $this->info("Bắt đầu quét đơn hàng PENDING quá hạn...");

        // Quét tất cả các đơn đang chờ thanh toán
        Order::where('status', Order::STATUS_PENDING)
            ->chunkById(100, function ($orders) use ($orderService) {
                foreach ($orders as $order) {

                    $timeoutMinutes = match ($order->payment_method) {
                        Payment::METHOD_MOMO  => 120, // MoMo 2 tiếng
                        Payment::METHOD_VNPAY => 30,  // VNPAY thường 15p
                        Payment::METHOD_BANK  => 30, // Chuyển khoản tay
                        default => 30,
                    };

                    // Tính toán thời điểm đơn hàng hết hạn
                    $expiredTime = $order->created_at->copy()->addMinutes($timeoutMinutes);

                    // Nếu thời gian hiện tại đã vượt qua thời điểm hết hạn -> Trảm!
                    if (now()->greaterThan($expiredTime)) {
                        try {
                            $data = (object)[
                                'order' => $order,
                                'cancel_reason' => "Hủy tự động do quá hạn thanh toán ({$timeoutMinutes} phút)"
                            ];

                            // Gọi qua Service để nó làm đủ trò: Đổi status + Nhả Voucher
                            $orderService->cancelled($data);

                            $this->info("Đã hủy đơn: {$order->order_code} | Cổng: {$order->payment_method}");
                        } catch (\Exception $e) {
                            $this->error("Lỗi hủy đơn {$order->order_code}: " . $e->getMessage());
                        }
                    }
                }
            });

        $this->info('Hoàn tất dọn dẹp hệ thống.');
    }
}
