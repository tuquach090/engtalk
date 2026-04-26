<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Booking;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Throwable;

class CompletePastBookings extends Command
{
    protected $signature = 'booking:complete-past';
    protected $description = 'Tự động kiểm tra và chuyển trạng thái các ca học đã kết thúc sang COMPLETED';

    public function handle()
    {
        $this->info('Bắt đầu quét các ca học đã qua...');

        $now = Carbon::now();
        $currentDate = $now->toDateString();
        $currentTime = $now->toTimeString();
        // Lấy danh sách Booking đang chờ học (STATUS_BOOKED) nhưng có lịch học (schedule) đã kết thúc thực tế.
        // Điều kiện truy vấn chéo (whereHas) sang bảng schedules:
        // - Trường hợp 1: Ngày học nhỏ hơn ngày hiện tại (các ca của ngày hôm qua trở về trước).
        // - Trường hợp 2: Ngày học là hôm nay, nhưng giờ kết thúc (end_time) đã đi qua.
        $bookingsToUpdate = Booking::where('status', Booking::STATUS_BOOKED)
            ->whereHas('schedule', function ($query) use ($currentDate, $currentTime) {
                $query->where(function ($q) use ($currentDate, $currentTime) {
                    // Ca học thuộc về các ngày trước
                    $q->where('date', '<', $currentDate)
                        ->orWhere(function ($subQ) use ($currentDate, $currentTime) {
                            // Ca học trong ngày hôm nay nhưng đã qua thời gian kết thúc
                            $subQ->where('date', '=', $currentDate)
                                ->where('end_time', '!=', '00:00:00') // Bỏ qua 00:00:00 do khác ngày
                                ->where('end_time', '<=', $currentTime);
                        });
                });
            })
            ->get();

        // Đếm tổng số lượng bản ghi hợp lệ tìm được để chuẩn bị xử lý
        $count = $bookingsToUpdate->count();

        if ($count === 0) {
            $this->info('Không có ca học nào cần cập nhật.');
            return Command::SUCCESS;
        }

        $this->info("Tìm thấy {$count} ca học. Đang xử lý...");

        try {
            DB::transaction(function () use ($bookingsToUpdate) {
                foreach ($bookingsToUpdate as $booking) {
                    $booking->status = Booking::STATUS_COMPLETED;
                    $booking->save();
                }
            });

            $this->info("Đã hoàn tất chuyển {$count} ca học sang COMPLETED!");
        } catch (Throwable $e) {
            $this->error('Có lỗi xảy ra: ' . $e->getMessage());
            return Command::FAILURE;
        }

        return Command::SUCCESS;
    }
}
