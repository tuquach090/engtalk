<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class BlogController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $categories = Category::blog()->latest()->get();

        $query = Blog::with(['categories', 'author']); // Eager load các relations cần thiết để tránh N+1
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                    ->orWhere('slug', 'like', '%' . $search . '%');
            });
        }

        if ($request->filled('category')) {
            $categoryId = $request->input('category');
            $query->whereHas('categories', function ($q) use ($categoryId) {
                $q->where('categories.id', $categoryId);
            });
        }

        if ($request->filled('status')) {
            if ($request->input('status') == 'deleted') {
                $query->onlyTrashed();
            } else {
                $query->where('status', (int)$request->input('status'));
            }
        }

        if ($request->filled('featured_level')) {
            $query->where('featured_level', (int)$request->input('featured_level'));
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

        $blogs =  $query->latest()->paginate(10)->withQueryString();
        $pagination = $blogs->links();

        $totalBlog = Blog::count();
        $totalBlogPublish = Blog::publish()->count();
        $totalViews = Blog::sum('views');
        $totalBlogDraft = Blog::draft()->count();
        $levels = Blog::levels();

        return view('admin.blogs.index', compact('categories', 'blogs', 'pagination', 'totalBlog', 'totalBlogPublish', 'totalBlogDraft', 'totalViews', 'levels'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories  = Category::blog()->get();
        $levels = Blog::levels();
        return view('admin.blogs.create', compact('categories', 'levels'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, Blog $blog)
    {
        $validated = Blog::validation($request);

        // Gán user_id
        $validated['created_by'] = Auth::id();
        if (!empty($validated['thumb'])) {
            $validated['thumb'] = Str::replace(rtrim(config('app.url'), '/'), '', $validated['thumb']);
        }

        // Tạo bài viết
        $blog = Blog::create($validated);

        if ($request->has('category_ids')) {
            $blog->categories()->attach($request->category_ids);
        }

        return redirect()->route('admin.blogs')
            ->with('success', "Đã lưu bài viết \"{$blog->name}\" thành công!");
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Blog $blog)
    {
        $categories  = Category::blog()->get();
        $levels = Blog::levels();
        return view('admin.blogs.edit', compact('blog', 'categories', 'levels'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Blog $blog)
    {
        $validated = Blog::validation($request, $blog->id);

        $validated['updated_by'] = Auth::id();
        if (!empty($validated['thumb'])) {
            $validated['thumb'] = Str::replace(rtrim(config('app.url'), '/'), '', $validated['thumb']);
        }
        $blog->update($validated);

        $blog->categories()->sync($request->input('category_ids', []));

        return redirect()->route('admin.blogs')
            ->with('success', "Đã cập nhật bài viết \"{$blog->name}\" thành công!");
    }

    public function restore(Blog $blog)
    {
        // Kiểm tra trùng lặp trước khi khôi phục
        $exists = Blog::where(function ($q) use ($blog) {
            $q->where('name', $blog->name)
                ->orWhere('slug', $blog->slug);
        })
            ->whereNull('deleted_at')
            ->exists();

        if ($exists) {
            return back()->withErrors(['error' => "Không thể khôi phục! Bài viết {$blog->name} đã tồn tại hoặc bị trùng với bài viết khác."]);
        }

        $blog->restore();
        return back()->with('success', "Đã khôi phục bài viết <b>{$blog->name}</b> thành công!");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Blog $blog)
    {
        $blog->delete();
        return back()->with('success', "Đã chuyển bài viết \"{$blog->name}\" vào thùng rác!");
    }

    public function forceDelete(Blog $blog)
    {
        $name = $blog->name;
        $blog->categories()->detach();
        $blog->forceDelete();

        return back()->with('success', "Bài viết \"{$name}\" đã được xóa vĩnh viễn khỏi Database!");
    }
}
