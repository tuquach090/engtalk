@extends('layouts.app')

@section('content')
    <div class="min-h-screen bg-[#F5F7FA] pt-8 pb-20" x-data="{ showClassModal: false }">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- 1. HEADER: Greeting & Actions --}}
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
                <div>
                    <h1 class="text-3xl font-black text-gray-900">
                        {{ __('teacher.dashboard.greeting', ['name' => Auth::user()->name]) }}
                    </h1>
                    <p class="text-gray-500 mt-1 font-medium">{{ __('teacher.dashboard.greeting_sub') }}</p>
                </div>

                <div class="flex gap-3">
                    {{-- Nút Mở lịch dạy (Action chính) --}}
                    <a href="{{ route('teacher.calendar') }}"
                        class="px-6 py-3 bg-blue-600 text-white font-bold rounded-2xl shadow-lg shadow-blue-200 hover:bg-blue-700 hover:-translate-y-0.5 transition active:scale-95 flex items-center gap-2">
                        <i class="fa-solid fa-calendar-plus text-lg"></i> {{ __('teacher.dashboard.open_calendar') }}
                    </a>
                </div>
            </div>



            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">

                {{-- ==========================================
                 LEFT COLUMN (Main Content)
               ========================================== --}}
                <div class="lg:col-span-8 space-y-8">

                    {{-- 3. HERO SECTION: Lớp cần dạy ngay --}}
                    <div class="bg-white rounded-[2rem] p-1 shadow-sm border border-gray-100">
                        <div
                            class="bg-gradient-to-r from-indigo-900 to-blue-900 rounded-[1.8rem] p-6 md:p-8 text-white relative overflow-hidden group">

                            {{-- Background Decor --}}
                            <div class="absolute top-0 right-0 w-64 h-64 bg-white/5 rounded-full blur-3xl -mr-16 -mt-16">
                            </div>

                            <div class="relative z-10">
                                {{-- Header: Trạng thái & ID --}}
                                <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6">
                                    <div class="flex items-center gap-3">
                                        <span
                                            class="px-3 py-1 bg-red-500 text-white text-xs font-bold rounded-lg animate-pulse shrink-0">
                                            <i class="fa-solid fa-circle-play mr-1"></i> {{ __('teacher.dashboard.teaching_now') }}
                                        </span>
                                        <div
                                            class="flex items-center gap-2 text-indigo-100 text-sm font-medium bg-white/10 px-3 py-1 rounded-lg">
                                            <i class="fa-regular fa-clock"></i>
                                            <span class="text-white font-bold">19:30 - 20:15</span>
                                            <span class="opacity-80 border-l border-white/20 pl-2 ml-1">{{ __('teacher.dashboard.today') }},
                                                26/12</span>
                                        </div>
                                    </div>

                                    <span class="text-xs font-bold text-indigo-300">ID: #C2025</span>
                                </div>

                                {{-- Main Info: Học viên & Gói học --}}
                                <div class="flex flex-col md:flex-row gap-6 md:items-center">

                                    {{-- Student Info --}}
                                    <div class="flex items-center gap-4">
                                        <img src="https://ui-avatars.com/api/?name=Tuan+Nguyen&background=random"
                                            class="w-16 h-16 rounded-2xl border-2 border-white/30 shadow-md">
                                        <div>
                                            <p class="text-indigo-300 text-xs font-bold uppercase tracking-wider mb-1">
                                                {{ __('teacher.dashboard.student') }}
                                            </p>
                                            <h3 class="text-xl font-bold leading-tight">Tuấn Nguyễn</h3>
                                            {{-- Email --}}
                                            <p class="text-xs text-indigo-200 mt-1">tuan.nguyen@example.com</p>
                                        </div>
                                    </div>

                                    {{-- Divider --}}
                                    <div class="hidden md:block w-px h-12 bg-white/20 mx-2"></div>

                                    {{-- Package Info --}}
                                    <div>
                                        <p class="text-indigo-300 text-xs font-bold uppercase tracking-wider mb-1">
                                            {{ __('teacher.dashboard.package') }}
                                        </p>
                                        <h3 class="text-xl font-bold leading-tight">Gói 20 Buổi (IELTS Speaking)</h3>
                                    </div>
                                </div>

                                {{-- Action Buttons --}}
                                <div class="mt-8 border-t border-white/10 pt-6">
                                    <button
                                        class="w-full md:w-auto px-8 py-3.5 bg-white text-indigo-900 font-black rounded-xl hover:bg-blue-50 transition shadow-lg flex items-center justify-center gap-2 active:scale-95">
                                        <i class="fa-solid fa-video text-lg"></i> {{ __('teacher.dashboard.enter_class') }}
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- 4. TEACHING SCHEDULE: Lịch dạy sắp tới --}}
                    <div class="space-y-10">

                        {{-- ==========================================
                            PHẦN A: LỊCH DẠY SẮP TỚI
                        ========================================== --}}
                        <div>
                            <h3 class="text-lg font-bold text-gray-900 mb-4 flex items-center gap-2">
                                <span class="w-8 h-8 rounded-lg bg-blue-100 text-blue-600 flex items-center justify-center">
                                    <i class="fa-solid fa-calendar-check"></i>
                                </span>
                                {{ __('teacher.dashboard.upcoming_schedule') }}
                            </h3>

                            <div
                                class="bg-white rounded-[2rem] shadow-sm border border-gray-100 overflow-hidden flex flex-col">
                                <div class="overflow-x-auto">
                                    <table class="w-full text-left border-collapse">
                                        <thead class="bg-blue-50/30 border-b border-gray-100">
                                            <tr>
                                                <th
                                                    class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider">
                                                    {{ __('teacher.dashboard.table.id') }}</th>
                                                <th
                                                    class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider">
                                                    {{ __('teacher.dashboard.table.time') }}</th>
                                                <th
                                                    class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider">
                                                    {{ __('teacher.dashboard.table.student') }}</th>
                                                <th
                                                    class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider text-right">
                                                    {{ __('teacher.dashboard.table.details') }}</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-gray-50">
                                            <tr class="hover:bg-gray-50 transition">
                                                <td class="px-6 py-4"><span
                                                        class="text-xs font-bold text-gray-400">#C2025</span></td>
                                                <td class="px-6 py-4">
                                                    <p class="text-sm font-bold text-gray-900">27/12/2025</p>
                                                    <p class="text-blue-600 font-bold text-xs">09:00 - 09:45</p>
                                                </td>
                                                <td class="px-6 py-4">
                                                    <div class="flex items-center gap-2">
                                                        <img src="https://ui-avatars.com/api/?name=Linh+Dan&background=random"
                                                            class="w-8 h-8 rounded-full">
                                                        <span class="text-sm font-bold text-gray-700">Linh Đan</span>
                                                    </div>
                                                </td>
                                                <td class="px-6 py-4 text-right">
                                                    <button @click="showClassModal = true"
                                                        class="w-8 h-8 rounded-full bg-blue-50 text-blue-600 hover:bg-blue-600 hover:text-white transition flex items-center justify-center ml-auto">
                                                        <i class="fa-solid fa-eye text-xs"></i>
                                                    </button>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                {{-- Pagination sắp tới --}}
                                <div
                                    class="px-6 py-3 border-t border-gray-50 bg-gray-50/30 flex items-center justify-between">
                                    <span class="text-[11px] text-gray-500 italic">{{ __('teacher.dashboard.upcoming_note', ['count' => 5]) }}</span>
                                    <div class="flex gap-1">
                                        <button
                                            class="w-7 h-7 flex items-center justify-center rounded-lg border border-gray-200 bg-white text-gray-400"><i
                                                class="fa-solid fa-chevron-left text-[10px]"></i></button>
                                        <button
                                            class="w-7 h-7 flex items-center justify-center rounded-lg border border-gray-200 bg-white text-gray-400"><i
                                                class="fa-solid fa-chevron-right text-[10px]"></i></button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- ==========================================
                            PHẦN B: LỚP ĐÃ DẠY (CÓ SEARCH NGÀY)
                        ========================================== --}}
                        <div>
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-4">
                                <h3 class="text-lg font-bold text-gray-900 flex items-center gap-2">
                                    <span
                                        class="w-8 h-8 rounded-lg bg-green-100 text-green-600 flex items-center justify-center">
                                        <i class="fa-solid fa-history"></i>
                                    </span>
                                    {{ __('teacher.dashboard.history_title') }}
                                </h3>

                                {{-- Bộ lọc ngày tháng --}}
                                <div
                                    class="flex items-center gap-2 bg-white p-1.5 rounded-xl border border-gray-100 shadow-sm">
                                    <input type="date" class="text-xs border-none focus:ring-0 text-gray-600 p-1">
                                    <span class="text-gray-300">|</span>
                                    <input type="date" class="text-xs border-none focus:ring-0 text-gray-600 p-1">
                                    <button
                                        class="bg-blue-600 text-white px-3 py-1.5 rounded-lg text-xs font-bold hover:bg-blue-700 transition">
                                        <i class="fa-solid fa-magnifying-glass"></i>
                                    </button>
                                </div>
                            </div>

                            <div
                                class="bg-white rounded-[2rem] shadow-sm border border-gray-100 overflow-hidden flex flex-col">
                                <div class="overflow-x-auto">
                                    <table class="w-full text-left border-collapse">
                                        <thead class="bg-green-50/30 border-b border-gray-100">
                                            <tr>
                                                <th
                                                    class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider">
                                                    {{ __('teacher.dashboard.table.id') }}</th>
                                                <th
                                                    class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider">
                                                    {{ __('teacher.dashboard.table.time') }}</th>
                                                <th
                                                    class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider">
                                                    {{ __('teacher.dashboard.table.student') }}</th>
                                                <th
                                                    class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider">
                                                    {{ __('teacher.dashboard.table.duration') }}</th>
                                                <th
                                                    class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider text-right">
                                                    {{ __('teacher.dashboard.table.actions') }}</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-gray-50">
                                            <tr class="hover:bg-gray-50 transition">
                                                <td class="px-6 py-4"><span
                                                        class="text-xs font-bold text-gray-400">#C1988</span></td>
                                                <td class="px-6 py-4 text-sm text-gray-600">20/12/2025 • 19:00</td>
                                                <td class="px-6 py-4 font-bold text-sm">Tuấn Nguyễn</td>
                                                <td class="px-6 py-4"><span
                                                        class="text-xs font-bold text-green-600 bg-green-50 px-2 py-1 rounded">45
                                                        phút</span></td>
                                                <td class="px-6 py-4 text-right">
                                                    <button class="text-xs font-bold text-blue-600 hover:underline">{{ __('teacher.dashboard.view_replay') }}</button>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                {{-- Phân trang đã dạy --}}
                                <div
                                    class="px-6 py-4 border-t border-gray-50 flex items-center justify-between bg-gray-50/20">
                                    <p class="text-xs text-gray-500">{{ __('teacher.dashboard.showing_classes', ['start' => 1, 'end' => 10, 'total' => 120]) }}</p>
                                    <div class="flex gap-1">
                                        <button
                                            class="w-8 h-8 flex items-center justify-center rounded-lg border border-gray-200 bg-white">1</button>
                                        <button
                                            class="w-8 h-8 flex items-center justify-center rounded-lg border border-gray-200 bg-white">2</button>
                                        <button
                                            class="w-8 h-8 flex items-center justify-center rounded-lg border border-gray-200 bg-white">...</button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- ==========================================
                            PHẦN C: DANH SÁCH LỚP ĐÃ HỦY
                        ========================================== --}}
                        <div>
                            <h3 class="text-lg font-bold text-gray-900 mb-4 flex items-center gap-2">
                                <span class="w-8 h-8 rounded-lg bg-red-100 text-red-600 flex items-center justify-center">
                                    <i class="fa-solid fa-calendar-xmark"></i>
                                </span>
                                {{ __('teacher.dashboard.cancelled_title') }}
                            </h3>

                            <div class="bg-white rounded-[2rem] shadow-sm border border-gray-100 overflow-hidden">
                                <div class="overflow-x-auto">
                                    <table class="w-full text-left border-collapse">
                                        <thead class="bg-red-50/30 border-b border-gray-100">
                                            <tr>
                                                <th
                                                    class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider">
                                                    {{ __('teacher.dashboard.table.student') }}</th>
                                                <th
                                                    class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider">
                                                    {{ __('teacher.dashboard.table.time') }}</th>
                                                <th
                                                    class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider">
                                                    {{ __('teacher.dashboard.table.cancellation_reason') }}</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-gray-50">
                                            {{-- Giáo viên hủy --}}
                                            <tr class="hover:bg-gray-50 transition opacity-80">
                                                <td class="px-6 py-4 font-bold text-sm text-gray-700">Linh Đan</td>
                                                <td class="px-6 py-4 text-sm text-gray-600">18/12/2025 • 20:00</td>
                                                <td class="px-6 py-4">
                                                    <div
                                                        class="flex items-start gap-3 bg-purple-50 p-3 rounded-xl border border-purple-100">
                                                        <span
                                                            class="shrink-0 inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider bg-white text-purple-700 border border-purple-200 shadow-sm">
                                                            {{ __('teacher.dashboard.cancelled_by_you') }}
                                                        </span>
                                                        <div>
                                                            <p class="text-sm font-bold text-gray-800">Lý do sức khỏe</p>
                                                            <p class="text-xs text-gray-500 italic">"Giáo viên bị ốm đột
                                                                xuất."</p>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                            {{-- Học viên hủy --}}
                                            <tr class="hover:bg-gray-50 transition opacity-80">
                                                <td class="px-6 py-4 font-bold text-sm text-gray-700">Minh Hiếu</td>
                                                <td class="px-6 py-4 text-sm text-gray-600">15/12/2025 • 09:00</td>
                                                <td class="px-6 py-4">
                                                    <div
                                                        class="flex items-start gap-3 bg-red-50 p-3 rounded-xl border border-red-100">
                                                        <span
                                                            class="shrink-0 inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider bg-white text-red-700 border border-red-200 shadow-sm">
                                                            {{ __('teacher.dashboard.cancelled_by_student') }}
                                                        </span>
                                                        <div>
                                                            <p class="text-sm font-bold text-gray-800">Bận việc gia đình
                                                            </p>
                                                            <p class="text-xs text-gray-500 italic">"Em xin phép nghỉ buổi
                                                                này ạ."</p>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                            {{-- Admin hủy --}}
                                            <tr class="hover:bg-gray-50 transition opacity-80">
                                                <td class="px-6 py-4 font-bold text-sm text-gray-700">Trần My</td>
                                                <td class="px-6 py-4 text-sm text-gray-600">10/12/2025 • 14:00</td>
                                                <td class="px-6 py-4">
                                                    <div
                                                        class="flex items-start gap-3 bg-gray-100 p-3 rounded-xl border border-gray-200">
                                                        <span
                                                            class="shrink-0 inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider bg-gray-700 text-white border border-gray-600 shadow-sm">
                                                            {{ __('teacher.dashboard.cancelled_by_admin') }}
                                                        </span>
                                                        <div>
                                                            <p class="text-sm font-bold text-gray-800">Lỗi kỹ thuật hệ
                                                                thống</p>
                                                            <p class="text-xs text-gray-500 italic">"Hủy để bảo trì server
                                                                video."</p>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                {{-- Pagination đã hủy --}}
                                <div
                                    class="px-6 py-4 border-t border-gray-50 flex items-center justify-between bg-gray-50/20">
                                    <p class="text-xs text-gray-500 italic">{{ __('teacher.dashboard.cancellation_note') }}</p>
                                    <div class="flex gap-1">
                                        <button
                                            class="w-8 h-8 flex items-center justify-center rounded-lg border border-gray-200 bg-white"><i
                                                class="fa-solid fa-chevron-left text-[10px]"></i></button>
                                        <button
                                            class="w-8 h-8 flex items-center justify-center rounded-lg border border-gray-200 bg-white"><i
                                                class="fa-solid fa-chevron-right text-[10px]"></i></button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

                {{-- ==========================================
                 RIGHT COLUMN (Sidebar)
               ========================================== --}}
                <div class="lg:col-span-4 space-y-6">

                    {{-- 6. PROFILE CARD --}}
                    <div
                        class="bg-white p-6 rounded-[2rem] shadow-sm border border-gray-100 text-center relative overflow-hidden group">
                        <div class="absolute top-0 left-0 w-full h-24 bg-indigo-50/50 rounded-t-[2rem]"></div>

                        <div class="relative z-10 mt-4">
                            <div class="inline-block p-1 bg-white rounded-full shadow-sm mb-3">
                                <img src="{{ Auth::user()->avatar ?? 'https://ui-avatars.com/api/?name=' . urlencode(Auth::user()->name) . '&background=6366f1&color=fff' }}"
                                    class="w-24 h-24 rounded-full object-cover">
                            </div>
                            <h3 class="text-xl font-black text-gray-900">Ms. {{ Auth::user()->name }}</h3>
                            <p class="text-sm text-gray-500">{{ __('teacher.profile.role_label') }} (IELTS)</p>

                            <div class="mt-4 flex justify-center gap-2">
                                <span
                                    class="px-3 py-1 bg-green-100 text-green-700 text-xs font-bold rounded-full border border-green-200 flex items-center gap-1">
                                    <span class="w-2 h-2 bg-green-500 rounded-full animate-pulse"></span> Online
                                </span>
                                <span
                                    class="px-3 py-1 bg-gray-100 text-gray-600 text-xs font-bold rounded-full border border-gray-200">
                                    <i class="fa-solid fa-graduation-cap mr-1"></i> TESOL Certified
                                </span>
                            </div>
                        </div>

                        <div class="absolute top-4 right-4 z-20">
                            <a href="{{ route('teacher.profile') }}"
                                class="text-gray-400 hover:text-blue-600 transition">
                                <i class="fa-solid fa-pen-to-square"></i>
                            </a>
                        </div>
                    </div>


                    {{-- 7. RECENT FEEDBACK: Đánh giá gần đây từ học viên --}}
                    <div class="bg-white p-6 rounded-[2rem] shadow-sm border border-gray-100">
                        <h4 class="font-bold text-gray-900 mb-4 flex items-center gap-2">
                            <i class="fa-solid fa-comment-dots text-pink-500"></i> Feedback mới nhất
                        </h4>

                        <div class="space-y-4">
                            {{-- Review 1 --}}
                            <div class="p-3 bg-gray-50 rounded-xl border border-gray-100">
                                <div class="flex items-center justify-between mb-2">
                                    <div class="flex items-center gap-2">
                                        <img src="https://ui-avatars.com/api/?name=Mai+Anh&background=random"
                                            class="w-6 h-6 rounded-full">
                                        <span class="text-xs font-bold text-gray-900">Mai Anh</span>
                                    </div>
                                    <div class="flex text-yellow-400 text-[10px]">
                                        <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                                            class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                                            class="fa-solid fa-star"></i>
                                    </div>
                                </div>
                                <p class="text-xs text-gray-600 italic">"Cô dạy rất dễ hiểu, phát âm chuẩn. Em rất
                                    thích cách cô sửa lỗi sai chi tiết."</p>
                            </div>

                            {{-- Review 2 --}}
                            <div class="p-3 bg-gray-50 rounded-xl border border-gray-100">
                                <div class="flex items-center justify-between mb-2">
                                    <div class="flex items-center gap-2">
                                        <img src="https://ui-avatars.com/api/?name=Huy+K&background=random"
                                            class="w-6 h-6 rounded-full">
                                        <span class="text-xs font-bold text-gray-900">Huy Khánh</span>
                                    </div>
                                    <div class="flex text-yellow-400 text-[10px]">
                                        <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                                            class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                                            class="fa-regular fa-star"></i>
                                    </div>
                                </div>
                                <p class="text-xs text-gray-600 italic">"Bài học hơi nhanh một chút nhưng nội dung rất
                                    hay ạ."</p>
                            </div>
                        </div>

                        <button class="w-full mt-4 text-xs font-bold text-gray-500 hover:text-blue-600 transition">Xem tất
                            cả đánh giá</button>
                    </div>

                    {{-- Card 2: Rating --}}
                    <div class="bg-white p-5 rounded-[2rem] shadow-sm border border-gray-100 flex items-center gap-4">
                        <div
                            class="w-14 h-14 rounded-2xl bg-yellow-50 text-yellow-500 flex items-center justify-center text-2xl">
                            <i class="fa-solid fa-star"></i>
                        </div>
                        <div>
                            <p class="text-gray-500 text-xs font-bold uppercase tracking-wider">Đánh giá TB</p>
                            <h3 class="text-2xl font-black text-gray-900">4.9<span
                                    class="text-sm text-gray-400 font-medium">/5.0</span></h3>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        {{-- ==========================================
             MODAL CHI TIẾT LỚP HỌC (Alpine.js)
           ========================================== --}}
        <template x-teleport="body">
            <div x-show="showClassModal" class="fixed inset-0 z-[150] flex items-center justify-center px-4" x-cloak>

                {{-- Backdrop --}}
                <div x-show="showClassModal" x-transition:enter="transition ease-out duration-300"
                    x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                    x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100"
                    x-transition:leave-end="opacity-0" @click="showClassModal = false"
                    class="absolute inset-0 bg-gray-900/60 backdrop-blur-sm"></div>

                {{-- Modal Panel --}}
                <div x-show="showClassModal" x-transition:enter="transition ease-out duration-300"
                    x-transition:enter-start="opacity-0 scale-95 translate-y-4"
                    x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                    x-transition:leave="transition ease-in duration-200"
                    x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                    x-transition:leave-end="opacity-0 scale-95 translate-y-4"
                    class="relative bg-white w-full max-w-lg rounded-[2rem] shadow-2xl overflow-hidden">

                    {{-- Header --}}
                    <div class="bg-blue-600 p-6 flex justify-between items-start">
                        <div>
                            <h3 class="text-xl font-bold text-white">{{ __('teacher.dashboard.modal.title') }}</h3>
                            <p class="text-blue-100 text-sm mt-1">Lớp học #C2025 • Hôm nay, 20:00 - 20:45</p>
                        </div>
                        <button @click="showClassModal = false"
                            class="w-8 h-8 rounded-full bg-white/20 text-white flex items-center justify-center hover:bg-white/30 transition">
                            <i class="fa-solid fa-xmark"></i>
                        </button>
                    </div>

                    {{-- Body --}}
                    <div class="p-6 space-y-6">

                        {{-- 1. Thông tin Học viên & Gói --}}
                        <div class="flex items-start gap-4">
                            <img src="https://ui-avatars.com/api/?name=Linh+Dan&background=random"
                                class="w-14 h-14 rounded-2xl border border-gray-100 shadow-sm">
                            <div>
                                <h4 class="text-lg font-black text-gray-900">Linh Đan</h4>
                                <div class="flex items-center gap-2 mt-1">
                                    <span class="text-xs text-gray-500">{{ __('teacher.dashboard.student') }}</span>
                                    <span class="w-1 h-1 bg-gray-300 rounded-full"></span>
                                    {{-- Gói học --}}
                                    <span class="text-xs font-bold text-blue-600 bg-blue-50 px-2 py-0.5 rounded">
                                        <i class="fa-solid fa-box-open mr-1"></i> Gói 20 Buổi (IELTS)
                                    </span>
                                </div>
                            </div>
                        </div>

                        {{-- 2. Note của Học viên --}}
                        <div class="bg-orange-50 p-4 rounded-2xl border border-orange-100">
                            <h5
                                class="text-xs font-bold text-orange-800 uppercase tracking-wider mb-2 flex items-center gap-2">
                                <i class="fa-solid fa-user-pen"></i> {{ __('teacher.dashboard.modal.student_note') }}
                            </h5>
                            <p class="text-sm text-gray-800 font-medium">"Hôm nay cô ôn kỹ giúp em phần Speaking Part 2 về
                                chủ đề Hometown nhé ạ. Em cảm ơn cô!"</p>
                        </div>

                        {{-- 3. Note của Admin --}}
                        <div class="bg-gray-50 p-4 rounded-2xl border border-gray-100">
                            <h5
                                class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-2 flex items-center gap-2">
                                <i class="fa-solid fa-shield-halved"></i> {{ __('teacher.dashboard.modal.admin_note') }}
                            </h5>
                            <div class="text-sm text-gray-600 space-y-1">
                                <p><i class="fa-solid fa-check text-green-500 mr-1.5"></i> Học viên này khá rụt rè, cần
                                    động viên nhiều.</p>
                                <p><i class="fa-solid fa-check text-green-500 mr-1.5"></i> Đã hoàn thành bài test đầu vào
                                    (Band 5.0).</p>
                            </div>
                        </div>

                    </div>

                    {{-- Footer Actions --}}
                    <div class="p-6 border-t border-gray-100 flex gap-3">
                        <button
                            class="flex-1 py-3 border border-gray-200 text-gray-700 font-bold rounded-xl hover:bg-gray-50 transition">
                            {{ __('teacher.dashboard.modal.cancel_class') }}
                        </button>
                        <button
                            class="flex-1 py-3 bg-blue-600 text-white font-bold rounded-xl shadow-lg shadow-blue-200 hover:bg-blue-700 transition">
                            {{ __('teacher.dashboard.modal.enter_class') }}
                        </button>
                    </div>
                </div>
            </div>
        </template>
    </div>
@endsection
