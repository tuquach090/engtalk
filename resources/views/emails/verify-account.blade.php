@extends('emails.layouts.master')

@section('title', 'Kích hoạt tài khoản One2Eng')

@section('content')
    <div class="icon-circle">
        📧
    </div>

    <h1 style="margin: 0 0 15px 0; font-size: 24px; font-weight: 800; color: #111827; text-align: center;">
        Xác thực tài khoản của bạn
    </h1>

    <p style="margin-bottom: 24px;">Xin chào <strong>{{ $user->name }}</strong>,</p>

    <p>Chào mừng bạn gia nhập cộng đồng <strong>One2Eng</strong>! Chúng tôi rất vui khi có bạn đồng hành trên con đường chinh phục tiếng Anh.</p>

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
@endsection
