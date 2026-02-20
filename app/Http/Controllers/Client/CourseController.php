<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Course;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    public function index(Request $request)
    {

        $columns = ['id', 'name', 'slug', 'desc', 'thumb', 'total_sessions', 'price', 'sale_price', 'discount_type', 'created_at', 'featured_level'];

        $categories = Category::course()
            ->whereHas('courses', function ($q) {
                $q->publish();
            })
            ->select('id', 'name', 'slug')
            ->withCount(['courses' => function ($query) {
                $query->publish();
            }])
            ->get();

        $query = Course::query()->select($columns)->with(['categories:id,name,slug']);

        $query->when($request->search, function ($q) use ($request) {
            $search = $request->search;
            $q->where(function ($subQ) use ($search) {
                $subQ->where('name', 'like', "%{$search}%")
                    ->orWhere('desc', 'like', "%{$search}%");
            });
        });

        $query->when($request->category, function ($q) use ($request) {
            $q->whereHas('categories', function ($catQ) use ($request) {
                $catQ->where('slug', $request->category);
            });
        });
        
        $courses = $query->publish()->orderBy('featured_level', 'desc')->orderBy('created_at', 'desc')->paginate(6)->withQueryString();

        $levels = Course::levels();
        return view('client.courses.index', compact('categories', 'courses', 'levels'));
    }

    public function detail($slug)
    {
        $course = Course::with('categories', 'stages')->where('slug', $slug)->firstOrFail();
        $levels = Course::levels();
        $categoryIds = $course->categories->pluck('id');
        $relatedCourse = Course::publish()
            ->with('categories')
            ->whereHas('categories', function ($query) use ($categoryIds) {
                $query->whereIn('categories.id', $categoryIds);
            })
            ->where('id', '!=', $course->id)
            ->inRandomOrder()
            ->limit(3)
            ->get();


        return view('client.courses.detail', compact('course', 'relatedCourse', 'levels'));
    }
}
