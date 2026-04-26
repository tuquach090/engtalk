<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;

use App\Models\Teacher;
use App\Models\Schedule;
use App\Helpers\CountryHelper;
use App\Models\Booking;
use App\Models\BookingReview;
use App\Models\Enrollment;
use App\Models\Evaluation;
use App\Services\BookingService;
use App\Services\EnrollmentService;
use App\Services\SchedulesService;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;


class BookingController extends Controller
{
    public function index(Request $request)
    {
        // ==========================================================
        // 1. LẤY VÀ KHỞI TẠO CÁC THAM SỐ ĐẦU VÀO
        // ==========================================================
        $currentDate = $request->query('date', now()->toDateString());
        $keyword = $request->query('keyword');
        $region = $request->query('region');

        $timeSlots = Schedule::timeSlots();

        // ==========================================================
        // 2. CHUẨN BỊ DATA QUỐC GIA (Xử lý Helper trong Controller)
        // ==========================================================
        $rawCountries = Teacher::with('profile')->get()->pluck('profile.country')->filter()->unique();
        $countries = [];
        if ($rawCountries) {
            foreach ($rawCountries as $country) {
                $countries[] = (object) [
                    'code' => Str::lower($country),
                    'name' => CountryHelper::findByCode($country)->name ?? $country,
                ];
            }
        }

        // ==========================================================
        // 3. TẠO DATA THANH TRƯỢT NGÀY (DATE SLIDER)
        // ==========================================================
        $weekDates = collect(range(0, 6))->map(function ($i) use ($currentDate) {
            $date = now()->addDays($i);
            $dateStr = $date->format('Y-m-d');

            return (object) [
                'full_date' => $dateStr,
                'day'       => $date->format('d'),
                'month'     => $date->format('m'),
                'label'     => $i === 0 ? 'Hôm nay' : Str::replace('Thứ ', 'T', $date->locale('vi')->dayName),
                'is_active' => $currentDate === $dateStr,
            ];
        });

        // ==========================================================
        // 4. QUERY DANH SÁCH GIÁO VIÊN & LỊCH DẠY
        // ==========================================================
        $query = Teacher::with(['profile', 'categories'])
            ->withWhereHas('schedules', function ($query) use ($currentDate) {
                // Chỉ lấy lịch của ngày hiện tại đang chọn
                $query->where('date', $currentDate);
            });

        // 4.1. Lọc theo Keyword 
        if (!empty($keyword)) {
            $lowerSearch = mb_strtolower($keyword, 'UTF-8');
            $query->where(function ($query) use ($keyword, $lowerSearch) {
                $query->where('name', 'like', "%$keyword%")
                    ->orWhereHas('profile', function ($query) use ($keyword, $lowerSearch) {
                        $query->where('bio', 'like', "%$keyword%")
                            ->orWhereRaw('LOWER(job_titles) LIKE ?', ["%$lowerSearch%"]);
                    })
                    ->orWhereHas('categories', function ($query) use ($keyword) {
                        $query->where('name', 'like', "%$keyword%");
                    });
            });
        }

        // 4.2. Lọc theo Khu vực
        if (!empty($region)) {
            $query->whereHas('profile', function ($query) use ($region) {
                $query->where('country', $region);
            });
        }

        // Thực thi Query & Phân trang
        $teachers = $query->paginate(5)->withQueryString();

        // ==========================================================
        // 5. CHUẨN BỊ DATA CHO MODAL ĐẶT LỊCH (GÓI HỌC)
        // ==========================================================
        $activePackages = [];
        $studentUser = session('user_details.student') ?? Auth::user();

        if ($studentUser) {
            $activePackages = Enrollment::where('user_id', $studentUser->id)
                ->bookable()
                ->get()
                ->map(function ($enrollment) {
                    return (object) [
                        'id' => $enrollment->id,
                        'course_name' => $enrollment->course->name,
                        'remaining_sessions' => $enrollment->remaining_sessions,
                    ];
                })
                ->toArray();
        }

        $hasPackages = count($activePackages) > 0;

        // ==========================================================
        // 6. TRUYỀN HẰNG SỐ MODEL RA VIEW
        // ==========================================================
        $statusAvailable = Schedule::STATUS_AVAILABLE;
        $statusBooked = Schedule::STATUS_BOOKED;

        // ==========================================================
        // 7. TRẢ VỀ VIEW
        // ==========================================================
        return view('client.booking.index', compact(
            'teachers',
            'timeSlots',
            'currentDate',
            'countries',
            'keyword',
            'region',
            'weekDates',
            'activePackages',
            'hasPackages',
            'statusAvailable',
            'statusBooked',
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'teacher_id' => 'required|exists:users,id',
            'time' => 'required|date_format:H:i',
            'date' => 'required|date',
            'enrollment_id' => 'required|exists:enrollments,id',
            'note' => 'nullable|string|max:255',
        ]);


        $bookableCheck = app(BookingService::class)->checkBookable(
            $request->enrollment_id,
            Auth::id(),
            null,
            $request->date,
            $request->time,
            $request->teacher_id
        );

        if ($bookableCheck->error) {
            return redirect()->back()->withErrors($bookableCheck->message)->withInput($request->all());
        }

        $enrollment = $bookableCheck->data['enrollment'];
        $schedule = $bookableCheck->data['schedule'];


        try {
            DB::transaction(function () use ($enrollment, $schedule, $request) {
                // Tạo Booking
                app(BookingService::class)->createBooking(
                    Auth::id(),
                    $request->teacher_id,
                    $schedule->id,
                    $enrollment->id,
                    $request->note
                );

                // Đổi trạng thái lịch thành BOOKED
                app(SchedulesService::class)->bookedSchedule($schedule);

                // Trừ đi 1 buổi học trong gói Enrollment
                app(EnrollmentService::class)->decreaseSession($enrollment);

                // Gửi thông báo (Notification) cho giáo viên về lịch mới được đặt

                // Gọi services tạo meeting room
            });


            $successData = [
                'teacher_name' => $schedule->teacher->name,
                'time'         => $schedule->formatted_time,
                'date'         => $schedule->date->format('d/m/Y'),
                'course_name'  => $enrollment->course_name,
            ];

            return redirect()->back()->with('booking_success_data', $successData);
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'Đã có lỗi xảy ra khi đặt lịch: vui lòng thử lại sau.');
        }
    }

    public function cancel(Request $request)
    {
        // 1. Xác định ai đang là người thao tác trước để làm thông báo cho mượt
        if (Auth::guard('teacher')->check()) {
            $user = Auth::guard('teacher')->user();
            $userType = 'teacher';
            $partnerName = 'học viên'; // Dùng cho thông báo
        } else {
            $user = Auth::user();
            $userType = 'student';
            $partnerName = 'giáo viên'; // Dùng cho thông báo
        }

        if (!$user) {
            return back()->with('error', 'Vui lòng đăng nhập để thực hiện chức năng này.');
        }

        // 2. Validate dữ liệu đầu vào (Tùy biến chữ Giáo viên / Học viên)
        $request->validate([
            'booking_id' => 'required|exists:bookings,id',
            'cancel_reason' => 'required|string|max:500',
        ], [
            'booking_id.required'    => 'Không tìm thấy thông tin lớp học.',
            'cancel_reason.required' => "Vui lòng nhập lý do hủy để {$partnerName} được biết.",
            'cancel_reason.max'      => 'Lý do hủy không được dài quá 500 ký tự.',
        ]);

        // 3. Gọi Service hủy lớp
        $cancel_booking = app(BookingService::class)->cancelBooking(
            $request->booking_id,
            $user->id,
            $userType,
            $request->cancel_reason
        );

        if ($cancel_booking->error) {
            return back()->with('error', $cancel_booking->message);
        }

        // 4. Custom thông báo Success tùy theo Role
        $successMessage = $userType === 'teacher'
            ? 'Đã báo nghỉ thành công! Buổi học đã được hoàn lại cho học viên.'
            : 'Đã hủy ca học thành công. Buổi học đã được hoàn lại vào gói của bạn.';

        return back()->with('success', $successMessage);
    }


    public function review(Request $request)
    {
        $validated = $request->validate([
            'booking_id' => 'required|exists:bookings,id',
            'rating'     => 'required|integer|min:1|max:5',
            'content'    => 'nullable|string|max:1000',
        ], [
            'booking_id.required' => 'Không tìm thấy thông tin ca học.',
            'booking_id.exists'   => 'Ca học không tồn tại trên hệ thống.',
            'rating.required'     => 'Vui lòng chọn số sao đánh giá.',
            'rating.min'          => 'Đánh giá tối thiểu là 1 sao.',
            'rating.max'          => 'Đánh giá tối đa là 5 sao.',
            'content.max'         => 'Nhận xét không được vượt quá 1000 ký tự.',
        ]);

        $studentId = Auth::id();

        // Lấy thông tin ca học và kiểm tra quyền sở hữu
        $booking = Booking::where('id', $validated['booking_id'])
            ->where('student_id', $studentId)
            ->first();

        if (!$booking) {
            return back()->with('error', 'Không tìm thấy ca học hoặc bạn không có quyền đánh giá ca học này.');
        }

        //  Chỉ cho phép đánh giá ca học đã hoàn thành
        if ($booking->status !== Booking::STATUS_COMPLETED) {
            return back()->with('error', 'Bạn chỉ có thể đánh giá những ca học đã hoàn thành.');
        }

        // Kiểm tra xem đã đánh giá chưa (Tránh spam click hoặc F5 gửi lại)
        $alreadyReviewed = BookingReview::where('booking_id', $booking->id)->exists();

        if ($alreadyReviewed) {
            return back()->with('error', 'Bạn đã gửi đánh giá cho ca học này rồi.');
        }

        // LƯU VÀO DATABASE
        BookingReview::create([
            'booking_id' => $booking->id,
            'student_id' => $studentId,
            'teacher_id' => $booking->teacher_id,
            'rating'     => $validated['rating'],
            'content'    => $validated['content'],
        ]);

        return back()->with('success', 'Cảm ơn bạn đã gửi đánh giá. Ý kiến của bạn sẽ giúp cải thiện chất lượng giảng dạy!');
    }

    public function evaluate(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'booking_id'      => 'required|exists:bookings,id',
            'score_speaking'  => 'required|numeric|min:0|max:10',
            'score_listening' => 'required|numeric|min:0|max:10',
            'score_reading'   => 'required|numeric|min:0|max:10',
            'score_writing'   => 'required|numeric|min:0|max:10',
            'feedback'        => 'required|string|min:10',
        ], [
            'booking_id.exists'        => 'Ca học không tồn tại trên hệ thống.',
            'score_speaking.required'  => 'Vui lòng chấm điểm Speaking.',
            'score_listening.required' => 'Vui lòng chấm điểm Listening.',
            'score_reading.required'   => 'Vui lòng chấm điểm Reading.',
            'score_writing.required'   => 'Vui lòng chấm điểm Writing.',
            'score_speaking.max'       => 'Điểm tối đa là 10.',
            'feedback.required'        => 'Vui lòng nhập nhận xét chi tiết.',
            'feedback.min'             => 'Nhận xét quá ngắn, vui lòng góp ý thêm.',
        ]);

        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->withInput()
                ->with('open_evaluate_modal', true);
        }

        $booking = Booking::findOrFail($request->booking_id);

        $averageScore = ($request->score_speaking + $request->score_listening + $request->score_reading + $request->score_writing) / 4;

        Evaluation::updateOrCreate(
            ['booking_id' => $booking->id],
            [
                'student_id'      => $booking->student_id,
                'teacher_id'      => $booking->teacher_id,
                'score_speaking'  => $request->score_speaking,
                'score_listening' => $request->score_listening,
                'score_reading'   => $request->score_reading,
                'score_writing'   => $request->score_writing,
                'average_score'   => round($averageScore, 1),
                'feedback'        => $request->feedback,
            ]
        );

        return back()->with('success', 'Đã lưu đánh giá thành công!');
    }
}
