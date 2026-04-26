<?php

namespace App\Http\Controllers\Student;

use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Http\RedirectResponse;
use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Enrollment;
use App\Models\Order;
use App\Models\Schedule;
use App\Services\UploadService;
use App\Services\BookingService;

class IndexController extends Controller
{
    protected $uploadService, $bookingService;

    public function __construct(UploadService $uploadService, BookingService $bookingService)
    {
        $this->uploadService = $uploadService;
        $this->bookingService = $bookingService;
    }

    /**
     * Display a listing of the resource.
     */
    public function index(request $request): View
    {
        $user = Auth::user();
        $userId = $user->id;

        $orders = Order::with('items')->where('user_id', $userId)->latest()->paginate(3, ['*'], 'orders_table')->onEachSide(0);
        $enrollments = Enrollment::with('course')->where('user_id', $userId)->latest()->paginate(3, ['*'], 'enrollments_table');

        $upcomingBookings  = $this->bookingService->getUpcomingBookings($userId);
        $completedBookings = $this->bookingService->getHistoryBookings($userId);
        $cancelledBookings = $this->bookingService->getCancelledBookings($userId);

        $nearestBooking = $upcomingBookings->first();

        return view('student.index', compact(
            'user',
            'orders',
            'enrollments',
            'upcomingBookings',
            'completedBookings',
            'cancelledBookings',
            'nearestBooking'
        ));
    }


    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        return view('student.profile.edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(Request $request)
    {
        $user = $request->user();
        $validated = $request->validate([
            'name'          => ['required', 'string', 'max:255'],
            'avatar'        => ['nullable', 'image', 'mimes:jpeg,png,jpg', 'max:2048'],
            'phone'         => ['nullable', 'string', 'max:20'],
            'date_of_birth' => ['nullable', 'date'],
            'gender'        => ['nullable', 'in:male,female,other'],
            'address'       => ['nullable', 'string', 'max:255'],
        ], [
            'name.required' => 'Vui lòng nhập họ tên.',
            'avatar.image'  => 'File tải lên phải là hình ảnh.',
            'avatar.max'    => 'Ảnh đại diện không được quá 2MB.',
        ]);

        $user->fill([
            'name' => $validated['name'],
        ]);

        $profileData = $request->only([
            'phone',
            'date_of_birth',
            'gender',
            'address',
        ]);

        $user->save();

        $currentAvatar = $user->studentProfile->avatar ?? null;
        $avatarPath = $currentAvatar;

        if ($request->hasFile('avatar')) {
            $avatarPath = $this->uploadService->uploadAvatar($request->file('avatar'), 'photos/shares/avatar/students');
            if ($avatarPath) {
                $profileData['avatar'] = $avatarPath;
            }
        }

        $user->studentProfile()->updateOrCreate(
            ['user_id' => $user->id],
            $profileData
        );

        return back()->with('success', 'Cập nhật thông tin cá nhân thành công');
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}
