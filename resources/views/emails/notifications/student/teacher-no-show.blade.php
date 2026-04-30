@extends('emails.layouts.master')

@section('title', 'Thông báo khóa học - One2Eng')

@section('content')
    <div class="icon-circle" style="background-color: #dcfce7; color: #22c55e;">
        🎁 <!-- Icon quà tặng/hoàn trả -->
    </div>

    <h1 style="margin: 0 0 15px 0; font-size: 24px; font-weight: 800; color: #111827; text-align: center;">
        HOÀN TRẢ LẠI BUỔI HỌC
    </h1>

    <p style="margin-bottom: 24px;">Xin chào <strong>{{ $student->name }}</strong>,</p>

    <p>Thay mặt đội ngũ One2Eng và Ban Quản Lý, chúng tôi gửi lời xin lỗi chân thành nhất đến bạn vì sự cố xảy ra tại ca học lúc <strong>{{ $time }}</strong> ngày <strong>{{ $date }}</strong>.</p>

    @if(isset($isAdminAction) && $isAdminAction)
        <p>Quản trị viên ghi nhận giáo viên <strong>{{ $booking->teacher->name }}</strong> đã không thể tham gia lớp học cùng bạn như chỉ định.</p>
    @else
        <p>Hệ thống ghi nhận giáo viên <strong>{{ $booking->teacher->name }}</strong> đã không thể tham gia lớp học cùng bạn như chỉ định.</p>
    @endif

    <div class="info-box" style="border-left: 4px solid #22c55e; background-color: #f0fdf4; padding: 15px; border-radius: 8px;">
        <p><strong>🎁 Quyền lợi của bạn:</strong> Hệ thống đã tự động hoàn trả (cộng lại) <strong>01 buổi học</strong> vào gói của bạn.</p>
    </div>

    <p>Bạn có thể sử dụng buổi học vừa được hoàn trả này để đặt một lịch mới bất kỳ trên hệ thống ngay lúc này. Phía Ban Quản Lý cũng sẽ ghi nhận lỗi từ phía giáo viên và có biện pháp nhắc nhở để nâng cao chất lượng dịch vụ.</p>

    <div class="btn-container" style="text-align: center; margin-top: 30px;">
        <a href="{{ route('student.index') }}" class="btn"
            style="background-color: #22c55e; box-shadow: 0 10px 15px -3px rgba(34, 197, 94, 0.3); color: #fff; padding: 12px 24px; border-radius: 6px; text-decoration: none; font-weight: bold;">Xem lịch học của tôi</a>
    </div>

    <hr style="border: none; border-top: 1px solid #f0f0f0; margin: 30px 0;">
    <p style="font-size: 13px; color: #6b7280;">Hệ thống gửi tự động. Cảm ơn bạn đã luôn đồng hành cùng One2Eng!</p>
@endsection
