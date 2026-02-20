<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\Category;
use Illuminate\Support\Facades\Session;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    public function index()
    {
        $columns = ['id', 'name', 'slug', 'desc', 'thumb', 'content', 'created_at', 'updated_at', 'featured_level', 'created_by', 'views'];

        // Lấy Hot Blogs
        $hotBlogs = Blog::publish()
            ->with(['categories:id,name,slug'])
            ->where('featured_level', Blog::LEVEL_HOT)
            ->orderBy('featured_level', 'desc')
            ->limit(3)
            ->get($columns);

        // Lấy Highlight Blogs
        $highlightBlogs = Blog::publish()
            ->with(['categories:id,name,slug'])
            ->where('featured_level', Blog::LEVEL_HIGHLIGHT)
            ->latest()
            ->limit(4)
            ->get($columns);

        // Lấy Top 5 bài viết xem nhiều nhất
        $topViewedBlogs = Blog::publish()
            ->orderBy('views', 'desc') // Sắp xếp lượt xem giảm dần
            ->limit(5)
            ->get($columns);

        // Gom ID để loại trừ khỏi danh sách chính
        $excludeIds = $hotBlogs->pluck('id')->merge($highlightBlogs->pluck('id'))->toArray();

        // Danh sách chính (Phân trang)
        $blogs = Blog::publish()
            ->with(['categories:id,name,slug', 'author'])
            ->whereNotIn('id', $excludeIds)
            ->latest()
            ->paginate(10, $columns);

        // Lấy Categories
        $categories = Category::blog()
            ->whereHas('blogs')
            ->select('id', 'name', 'slug')
            ->withCount(['blogs' => function ($query) {
                $query->publish();
            }])
            ->get();

        return view("client.blogs.index", compact('categories', 'blogs', 'hotBlogs', 'highlightBlogs', 'topViewedBlogs'));
    }
    public function detail($slug)
    {
        $blog = Blog::with('categories', 'author')->where('slug', $slug)->firstOrFail();

        // Tính view bài viết
        $blog->logView();

        // Lấy danh sách ID các category của bài viết hiện tại
        $categoryIds = $blog->categories->pluck('id');
        $relatedBlogs = Blog::publish()
            ->with('categories')
            ->whereHas('categories', function ($query) use ($categoryIds) {
                $query->whereIn('categories.id', $categoryIds);
            })
            ->where('id', '!=', $blog->id) // Loại bỏ bài hiện tại
            ->inRandomOrder()
            ->limit(4)
            ->get();
        $hotBlogs = Blog::publish()
            ->with('categories')
            ->where('featured_level', Blog::LEVEL_HOT)
            ->orderBy('featured_level', 'desc')
            ->limit(3)
            ->get();

        return view('client.blogs.detail', compact('blog', 'hotBlogs', 'relatedBlogs'));
    }

    public function category($slug)
    {
        // 1. Tìm danh mục hiện tại (Nếu sai slug -> 404)
        $currentCategory = Category::where('slug', $slug)->firstOrFail();

        // 2. Cấu hình cột cần lấy (Giống index)
        $columns = [
            'blogs.id',
            'blogs.name',
            'blogs.slug',
            'blogs.desc',
            'blogs.thumb',
            'blogs.content',
            'blogs.created_at',
            'blogs.updated_at',
            'blogs.featured_level',
            'blogs.views',
            'blogs.created_by'
        ];

        // 3. Lấy danh sách bài viết THUỘC danh mục này
        // Lưu ý: Dùng $currentCategory->blogs() để gọi qua quan hệ
        $blogs = $currentCategory->blogs()
            ->publish() // Scope active
            ->with(['categories:id,name,slug', 'author']) // Eager load
            ->latest()
            ->paginate(10, $columns);

        // ======================================================
        // PHẦN SIDEBAR (Copy lại từ index để giữ nguyên giao diện bên phải)
        // ======================================================

        // Top Views
        $topViewedBlogs = Blog::publish()
            ->orderBy('blogs.views', 'desc')
            ->limit(5)
            ->get($columns);

        // Danh sách Category cho Menu bên phải
        $categories = Category::blog()
            ->whereHas('blogs')
            ->select('categories.id', 'categories.name', 'categories.slug')
            ->withCount(['blogs' => function ($q) {
                $tableName = $q->getModel()->getTable();
                $q->where("$tableName.status", 1);
            }])
            ->get();

        // 4. Trả về View (Tái sử dụng view index)
        return view("client.blogs.index", compact(
            'currentCategory', // Biến mới để view biết đang xem danh mục nào
            'blogs',
            'categories',
            'topViewedBlogs'
        ));
    }
}
