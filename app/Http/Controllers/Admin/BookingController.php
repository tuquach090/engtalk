<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Enrollment;
use Carbon\Carbon;
use App\Services\BookingService;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    protected $bookingService;

    public function __construct(BookingService $bookingService)
    {
        $this->bookingService = $bookingService;
    }

    public function changeStatus(Request $request, Booking $booking)
    {
        $data = $request->only(['status', 'cancel_reason', 'cancel_note']);

        $response = $this->bookingService->changeStatusByAdmin($booking, $data);

        if ($response->error) {
            return redirect()->back()->with('error', $response->message);
        }

        return redirect()->back()->with('success', $response->message);
    }

    public function index()
    {
        // Lấy danh sách tên khóa học unique từ enrollment
        $coursePackages = Enrollment::select('course_name')
            ->whereNotNull('course_name')
            ->distinct()
            ->pluck('course_name');

        $statusCancelled = Booking::STATUS_CANCELLED;
        $cancelReasons = Booking::getCancelReasons();

        return view('admin.bookings.index', compact('coursePackages', 'statusCancelled', 'cancelReasons'));
    }

    public function getEvents(Request $request)
    {
        // JS truyền lên tháng 0-11, ta cộng thêm 1 để ra 1-12 cho PHP/MySQL
        $monthStr = $request->query('month', Carbon::now()->month - 1);
        $phpMonth = intval($monthStr) + 1;
        $phpYear  = $request->query('year', Carbon::now()->year);

        $query = Booking::with(['teacher', 'student', 'enrollment', 'schedule'])
            ->where('status', Booking::STATUS_BOOKED)
            ->whereHas('schedule', function ($q) use ($phpMonth, $phpYear) {
                $q->whereMonth('date', $phpMonth)
                    ->whereYear('date',  $phpYear);
            });

        // Hỗ trợ tái sử dụng cho tính năng xem lịch riêng của Teacher
        if ($request->filled('teacher_id')) {
            $query->where('teacher_id', $request->query('teacher_id'));
        }

        $bookings = $query->get();

        $events = $bookings->map(function ($booking) {
            $startTime = Carbon::parse($booking->schedule->start_time);
            $endTime = Carbon::parse($booking->schedule->end_time);

            // Nếu giờ kết thúc nhỏ hơn giờ bắt đầu (vd: 23:00 -> 00:00), nghĩa là ca học kết thúc vào ngày hôm sau
            if ($endTime->lessThan($startTime)) {
                $endTime->addDay();
            }

            return [
                'id'             => $booking->id,
                'date'           => $booking->schedule->date->format('Y-m-d'),
                'time'           => $startTime->format('H:i'),
                'duration'       => $startTime->diffInMinutes($endTime),
                'teacher_name'   => optional($booking->teacher)->name ?? 'Chưa rõ',
                'teacher_avatar' => optional($booking->teacher)->avatar_url,
                'student_name'   => optional($booking->student)->name ?? 'Chưa rõ',
                'student_avatar' => optional($booking->student)->avatar_url,
                'package'        => optional($booking->enrollment)->course_name ?? 'Không rõ',
            ];
        });

        return response()->json($events);
    }
}
