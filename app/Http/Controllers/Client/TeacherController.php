<?php

namespace App\Http\Controllers\Client;

use App\Helpers\CountryHelper;
use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Teacher;
use App\Models\TeacherProfile;
use Illuminate\Http\Request;

class TeacherController extends Controller
{
    public function index(Request $request)
    {
        $query = Teacher::active()->with('categories', 'profile');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%');
            });
        }
        if ($request->filled('category')) {
            $categorySlug = $request->category;
            if ($categorySlug !== 'all') {
                $query->whereHas('categories', function ($q) use ($categorySlug) {
                    $q->where('slug', $categorySlug);
                });
            }
        }
        if ($request->filled('country')) {
            $countryCode = $request->country;
            if ($countryCode) {
                $query->whereHas('profile', function ($q) use ($countryCode) {
                    $q->where('teacher_profiles.country', $countryCode);
                });
            }
        }

        $teachers = $query->withCount('reviews')
            ->withAvg('reviews', 'rating')
            ->paginate(9);

        $availableCountryCodes = TeacherProfile::query()
            ->whereNotNull('country')
            ->where('country', '!=', '')
            ->distinct()
            ->pluck('country')
            ->toArray();

        $allCountries = CountryHelper::getCountries();
        $countries = $allCountries->whereIn('code', $availableCountryCodes);


        $categories = Category::teacher()
            ->whereHas('teachers')
            ->withCount(['teachers' => function ($query) {
                $query->active();
            }])
            ->get();


        return view('client.teachers.index', compact('teachers', 'categories', 'countries'));
    }

    public function detail(string $slug)
    {
        $teacher =  Teacher::active()
            ->with('categories', 'profile')
            ->withCount('students')
            ->withAvg('reviews', 'rating')
            ->with(['reviews' => function ($query) {
                $query->where('rating', 5)
                      ->whereNotNull('content')
                      ->where('content', '!=', '')
                      ->latest();
            }, 'reviews.student'])
            ->whereHas('profile', function ($query) use ($slug) {
                $query->where('slug', $slug);
            })->firstOrFail();

        // Lọc lấy 1 đánh giá duy nhất trên mỗi học viên và tối đa 5 đánh giá
        $teacher->setRelation('reviews', $teacher->reviews->unique('student_id')->take(5));

        return view('client.teachers.detail', compact('teacher'));
    }
}
