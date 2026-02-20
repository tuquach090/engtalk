<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\VoucherRequest;
use App\Models\Voucher;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class VoucherController extends Controller
{
    public function index(Request $request)
    {
        $totalvouchers = Voucher::count();
        $activevouchers = Voucher::where('is_active', true)
            ->where(function ($q) {
                $q->whereNull('end_date')->orWhere('end_date', '>=', now());
            })->count();
        $query = Voucher::query();
        if ($keyword = $request->get('keyword')) {
            $query->where(function ($q) use ($keyword) {
                $q->where('code', 'like', "%{$keyword}%")
                    ->orWhere('name', 'like', "%{$keyword}%");
            });
        }
        if ($type = $request->get('type')) {
            $query->where('discount_type', $type);
        }

        if ($status = $request->get('status')) {
            match ($status) {
                'active'   => $query->active(),
                'expired'  => $query->expired(),
                'inactive' => $query->inactive(),
                'deleted' => $query->onlyTrashed(),
                default    => null,
            };
        }

        $vouchers = $query->latest()
            ->paginate(12)
            ->onEachSide(1);

        return view('admin.vouchers.index', compact('vouchers', 'totalvouchers', 'activevouchers'));
    }
    public function create()
    {
        return view('admin.vouchers.create');
    }

    public function store(VoucherRequest $request)
    {
        $validated = $request->validated();

        if ($validated['discount_type'] == 'fixed') {
            $validated['max_discount_amount'] = null;
        }

        Voucher::create($validated);

        return redirect()->route('admin.vouchers')->with('success', 'Tạo mã giảm giá thành công!');
    }

    public function edit(Voucher $voucher)
    {
        return view('admin.vouchers.edit', compact('voucher'));
    }

    /**
     * Xử lý cập nhật voucher
     */
    public function update(VoucherRequest $request, Voucher $voucher)
    {
        $validated = $request->validated();

        if ($validated['discount_type'] == 'fixed') {
            $validated['max_discount_amount'] = null;
        }

        $voucher->update($validated);

        return redirect()->route('admin.vouchers')->with('success', 'Cập nhật mã giảm giá thành công!');
    }

    /**
     * Khôi phục Voucher đã xóa (Restore)
     */
    public function restore(Voucher $voucher)
    {
        $voucher->restore();
        return redirect()->back()->with('success', 'Đã khôi phục thành công voucher: ' . $voucher->code);
    }

    /**
     * Xóa Voucher (Xử lý thông minh: Xóa mềm hoặc Xóa vĩnh viễn)
     */
    public function destroy(Voucher $voucher)
    {

        if ($voucher->trashed()) {
            $voucher->forceDelete();
            $message = 'Đã xóa vĩnh viễn voucher: ' . $voucher->code;
        } else {
            $voucher->delete();
            $message = 'Đã chuyển voucher vào thùng rác: ' . $voucher->code;
        }

        return redirect()->back()->with('success', $message);
    }
}
