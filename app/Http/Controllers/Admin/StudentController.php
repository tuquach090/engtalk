<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\Booking;
use App\Models\Enrollment;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class StudentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Student::with('managers');

        if ($request->has('keyword')) {
            $query->where('name', 'like', '%' . $request->keyword . '%');
        }
        if ($request->has('status')) {
            if ($request->status == 'active') {
                $query->active();
            } elseif ($request->status == 'inactive') {
                $query->inactive();
            } elseif ($request->status == 'deleted') {
                $query->onlyTrashed();
            }
        }

        if ($request->filled('admin_id')) {
            $adminId = $request->admin_id;

            if ($adminId === 'unsubmit') {
                $query->doesntHave('managers');
            } else {
                $query->whereHas('managers', function ($q) use ($adminId) {
                    $q->where('admin_student.admin_id', $adminId);
                });
            }
        }

        $students = $query->latest()->paginate(12)->withQueryString();

        $totalStudents = Student::count();
        $activeCount = Student::active()->count();
        $inactiveCount = Student::inactive()->count();
        $newThisMonth = Student::whereBetween('created_at', [now()->startOfMonth(), now()->endOfMonth()])
            ->count();

        $admins = Admin::active()->whereHas('roles.permissions', function ($query) {
            $query->where('slug', 'students.submit');
        })->get();

        return view('admin.students.index', compact(
            'students',
            'totalStudents',
            'activeCount',
            'inactiveCount',
            'newThisMonth',
            'admins'
        ));
    }

    public function detail(Request $request, Student $student)
    {
        $student->loadMissing([
            'managers',
            'profile',
            'evaluations',
        ]);

        $bookingStatuses = Booking::getStatus();
        $managers = $student->managers ?? collect([]);
        $adminNote = $student->profile?->admin_note;

        // Bảng Bookings: Lọc và phân trang
        $bookingsQuery = $student->bookings()->with(['teacher', 'schedule', 'enrollment.course', 'review', 'evaluation']);

        if ($request->filled('b_date')) {
            $bookingsQuery->whereHas('schedule', function ($q) use ($request) {
                $q->whereDate('date', $request->b_date);
            });
        }
        if ($request->filled('b_teacher')) {
            $bookingsQuery->whereHas('teacher', function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->b_teacher . '%');
            });
        }
        if ($request->filled('b_course')) {
            $bookingsQuery->whereHas('enrollment.course', function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->b_course . '%');
            });
        }
        if ($request->filled('b_status')) {
            $bookingsQuery->where('status', $request->b_status);
        }

        $bookings = $bookingsQuery->latest()->paginate(10, ['*'], 'b_page')->withQueryString();

        // Bảng Enrollments: Lọc và phân trang
        $enrollmentsQuery = $student->enrollments()->with(['course']);

        if ($request->filled('e_course')) {
            $enrollmentsQuery->whereHas('course', function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->e_course . '%');
            });
        }

        $enrollments = $enrollmentsQuery->latest()->paginate(10, ['*'], 'e_page')->withQueryString();

        $cancelReasons = Booking::getCancelReasons();
        $statusCompleted =  Booking::STATUS_COMPLETED;
        $statusCancelled = Booking::STATUS_CANCELLED;
        $statusBooked = Booking::STATUS_BOOKED;

        return view('admin.students.detail', compact(
            'student',
            'bookingStatuses',
            'managers',
            'bookings',
            'enrollments',
            'adminNote',
            'cancelReasons',
            'statusCompleted',
            'statusCancelled',
            'statusBooked'
        ));
    }

    public function submit(Student $student)
    {
        $existingManager = $student->managers()->first();

        if ($existingManager) {
            return redirect()->back()->with(
                'error',
                "Học viên {$student->name} đã được phụ trách bởi {$existingManager->name}"
            );
        }

        $admin = Auth::user();
        $student->managers()->attach($admin->id);

        return redirect()->back()->with('success', 'Bạn đã nhận phụ trách học viên này thành công.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Student $student)
    {
        $enrollments = Enrollment::where('user_id', $student->id)->latest()->get();

        return view('admin.students.edit', compact('student', 'enrollments'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Student $student)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'password' => 'nullable|string|min:6',
            'phone' => 'nullable|string|max:20',
            'date_of_birth' => 'nullable|date',
            'gender' => 'nullable|in:male,female,other',
            'address' => 'nullable|string|max:255',
            'admin_note' => 'nullable|string|max:2000',
        ]);

        $userData = [
            'name' => $request->name,
            'email_verified_at' => $request->has('status')
                ? ($student->email_verified_at ?? now())
                : null,
        ];

        if ($request->filled('password')) {
            $userData['password'] = Hash::make($request->password);
        }

        $student->update($userData);
        $student->profile()->updateOrCreate(
            ['user_id' => $student->id],
            [
                'phone' => $request->phone,
                'date_of_birth' => $request->date_of_birth,
                'gender' => $request->gender,
                'address' => $request->address,
                'admin_note' => $request->admin_note,
            ]
        );

        return redirect()->route('admin.students')->with('success', 'Cập nhật hồ sơ học viên thành công!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Student $student)
    {
        $student->delete();

        return back()->with('success', 'Đã chuyển học viên vào thùng rác');
    }



    public function restore(Student $student)
    {
        $student->restore();

        return back()->with('success', 'Khôi phục tài khoản học viên thành công');
    }
}
