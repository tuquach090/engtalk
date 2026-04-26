<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\Schedule;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Exception;

class SchedulesService
{
    private function response(bool $error, string $message = '', $data = null)
    {
        return (object) [
            'error' => $error,
            'message' => $message,
            'data' => $data,
        ];
    }

    // Hàm chuyển đổi Schedule Collection thành format sự kiện cho FullCalendar
    public function renderEventsForCalendar($schedules)
    {
        return $schedules->map(function ($schedule) {
            $extendedProps = [
                'status' => $schedule->status,
            ];

            if ($schedule->status === Schedule::STATUS_BOOKED) {
                $extendedProps['studentName'] = $schedule->booking->student->name ?? 'Học viên';
                $extendedProps['courseName']  = $schedule->booking->enrollment->course_name ?? 'Khóa học';
                $extendedProps['note']        = $schedule->booking->note ?? 'Không có ghi chú';
            }

            return [
                'title' => Carbon::createFromFormat('H:i:s', $schedule->start_time)->format('H:i'),
                'date' => $schedule->date->format('Y-m-d'),
                'extendedProps' => $extendedProps,
            ];
        })->toArray();
    }

    // Hàm batch update slots (tạo mới hoặc cập nhật trạng thái)
    public function batchUpdateSlots($teacherId, $date, array $slots, $actorId)
    {
        if (empty($slots)) {
            return false;
        }

        // Đưa Transaction vào trong Service để đảm bảo an toàn data ở tầng Business Logic
        DB::beginTransaction();

        try {
            foreach ($slots as $time => $status) {
                if (!in_array($status, [Schedule::STATUS_AVAILABLE, Schedule::STATUS_DISABLED])) {
                    continue; // Bỏ qua nếu data rác
                }

                $startTimeObj = Carbon::createFromFormat('H:i', $time);
                $formattedStartTime = $startTimeObj->format('H:i:s');
                $formattedEndTime   = $startTimeObj->copy()->addMinutes(60)->format('H:i:s');

                // Khóa dòng để check chống trùng/book đè
                $existingSlot = Schedule::where('teacher_id', $teacherId)
                    ->where('date', $date)
                    ->where('start_time', $formattedStartTime)
                    ->lockForUpdate()
                    ->first();

                // Nếu slot đã có học viên đặt -> không cho phép đổi trạng thái
                if ($existingSlot && $existingSlot->status === Schedule::STATUS_BOOKED) {
                    continue;
                }

                if ($existingSlot) {
                    $existingSlot->update([
                        'end_time'   => $formattedEndTime,
                        'status'     => $status,
                        'updated_by' => $actorId
                    ]);
                } else {
                    Schedule::create([
                        'teacher_id' => $teacherId,
                        'date'       => $date,
                        'start_time' => $formattedStartTime,
                        'end_time'   => $formattedEndTime,
                        'status'     => $status,
                        'created_by' => $actorId,
                        'updated_by' => $actorId
                    ]);
                }
            }

            DB::commit();
            return true;
        } catch (Exception $e) {
            DB::rollBack();
            throw $e; // Ném lỗi ra ngoài cho Controller
        }
    }


    public function bookedSchedule($schedule)
    {
        // Cập nhật Atomic: Chỉ đổi sang BOOKED nếu trạng thái hiện tại vẫn đang là AVAILABLE
        $updated = Schedule::where('id', $schedule->id)
            ->where('status', Schedule::STATUS_AVAILABLE)
            ->update(['status' => Schedule::STATUS_BOOKED]);

        // Nếu update = 0 nghĩa là trong tíc tắc vừa rồi đã có thằng khác nhanh tay book mất
        if (!$updated) {
            throw new Exception('Rất tiếc, ca học này vừa bị người khác nhanh tay đặt mất! Vui lòng chọn ca khác.');
        }

        return $schedule;
    }

    public function validateForBooking($schedule_id = null, $date = null, $time = null, $teacher_id = null)
    {
        if (!$schedule_id) {
            if (!$date || !$time || !$teacher_id) { // Yêu cầu thêm teacher_id
                return $this->response(true, 'Bạn phải cung cấp schedule_id hoặc đầy đủ date, time và teacher_id.');
            }

            $startTimeObj = Carbon::createFromFormat('H:i', $time);
            $formattedStartTime = $startTimeObj->format('H:i:s');

            $schedule = Schedule::where('teacher_id', $teacher_id) // Thêm dòng này để fix Bug 2
                ->where('date', $date)
                ->where('start_time', $formattedStartTime)
                ->first();
        } else {
            $schedule = Schedule::find($schedule_id);
        }

        if (!$schedule) {
            return $this->response(true, 'Ca học này không tồn tại trên hệ thống.');
        }

        if ($schedule->status !== Schedule::STATUS_AVAILABLE) {
            return $this->response(true, 'Rất tiếc, ca học này vừa được học viên khác đặt hoặc đã bị đóng.');
        }


        $scheduleDateTime = Carbon::parse($schedule->date->format('Y-m-d') . ' ' . $schedule->start_time);

        if (Carbon::now()->greaterThanOrEqualTo($scheduleDateTime)) {
            return $this->response(true, 'Ca học này đã kết thúc. Vui lòng chọn ca học khác.');
        }

        if (Carbon::now()->addHour(Booking::ACTION_LIMIT_HOURS)->greaterThan($scheduleDateTime)) {
            return $this->response(true, 'Bạn phải đặt lịch trước khi ca học bắt đầu ít nhất ' . Booking::ACTION_LIMIT_HOURS . ' giờ.');
        }

        return $this->response(false, '', $schedule);
    }
}
