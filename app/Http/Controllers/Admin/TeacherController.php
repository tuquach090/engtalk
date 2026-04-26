<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\CountryHelper;
use App\Helpers\SocialMedia;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTeacherRequest;
use App\Models\Category;
use App\Models\Enrollment;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class TeacherController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Teacher::with(['profile', 'categories']);

        // 1. Filter Keyword
        if ($request->filled('keyword')) {
            $keyword = $request->keyword;
            $query->where(function ($q) use ($keyword) {
                $q->where('name', 'like', '%' . $keyword . '%')
                    ->orWhere('email', 'like', '%' . $keyword . '%');
            });
        }

        // 2. Filter Category
        if ($request->filled('category')) {
            $query->whereHas('categories', function ($q) use ($request) {
                $q->where('categories.id', $request->category);
            });
        }

        // 3. Filter Status
        if ($request->filled('status')) {
            if ($request->status == 'active') {
                $query->active();
            } elseif ($request->status == 'inactive') {
                $query->inactive();
            } elseif ($request->status == 'deleted') {
                $query->onlyTrashed();
            }
        }

        // 4. Filter Date
        if ($request->filled('date_from') || $request->filled('date_to')) {
            $dateColumn = $request->input('date_type', 'created_at');
            if (!in_array($dateColumn, ['created_at', 'updated_at'])) {
                $dateColumn = 'created_at';
            }

            if ($request->filled('date_from')) {
                $query->whereDate($dateColumn, '>=', $request->date_from);
            }
            if ($request->filled('date_to')) {
                $query->whereDate($dateColumn, '<=', $request->date_to);
            }
        }

        $teachers = $query->latest()->paginate(12)->withQueryString();
        $pagination = $teachers->links();

        // Statistics
        $totalTeachers = Teacher::count();
        $activeTeachers = Teacher::active()->count();

        // Data for filters
        $categories = Category::teacher()->get();

        return view('admin.teachers.index', compact('teachers', 'pagination', 'categories', 'totalTeachers', 'activeTeachers'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $socials = SocialMedia::socials()->toJson();
        $countries = CountryHelper::getCountries();
        $categories = Category::teacher()->get();
        return view('admin.teachers.create', compact('socials', 'countries', 'categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreTeacherRequest $request)
    {
        $isActive = (int)$request->input('is_active') == 1;

        // 1. Tạo User (Teacher)
        $userData = $request->only(['name', 'email']);
        $userData['password'] = Hash::make($request->input('password'));
        $userData['email_verified_at'] = $isActive ? now() : null;
        $userData['type'] = 'teacher';

        $user = Teacher::create($userData);

        // 2. Tạo Profile
        $profileData = $request->only([
            'desc',
            'slug',
            'avatar',
            'job_titles',
            'experience_years',
            'country',
            'video_url',
            'bio',
            'socials',
            'is_hot',
            'meta_title',
            'meta_desc',
        ]);

        if (!empty($profileData['avatar'])) {
            $profileData['avatar'] = Str::replace(rtrim(config('app.url'), '/'), '', $profileData['avatar']);
        }

        $user->profile()->create($profileData);

        // 3. Lưu Categories
        if ($request->has('category_ids')) {
            $user->categories()->sync($request->input('category_ids'));
        }

        return redirect()->route('admin.teachers')->with('success', "Đã thêm giáo viên {$user->name} mới thành công!");
    }




    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Teacher $teacher)
    {
        $socials = SocialMedia::socials()->toJson();
        $countries = CountryHelper::getCountries();
        $categories = Category::teacher()->get();
        return view('admin.teachers.edit', compact('socials', 'countries', 'categories', 'teacher'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(StoreTeacherRequest $request, Teacher $teacher)
    {
        $isActive = (int)$request->input('is_active') == 1;

        // 1. Cập nhật User
        $userData = $request->only(['name', 'email']);
        if ($request->filled('password')) {
            $userData['password'] = Hash::make($request->input('password'));
        }
        $userData['email_verified_at'] = $isActive ? ($teacher->email_verified_at ?? now()) : null;

        $teacher->update($userData);

        // 2. Cập nhật Profile
        $profileData = $request->only([
            'desc',
            'slug',
            'avatar',
            'job_titles',
            'experience_years',
            'country',
            'video_url',
            'bio',
            'socials',
            'is_hot',
            'meta_title',
            'meta_desc',
        ]);
        if (!empty($profileData['avatar'])) {
            $profileData['avatar'] = Str::replace(rtrim(config('app.url'), '/'), '', $profileData['avatar']);
        }
        $teacher->profile()->updateOrCreate(
            ['user_id' => $teacher->id],
            $profileData
        );

        // 3. Cập nhật Categories
        if ($request->has('category_ids')) {
            $teacher->categories()->sync($request->input('category_ids'));
        } else {
            $teacher->categories()->detach();
        }

        return redirect()->route('admin.teachers')->with('success', "Đã cập nhật thông tin giáo viên {$teacher->name} thành công!");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Teacher $teacher)
    {
        $teacher->delete();
        return back()->with('success', "Đã chuyển giáo viên <b>{$teacher->name}</b> vào thùng rác!");
    }

    public function restore(Teacher $teacher)
    {
        $teacher->restore();
        return back()->with('success', "Đã khôi phục giáo viên <b>{$teacher->name}</b> thành công!");
    }

    public function forceDelete(Teacher $teacher)
    {
        // Xóa profile và quan hệ categories trước
        if ($teacher->profile) {
            $teacher->profile()->delete();
        }
        $teacher->categories()->detach();

        $teacher->forceDelete();

        return back()->with('success', "Đã xóa vĩnh viễn giáo viên <b>{$teacher->name}</b>.");
    }
}
