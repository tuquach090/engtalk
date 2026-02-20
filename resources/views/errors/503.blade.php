@extends('errors.layout')

@section('title', 'Đang bảo trì')
@section('code', '503')

@section('icon')
    <i class="fa-solid fa-screwdriver-wrench"></i>
@endsection

@section('message')
    Hệ thống đang được nâng cấp để phục vụ bạn tốt hơn. <br>
    Chúng tôi sẽ quay trở lại ngay lập tức!

    {{-- Hiển thị thẻ input để bypass bảo trì (nếu bạn setup secret) --}}
    @if ($exception->getMessage())
        <div class="mt-4 text-sm text-gray-400 mb-10">Note: {{ $exception->getMessage() }}</div>
    @endif
@endsection

@section('buttons')
    {{-- Nút Tải lại trang: Để user check xem xong chưa --}}
    <button onclick="window.location.reload()"
        class="px-6 py-2.5 rounded-lg bg-blue-600 text-white hover:bg-blue-700 transition font-medium shadow-lg shadow-blue-500/30">
        <i class="fa-solid fa-rotate-right mr-2"></i> Tải lại trang
    </button>

@endsection
