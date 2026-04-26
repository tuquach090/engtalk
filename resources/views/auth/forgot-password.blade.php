@extends('layouts.app')

@section('title', 'Quên mật khẩu - One2Eng')

@section('content')
    <div
        class="min-h-[calc(100vh-80px)] flex items-center justify-center bg-gray-50/50 py-12 px-4 sm:px-6 lg:px-8 relative overflow-hidden">

        {{-- Background Decor (Optional - tạo chiều sâu giống style hiện đại) --}}
        <div class="absolute top-[-10%] left-[-10%] w-96 h-96 bg-blue-100/40 rounded-full blur-3xl -z-10"></div>
        <div class="absolute bottom-[-10%] right-[-10%] w-96 h-96 bg-blue-50/40 rounded-full blur-3xl -z-10"></div>

        {{-- Main Card --}}
        <div class="max-w-md w-full space-y-8 bg-white p-8 md:p-10 rounded-3xl shadow-xl border border-gray-100 relative z-10"
            data-aos="fade-up" data-aos-duration="600">

            {{-- Header Card --}}
            <div class="text-center">
                <div
                    class="mx-auto h-20 w-20 bg-blue-50 rounded-2xl flex items-center justify-center mb-6 shadow-sm transform transition hover:scale-105 duration-300">
                    <i class="fa-solid fa-key text-3xl text-blue-600"></i>
                </div>

                <h2 class="text-3xl font-extrabold text-gray-900 tracking-tight mb-2">
                    Quên mật khẩu?
                </h2>
                <p class="text-sm text-gray-500 px-4 leading-relaxed">
                    Đừng lo lắng! Chỉ cần nhập email đăng ký của bạn, One2Eng sẽ gửi hướng dẫn khôi phục mật khẩu ngay.
                </p>
            </div>

            {{-- Session Status (Thông báo thành công) --}}
            @if (session('status'))
                <div
                    class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl text-sm flex items-start gap-3">
                    <i class="fa-solid fa-circle-check mt-0.5"></i>
                    <span>{{ session('status') }}</span>
                </div>
            @endif

            {{-- Form --}}
            <form class="mt-8 space-y-6" method="POST" action="{{ route('password.email') }}">
                @csrf

                {{-- Email Input --}}
                <div class="space-y-2">
                    <label for="email" class="block text-sm font-bold text-gray-700 ml-1">
                        Địa chỉ Email
                    </label>
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <i class="fa-regular fa-envelope text-gray-400 group-hover:text-blue-500 transition-colors"></i>
                        </div>
                        <input id="email" name="email" type="email" autocomplete="email" required
                            value="{{ old('email') }}"
                            class="block w-full pl-11 pr-4 py-3.5 bg-gray-50 border border-gray-200 rounded-xl text-gray-900 text-sm placeholder-gray-400 focus:outline-none focus:ring-4 focus:ring-blue-50 focus:border-blue-500 transition-all duration-200"
                            placeholder="nhap-email-cua-ban@gmail.com">
                    </div>
                    @error('email')
                        <p class="text-red-500 text-xs mt-1 ml-1 flex items-center gap-1">
                            <i class="fa-solid fa-circle-exclamation"></i> {{ $message }}
                        </p>
                    @enderror
                </div>

                {{-- Action Buttons --}}
                <div class="pt-2 space-y-4">
                    <button type="submit"
                        class="group relative w-full flex justify-center py-3.5 px-4 border border-transparent text-sm font-bold rounded-xl text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-4 focus:ring-blue-200 transition-all duration-200 shadow-lg shadow-blue-500/30 hover:shadow-blue-500/50">
                        <span class="absolute left-0 inset-y-0 flex items-center pl-3">
                            <i
                                class="fa-solid fa-paper-plane text-blue-400 group-hover:text-blue-200 transition-colors"></i>
                        </span>
                        Gửi liên kết khôi phục
                    </button>

                    <div class="text-center">
                        <a href="{{ route('login') }}"
                            class="inline-flex items-center justify-center gap-2 text-sm font-medium text-gray-500 hover:text-blue-600 transition-colors duration-200 p-2 rounded-lg hover:bg-blue-50">
                            <i class="fa-solid fa-arrow-left text-xs"></i>
                            Quay lại trang đăng nhập
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection
