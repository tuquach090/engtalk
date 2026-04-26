@extends('emails.layouts.master')

@section('title', 'Thông báo thay đổi lịch học - One2Eng')

@section('content')
    <div class="icon-circle" style="background-color: #f3e8ff; color: #9333ea;">
        🗓️ <!-- Icon giáo viên báo bận -->
    </div>

    <h1 style="margin: 0 0 15px 0; font-size: 24px; font-weight: 800; color: #111827; text-align: center;">
        GIÁO VIÊN BÁO BẬN
    </h1>

    <p style="margin-bottom: 24px;">Xin chào <strong>{{ $student->name }}</strong>,</p>

    @if(isset($isAdminAction) && $isAdminAction)
        <p>Rất tiếc, <strong>Quản trị viên</strong> đã can thiệp hủy lịch học sau của giáo viên <strong>{{ $booking->teacher->name }}</strong> (Lý do: giáo viên báo bận):</p>
    @else
        <p>Rất tiếc, giáo viên <strong>{{ $booking->teacher->name }}</strong> đã có lịch bận đột xuất và không thể tham gia buổi học sau:</p>
    @endif


    <div class="info-box" style="border-left: 4px solid #9333ea;">
        <p><strong>⏰ Thời gian:</strong> {{ $time }} (Ngày {{ $date }})</p>
        <p><strong>ℹ️ Trạng thái:</strong> Hệ thống đã hoàn trả 01 buổi học vào gói của bạn.</p>
    </div>

    <p>Bạn có thể sử dụng buổi học vừa được hoàn lại để đặt lịch mới với giáo viên khác hoặc chọn một khung giờ khác phù hợp
        hơn.</p>

    <div class="btn-container">
        <a href="{{ route('student.index') }}" class="btn"
            style="background-color: #9333ea; box-shadow: 0 10px 15px -3px rgba(147, 51, 234, 0.3);">Đặt lịch học mới
            ngay</a>
    </div>

    <hr style="border: none; border-top: 1px solid #f0f0f0; margin: 30px 0;">
    <p style="font-size: 13px; color: #6b7280;">Chúng tôi rất xin lỗi vì sự bất tiện này. Chúc bạn có những giờ học thú vị
        tiếp theo cùng One2Eng!</p>
@endsection
