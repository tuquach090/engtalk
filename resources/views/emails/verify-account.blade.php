<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kích hoạt tài khoản EngTalk</title>
    <style>
        /* Reset cơ bản */
        body { margin: 0; padding: 0; background-color: #f3f4f6; font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; }
        .container { width: 100%; max-width: 600px; margin: 0 auto; background-color: #ffffff; border-radius: 24px; overflow: hidden; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1); }
        .header { background-color: #ffffff; padding: 30px 40px; text-align: center; border-bottom: 1px solid #f0f0f0; }
        .logo { font-size: 24px; font-weight: 900; color: #2563eb; text-decoration: none; letter-spacing: -1px; }
        .logo span { color: #111827; }
        .content { padding: 40px; color: #374151; line-height: 1.6; }
        .btn-container { text-align: center; margin: 30px 0; }
        .btn { display: inline-block; padding: 14px 32px; background-color: #2563eb; color: #ffffff !important; text-decoration: none; font-weight: 800; border-radius: 16px; box-shadow: 0 10px 15px -3px rgba(37, 99, 235, 0.3); transition: all 0.2s; }
        .btn:hover { background-color: #1d4ed8; }
        .footer { background-color: #f9fafb; padding: 30px; text-align: center; font-size: 12px; color: #9ca3af; }
        .link-text { color: #2563eb; word-break: break-all; }
        .icon-circle { width: 60px; height: 60px; background-color: #eff6ff; border-radius: 50%; margin: 0 auto 20px auto; text-align: center; line-height: 60px; font-size: 24px; color: #2563eb; }
    </style>
</head>
<body>
    <div style="padding: 40px 20px;">
        <div class="container">
            <div class="header">
                <a href="{{ url('/') }}" class="logo">
                    Eng<span>Talk</span>
                </a>
            </div>

            <div class="content">
                <div class="icon-circle">
                    📧
                </div>

                <h1 style="margin: 0 0 15px 0; font-size: 24px; font-weight: 800; color: #111827; text-align: center;">
                    Xác thực tài khoản của bạn
                </h1>

                <p style="margin-bottom: 24px;">Xin chào <strong>{{ $user->name }}</strong>,</p>

                <p>Chào mừng bạn gia nhập cộng đồng <strong>EngTalk</strong>! Chúng tôi rất vui khi có bạn đồng hành trên con đường chinh phục tiếng Anh.</p>
                
                <p>Để bắt đầu sử dụng đầy đủ các tính năng (Đặt lịch, Chat với giáo viên...), vui lòng nhấn vào nút bên dưới để xác thực địa chỉ email:</p>

                <div class="btn-container">
                    <a href="{{ $url }}" class="btn">Kích hoạt tài khoản ngay</a>
                </div>

                <p style="font-size: 14px; color: #6b7280; margin-top: 30px;">
                    * Link xác thực này sẽ hết hạn sau 60 phút vì lý do bảo mật.
                </p>
                
                <hr style="border: none; border-top: 1px solid #f0f0f0; margin: 30px 0;">

                <p style="font-size: 13px; margin-bottom: 10px;">Nếu nút bấm không hoạt động, hãy copy đường dẫn dưới đây và dán vào trình duyệt:</p>
                <a href="{{ $url }}" class="link-text" style="font-size: 13px;">{{ $url }}</a>
            </div>

            <div class="footer">
                <p style="margin-bottom: 10px;">© {{ date('Y') }} EngTalk Education Platform.</p>
                <p>Nếu bạn không đăng ký tài khoản này, vui lòng bỏ qua email này.</p>
            </div>
        </div>
    </div>
</body>
</html>