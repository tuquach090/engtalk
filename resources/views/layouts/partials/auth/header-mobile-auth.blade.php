{{-- ==========================================
     2. MOBILE MENU (FULL SCREEN VERSION)
   ========================================== --}}
<template x-teleport="body">
    {{-- Container chính: z-index cao để đè lên tất cả --}}
    <div x-show="mobileMenuOpen" class="fixed inset-0 z-[200] flex md:hidden" role="dialog" aria-modal="true" x-cloak>

        {{-- Backdrop: Vẫn giữ để làm nền tối khi menu trượt ra/vào --}}
        <div x-show="mobileMenuOpen" x-transition:enter="transition-opacity ease-linear duration-300"
            x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
            x-transition:leave="transition-opacity ease-linear duration-300" x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0" class="fixed inset-0 bg-gray-900/60 backdrop-blur-sm"
            @click="mobileMenuOpen = false"></div>

        {{-- MENU PANEL: Đã sửa thành w-full để full màn hình --}}
        <div x-show="mobileMenuOpen" x-transition:enter="transition ease-in-out duration-300 transform"
            x-transition:enter-start="translate-x-full" x-transition:enter-end="translate-x-0"
            x-transition:leave="transition ease-in-out duration-300 transform" x-transition:leave-start="translate-x-0"
            x-transition:leave-end="translate-x-full"
            class="relative w-full h-full flex flex-col overflow-y-auto bg-white shadow-xl">
            {{-- 👆 Thay đổi quan trọng: w-full thay vì max-w-xs --}}

            {{-- 1. Header Mobile --}}
            <div class="flex items-center justify-between px-6 py-5 border-b border-gray-50 bg-white sticky top-0 z-10">
                <span class="text-2xl font-black text-blue-600 tracking-tighter">One2Eng</span>

                {{-- Nút đóng to hơn chút để dễ bấm trên màn hình cảm ứng --}}
                <button @click="mobileMenuOpen = false"
                    class="w-10 h-10 flex items-center justify-center rounded-full bg-gray-100 text-gray-500 hover:bg-red-50 hover:text-red-500 transition active:scale-90">
                    <i class="fa-solid fa-xmark text-xl"></i>
                </button>
            </div>

            {{-- 2. User Info Section --}}
            <div class="px-6 py-8 bg-gradient-to-b from-blue-50/80 to-white">
                @if ($user)
                    <div class="flex flex-col items-center text-center gap-4">
                        <div class="relative">
                            <img src="{{ $user->avatar_url }}"
                                class="w-20 h-20 rounded-full border-4 border-white shadow-md object-cover">
                            <span
                                class="absolute bottom-1 right-1 w-4 h-4 bg-green-500 border-2 border-white rounded-full"></span>
                        </div>
                        <div>
                            <h3 class="font-black text-gray-900 text-xl leading-tight">{{ $user->name }}</h3>
                            <p class="text-gray-500 text-sm mt-1 truncate max-w-[200px]">{{ $user->email }}</p>
                            <span
                                class="inline-block px-3 py-1 rounded-full bg-blue-100 text-blue-700 text-xs font-bold uppercase tracking-wider mt-3">
                                {{ Auth::guard('teacher')->check() ? 'Giáo viên' : 'Học viên' }}
                            </span>
                        </div>
                    </div>
                @else
                    <div class="text-center">
                        <div
                            class="w-16 h-16 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center mx-auto mb-4 text-2xl">
                            <i class="fa-solid fa-user"></i>
                        </div>
                        <h3 class="font-bold text-gray-900 text-lg">Chào bạn mới! 👋</h3>
                        <p class="text-gray-500 text-sm mb-6">Hãy đăng nhập để bắt đầu học tập.</p>
                        <div class="flex flex-col gap-3 px-8">
                            <button @click="showRegister = true; mobileMenuOpen = false"
                                class="w-full py-3.5 rounded-2xl bg-blue-600 font-bold text-white shadow-lg shadow-blue-200 active:scale-95 transition">
                                Đăng ký ngay
                            </button>
                            <button @click="showLogin = true; mobileMenuOpen = false"
                                class="w-full py-3.5 rounded-2xl border border-gray-200 font-bold text-gray-700 bg-white hover:bg-gray-50 active:scale-95 transition">
                                Đăng nhập
                            </button>
                        </div>
                    </div>
                @endif
            </div>

            {{-- 3. Navigation Links --}}
            <div class="flex-1 px-6 py-6 space-y-3">

                {{-- Menu chính --}}
                @include('layouts.partials.menu.main-menu-mobile')

                <div class="border-t border-gray-100 my-6"></div>

                @if ($user)
                    <p class="text-xs font-black text-gray-400 uppercase tracking-widest mb-4">Cá nhân</p>

                    <a href="{{ $dashboardRoute }}"
                        class="flex items-center gap-4 px-4 py-4 bg-gray-50 text-gray-900 font-bold rounded-2xl transition active:scale-95">
                        <span
                            class="w-10 h-10 rounded-xl bg-white text-blue-600 shadow-sm flex items-center justify-center">
                            <i
                                class="{{ Auth::guard('teacher')->check() ? 'fa-solid fa-chalkboard-user' : 'fa-solid fa-gauge-high' }}"></i>
                        </span>
                        {{ Auth::guard('teacher')->check() ? 'Classroom Management' : 'Trang Cá Nhân' }}
                    </a>

                    @if (!Auth::guard('teacher')->check())
                        <a href="{{ route('booking') }}"
                            class="flex items-center gap-4 px-4 py-4 bg-white border border-gray-100 text-gray-700 font-bold rounded-2xl transition active:scale-95 hover:border-blue-200">
                            <span
                                class="w-10 h-10 rounded-xl bg-orange-50 text-orange-600 flex items-center justify-center">
                                <i class="fa-solid fa-calendar-plus"></i>
                            </span>
                            Đặt lịch học
                        </a>
                    @endif

                    <a href="{{ Auth::guard('teacher')->check() ? route('teacher.chat') : route('student.chat') }}"
                        target="_blank"
                        class="flex items-center gap-4 px-4 py-4 bg-white border border-gray-100 text-gray-700 font-bold rounded-2xl transition active:scale-95 hover:border-blue-200">
                        <span class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
                            <i class="fa-solid fa-comments"></i>
                        </span>
                        Tin nhắn
                    </a>

                    <a href="{{ Auth::guard('teacher')->check() ? route('teacher.profile') : route('student.profile.edit') }}"
                        class="flex items-center gap-4 px-4 py-4 bg-white border border-gray-100 text-gray-700 font-bold rounded-2xl transition active:scale-95 hover:border-blue-200">
                        <span class="w-10 h-10 rounded-xl bg-gray-50 text-gray-500 flex items-center justify-center">
                            <i class="fa-solid fa-user-gear"></i>
                        </span>
                        {{ Auth::guard('teacher')->check() ? 'Account Setting' : 'Cài đặt tài khoản' }}
                    </a>
                @endif
            </div>

            {{-- 4. Footer Mobile (Logout) --}}
            @if ($user)
                <div class="p-6 border-t border-gray-100 bg-gray-50 pb-safe"> {{-- pb-safe để tránh bị iPhone notch che --}}
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <input type="hidden" name="guard"
                            value="{{ Auth::guard('teacher')->check() ? 'teacher' : 'student' }}">

                        <button type="submit"
                            class="w-full flex items-center justify-center gap-2 py-4 bg-white border border-gray-200 text-red-500 font-bold rounded-2xl shadow-sm active:scale-95 transition">
                            <i class="fa-solid fa-right-from-bracket"></i> Đăng xuất
                        </button>
                    </form>
                </div>
            @endif
        </div>
    </div>
</template>
