<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Thông báo từ One2Eng')</title>
    <style>
        /* Reset cơ bản */
        body {
            margin: 0;
            padding: 0;
            background-color: #f3f4f6;
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
        }

        .container {
            width: 100%;
            max-width: 600px;
            margin: 0 auto;
            background-color: #ffffff;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }

        .header {
            background-color: #ffffff;
            padding: 30px 40px;
            text-align: center;
            border-bottom: 1px solid #f0f0f0;
        }

        .logo {
            font-size: 24px;
            font-weight: 900;
            color: #2563eb;
            text-decoration: none;
            letter-spacing: -1px;
        }

        .logo span {
            color: #111827;
        }

        .content {
            padding: 40px;
            color: #374151;
            line-height: 1.6;
        }

        .btn-container {
            text-align: center;
            margin: 30px 0;
        }

        .btn {
            display: inline-block;
            padding: 14px 32px;
            background-color: #2563eb;
            color: #ffffff !important;
            text-decoration: none;
            font-weight: 800;
            border-radius: 16px;
            box-shadow: 0 10px 15px -3px rgba(37, 99, 235, 0.3);
            transition: all 0.2s;
        }

        .btn:hover {
            background-color: #1d4ed8;
        }

        .footer {
            background-color: #f9fafb;
            padding: 30px;
            text-align: center;
            font-size: 12px;
            color: #9ca3af;
        }

        .link-text {
            color: #2563eb;
            word-break: break-all;
        }

        .icon-circle {
            width: 60px;
            height: 60px;
            background-color: #eff6ff;
            border-radius: 50%;
            margin: 0 auto 20px auto;
            text-align: center;
            line-height: 60px;
            font-size: 24px;
            color: #2563eb;
        }
        
        .info-box {
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 20px;
            margin: 20px 0;
        }
        
        .info-box p {
            margin: 8px 0;
        }

        @yield('custom-css')
    </style>
</head>

<body>
    <div style="padding: 40px 20px;">
        <div class="container">
            <div class="header">
                <a href="{{ url('/') }}" class="logo">
                    One2<span>Eng</span>
                </a>
            </div>

            <div class="content">
                @yield('content')
            </div>

            <div class="footer">
                <p style="margin-bottom: 10px;">© {{ date('Y') }} One2Eng Education Platform.</p>
                <p>Email này được gửi tự động, vui lòng không trả lời.</p>
                @yield('footer-extra')
            </div>
        </div>
    </div>
</body>

</html>
