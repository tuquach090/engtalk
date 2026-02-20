<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Page;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Exception;

class PageController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $templates = Page::templates();
        $types = Page::types();
        $status = Page::status();

        $query = Page::query();
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                    ->orWhere('slug', 'like', '%' . $search . '%');
            });
        }



        if ($request->filled('status')) {
            if ($request->input('status') == 'deleted') {
                $query->onlyTrashed();
            } else {
                $query->where('status', (int)$request->input('status'));
            }
        }
        if ($request->filled('template')) {
            $query->where('template', (string)$request->input('template'));
        }
        if ($request->filled('type')) {
            $query->where('type', (string)$request->input('type'));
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

        $pages =  $query->latest()->paginate(8)->withQueryString();


        return view('admin.pages.index', compact('pages', 'templates', 'types', 'status'));
    }

    public function create()
    {
        $templates = Page::templates();
        $types = Page::types();
        $status = Page::status();
        return view('admin.pages.create', compact('templates', 'types', 'status'));
    }

    public function store(Request $request)
    {
        $validated = Page::validation($request);
        $validated['created_by'] = Auth::id();

        $page = Page::create($validated);
        return redirect()->route('admin.pages')->with('success', "Tạo {$page->name} thành công !");
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Page $page)
    {
        $templates = Page::templates();
        $types = Page::types();
        $status = Page::status();
        return view('admin.pages.edit', compact('page', 'templates', 'types', 'status'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Page $page)
    {
        $validated = Page::validation($request, $page->id);
        $validated['updated_by'] = Auth::id();
        $page->update($validated);
        return redirect()->route('admin.pages')->with('success', "Cập nhật {$page->name} thành công !");
    }

    public function destroy(Page $page)
    {
        $page->delete();
        return back()->with('success', "Đã chuyển {$page->name} vào thùng rác!");
    }

    public function restore(Page $page)
    {
        $page->restore();
        return back()->with('success', "Đã khôi phục {$page->name}!");
    }

    public function forceDelete(Page $page)
    {
        $pageName = $page->name;
        $page->forceDelete();
        return back()->with('success', "Đã xóa vĩnh viễn trang {$pageName} khỏi Database!");
    }
}
