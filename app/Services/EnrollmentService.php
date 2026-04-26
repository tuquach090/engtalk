<?php

namespace App\Services;

use App\Models\Enrollment;
use Carbon\Carbon;

class EnrollmentService
{
    private function response(bool $error, string $message = '', $data = null)
    {
        return (object) [
            'error' => $error,
            'message' => $message,
            'data' => $data,
        ];
    }

    public function create($order)
    {
        $order->loadMissing('items');

        $now = now();
        $dataCreate = $order->items->map(function ($item) use ($order, $now) {
            $expiredAt = $this->handleExpiredAt($now, $item->duration_days);

            return [
                'user_id' => $order->user_id,

                'course_id' => $item->course_id,
                'order_id' => $order->id,
                'order_item_id' => $item->id,

                'course_name' => $item->course_name,
                'price_paid' => $item->sale_price,

                'duration_days' => $item->duration_days,
                'each_time' =>  $item->each_time,
                'total_sessions' => $item->total_sessions,
                'remaining_sessions' => $item->total_sessions,

                'status' => Enrollment::STATUS_ACTIVE,
                'activated_at' => $now,
                'expired_at' => $expiredAt,
                'last_booking_at' => null,

                'created_at' => $now,
                'updated_at' => $now,
            ];
        })->toArray();

        if (!empty($dataCreate)) {
            return Enrollment::insert($dataCreate);
        }

        return null;
    }

    protected function handleExpiredAt($active_at, $duration_days)
    {
        if (empty($duration_days) || $duration_days <= 0) {
            return null;
        }
        $startDate = $active_at instanceof Carbon ? $active_at->copy() : Carbon::parse($active_at);

        return $startDate->addDays($duration_days);
    }

    public function refund($order_id)
    {
        return Enrollment::where('order_id', $order_id)
            ->update([
                'status' => Enrollment::STATUS_REFUNDED,
            ]);
    }

    public function decreaseSession(Enrollment $enrollment)
    {
        return $enrollment->deductSession();
    }

    public function addSession(Enrollment $enrollment)
    {
        return $enrollment->addSession();
    }

    public function validateForBooking($enrollment_id, $user_id)
    {
        $enrollment = Enrollment::where('id', $enrollment_id)
            ->where('user_id', $user_id)
            ->first();

        if (!$enrollment) {
            return $this->response(true, 'Gói học không tồn tại hoặc không thuộc về bạn.');
        }

        if ($enrollment->status !== Enrollment::STATUS_ACTIVE) {
            return $this->response(true, 'Gói học này không còn hoạt động.');
        }

        if ($enrollment->remaining_sessions <= 0) {
            return $this->response(true, 'Gói học này đã hết buổi học.');
        }

        if ($enrollment->expired_at && Carbon::now()->greaterThan($enrollment->expired_at)) {
            return $this->response(true, 'Gói học này đã hết hạn sử dụng.');
        }

        return $this->response(false, '', $enrollment);
    }
}
