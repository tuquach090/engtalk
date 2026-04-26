<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class CourseController extends Controller
{
    public function index(Request $request)
    {
        $query = Course::query()->with(['categories', 'author', 'editor']); // Eager load category, author và editor để tránh N+1 query

        // 1. Tìm kiếm theo tên
        if ($request->filled('q')) {
            $query->where('name', 'like', '%' . $request->q . '%');
        }

        // 2. Lọc theo trạng thái
        if ($request->filled('status')) {
            if ($request->input('status') == 'deleted') {
                $query->onlyTrashed();
            } else {
                $query->where('status', $request->status);
            }
        }

        if ($request->filled('category')) {
            $categorySlug = $request->input('category');
            $query->whereHas('categories', function ($q) use ($categorySlug) {
                $q->where('categories.slug', $categorySlug);
            });
        }

        if ($request->filled('featured_level')) {
            $query->where('featured_level', (int)$request->input('featured_level'));
        }

        // Sắp xếp mới nhất trước
        $courses = $query->latest()->paginate(8);
        $categories = Category::course()->latest()->get();
        $levels = Course::levels();

        return view('admin.courses.index', compact('courses', 'categories', 'levels'));
    }

    public function create()
    {
        $categories = Category::course()->latest()->get();
        $levels = Course::levels();
        return view('admin.courses.create', compact('categories', 'levels'));
    }

    public function store(Request $request)
    {
        $validated = Course::validation($request);
        $validated['created_by'] = Auth::id();
        if (!empty($validated['thumb'])) {
            $validated['thumb'] = Str::replace(rtrim(config('app.url'), '/'), '', $validated['thumb']);
        }
        $course = Course::create($validated);
        if (!empty($validated['stages'])) {
            $course->stages()->createMany($validated['stages']);
        }
        if (!empty($validated['category_id'])) {
            $course->categories()->sync([$validated['category_id']]);
        }
        return redirect()->route('admin.courses')
            ->with('success', "Tạo khóa học {$course->name} thành công!");
    }

    public function edit(Course $course)
    {
        $course->load(['categories', 'stages']);
        $categories = Category::course()->latest()->get();
        $levels = Course::levels();
        return view('admin.courses.edit', compact('course', 'categories', 'levels'));
    }


    public function update(Request $request, Course $course)
    {
        $validated = Course::validation($request, $course->id);
        $validated['updated_by'] = Auth::id();
        if (!empty($validated['thumb'])) {
            $validated['thumb'] = Str::replace(rtrim(config('app.url'), '/'), '', $validated['thumb']);
        }
        $course->update($validated);

        $stagesData = $request->input('stages');

        if (!empty($stagesData)) {
            $sentIds = collect($stagesData)->pluck('id')->filter()->toArray();

            $course->stages()->whereNotIn('id', $sentIds)->delete();
            foreach ($stagesData as $row) {
                $course->stages()->updateOrCreate(
                    ['id' => $row['id'] ?? null],
                    [
                        'name' => $row['name'],
                        'sessions' => $row['sessions'],
                        'description' => $row['description'] ?? null,
                        'checklist' => $row['checklist'] ?? null,
                    ]
                );
            }
        }


        if (!empty($validated['category_id'])) {
            $course->categories()->sync([$validated['category_id']]);
        }

        return redirect()->route('admin.courses')
            ->with('success', "Cập nhật khóa học \"{$course->name}\" thành công!");
    }

    public function destroy(Course $course)
    {
        $course->delete();
        return back()->with('success', "Đã chuyển khóa học \"{$course->name}\" vào thùng rác.");
    }


    public function restore(Course $course)
    {
        $course->restore();
        return back()->with('success', "Đã khôi phục khóa học \"{$course->name}\" thành công.");
    }


    public function forceDelete(Course $course)
    {
        $course->stages()->delete();
        $course->categories()->detach();
        $course->forceDelete();
        return back()->with('success', "Đã xóa vĩnh viễn khóa học \"{$course->name}\".");
    }
}
