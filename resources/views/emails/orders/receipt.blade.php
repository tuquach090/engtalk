<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Biên lai đơn hàng #{{ $order->order_code }}</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f7fa;
            margin: 0;
            padding: 0;
            color: #333;
        }
        .container {
            max-width: 600px;
            margin: 20px auto;
            background: #ffffff;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        }
        .header {
            background-color: #2563eb;
            color: white;
            padding: 40px 20px;
            text-align: center;
        }
        .header h1 {
            margin: 0;
            font-size: 24px;
            font-weight: 800;
            letter-spacing: -0.5px;
        }
        .header p {
            margin: 10px 0 0;
            opacity: 0.9;
            font-size: 14px;
        }
        .content {
            padding: 30px;
        }
        .order-info {
            display: flex;
            justify-content: space-between;
            margin-bottom: 30px;
            border-bottom: 1px solid #edf2f7;
            padding-bottom: 20px;
        }
        .info-block h3 {
            margin: 0 0 5px;
            font-size: 10px;
            text-transform: uppercase;
            color: #a0aec0;
            letter-spacing: 1px;
        }
        .info-block p {
            margin: 0;
            font-weight: 700;
            font-size: 14px;
        }
        .table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }
        .table th {
            text-align: left;
            font-size: 10px;
            text-transform: uppercase;
            color: #a0aec0;
            padding-bottom: 10px;
            border-bottom: 2px solid #edf2f7;
        }
        .table td {
            padding: 15px 0;
            border-bottom: 1px solid #edf2f7;
            font-size: 14px;
        }
        .table td.price {
            text-align: right;
            font-weight: 700;
        }
        .summary {
            margin-left: auto;
            width: 200px;
        }
        .summary-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            font-size: 14px;
        }
        .summary-row.total {
            margin-top: 15px;
            padding-top: 15px;
            border-top: 2px solid #edf2f7;
            font-weight: 800;
            color: #2563eb;
            font-size: 18px;
        }
        .footer {
            background-color: #f8fafc;
            padding: 20px;
            text-align: center;
            font-size: 12px;
            color: #718096;
        }
        .btn {
            display: inline-block;
            background-color: #2563eb;
            color: white;
            padding: 12px 24px;
            border-radius: 12px;
            text-decoration: none;
            font-weight: 700;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>One2Eng</h1>
            <p>Cảm ơn bạn đã tin tưởng lựa chọn chúng tôi!</p>
        </div>
        <div class="content">
            <div style="display: table; width: 100%; margin-bottom: 20px;">
                <div style="display: table-cell;">
                    <h3 style="margin: 0; font-size: 10px; text-transform: uppercase; color: #a0aec0; letter-spacing: 1px;">Mã đơn hàng</h3>
                    <p style="margin: 0; font-weight: 700; font-size: 16px;">#{{ $order->order_code }}</p>
                </div>
                <div style="display: table-cell; text-align: right;">
                    <h3 style="margin: 0; font-size: 10px; text-transform: uppercase; color: #a0aec0; letter-spacing: 1px;">Ngày đặt</h3>
                    <p style="margin: 0; font-weight: 700; font-size: 14px;">{{ $order->created_at->format('d/m/Y') }}</p>
                </div>
            </div>

            <div style="margin-bottom: 30px;">
                <h3 style="margin: 0 0 5px; font-size: 10px; text-transform: uppercase; color: #a0aec0; letter-spacing: 1px;">Khách hàng</h3>
                <p style="margin: 0; font-weight: 700; font-size: 14px;">{{ $order->user_name }}</p>
                <p style="margin: 2px 0 0; color: #718096; font-size: 13px;">{{ $order->user_email }}</p>
            </div>

            <table class="table">
                <thead>
                    <tr>
                        <th>Sản phẩm</th>
                        <th style="text-align: right;">Thành tiền</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($order->items as $item)
                    <tr>
                        <td>
                            <div style="font-weight: 700;">{{ $item->course_name }}</div>
                            <div style="font-size: 11px; color: #718096;">Gói {{ $item->duration_month }} tháng</div>
                        </td>
                        <td class="price">
                            {{ number_format($item->sale_price) }}đ
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="summary">
                <div class="summary-row">
                    <span>Tạm tính:</span>
                    <span>{{ number_format($order->subtotal) }}đ</span>
                </div>
                @if($order->voucher_discount_amount > 0)
                <div class="summary-row" style="color: #e53e3e;">
                    <span>Giảm giá:</span>
                    <span>-{{ number_format($order->voucher_discount_amount) }}đ</span>
                </div>
                @endif
                <div class="summary-row total">
                    <span>Tổng cộng:</span>
                    <span>{{ number_format($order->total_amount) }}đ</span>
                </div>
            </div>

            <div style="text-align: center; margin-top: 40px;">
                <p style="font-size: 14px; color: #4a5568;">Bạn có thể xem chi tiết đơn hàng và bắt đầu học ngay tại đây:</p>
                <a href="{{ route('student.index') }}" class="btn">Vào phòng học ngay</a>
            </div>
        </div>
        <div class="footer">
            <p>&copy; {{ date('Y') }} One2Eng Education. All rights reserved.</p>
            <p>Hotline: 1900 1234 5678 | Email: support@one2eng.vn</p>
        </div>
    </div>
</body>
</html>
