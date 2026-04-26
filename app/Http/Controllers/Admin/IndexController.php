<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Student;
use App\Models\Booking;
use App\Models\Teacher;
use App\Models\Enrollment;
use App\Models\BookingReview;
use Carbon\Carbon;

class IndexController extends Controller
{
    public function index(Request $request)
    {
        $month = $request->get('month', date('m'));
        $year = $request->get('year', date('Y'));
        
        $startOfMonth = Carbon::createFromDate($year, $month, 1)->startOfMonth();
        $endOfMonth = $startOfMonth->copy()->endOfMonth();
        $startOfLastMonth = $startOfMonth->copy()->subMonth()->startOfMonth();
        $endOfLastMonth = $startOfMonth->copy()->subMonth()->endOfMonth();

        // 1. Stats Cards
        $totalRevenue = Order::where('status', Order::STATUS_PAID)
            ->whereBetween('paid_at', [$startOfMonth, $endOfMonth])
            ->sum('total_amount');
            
        $lastMonthRevenue = Order::where('status', Order::STATUS_PAID)
            ->whereBetween('paid_at', [$startOfLastMonth, $endOfLastMonth])
            ->sum('total_amount');
            
        $revenueGrowth = $lastMonthRevenue > 0 ? round((($totalRevenue - $lastMonthRevenue) / $lastMonthRevenue) * 100) : ($totalRevenue > 0 ? 100 : 0);

        $totalStudents = Student::count();
        $newStudentsThisMonth = Student::whereBetween('created_at', [$startOfMonth, $endOfMonth])->count();
        $newStudentsLastMonth = Student::whereBetween('created_at', [$startOfLastMonth, $endOfLastMonth])->count();
        $studentGrowth = $newStudentsLastMonth > 0 ? round((($newStudentsThisMonth - $newStudentsLastMonth) / $newStudentsLastMonth) * 100) : ($newStudentsThisMonth > 0 ? 100 : 0);

        $activeClasses = Booking::where('status', Booking::STATUS_BOOKED)->count();
        $totalTeachers = Teacher::count();
        
        $classGrowth = 0; // Tạm thời đặt 0% cho lớp học và giáo viên vì khó tính dựa trên snapshot
        $teacherGrowth = 0;

        // 2. Charts Data
        // Line Chart: Revenue per day for the selected month
        $revenueChartLabels = [];
        $revenueChartData = [];
        $daysInMonth = $startOfMonth->daysInMonth;
        
        // Cache data for optimization
        $ordersThisMonth = Order::where('status', Order::STATUS_PAID)
            ->whereBetween('paid_at', [$startOfMonth, $endOfMonth])
            ->get();
            
        for ($i = 1; $i <= $daysInMonth; $i++) {
            $date = $startOfMonth->copy()->addDays($i - 1);
            $revenueChartLabels[] = $date->format('d/m');
            // Tính tổng theo ngày cụ thể
            $revenueChartData[] = $ordersThisMonth->filter(function($order) use ($date) {
                return Carbon::parse($order->paid_at)->isSameDay($date);
            })->sum('total_amount');
        }

        // 3. Published Courses (Biểu đồ Tỷ lệ khóa học)
        $publishedCourses = \App\Models\Course::publish()->withCount('enrollments')->orderByDesc('enrollments_count')->get();
        $pieLabels = $publishedCourses->pluck('name')->toArray();
        $pieData = $publishedCourses->pluck('enrollments_count')->toArray();
        // Cung cấp một mảng màu đủ lớn cho nhiều khóa học
        $pieColors = ['#3b82f6', '#a855f7', '#f97316', '#10b981', '#f43f5e', '#ec4899', '#8b5cf6', '#06b6d4', '#eab308', '#ef4444', '#14b8a6'];

        // 4. Pending Tasks (Orders pending/processing) - Lấy mới nhất không phụ thuộc bộ lọc tháng
        $pendingOrders = Order::whereIn('status', [Order::STATUS_PENDING, Order::STATUS_PROCESSING])
            ->latest()
            ->take(5)
            ->get();

        // 5. Lớp học đã kết thúc - Thay cho Phản hồi mới nhất
        $completedBookings = Booking::with(['teacher', 'enrollment.user', 'review', 'evaluation'])
            ->where('status', Booking::STATUS_COMPLETED)
            ->latest()
            ->take(5)
            ->get();

        // 6. Học viên mới của tháng - Thay cho bảng đăng ký
        $recentStudents = Student::with('profile')
            ->whereBetween('created_at', [$startOfMonth, $endOfMonth])
            ->latest()
            ->take(10)
            ->get();

        return view('admin.index', compact(
            'totalRevenue', 'totalStudents', 'activeClasses', 'totalTeachers',
            'revenueGrowth', 'studentGrowth', 'classGrowth', 'teacherGrowth',
            'revenueChartLabels', 'revenueChartData',
            'publishedCourses', 'pieLabels', 'pieData', 'pieColors',
            'pendingOrders', 
            'completedBookings',
            'recentStudents',
            'month', 'year'
        ));
    }

    public function settings()
    {
        return view('admin.settings');
    }
}
