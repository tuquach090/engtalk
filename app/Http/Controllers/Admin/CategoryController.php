<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    public function index(Request $request)
    {
        $query = Category::query();

        if ($request->filled('type') && !empty($request->input('type'))) {
            if ($request->input('type') == 'deleted') {
                $query->onlyTrashed();
            } else {
                $query->where('type', $request->type);
            }
        }

        if ($request->filled('keyword')) {
            $keyword = $request->keyword;
            $query->where(function ($q) use ($keyword) {
                $q->where('name', 'like', '%' . $keyword . '%')
                    ->orWhere('slug', 'like', '%' . $keyword . '%');
            });
        }

        if ($request->filled('date_from') || $request->filled('date_to')) {
            $dateColumn = $request->input('date_type', 'created_at');
            if (!in_array($dateColumn, ['created_at', 'updated_at'])) {
                $dateColumn = 'created_at';
            }

            // Lọc từ ngày
            if ($request->filled('date_from')) {
                $query->whereDate($dateColumn, '>=', $request->date_from);
            }

            // Lọc đến ngày
            if ($request->filled('date_to')) {
                $query->whereDate($dateColumn, '<=', $request->date_to);
            }
        }

        $categories = $query->withCount(['blogs', 'courses', 'teachers'])->latest()->paginate(10)->withQueryString();
        $pagination = $categories->links();
        $catType = Category::CAT_TYPE;

        return view('admin.categories.index', compact('pagination', 'categories', 'catType'));
    }

    public function store(Request $request)
    {
        Category::validation($request);
        $data = $request->only('name', 'type', 'slug');
        $category = Category::create($data);

        return back()->with('success', "Đã thêm danh mục {$category->name} thành công!");
    }

    public function update(Request $request, Category $category)
    {
        Category::validation($request, $category->id);
        $data = $request->only('name', 'type', 'slug');
        $category->update($data);
        return back()->with('success', "Đã cập nhật danh mục {$category->name} thành công!");
    }


    public function destroy(Category $category)
    {
        $blockingItems = [];

        // 1. Duyệt qua mảng CAT_TYPE để kiểm tra động
        foreach (Category::CAT_TYPE as $type) {
            // Chuyển 'blog' -> 'blogs', 'course' -> 'courses'
            $relation = Str::plural($type);

            // Kiểm tra xem Model Category có hàm quan hệ này không và có dữ liệu không
            if (method_exists($category, $relation) && $category->$relation()->exists()) {
                // Map tên tiếng Việt để hiển thị lỗi
                $typeName = match ($type) {
                    'blog' => 'bài viết',
                    'course' => 'khóa học',
                    'teacher' => 'giáo viên',
                    default => $type, // Fallback nếu có loại mới chưa dịch
                };
                $blockingItems[] = $typeName;
            }
        }

        // 2. Nếu tìm thấy bất kỳ liên kết nào -> Chặn xóa
        if (!empty($blockingItems)) {
            $msg = 'Không thể xóa! Danh mục này đang có một số ' . implode(', ', $blockingItems) . ' sử dụng. Vui lòng gỡ bỏ nội dung trước.';
            return back()->with(['error' => $msg]);
        }

        $category->delete();
        return back()->with('success', "Đã chuyển danh mục <b>{$category->name}</b> vào thùng rác!");
    }


    public function restore(Category $category)
    {
        // Kiểm tra trùng lặp trước khi khôi phục
        $exists = Category::where(function ($q) use ($category) {
            $q->where('name', $category->name)
                ->orWhere('slug', $category->slug);
        })
            ->whereNull('deleted_at')
            ->exists();

        if ($exists) {
            return back()->withErrors(['error' => "Không thể khôi phục! Tên hoặc slug đang bị trùng."]);
        }

        $category->restore();
        return back()->with('success', "Đã khôi phục danh mục <b>{$category->name}</b> thành công!");
    }

    public function forceDelete(Category $category)
    {
        // 1. Duyệt mảng CAT_TYPE để gỡ liên kết động (Detach)
        foreach (Category::CAT_TYPE as $type) {

            $relation = Str::plural($type); // blog -> blogs

            // Nếu có quan hệ thì gỡ sạch (Xóa trong bảng trung gian)
            if (method_exists($category, $relation)) {
                $category->$relation()->detach();
            }
        }

        // 2. Xóa vĩnh viễn
        $category->forceDelete();
        return back()->with('success', "Đã xóa vĩnh viễn danh mục <b>{$category->name}</b>.");
    }
}
