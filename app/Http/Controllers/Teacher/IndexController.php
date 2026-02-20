<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Support\Facades\Redirect;
use App\Models\Category;
use App\Helpers\CountryHelper;
use App\Helpers\SocialMedia;
use App\Http\Requests\StoreTeacherRequest;
use App\Models\Teacher;
use Illuminate\Support\Facades\Auth as FacadesAuth;
use App\Services\UploadService;

class IndexController extends Controller
{
    protected $uploadService;

    public function __construct(UploadService $uploadService)
    {
        $this->uploadService = $uploadService;
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('teacher.index');
    }

    public function calendar()
    {
        return view('teacher.calendar');
    }

    /**
     * Display the user's profile form.
     */
    public function profile()
    {
        $categories = Category::teacher()->get();
        $countries = CountryHelper::getCountries();
        $teacher = Teacher::where('id', FacadesAuth::id())->with('categories', 'profile')->first();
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
