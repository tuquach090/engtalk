@extends('errors.layout')

@section('title', 'Truy cập bị từ chối')
@section('code', '403')

@section('icon')
    <i class="fa-solid fa-shield-halved"></i>
@endsection

@section('message')
    {{-- Hiển thị thông báo lỗi cụ thể từ abort(403, 'Message') --}}
    @if($exception->getMessage())
        <span class="text-red-500 font-medium bg-red-50 px-2 py-1 rounded border border-red-100">
            {{ $exception->getMessage() }}
        </span>
    @else
        Rất tiếc, bạn không có quyền truy cập vào trang này. <br>
        Vui lòng liên hệ quản trị viên nếu bạn nghĩ đây là lỗi.
    @endif
@endsection