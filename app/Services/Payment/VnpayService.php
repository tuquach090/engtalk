<?php

namespace App\Services\Payment;

use App\Services\Payment\PaymentInterface;
use App\Models\Order;
use App\Models\Payment;
use App\Services\OrderService;
use App\Services\PaymentService;
use Illuminate\Http\Request;
use Exception;
use Illuminate\Support\Facades\Auth;

class VnpayService implements PaymentInterface
{

    /**
     * Helper response chuẩn (như bạn yêu cầu)
     */
    protected function response(bool $error, string $message, $data = [])
    {
        return (object) [
            'error'   => $error,
            'message' => $message,
            'data'    => (object)$data
        ];
    }

    public function generateSecureHash(array $inputData)
    {
        $secretKey = env('VNP_HASH_SECRET');
        $hashData = $this->buildQueryString($inputData);
        return hash_hmac('sha512', $hashData, $secretKey);
    }

    /**
     * Hàm phụ trợ: Tạo chuỗi truy vấn an toàn cho VNPAY
     */
    private function buildQueryString(array $inputData)
    {
        unset($inputData['vnp_SecureHashType'], $inputData['vnp_SecureHash']);
        $inputData = array_filter($inputData, fn($value) => $value !== '' && $value !== null);
        ksort($inputData);

        $queryData = [];
        foreach ($inputData as $key => $value) {
            $queryData[] = urlencode($key) . '=' . urlencode($value);
        }

        return implode('&', $queryData);
    }

    /**
     * 1. KHỞI TẠO THANH TOÁN
     */
    public function create($order)
    {
        $vnp_Url = env('VNP_URL');
        $vnp_TmnCode = env('VNP_TMN_CODE');

        $inputData = [
            "vnp_Version"    => "2.1.0",
            "vnp_TmnCode"    => $vnp_TmnCode,
            "vnp_Amount"     => round($order->total_amount) * 100, // VNPAY nhận số tiền x100
            "vnp_Command"    => "pay",
            "vnp_CreateDate" => date('YmdHis'),
            "vnp_CurrCode"   => "VND",
            "vnp_IpAddr"     => request()->ip(),
            "vnp_Locale"     => 'vn',
            "vnp_OrderInfo"  => "Thanh toan don hang #" . $order->order_code,
            "vnp_OrderType"  => 'billpayment',
            "vnp_ReturnUrl"  => route('payment.callback'),
            "vnp_TxnRef"     => $order->order_code,
        ];

        // 1. Tạo chuỗi truy vấn (Query String) đã được sắp xếp
        $queryString = $this->buildQueryString($inputData);
        $paymentUrl = $vnp_Url . "?" . $queryString;

        // 2. Tạo chữ ký (Hash) và nối vào URL
        $vnpSecureHash = $this->generateSecureHash($inputData);
        $paymentUrl .= '&vnp_SecureHash=' . $vnpSecureHash;


        $message =  'Tạo link VNPAY thành công';
        $dataRes = [
            'redirect_url' => $paymentUrl,
            'data_payment_log' => [
                'payload_sent' => $inputData,
                'payload_received' => ['payment_url' => $paymentUrl],
                'status_code' => 200,
                'message' => $message
            ]
        ];

        return $this->response(false, $message, $dataRes);
    }


    /**
     * 2. XỬ LÝ CALLBACK (Return Data Only)
     */
    public function callback(Request $request)
    {
        $inputData = $request->all();

        // 1. Lọc chỉ lấy các param bắt đầu bằng "vnp_"
        $vnpData = [];
        foreach ($inputData as $key => $value) {
            if (str_starts_with($key, "vnp_")) {
                $vnpData[$key] = $value;
            }
        }

        // 2. Chuẩn bị khung Response chuẩn (Để Factory luôn nhận được đúng cấu trúc dù lỗi hay không)
        $dataRes = [
            'data_payment_log' => [
                'order_id' => null, // Cập nhật sau khi tìm được Order
                'payload_received' => $inputData,
                'status_code'      => 200,
                'message'          => ''
            ],
            'data_order_update' => [], // Mặc định rỗng, chỉ có data khi tìm thấy Order
            'redirect_url'      => null
        ];

        // 3. Kiểm tra Chữ Ký (Security Hash)
        $vnp_SecureHash = $vnpData['vnp_SecureHash'] ?? '';
        $calculatedHash = $this->generateSecureHash($vnpData);

        if ($calculatedHash !== $vnp_SecureHash) {
            $dataRes['data_payment_log']['message'] = 'Lỗi xác thực chữ ký (Invalid Signature)';
            return $this->response(true, 'Chữ ký VNPAY không hợp lệ. Dữ liệu có thể đã bị can thiệp!', $dataRes);
        }

        // 4. Tìm đơn hàng
        $orderCode = $vnpData['vnp_TxnRef'] ?? null;
        $order = Order::where('order_code', $orderCode)->first();

        if (!$order) {
            $dataRes['data_payment_log']['message'] = "Đơn hàng {$orderCode} không tồn tại trong hệ thống";
            return $this->response(true, "Đơn hàng {$orderCode} không tồn tại", $dataRes);
        }

        // 5. Mapping trạng thái và Message
        $responseCode = $vnpData['vnp_ResponseCode'] ?? '';
        $status = match ($responseCode) {
            '00' => Order::STATUS_PAID,
            '24' => Order::STATUS_CANCELLED,
            default => Order::STATUS_FAILED
        };

        $message = $this->getErrorMessage($responseCode); // Hàm lấy message báo lỗi của bạn

        // 6. Hoàn thiện dữ liệu trả về cho Factory xử lý
        $dataRes['data_payment_log']['order_id'] = $order->id;
        $dataRes['data_payment_log']['message'] = $message;
        $dataRes['redirect_url'] = route('payment.result', ['order_code' => $order->order_code]);

        // Dữ liệu update truyền ra ngoài cho OrderService
        $dataUpdate = [
            'order' => $order,
            'user'  => Auth::user(),
            'transaction_data' => [
                'payment_gateway_code' => $vnpData['vnp_TransactionNo'] ?? null,
                'bank_code'            => $vnpData['vnp_BankCode'] ?? null,
                'description'            => $vnpData['vnp_OrderInfo'] ?? null,
                'amount'               => ($vnpData['vnp_Amount'] ?? 0) / 100, // Chia 100 về tiền thật
            ],
        ];

        if ($status !== Order::STATUS_PAID) {
            $dataUpdate['cancel_reason'] = $message;
        }

        $dataRes['data_order_update'] = [
            'status'      => $status,
            'data_update' => $dataUpdate
        ];


        return $this->response(false, $message, $dataRes);
    }

    /**
     * 3. XỬ LÝ REFUND (Return Data Only)
     */
    public function refund($order, $user)
    {
        // 1. CONFIGURATION
        $apiUrl     = env('VN_REFUND_URL'); // URL riêng cho API (Khác với URL tạo thanh toán)
        $tmnCode    = env('VNP_TMN_CODE');
        $hashSecret = env('VNP_HASH_SECRET');

        if (!$apiUrl || !$tmnCode || !$hashSecret) {
            return $this->response(false, "Chưa cấu hình đủ thông tin VNPAY API trong file .env");
        }

        // 2. LẤY TRANSACTION ID VÀ THÔNG TIN ĐƠN HÀNG
        $order->loadMissing('transactionPayment');
        $paymentTransaction = $order->transactionPayment->first();

        // VNPAY gọi mã này là vnp_TransactionNo
        $vnpTransactionNo = $paymentTransaction ? $paymentTransaction->payment_gateway_code : null;

        if (!$vnpTransactionNo) {
            return $this->response(false, "Không tìm thấy mã giao dịch VNPAY (vnp_TransactionNo) cho đơn hàng #{$order->order_code}");
        }

        // --- QUAN TRỌNG: Lấy thời gian thanh toán gốc ---
        // VNPAY bắt buộc truyền vnp_TransactionDate (Là giá trị vnp_PayDate trả về lúc IPN).
        // Nếu DB của bạn lưu lúc tạo payment log, bạn lấy ra. Ở đây tạm dùng created_at format chuẩn của VNPAY.
        $vnpTransactionDate = $paymentTransaction->created_at->format('YmdHis');

        // 3. CHUẨN BỊ DỮ LIỆU ĐỂ HASH VÀ GỬI
        $vnp_RequestId       = (string) \Illuminate\Support\Str::uuid();
        $vnp_Version         = "2.1.0";
        $vnp_Command         = "refund";
        $vnp_TransactionType = "02"; // 02: Hoàn tiền toàn phần. (03 là Hoàn 1 phần)
        $vnp_TxnRef          = $order->order_code;
        $vnp_Amount          = round($order->total_amount) * 100; // Nhớ nhân 100
        $vnp_OrderInfo       = "Hoan tien don hang " . $order->order_code;
        $vnp_CreateBy        = $user->email ?? 'system'; // Người thực hiện hoàn tiền
        $vnp_CreateDate      = date('YmdHis');
        $vnp_IpAddr          = request()->ip();

        // 4. TẠO CHỮ KÝ (Đặc thù của VNPAY API là nối bằng dấu |)
        $hashData = implode('|', [
            $vnp_RequestId,
            $vnp_Version,
            $vnp_Command,
            $tmnCode,
            $vnp_TransactionType,
            $vnp_TxnRef,
            $vnp_Amount,
            $vnpTransactionNo,
            $vnpTransactionDate,
            $vnp_CreateBy,
            $vnp_CreateDate,
            $vnp_IpAddr,
            $vnp_OrderInfo
        ]);

        $vnp_SecureHash = hash_hmac('sha512', $hashData, $hashSecret);

        // 5. CHUẨN BỊ PAYLOAD JSON
        $dataToSend = [
            "vnp_RequestId"       => $vnp_RequestId,
            "vnp_Version"         => $vnp_Version,
            "vnp_Command"         => $vnp_Command,
            "vnp_TmnCode"         => $tmnCode,
            "vnp_TransactionType" => $vnp_TransactionType,
            "vnp_TxnRef"          => $vnp_TxnRef,
            "vnp_Amount"          => $vnp_Amount,
            "vnp_OrderInfo"       => $vnp_OrderInfo,
            "vnp_TransactionNo"   => $vnpTransactionNo,
            "vnp_TransactionDate" => $vnpTransactionDate,
            "vnp_CreateBy"        => $vnp_CreateBy,
            "vnp_CreateDate"      => $vnp_CreateDate,
            "vnp_IpAddr"          => $vnp_IpAddr,
            "vnp_SecureHash"      => $vnp_SecureHash
        ];

        try {
            // 6. GỌI API VNPAY
            /** @var \Illuminate\Http\Client\Response $response */
            $response = \Illuminate\Support\Facades\Http::post($apiUrl, $dataToSend);

            $jsonResult = $response->json();
            $statusCode = $response->status();

            // 1. Lấy dữ liệu an toàn
            $responseCode = $jsonResult['vnp_ResponseCode'] ?? '-1';
            $vnpMessage   = $jsonResult['vnp_Message'] ?? 'Không có phản hồi từ VNPAY';

            // 2. Data chuẩn bị ghi Log
            $paymentLogData = [
                'payload_sent'     => $dataToSend,
                'payload_received' => $jsonResult,
                'status_code'      => $statusCode,
                'message'          => $vnpMessage
            ];

            // 3. Xử lý trạng thái (VNPAY: '00' là thành công)
            if ($responseCode === '00') {
                // --- THÀNH CÔNG ---
                $dataRes = [
                    'data_payment_log'  => $paymentLogData,

                    'data_order_update' => [
                        'status'      => Order::STATUS_REFUNDED,
                        'data_update' => [
                            'refund_trans_id' => $jsonResult['vnp_TransactionNo'] ?? $vnpTransactionNo,
                            'refunded_at'     => now(),
                        ],
                        'transaction_data'  => [
                            'payment_gateway_code' => $jsonResult['vnp_TransactionNo'] ?? $vnpTransactionNo,
                            'amount'               => ($jsonResult['vnp_Amount'] ?? 0) / 100, // Chia lại 100
                            'description'          => $vnpMessage,
                        ]
                    ],
                ];

                return $this->response(false, 'Hoàn tiền VNPAY thành công: ' . $vnpMessage, $dataRes);
            } else {
                // --- THẤT BẠI ---
                // Code có thể là 91 (Sai ngày giờ), 94 (Giao dịch không hợp lệ), v.v.
                $dataRes = [
                    'data_payment_log'  => $paymentLogData,
                    'data_order_update' => [], // Không cập nhật Order
                    'transaction_data'  => [
                        'payment_gateway_code' => $vnpTransactionNo,
                        'description'          => "Lỗi {$responseCode}: {$vnpMessage}"
                    ]
                ];

                return $this->response(true, 'Hoàn tiền thất bại: ' . $vnpMessage, $dataRes);
            }
        } catch (\Exception $e) {
            $errorMessage = 'Lỗi kết nối API VNPAY: ' . $e->getMessage();

            return $this->response(true, $errorMessage, [
                'data_payment_log' => [
                    'payload_sent' => $dataToSend ?? [],
                    'message'      => $errorMessage
                ]
            ]);
        }
    }


    /**
     * Helper: Mã lỗi VNPAY
     */
    public function getErrorMessage($code)
    {
        return match ($code) {
            '00' => 'Giao dịch thành công',
            '07' => 'Giao dịch bị nghi ngờ (lừa đảo/bất thường).',
            '09' => 'Thẻ/Tài khoản chưa đăng ký Internet Banking.',
            '10' => 'Xác thực thông tin thẻ sai quá 3 lần.',
            '11' => 'Hết hạn chờ thanh toán.',
            '12' => 'Thẻ/Tài khoản bị khóa.',
            '13' => 'Nhập sai OTP.',
            '24' => 'Khách hàng hủy giao dịch.',
            '51' => 'Tài khoản không đủ số dư.',
            '65' => 'Vượt quá hạn mức giao dịch trong ngày.',
            '75' => 'Ngân hàng bảo trì.',
            '79' => 'Nhập sai mật khẩu thanh toán quá nhiều lần.',
            '99' => 'Lỗi không xác định từ VNPAY.',
            default => 'Lỗi không xác định (Mã: ' . $code . ')',
        };
    }
}
