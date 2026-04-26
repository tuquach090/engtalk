<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index(Request $request)
    {
        // Khởi tạo Query Builder (Kèm theo relationship 'order' để tối ưu N+1 query)
        $query = Payment::with('order')->latest();

        // 1. Lọc theo Từ khóa (Mã đơn hàng, IP, ID, Thông điệp lỗi)
        if ($request->filled('keyword')) {
            $keyword = $request->input('keyword');

            $query->where(function ($q) use ($keyword) {
                $q->where('id', $keyword) // Tìm chính xác ID log
                    ->orWhere('ip_address', 'like', '%' . $keyword . '%') // Tìm IP
                    ->orWhere('message', 'like', '%' . $keyword . '%') // Tìm nội dung lỗi
                    ->orWhereHas('order', function ($orderQuery) use ($keyword) {
                        // Tìm mã đơn hàng (order_code) qua relationship
                        $orderQuery->where('order_code', 'like', '%' . $keyword . '%');
                    });
            });
        }

        // 2. Lọc theo Cổng thanh toán (payment_method)
        if ($request->filled('payment_method')) {
            $query->where('payment_method', $request->input('payment_method'));
        }

        // 3. Lọc theo Loại sự kiện (event_type)
        if ($request->filled('event_type')) {
            $query->where('event_type', $request->input('event_type'));
        }

        // 4. Lọc theo Status Code (Phân loại theo dải mã lỗi HTTP)
        if ($request->filled('status_code')) {
            $statusCode = $request->input('status_code');

            if ($statusCode == '200') {
                $query->where('status_code', 200); // Thành công
            } elseif ($statusCode == '400') {
                $query->whereBetween('status_code', [400, 499]); // Lỗi Client (400, 401, 403, 404, 422...)
            } elseif ($statusCode == '500') {
                $query->whereBetween('status_code', [500, 599]); // Lỗi Server (500, 502, 503...)
            } else {
                $query->where('status_code', $statusCode); // Fallback an toàn
            }
        }

        // 5. Thực thi và Phân trang (Giữ lại tham số url)
        $payments = $query->paginate(15)->withQueryString();

        // Truyền Class vào view để gọi trực tiếp các constant và static function
        $PaymentClass = Payment::class;

        return view('admin.payments.index', compact('payments', 'PaymentClass'));
    }
}
