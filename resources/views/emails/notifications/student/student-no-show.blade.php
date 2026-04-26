@extends('emails.layouts.master')

@section('title', 'Thông báo khóa học - One2Eng')

@section('content')
    <div class="icon-circle" style="background-color: #fee2e2; color: #ef4444;">
        ⚠️ <!-- Icon cảnh báo -->
    </div>

    <h1 style="margin: 0 0 15px 0; font-size: 24px; font-weight: 800; color: #111827; text-align: center;">
        HỌC VIÊN VẮNG MẶT
    </h1>

    <p style="margin-bottom: 24px;">Xin chào <strong>{{ $student->name }}</strong>,</p>

    @if(isset($isAdminAction) && $isAdminAction)
        <p>Quản trị viên đã ghi nhận bạn không tham gia vào ca học sau cùng giáo viên <strong>{{ $booking->teacher->name }}</strong>:</p>
    @else
        <p>Hệ thống ghi nhận bạn đã không tham gia vào ca học sau cùng giáo viên <strong>{{ $booking->teacher->name }}</strong>:</p>
    @endif

    <div class="info-box" style="border-left: 4px solid #ef4444; background-color: #fef2f2; padding: 15px; border-radius: 8px;">
        <p><strong>⏰ Thời gian:</strong> {{ $time }} (Ngày {{ $date }})</p>
        <p><strong>⚠️ Trạng thái:</strong> Bạn đã bị mất (trừ phí) 01 buổi học cho ca học này.</p>
    </div>

    <p>Theo quy định của One2Eng, học viên bắt buộc phải hủy lớp hoặc báo trước giáo viên ít nhất 1 giờ. Nếu học viên không tham gia lớp mà không gỡ lịch báo trước, buổi học đó vẫn được tính chi phí để đảm bảo quyền lợi thời gian đứng lớp của giáo viên.</p>

    <p>Lần tới nếu bận, bạn vui lòng nhớ chủ động vào ứng dụng để Hủy lịch trước giờ học bạn nhé!</p>

    <div class="btn-container" style="text-align: center; margin-top: 30px;">
        <a href="{{ route('student.index') }}" class="btn"
            style="background-color: #ef4444; box-shadow: 0 10px 15px -3px rgba(239, 68, 68, 0.3); color: #fff; padding: 12px 24px; border-radius: 6px; text-decoration: none; font-weight: bold;">Truy cập ứng dụng ngay</a>
    </div>

    <hr style="border: none; border-top: 1px solid #f0f0f0; margin: 30px 0;">
    <p style="font-size: 13px; color: #6b7280;">Hệ thống gửi tự động. Vui lòng không trả lời thư này.</p>
@endsection
