<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Helpers\CountryHelper;
use App\Helpers\SocialMedia;
use App\Http\Requests\StoreTeacherRequest;
use App\Models\Booking;
use App\Models\Teacher;
use App\Services\BookingService;
use App\Services\UploadService;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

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

    public function index(Request $request)
    {
        $teacherId = Auth::guard('teacher')->id();
        $teacher = Teacher::where('id', $teacherId)
            ->withCount('reviews')
            ->withAvg('reviews', 'rating')
            ->first();


        $recentReviews = $teacher->reviews()
            ->with('student')
            ->latest()
            ->paginate(2, ['*'], 'reviews_page');

        $history_date_from = $request->input('history_date_from', null);
        $history_date_to = $request->input('history_date_to', null);


        $upcomingBookings  = $this->bookingService->getUpcomingBookings($teacherId, 'teacher');
        $historyBookings = $this->bookingService->getHistoryBookings($teacherId, 'teacher', 5, 'history_page', $history_date_from, $history_date_to);
        $cancelledBookings = $this->bookingService->getCancelledBookings($teacherId, 'teacher');

        $nearestBooking = $upcomingBookings->first();

        return view('teacher.index', compact(
            'teacher',
            'recentReviews',
            'nearestBooking',
            'upcomingBookings',
            'historyBookings',
            'cancelledBookings'
        ));
    }


    /**
     * Display the user's profile form.
     */
    public function profile()
    {
        $categories = Category::teacher()->get();
        $countries = CountryHelper::getCountries();
        $teacher = Teacher::where('id', Auth::id())->with('categories', 'profile')->first();
        return view('teacher.profile.index', [
            'teacher' => $teacher,
            'categories' => $categories,
            'countries' => $countries,
            'SocialMedia' => SocialMedia::class
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(StoreTeacherRequest $request)
    {
        $user = $request->user();

        // Update User info
        $user->fill($request->only(['name', 'email']));
        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }
        $user->save();

        // Update Teacher Profile
        $profileData = $request->only([
            'slug',
            'job_titles',
            'experience_years',
            'country',
            'video_url',
            'bio',
            'meta_title',
            'meta_desc'
        ]);

        // Filter socials: Remove empty values
        if ($request->has('socials')) {
            $socials = $request->input('socials');
            if (is_array($socials)) {
                $profileData['socials'] = array_filter($socials, function ($value) {
                    return !is_null($value) && $value !== '';
                });
            }
        }

        // Xử lý upload Avatar nếu có
        if ($request->hasFile('avatar')) {
            $avatarPath = $this->uploadService->uploadAvatar($request->file('avatar'), 'photos/shares/avatar/teachers');
            if ($avatarPath) {
                $profileData['avatar'] = $avatarPath;
            }
        }

        $user->teacherProfile()->updateOrCreate(
            ['user_id' => $user->id],
            $profileData
        );

        return back()->with('success', __('teacher.profile.update_success'));
    }
}
