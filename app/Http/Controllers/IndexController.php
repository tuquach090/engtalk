<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\Course;
use App\Models\Teacher;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class IndexController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $courses = Course::publish()
            ->where('featured_level', Course::LEVEL_HOT)
            ->latest()
            ->take(3)
            ->get();

        $teachers = Teacher::with('profile')
            ->whereHas('profile', function ($query) {
                $query->where('is_hot', true);
            })->limit(4)->latest()->get();

        $totalTeachers = Teacher::active()->count();
        $totalCourses = Course::publish()->count();
        return view('index.index', compact('courses', 'teachers', 'totalTeachers', 'totalCourses'));
    }

    public function about()
    {
        return view('index.about');
    }

    public function courses()
    {
        return view('index.courses.index');
    }
    public function courses_detail()
    {
        return view('index.courses.detail');
    }
    public function teachers()
    {
        return view('index.teachers.index');
    }
    public function teachers_detail()
    {
        return view('index.teachers.detail');
    }
    public function blog()
    {
        return view('index.blog.index');
    }

    public function blog_detail()
    {
        return view('index.blog.detail');
    }

    public function booking()
    {
        return view('index.booking');
    }
    public function terms()
    {
        return view('index.pages.terms');
    }

    public function check_session()
    {

        $data = [
            'current_guard' => [
                'is_admin'   => Auth::guard('admin')->check(),
                'is_teacher' => Auth::guard('teacher')->check(),
                'is_student' => Auth::guard('web')->check(),
            ],
            'user_details' => [
                'admin'   => Auth::guard('admin')->user(),
                'teacher' => Auth::guard('teacher')->user(),
                'student' => Auth::guard('web')->user(),
            ],
            'session_id' => session()->getId(),
            'all_session_data' => session()->all(),
        ];

        dd($data);
    }

    public function chatbox()
    {
        return view('client.chatbox');
    }

    public function videocall()
    {
        return view('client.videocallscreen');
    }
}
