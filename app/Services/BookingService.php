<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\Schedule;
use App\Services\EnrollmentService;
use App\Services\SchedulesService;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class BookingService
{
    protected $enrollmentService;
    protected $scheduleService;


    public function __construct(EnrollmentService $enrollmentService, SchedulesService $scheduleService)
    {
        $this->enrollmentService = $enrollmentService;
        $this->scheduleService = $scheduleService;
    }

    private function response(bool $error, string $message, $data = [])
    {
        return (object) [
            'error' => $error,
            'message' => $message,
            'data' => $data
        ];
    }



    public function createBooking($student_id, $teacher_id, $schedule_id, $enrollment_id, $note = null)
    {
        $dataCreate = [
            'student_id' => $student_id,
            'teacher_id' => $teacher_id,
            'schedule_id' => $schedule_id,
            'enrollment_id' => $enrollment_id,
            'status' => Booking::STATUS_BOOKED,
            'note' => $note,
            'meeting_link' => \Illuminate\Support\Str::uuid()->toString(),
        ];

        return Booking::create($dataCreate);
    }

    public function checkBookable($enrollment_id, $user_id, $schedule_id = null, $date = null, $time = null, $teacher_id = null)
    {
        // 1. HỎI ENROLLMENT SERVICE
        $enrollmentCheck = $this->enrollmentService->validateForBooking($enrollment_id, $user_id);
        if ($enrollmentCheck->error) {
            return $this->response(true, $enrollmentCheck->message);
        }
        $enrollment = $enrollmentCheck->data;

        // 2. HỎI SCHEDULE SERVICE (Truyền thêm $teacher_id)
        $scheduleCheck = $this->scheduleService->validateForBooking($schedule_id, $date, $time, $teacher_id);
        if ($scheduleCheck->error) {
            return $this->response(true, $scheduleCheck->message);
        }
        $schedule = $scheduleCheck->data;



        // 3. KIỂM TRA LOGIC NỘI TẠI CỦA BOOKING
        // 3.1 Check giới hạn Pending
        $limitCheck = $this->checkPendingLimit($enrollment_id);
        if ($limitCheck->error) {
            return $limitCheck;
        }

        // 3.2 Check trùng lịch
        $overlapCheck = $this->checkOverlapping($user_id, $schedule);
        if ($overlapCheck->error) {
            return $overlapCheck;
        }

        // THÀNH CÔNG
        return $this->response(false, 'Đủ điều kiện đặt lịch', [
            'enrollment' => $enrollment,
            'schedule'   => $schedule
        ]);
    }

    /**
     * Logic Private: Kiểm tra giới hạn số ca học đang chờ
     */
    private function checkPendingLimit($enrollment_id)
    {
        $now = Carbon::now();

        $pendingBookingsCount = Booking::where('enrollment_id', $enrollment_id)
            ->where('status', Booking::STATUS_BOOKED)
            ->whereHas('schedule', function ($query) use ($now) {
                $query->where(function ($q) use ($now) {
                    $q->where('date', '>', $now->toDateString())
                        ->orWhere(function ($subQ) use ($now) {
                            $subQ->where('date', '=', $now->toDateString())
                                ->where('start_time', '>', $now->toTimeString());
                        });
                });
            })
            ->count();

        if ($pendingBookingsCount >= Booking::MAX_PENDING_BOOKINGS) {
            return $this->response(true, 'Bạn chỉ có thể đặt tối đa ' . Booking::MAX_PENDING_BOOKINGS . ' ca học trước mà chưa diễn ra. Vui lòng hoàn thành hoặc hủy bớt các ca học đang chờ trước khi đặt thêm.');
        }

        return $this->response(false, '');
    }

    /**
     * Logic Private: Kiểm tra trùng giờ
     */
    private function checkOverlapping($user_id, $schedule)
    {
        $hasOverlapping = Booking::where('student_id', $user_id)
            ->where('status', Booking::STATUS_BOOKED)
            ->whereHas('schedule', function ($query) use ($schedule) {
                $query->where('date', $schedule->date)
                    ->where('start_time', '<', $schedule->end_time)
                    ->where('end_time', '>', $schedule->start_time);
            })
            ->exists();

        if ($hasOverlapping) {
            return $this->response(true, 'Bạn đã có một ca học khác trùng giờ với ca học này. Vui lòng chọn ca học khác hoặc hủy bớt ca học đang chờ để đặt lịch này.');
        }

        return $this->response(false, '');
    }




    /**
     * Lấy danh sách lớp học sắp tới / chờ học
     * @param int $userId ID của user
     * @param string $role 'student' hoặc 'teacher'
     */
    public function getUpcomingBookings($userId, $role = 'student', $perPage = 5, $pageName = 'upcoming_page')
    {
        $column = $role === 'teacher' ? 'teacher_id' : 'student_id';

        return Booking::with(['teacher.profile', 'student', 'schedule'])
            ->where($column, $userId)
            ->where('status', Booking::STATUS_BOOKED)
            // Tối ưu: Order theo cả ngày và giờ để danh sách chuẩn trình tự thời gian
            ->orderBy(
                Schedule::select('date')
                    ->whereColumn('schedules.id', 'bookings.schedule_id')
                    ->limit(1),
                'asc'
            )
            ->orderBy(
                Schedule::select('start_time')
                    ->whereColumn('schedules.id', 'bookings.schedule_id')
                    ->limit(1),
                'asc'
            )
            ->paginate($perPage, ['*'], $pageName);
    }

    /**
     * Lấy danh sách lịch sử đã học (Bao gồm cả HV vắng mặt)
     * @param int $userId ID của user
     * @param string $role 'student' hoặc 'teacher'
     */
    public function getHistoryBookings($userId, $role = 'student', $perPage = 5, $pageName = 'history_page', $date_from = null, $date_to = null)
    {
        $column = $role === 'teacher' ? 'teacher_id' : 'student_id';

        return Booking::with(['teacher.profile', 'student', 'schedule', 'review', 'evaluation'])
            ->where($column, $userId)
            ->where(function ($query) {
                $query->where('status', Booking::STATUS_COMPLETED)
                    ->orWhere(function ($q) {
                        $q->where('status', Booking::STATUS_CANCELLED)
                            ->where('cancel_reason', Booking::REASON_STUDENT_NO_SHOW);
                    });
            })
            // Dùng để kiểm tra, nếu có truyền ngày thì mới join vào bảng schedule để lọc
            ->when($date_from || $date_to, function ($query) use ($date_from, $date_to) {
                $query->whereHas('schedule', function ($q) use ($date_from, $date_to) {

                    // Lọc "Từ ngày"
                    $q->when($date_from, function ($subQ) use ($date_from) {
                        $subQ->whereDate('date', '>=', $date_from);
                    });

                    // Lọc "Đến ngày"
                    $q->when($date_to, function ($subQ) use ($date_to) {
                        $subQ->whereDate('date', '<=', $date_to);
                    });
                });
            })
            ->orderBy('updated_at', 'desc')
            ->paginate($perPage, ['*'], $pageName);
    }

    /**
     * Lấy danh sách lớp đã hủy (Loại trừ HV vắng mặt)
     * @param int $userId ID của user
     * @param string $role 'student' hoặc 'teacher'
     */
    public function getCancelledBookings($userId, $role = 'student', $perPage = 5, $pageName = 'cancelled_page')
    {
        $column = $role === 'teacher' ? 'teacher_id' : 'student_id';

        return Booking::with(['teacher.profile', 'student', 'schedule'])
            ->where($column, $userId)
            ->where('status', Booking::STATUS_CANCELLED)
            ->where(function ($query) {
                // Tối ưu: Nếu dùng != thì SQL sẽ bỏ qua luôn các dòng có giá trị NULL. 
                // Cần thêm orWhereNull để đảm bảo các lớp hủy không có lý do vẫn được lôi ra.
                $query->where('cancel_reason', '!=', Booking::REASON_STUDENT_NO_SHOW)
                    ->orWhereNull('cancel_reason');
            })
            ->orderBy('updated_at', 'desc')
            ->paginate($perPage, ['*'], $pageName);
    }



    /**
     * Xử lý hủy ca học (Chỉ dành cho Học viên và Giáo viên)
     */
    public function cancelBooking($bookingId, $userId, $userType, $customReasonText)
    {
        // Chặn ngay từ vòng gửi xe nếu không phải student hoặc teacher
        if (!in_array($userType, ['student', 'teacher'])) {
            return $this->response(true, 'Thao tác không hợp lệ. Chức năng này chỉ dành cho Học viên và Giáo viên.');
        }

        // 1. Tìm đúng ca học và kiểm tra quyền sở hữu tuyệt đối
        $column = $userType === 'teacher' ? 'teacher_id' : 'student_id';

        $booking = Booking::with(['schedule', 'enrollment'])
            ->where('id', $bookingId)
            ->where($column, $userId) // Ép buộc ca học phải thuộc về chính user đang thao tác
            ->where('status', Booking::STATUS_BOOKED)
            ->first();

        if (!$booking) {
            return $this->response(true, 'Không tìm thấy ca học này hoặc lớp đã bị hủy/hoàn thành.');
        }

        // 2. Validate Logic thời gian (1 Tiếng + 5 Phút hủy)
        $startDateTime = Carbon::parse($booking->schedule->date)
            ->setTimeFromTimeString($booking->schedule->start_time);

        $isMoreThanOneHour = now()->addHours(Booking::ACTION_LIMIT_HOURS)->lessThan($startDateTime);
        $isWithinGracePeriod = now()->diffInMinutes($booking->created_at) <= Booking::GRACE_PERIOD_MINUTES;

        // Nếu KHÔNG thoả mãn cả 2 điều kiện -> Chặn đứng
        if (!$isMoreThanOneHour && !$isWithinGracePeriod) {
            return $this->response(true, 'Chỉ được phép hủy trước ' . Booking::ACTION_LIMIT_HOURS . ' giờ. Nếu đặt nhầm, bạn chỉ có 5 phút để hủy.');
        }

        // 3. Thực thi Database Transaction
        DB::transaction(function () use ($booking, $userType, $customReasonText) {

            // Xác định Hằng số Lý do hủy
            $reasonConstant = $userType === 'teacher'
                ? Booking::REASON_TEACHER_CANCELLED
                : Booking::REASON_STUDENT_CANCELLED;

            // A. Cập nhật trạng thái Booking
            $booking->update([
                'status'        => Booking::STATUS_CANCELLED,
                'cancel_reason' => $reasonConstant,
                'cancel_note'   => $customReasonText
            ]);

            // B. Hoàn lại 1 buổi học vào gói của học viên
            if ($booking->enrollment) {
                $booking->enrollment->addSession();
            }

            // C. Xử lý trạng thái Lịch dạy (Schedule) của Giáo viên
            if ($booking->schedule) {
                if ($userType === 'student') {
                    // Học viên hủy -> Lịch của GV trống lại -> Mở ra cho người khác đặt
                    $booking->schedule->update(['status' => Schedule::STATUS_AVAILABLE]);
                } else {
                    // Giáo viên hủy -> GV không thể dạy -> Vô hiệu hóa (Disable) lịch này
                    $booking->schedule->update(['status' => Schedule::STATUS_DISABLED]);
                }
            }
        });

        return $this->response(false, 'Đã hủy lớp học thành công.');
    }


    /**
     * Xử lý thay đổi trạng thái ca học bởi Admin (Đóng gói State Machine logic)
     */
    public function changeStatusByAdmin(Booking $booking, array $data)
    {
        $oldStatus = $booking->status;
        $oldCancelReason = $booking->cancel_reason;
        $newStatus = $data['status'] ?? null;

        if (!$newStatus || $oldStatus === $newStatus) {
            return $this->response(false, 'Cập nhật trạng thái thành công!');
        }

        DB::transaction(function () use ($booking, $oldStatus, $newStatus, $oldCancelReason, $data) {
            // 1. Cập nhật Status vào Booking
            $updateData = ['status' => $newStatus];

            if ($newStatus === Booking::STATUS_CANCELLED) {
                $updateData['cancel_reason'] = $data['cancel_reason'] ?? null;
                $updateData['cancel_note'] = $data['cancel_note'] ?? null;
            } else {
                $updateData['cancel_reason'] = null;
                $updateData['cancel_note'] = null;
            }

            $booking->update($updateData);

            // Tải lại quan hệ nếu cần thiết
            $booking->loadMissing(['enrollment', 'schedule']);

            // Danh sách lý do hủy phạt (Học viên bị mất buổi, KHÔNG hoàn trả)
            $noRefundReasons = [
                Booking::REASON_STUDENT_NO_SHOW,
            ];

            // 2. Logic CỘNG BUỔI (Nếu bị Hủy lớp)
            if ($newStatus === Booking::STATUS_CANCELLED && in_array($oldStatus, [Booking::STATUS_BOOKED, Booking::STATUS_COMPLETED])) {
                if ($booking->enrollment) {
                    // Chỉ hoàn lại buổi nếu KHÔNG PHẢI lỗi bị phạt (như học viên vắng mặt)
                    if (!in_array($updateData['cancel_reason'], $noRefundReasons)) {
                        $booking->enrollment->addSession();
                    }
                }

                // 3. Xử lý mở lại Lịch trống hoặc khóa lịch
                if ($booking->schedule) {
                    // Nếu lỗi do học viên -> nhả lịch ra cho người khác đặt
                    if (in_array($updateData['cancel_reason'], [Booking::REASON_STUDENT_CANCELLED, Booking::REASON_STUDENT_NO_SHOW])) {
                        $booking->schedule->update(['status' => Schedule::STATUS_AVAILABLE]);
                    } else {
                        // Nếu do giáo viên/hệ thống -> khóa lịch
                        $booking->schedule->update(['status' => Schedule::STATUS_DISABLED]);
                    }
                }
            }

            // 4. Logic TRỪ BUỔI (Nếu Khôi phục lớp Hủy -> Đã đặt / Hoàn thành)
            if ($oldStatus === Booking::STATUS_CANCELLED && in_array($newStatus, [Booking::STATUS_BOOKED, Booking::STATUS_COMPLETED])) {
                if ($booking->enrollment) {
                    // Trừ buổi chỉ khi lớp lúc Hủy TỪNG ĐƯỢC cộng trả lại.
                    // Nếu nguyên nhân Hủy cũ là lỗi phạt (ko đc cộng session), thì phục hồi KHÔNG trừ session.
                    if (!in_array($oldCancelReason, $noRefundReasons)) {
                        $booking->enrollment->deductSession(); // Trừ lại 1 buổi
                    }
                }

                // Trả lại trạng thái Lịch thành Đã đặt
                if ($booking->schedule) {
                    $booking->schedule->update(['status' => Schedule::STATUS_BOOKED]);
                }
            }
        });

        return $this->response(false, 'Cập nhật trạng thái và tự động điều chỉnh Gói học thành công!');
    }
}
