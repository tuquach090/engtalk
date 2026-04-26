<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Lead;
use Illuminate\Http\Request;

class LeadController extends Controller
{
    public function index(Request $request)
    {
        $query = Lead::query();

        // Lọc theo trạng thái thùng rác
        if ($request->input('status') === 'trash') {
            $query->onlyTrashed();
        }

        // Tìm kiếm theo từ khóa (Tên, Số điện thoại)
        if ($request->filled('keyword')) {
            $keyword = $request->input('keyword');
            $query->where(function ($q) use ($keyword) {
                $q->where('name', 'like', "%{$keyword}%")
                  ->orWhere('phone', 'like', "%{$keyword}%");
            });
        }

        // Lọc theo Nguồn trang (Slug)
        if ($request->filled('slug')) {
            $query->where('slug', $request->input('slug'));
        }

        $leads = $query->orderBy('created_at', 'desc')->paginate(15)->withQueryString();

        // Lấy danh sách slug duy nhất để làm bộ lọc
        $slugs = Lead::select('slug')->whereNotNull('slug')->distinct()->pluck('slug');

        return view('admin.leads.index', compact('leads', 'slugs'));
    }

    public function destroy(Lead $lead)
    {
        $lead->delete();
        return redirect()->back()->with('success', 'Đã chuyển Lead vào thùng rác.');
    }

    public function restore($id)
    {
        $lead = Lead::onlyTrashed()->findOrFail($id);
        $lead->restore();
        return redirect()->back()->with('success', 'Đã khôi phục Lead thành công.');
    }

    public function forceDelete($id)
    {
        $lead = Lead::onlyTrashed()->findOrFail($id);
        $lead->forceDelete();
        return redirect()->back()->with('success', 'Đã xóa vĩnh viễn Lead khỏi hệ thống.');
    }
}
