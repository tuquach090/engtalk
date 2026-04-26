@extends('layouts.app')

@section('title', 'Kích hoạt tài khoản | One2Eng')

@section('content')
    <div class="min-h-[70vh] flex items-center justify-center bg-[#F5F7FA] py-16 px-4 sm:px-6 lg:px-8">
        <div data-aos="zoom-in" data-aos-duration="800"
            class="max-w-xl w-full bg-white rounded-[2rem] shadow-xl p-8 md:p-12 border border-gray-100 text-center relative overflow-hidden">

            <!-- Decorative Background -->
            <div class="absolute top-0 left-0 w-full h-32 bg-gradient-to-br from-blue-50 to-indigo-50 rounded-t-[2rem]">
            </div>

            <div class="relative z-10">
                <!-- Icon -->
                <div class="mx-auto w-24 h-24 bg-white rounded-full flex items-center justify-center mb-6 shadow-md border border-gray-100 relative">
                    <div class="absolute inset-2 bg-blue-50 rounded-full flex items-center justify-center">
                        <i class="fa-solid fa-envelope-open-text text-4xl text-blue-600"></i>
                    </div>
                    <!-- Notification dot animation -->
                    <span class="absolute top-2 right-2 flex h-4 w-4">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-red-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-4 w-4 bg-red-500 border-2 border-white"></span>
                    </span>
                </div>

                <h2 class="text-3xl font-black text-gray-900 mb-4 tracking-tight">Kích hoạt tài khoản</h2>

                <p class="text-gray-500 mb-8 leading-relaxed font-medium">
                    Cảm ơn bạn đã đăng ký! Trước khi bắt đầu hành trình học tập, vui lòng xác nhận địa chỉ email bằng cách nhấp vào liên kết chúng tôi vừa gửi. <br>
                    <span class="text-sm mt-2 block text-gray-400">Nếu không thấy hộp thư đến, hãy kiểm tra thư mục Spam hoặc thư rác nhé!</span>
                </p>

                @if (session('status') == 'verification-link-sent')
                    <div class="mb-8 p-4 bg-green-50 border border-green-200 rounded-2xl flex items-start gap-3 justify-center text-left">
                        <i class="fa-solid fa-circle-check text-green-500 text-xl mt-0.5"></i>
                        <p class="text-sm font-bold text-green-700">
                            Một email chứa liên kết mới đã được gửi đến hòm thư của bạn.
                        </p>
                    </div>
                @endif

                <div class="space-y-4">
                    <!-- Resend Form -->
                    <form method="POST" action="{{ route('verification.send') }}">
                        @csrf
                        <button type="submit"
                            class="w-full flex items-center justify-center gap-2 px-8 py-4 bg-blue-600 text-white font-black text-lg rounded-2xl shadow-lg shadow-blue-200 hover:bg-blue-700 hover:-translate-y-0.5 transition-all active:scale-95 group">
                            <i class="fa-solid fa-paper-plane group-hover:block transition-all"></i>
                            Gửi lại Email xác thực
                        </button>
                    </form>

                    <!-- Logout Form -->
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                            class="w-full flex items-center justify-center gap-2 px-6 py-3 text-sm font-bold text-gray-400 hover:text-red-500 hover:bg-red-50 rounded-xl transition-colors">
                            <i class="fa-solid fa-arrow-right-from-bracket"></i> Đăng xuất tài khoản
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
