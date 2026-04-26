<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Schedule;
use App\Models\Teacher;
use App\Services\SchedulesService;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TeacherCalendarController extends Controller
{
    public function index(Teacher $teacher)
    {
        $now = Carbon::now();
        $today = $now->toDateString();
        $currentMonth = $now->month;
        $currentYear = $now->year;

        // 1. Thống kê số ca dạy trong ngày hôm nay
        $classesToday = Schedule::where('teacher_id', $teacher->id)
            ->where('date', $today)
            ->where('status', Schedule::STATUS_BOOKED)
            ->count();

        // 2. Thống kê số giờ đang mở trống (AVAILABLE) trong tháng hiện tại
        $availableSlotsThisMonth = Schedule::where('teacher_id', $teacher->id)
            ->whereMonth('date', $currentMonth)
            ->whereYear('date', $currentYear)
            ->where('status', Schedule::STATUS_AVAILABLE)
            ->count();

        // 3. Thống kê số lượng HỌC VIÊN khác nhau đã book lịch trong tháng
        $bookedStudentsThisMonth = Booking::where('teacher_id', $teacher->id)
            ->whereHas('schedule', function ($query) use ($currentMonth, $currentYear) {
                $query->whereMonth('date', $currentMonth)
                    ->whereYear('date', $currentYear);
            })
            ->whereIn('status', [Booking::STATUS_BOOKED, Booking::STATUS_COMPLETED])
            ->distinct('student_id')
            ->count('student_id');

        $timeSlots = Schedule::timeSlots();
        $scheduleStatuses = Schedule::statuses();

        return view('admin.teachers.calendar', compact(
            'teacher',
            'scheduleStatuses',
            'timeSlots',
            'classesToday',
            'availableSlotsThisMonth',
            'bookedStudentsThisMonth'
        ));
    }

    public function events(Request $request, Teacher $teacher, SchedulesService $scheduleService)
    {
        $start = Carbon::parse($request->query('start'))->format('Y-m-d');
        $end = Carbon::parse($request->query('end'))->format('Y-m-d');

        $schedules = Schedule::with(['booking.student'])
            ->where('teacher_id', $teacher->id)
            ->whereBetween('date', [$start, $end])
            ->get();

        $events = $scheduleService->renderEventsForCalendar($schedules);

        return response()->json($events);
    }

    public function edit(Request $request, Teacher $teacher)
    {
        $request->validate([
            'date' => 'required|date'
        ]);

        $date = $request->input('date');

        // Query lấy lịch của GV trong ngày được chọn
        $schedules = Schedule::where('teacher_id', $teacher->id)
            ->where('date', $date)
            ->get();

        // Biến đổi Data thành format Key-Value cho Frontend dễ đọc
        $dailyState = [];
        foreach ($schedules as $schedule) {
            $timeKey = Carbon::parse($schedule->start_time)->format('H:i');
            $dailyState[$timeKey] = $schedule->status;
        }

        return response()->json($dailyState);
    }

    public function update(Request $request, Teacher $teacher, SchedulesService $scheduleService)
    {
        // 1. Validate
        $request->validate([
            'date'  => 'required|date',
            'slots' => 'required|json',
        ]);

        // 2. Chuẩn bị tham số
        $date = $request->input('date');
        $slots = json_decode($request->input('slots'), true);

        if (empty($slots)) {
            return back()->with('info', 'Không có thay đổi nào được thực hiện.');
        }

        // 3. Gọi Service
        try {
            $scheduleService->batchUpdateSlots($teacher->id, $date, $slots, Auth::id());
            return back()->with('success', 'Đã cập nhật lịch dạy ngày ' . date('d/m/Y', strtotime($date)) . ' thành công!');
        } catch (Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}
