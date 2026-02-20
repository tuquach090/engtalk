@extends('errors.layout')

@section('title', 'Chưa đăng nhập')
@section('code', '401')

@section('icon')
    <i class="fa-solid fa-user-lock"></i>
@endsection

@section('message')
    Bạn cần đăng nhập để truy cập tài nguyên này. <br>
    Vui lòng xác thực danh tính để tiếp tục.
    
    <div class="mt-6 mb-8">
        {{-- Sửa 'login' thành route login của bạn (ví dụ 'admin.login') nếu cần --}}
        <a href="{{ route('login') }}" class="px-6 py-2.5 rounded-lg bg-indigo-600 text-white hover:bg-indigo-700 transition shadow-lg shadow-indigo-500/30 font-bold">
            <i class="fa-solid fa-right-to-bracket mr-2"></i> Đăng nhập ngay
        </a>
    </div>
@endsection