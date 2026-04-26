<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Enrollment;

class EnrollmentController extends Controller
{
    public function update(Request $request, Enrollment $enrollment)
    {
        $request->validate([
            'remaining_sessions' => 'required|integer|min:0',
            'expired_at' => 'nullable|date',
        ]);

        if ($enrollment->status === Enrollment::STATUS_REFUNDED) {
            return back()->with('error', 'Không thể sửa gói học đã hoàn tiền.');
        }

        $enrollment->update([
            'remaining_sessions' => $request->remaining_sessions,
            'expired_at' => $request->expired_at,
        ]);

        if ($enrollment->remaining_sessions > 0 && $enrollment->status === Enrollment::STATUS_EXHAUSTED) {
            $enrollment->update(['status' => Enrollment::STATUS_ACTIVE]);
        } elseif ($enrollment->remaining_sessions == 0 && $enrollment->status === Enrollment::STATUS_ACTIVE) {
            $enrollment->update(['status' => Enrollment::STATUS_EXHAUSTED]);
        }

        return back()->with('success', 'Cập nhật thông tin gói học thành công!');
    }
}
