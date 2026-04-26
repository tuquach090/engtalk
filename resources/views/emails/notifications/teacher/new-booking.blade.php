@extends('emails.layouts.master')

@section('title', 'Lịch dạy mới - One2Eng')

@section('content')
    <div class="icon-circle" style="background-color: #dcfce7; color: #16a34a;">
        📅 <!-- Emoji lịch -->
    </div>

    <h1 style="margin: 0 0 15px 0; font-size: 24px; font-weight: 800; color: #111827; text-align: center;">
        THÔNG BÁO LỊCH DẠY MỚI
    </h1>

    <p style="margin-bottom: 24px;">Xin chào thầy/cô <strong>{{ $teacher->name }}</strong>,</p>

    <p>Hệ thống One2Eng xin thông báo có một học viên vừa đặt lịch học mới với giáo viên. Dưới đây là thông tin chi tiết của
        buổi học:</p>

    <div class="info-box">
        <p><strong>👨‍🎓 Tên học viên:</strong> {{ $booking->student->name }}</p>
        <p><strong>⏰ Thời gian học:</strong> {{ $time }} (Ngày {{ $date }})</p>
        <p><strong>📝 Lưu ý của học viên:</strong>
            @if ($booking->note)
                <em>"{{ $booking->note }}"</em>
            @else
                <span style="color: #9ca3af;">Không có ghi chú</span>
            @endif
        </p>
    </div>

    <p>Vui lòng chuẩn bị sẵn sàng trước <strong>5 phút</strong> và truy cập vào đường dẫn trực tuyến bên dưới để gặp học
        viên:</p>

    <div class="btn-container">
        @if ($booking->meeting_link)
            <a href="{{ $booking->meeting_link }}" class="btn"
                style="background-color: #10b981; box-shadow: 0 10px 15px -3px rgba(16, 185, 129, 0.3);">Vào lớp học ngay
                (Zoom/Meet)</a>
        @else
            <a href="{{ route('teacher.index') }}" class="btn">Xem chi tiết trên hệ thống One2Eng</a>
        @endif
    </div>

    <hr style="border: none; border-top: 1px solid #f0f0f0; margin: 30px 0;">
    <p style="font-size: 13px; color: #6b7280;">Học viên luôn mong chờ những bài học thú vị từ giáo viên. Xin chân thành cảm
        ơn sự đồng hành của bạn!</p>
@endsection
