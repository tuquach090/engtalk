@extends('emails.layouts.master')

@section('title', 'Lịch dạy đã bị hủy - One2Eng')

@section('content')
    <div class="icon-circle" style="background-color: #fee2e2; color: #dc2626;">
        ❌ <!-- Emoji X đỏ -->
    </div>

    <h1 style="margin: 0 0 15px 0; font-size: 24px; font-weight: 800; color: #111827; text-align: center;">
        THÔNG BÁO HỦY LỊCH HỌC
    </h1>

    <p style="margin-bottom: 24px;">Xin chào thầy/cô <strong>{{ $teacher->name }}</strong>,</p>

    @if(isset($isAdminAction) && $isAdminAction)
        <p>Hệ thống One2Eng xin thông báo <strong>Quản trị viên</strong> đã xử lý hủy lịch học này (do học viên yêu cầu/vắng mặt). Dưới đây là thông tin chi tiết:</p>
    @else
        <p>Hệ thống One2Eng xin thông báo học viên đã tự hủy lịch học với giáo viên. Dưới đây là thông tin chi tiết:</p>
    @endif

    <div class="info-box" style="border-left: 4px solid #dc2626;">
        <p><strong>👨‍🎓 Tên học viên:</strong> {{ $booking->student->name }}</p>
        <p><strong>⏰ Thời gian dự kiến:</strong> {{ $time }} (Ngày {{ $date }})</p>
        <p><strong>❗ Lý do hủy:</strong> <em>"{{ $booking->cancel_note ?? 'Không có lý do chi tiết' }}"</em></p>
    </div>

    <p>Hệ thống đã tự động hoàn lại buổi học cho học viên và mở lại lịch trống để các học viên khác có thể đặt chỗ (nếu thời gian còn cho phép).</p>

    <div class="btn-container">
        <a href="{{ route('teacher.index') }}" class="btn"
            style="background-color: #4b5563; box-shadow: 0 10px 15px -3px rgba(75, 85, 99, 0.3);">Xem lịch dạy của tôi</a>
    </div>

    <hr style="border: none; border-top: 1px solid #f0f0f0; margin: 30px 0;">
    <p style="font-size: 13px; color: #6b7280;">Mọi thắc mắc vui lòng liên hệ bộ phận hỗ trợ Admin. Xin chân thành cảm ơn sự đồng hành của bạn!</p>
@endsection
