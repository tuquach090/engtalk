<?php

namespace App\Services\Payment;

use App\Services\Payment\PaymentInterface;
use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Exception;

class MomoService implements PaymentInterface
{
    private function buildErrorResponse($message, $payloadReceived)
    {
        return $this->response(true, $message, [
            'redirect_url'     => route('student.index'),
            'data_payment_log' => [
                'payload_sent'     => [],
                'payload_received' => $payloadReceived,
                'status_code'      => 500,
                'message'          => $message
            ]
        ]);
    }

    private function response(bool $error, string $message, $data = [])
    {
        return (object) [
            'error' => $error,
            'message' => $message,
            'data' => (object)$data
        ];
    }

    public function create($order)
    {
        // 1. Nạp cấu hình từ biến môi trường
        $endpoint    = env('MOMO_ENDPOINT') . "create";
        $partnerCode = env('MOMO_PARTNER_CODE');
        $accessKey   = env('MOMO_ACCESS_KEY');

        // 2. Chuẩn bị dữ liệu
        $requestId       = (string) Str::uuid();
        $orderId         = $order->order_code . "_" . time();
        $amount          = (string) round($order->total_amount);
        $orderInfo       = "Thanh toan don hang #" . $order->order_code;
        $requestType     = "captureWallet";
        $redirectUrl     = route('payment.callback');
        $ipnUrl          = route('payment.webhook');

        // 3. Xử lý ExtraData
        // Dùng JSON_UNESCAPED_UNICODE để giữ nguyên tiếng Việt nếu có
        $extraDataArray = [
            'payment_method' => Payment::METHOD_MOMO,
            'user_email'     => $order->user->email ?? '',
            'order_code'     => $order->order_code
        ];
        $extraData = base64_encode(json_encode($extraDataArray, JSON_UNESCAPED_UNICODE));

        // 4. Gom tham số để KÝ (Signature)
        // Lưu ý: Chỉ đưa vào những tham số MoMo yêu cầu ký
        $rawParams = [
            'accessKey'       => $accessKey,
            'amount'          => $amount,
            'extraData'       => $extraData,
            'ipnUrl'          => $ipnUrl,
            'orderId'         => $orderId,
            'orderInfo'       => $orderInfo,
            'partnerCode'     => $partnerCode,
            'redirectUrl'     => $redirectUrl,
            'requestId'       => $requestId,
            'requestType'     => $requestType,
        ];

        // 5. Tạo chữ ký
        $signature = $this->generateSignature($rawParams);

        // 6. Đóng gói body gửi đi
        $data = $rawParams;
        $data['partnerName'] = "One2Eng Education";
        $data['storeId']     = "MomoTestStore";
        $data['lang']        = 'vi';
        $data['signature']   = $signature;

        // 7. Gửi Request
        try {
            /** @var \Illuminate\Http\Client\Response $response */
            $response = Http::post($endpoint, $data);
            $jsonResult = $response->json();
            $statusCode = $response->status();

            $dataRes = [
                'redirect_url' => $jsonResult['payUrl'],
                'data_payment_log' => [
                    'payload_sent' => $data,
                    'payload_received' => $jsonResult,
                    'status_code' => $statusCode,
                    'message' => $jsonResult['message']
                ]
            ];

            if (isset($jsonResult['payUrl'])) {
                return $this->response(false, $jsonResult['message'], $dataRes);
            }

            throw new Exception($jsonResult['message'] ?? 'Lỗi không xác định từ MoMo');
        } catch (Exception $e) {
            $message = 'Thanh toán thất bại: ' . $e->getMessage();
            return $this->buildErrorResponse($message, []);
        }
    }

    public function refund($order, $user)
    {
        // 1. CONFIGURATION (Lấy trực tiếp từ ENV)
        // Lưu ý: Đảm bảo tệp .env đã được cấu hình đủ các biến môi trường cần thiết
        $endpoint    = env('MOMO_ENDPOINT') . "refund";
        $partnerCode = env('MOMO_PARTNER_CODE');
        $accessKey   = env('MOMO_ACCESS_KEY');

        $ipnUrl          = route('payment.webhook');
        // Kiểm tra sơ bộ để tránh lỗi ngớ ngẩn nếu quên config .env
        if (!$partnerCode || !$accessKey) {
            return $this->response(false, "Chưa cấu hình thông tin Momo (PartnerCode, AccessKey, SecretKey) trong file .env");
        }

        // 2. LẤY TRANSACTION ID
        $order->loadMissing('transactionPayment');

        // Lấy giao dịch thanh toán thành công gần nhất
        $paymentTransaction = $order->transactionPayment->first();
        $transId = $paymentTransaction ? $paymentTransaction->payment_gateway_code : null;

        if (!$transId) {
            return $this->response(false, "Không tìm thấy mã giao dịch Momo (TransId) cho đơn hàng #{$order->order_code}");
        }

        $extraDataArray = [
            'payment_method' => Payment::METHOD_MOMO,
            'user_email'     => $order->user->email ?? '',
            'order_code'     => $order->order_code
        ];
        $extraData = base64_encode(json_encode($extraDataArray, JSON_UNESCAPED_UNICODE));


        // 3. CHUẨN BỊ DỮ LIỆU
        $requestId   = (string) Str::uuid();
        $orderId     = 'REF-' . $order->order_code . '-' . time();
        $amount      = (string) $order->total_amount;
        $description = "Hoàn tiền đơn hàng #" . $order->order_code;

        // 4. TẠO CHỮ KÝ (SIGNATURE)
        // Quy tắc: accessKey=$acessKey&amount=$amount&description=$description&orderId=$orderId&partnerCode=$partnerCode&requestId=$requestId&transId=$transId
        $paramsToHash = [
            'accessKey'   => $accessKey,
            'amount'      => $amount,
            'description' => $description,
            'orderId'     => $orderId,
            'partnerCode' => $partnerCode,
            'requestId'   => $requestId,
            'transId'     => $transId
        ];

        $signature = $this->generateSignature($paramsToHash);

        // 5.Chuẩn bị dữ liệu gửi đi
        $dataToSend = array_merge($paramsToHash, [
            'signature'   => $signature,
            'lang'        => 'vi',
            'requestType' => 'refundMomoWallet',
            'orderInfo'   => $description,
            'extraData'   => $extraData
        ]);


        try {
            /** @var \Illuminate\Http\Client\Response $response */
            $response = Http::post($endpoint, $dataToSend);

            $jsonResult = $response->json();
            $statusCode = $response->status();

            // 1. Lấy Result Code an toàn (Mặc định -1 nếu không có)
            $resultCode = (int) ($jsonResult['resultCode'] ?? -1);
            $momoMessage = $jsonResult['message'] ?? 'Không có phản hồi từ MoMo';
            $transId = $jsonResult['transId'] ?? null; // Mã giao dịch hoàn tiền của MoMo

            // 2. Chuẩn bị dữ liệu ghi Log (Quan trọng: Ghi log dù thành công hay thất bại)
            $paymentLogData = [
                'payload_sent'     => $dataToSend,
                'payload_received' => $jsonResult,
                'status_code'      => $statusCode,
                'message'          => $momoMessage
            ];

            // 3. Xử lý Logic dựa trên Result Code
            if ($resultCode === 0) {
                // --- TRƯỜNG HỢP THÀNH CÔNG (0) ---

                // Cấu trúc dữ liệu trả về khớp với hàm handleResponsePaymentFactory
                $dataRes = [
                    'data_payment_log' => $paymentLogData,

                    // Dữ liệu để update Order
                    'data_order_update' => [
                        'status' => Order::STATUS_REFUNDED, // Chuyển trạng thái đơn sang Đã hoàn tiền
                        'data_update' => [
                            'refund_trans_id' => $transId, // Lưu mã giao dịch hoàn tiền (nếu DB có cột này)
                            'refunded_at'     => now(),
                            // 'cancel_reason'   => $message // Nếu cần lưu lý do
                        ]
                    ],

                    // Dữ liệu giao dịch để hiển thị/redirect
                    'transaction_data' => [
                        'payment_gateway_code' => $transId,
                        'amount'               => $jsonResult['amount'] ?? 0,
                        'description'          => $momoMessage,

                    ]
                ];

                return $this->response(false, 'Hoàn tiền thành công: ' . $momoMessage, $dataRes);
            } else {
                // --- TRƯỜNG HỢP THẤT BẠI (Khác 0) ---
                // Ví dụ: 1006 (Giao dịch không tồn tại), tài khoản không đủ tiền, v.v.

                $dataRes = [
                    'data_payment_log' => $paymentLogData,

                    // Thất bại thì KHÔNG update trạng thái Order (hoặc update thành REFUND_FAILED tùy logic)
                    // Để trống hoặc null thì bên Controller sẽ không chạy hàm update order
                    'data_order_update' => [],

                    'transaction_data' => [
                        'payment_gateway_code'  => $transId,
                        'description' => $momoMessage
                    ]
                ];

                return $this->response(true, 'Hoàn tiền thất bại: ' . $momoMessage, $dataRes);
            }
        } catch (Exception $e) {
            // Lỗi Code hoặc Lỗi Kết nối mạng (Http Exception)
            $errorMessage = 'Lỗi xử lý hoàn tiền: ' . $e->getMessage();

            // Vẫn cố gắng trả về log lỗi nếu có thể
            return $this->response(true, $errorMessage, [
                'data_payment_log' => [
                    'payload_sent' => $dataToSend ?? [],
                    'message'      => $errorMessage
                ]
            ]);
        }
    }

    public function callback(Request $request)
    {
        // 1. VALIDATE SIGNATURE
        if (!$this->checkSignature($request)) {
            return $this->buildErrorResponse('Lỗi xác thực chữ ký (Invalid Signature)', $request->all());
        }

        // 2. PARSE DATA & TÌM ORDER
        $extraData = json_decode(base64_decode($request->input('extraData', '')), true) ?? [];
        $orderCode = $extraData['order_code'] ?? explode('_', $request->orderId ?? '')[0];

        $order = Order::with('user')->where('order_code', $orderCode)->first(); // Eager load user

        if (!$order) {
            return $this->buildErrorResponse("Không tìm thấy đơn hàng: " . ($orderCode ?? 'N/A'), $request->all());
        }

        // 3. XỬ LÝ TRẠNG THÁI (Mapping)
        $resultCode = (int) $request->resultCode;
        $status = match ($resultCode) {
            0       => Order::STATUS_PAID,
            1006    => Order::STATUS_CANCELLED,
            default => Order::STATUS_FAILED, // Có thể thêm các case pending nếu cần
        };

        $message = $this->getErrorMessage($resultCode); // Hoặc lấy từ $request->message của Momo

        // 4. CHUẨN BỊ DATA UPDATE
        $dataUpdate = [
            'order' => $order,
            'user'  => $order->user,
        ];

        if ($status === Order::STATUS_PAID) {
            $dataUpdate['transaction_data'] = [
                'payment_gateway_code' => $request->transId,
                'description'          => $request->orderInfo
            ];
        } else {
            $dataUpdate['cancel_reason'] = $message;
        }

        // 5. TRẢ KẾT QUẢ THÀNH CÔNG
        return $this->response(false, $message, [
            'redirect_url'      => route('payment.result', ['order_code' => $order->order_code]),
            'data_order_update' => [
                'data_update' => $dataUpdate,
                'status'      => $status
            ],
            'data_payment_log'  => [
                'order_id'         => $order->id,
                'payload_sent'     => [],
                'payload_received' => $request->all(),
                'status_code'      => 200,
                'message'          => $message
            ]
        ]);
    }

    /**
     * Tạo chữ ký HMAC SHA256
     */
    private function generateSignature(array $params)
    {
        $secretKey = env('MOMO_SECRET_KEY');

        // 1. Sắp xếp A-Z
        ksort($params);

        // 2. Nối chuỗi format key=value&key=value
        // Dùng array_map tối ưu hơn foreach thủ công
        $query = [];
        foreach ($params as $key => $value) {
            // Ép kiểu string để đảm bảo không lỗi khi nối
            $query[] = $key . '=' . (string)$value;
        }
        $rawHash = implode('&', $query);

        // 3. Hash
        return hash_hmac("sha256", $rawHash, $secretKey);
    }

    /**
     * Kiểm tra chữ ký khi MoMo gọi Callback
     */
    private function checkSignature(Request $request)
    {
        // Danh sách tham số MoMo trả về trong Redirect/IPN
        // Cần lấy chính xác các trường này để hash lại
        $params = [
            'accessKey'    => env('MOMO_ACCESS_KEY', 'F8BBA842ECF85'),
            'amount'       => $request->amount,
            'extraData'    => $request->extraData,
            'message'      => $request->message,
            'orderId'      => $request->orderId,
            'orderInfo'    => $request->orderInfo,
            'orderType'    => $request->orderType,
            'partnerCode'  => $request->partnerCode,
            'payType'      => $request->payType,
            'requestId'    => $request->requestId,
            'responseTime' => $request->responseTime,
            'resultCode'   => $request->resultCode,
            'transId'      => $request->transId
        ];

        $mySignature = $this->generateSignature($params);

        return hash_equals($mySignature, (string) $request->signature);
    }

    public function getErrorMessage($code)
    {
        return match ((int) $code) {
            0       => 'Thành công.',
            9000    => 'Giao dịch đã được xác nhận thành công.',
            10      => 'Hệ thống đang được bảo trì.',
            11      => 'Truy cập bị từ chối.',
            12      => 'Phiên bản API không được hỗ trợ.',
            13      => 'Xác thực doanh nghiệp thất bại.',
            20      => 'Yêu cầu sai định dạng.',
            21      => 'Số tiền giao dịch không hợp lệ.',
            22      => 'Số tiền không nằm trong giới hạn cho phép.',
            40      => 'RequestId bị trùng.',
            41      => 'OrderId bị trùng.',
            42      => 'OrderId không hợp lệ hoặc không tìm thấy.',
            43      => 'Xung đột giao dịch.',
            98      => 'QR Code tạo không thành công.',
            99      => 'Lỗi không xác định từ hệ thống MoMo.',
            1000    => 'Giao dịch chờ người dùng xác nhận.',
            1001    => 'Tài khoản người dùng không đủ tiền.',
            1002    => 'Giao dịch bị từ chối do nhà phát hành.',
            1003    => 'Giao dịch đã bị hủy.',
            1004    => 'Số tiền vượt quá hạn mức thanh toán.',
            1005    => 'URL hoặc QR Code đã hết hạn.',
            1006    => 'Người dùng đã từ chối xác nhận thanh toán.',
            1007    => 'Tài khoản không tồn tại hoặc ngưng hoạt động.',
            4100    => 'Người dùng không đăng nhập thành công.',
            default => 'Lỗi không xác định (Mã: ' . $code . ')',
        };
    }
}
