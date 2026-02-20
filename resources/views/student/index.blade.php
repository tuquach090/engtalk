@extends('layouts.app')

@section('styles')
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css">
    <link rel="stylesheet" href="{{ asset('css/index/custom-toastify.css') }}">
    <style>
        /* Tùy chỉnh thanh cuộn cho bảng nếu cần */
        .overflow-x-auto::-webkit-scrollbar {
            height: 6px;
        }

        .overflow-x-auto::-webkit-scrollbar-thumb {
            background-color: #cbd5e1;
            border-radius: 10px;
        }
    </style>
@endsection

@section('content')
    <div class="min-h-screen bg-[#F5F7FA] pt-8 pb-20 overflow-hidden"> {{-- Changed overflow-hidden to overflow-x-hidden to allow vertical scroll but prevent horizontal --}}
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- 1. HEADER: Chào mừng & Nút đặt lịch --}}
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-6 md:gap-4 mb-8">
                <div data-aos="fade-right" data-aos-duration="800">
                    <h1 class="text-2xl md:text-3xl font-black text-gray-900">
                        Xin chào, {{ Auth::user()->name }}! 👋
                    </h1>
                    <p class="text-gray-500 mt-1 font-medium text-sm md:text-base">Chúc bạn có những giờ học hiệu quả hôm
                        nay.</p>
                </div>

                <div data-aos="fade-left" data-aos-duration="800" data-aos-delay="100" class="w-full md:w-auto">
                    <a href="{{ route('booking') }}"
                        class="flex items-center justify-center gap-2 px-6 py-3 md:px-8 md:py-3.5 bg-blue-600 text-white font-bold rounded-2xl shadow-lg shadow-blue-200 hover:bg-blue-700 hover:-translate-y-0.5 transition-all active:scale-95 w-full md:w-auto">
                        <i class="fa-solid fa-plus text-lg"></i> <span class="whitespace-nowrap">Đặt lịch học mới</span>
                    </a>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">

                {{-- ==========================================
                     LEFT COLUMN (Main Content)
                    ========================================== --}}
                <div class="lg:col-span-8 space-y-8 order-1 lg:order-2">

                    {{-- 2. HERO SECTION: Lớp học gần nhất --}}
                    <div data-aos="zoom-in-up" data-aos-duration="800" data-aos-easing="ease-in-sine"
                        class="bg-white rounded-[2rem] p-1 shadow-sm border border-gray-100 hover:shadow-md">
                        <div
                            class="bg-gradient-to-r from-blue-600 to-indigo-700 rounded-[1.8rem] p-6 md:p-8 text-white relative overflow-hidden">
                            {{-- Trang trí nền --}}
                            <div
                                class="absolute top-0 right-0 w-64 h-64 bg-white/10 rounded-full blur-3xl -mr-16 -mt-16 animate-pulse">
                            </div>

                            <div class="relative z-10">
                                <div class="flex items-center gap-3 mb-6">
                                    <span
                                        class="px-3 py-1 bg-orange-500 text-white text-xs font-bold rounded-lg animate-bounce">
                                        <i class="fa-solid fa-video mr-1"></i> Sắp diễn ra
                                    </span>
                                </div>

                                <div class="flex flex-col sm:flex-row gap-6 sm:items-center">
                                    <div class="flex items-center gap-4">
                                        <img src="https://ui-avatars.com/api/?name=Sarah+Wilson&background=random"
                                            class="w-16 h-16 rounded-2xl border-2 border-white/30 shadow-md transition-transform hover:scale-105">
                                        <div>
                                            <p class="text-blue-200 text-xs font-bold uppercase tracking-wider mb-1">Giáo
                                                viên</p>
                                            <h3 class="text-xl font-bold">Ms. Sarah Wilson</h3>
                                        </div>
                                    </div>
                                    <div class="hidden sm:block w-px h-12 bg-white/20 mx-2"></div>
                                    <div class="border-t border-white/20 pt-4 sm:border-t-0 sm:pt-0">
                                        <p class="text-blue-200 text-xs font-bold uppercase tracking-wider mb-1">Gói học</p>
                                        <h3 class="text-xl font-bold">Giao tiếp Phản xạ (1 kèm 1)</h3>
                                    </div>
                                </div>

                                <div
                                    class="mt-8 flex flex-wrap items-center justify-between gap-4 border-t border-white/10 pt-6">
                                    <div class="flex items-center gap-2 text-sm font-medium">
                                        <i class="fa-regular fa-clock text-blue-300"></i>
                                        <span>19:30 - 20:15 Hôm nay (26/12)</span>
                                    </div>
                                    <button
                                        class="w-full sm:w-auto px-6 py-2.5 bg-white text-blue-700 font-black rounded-xl hover:bg-blue-50 transition shadow-lg hover:shadow-xl transform active:scale-95 text-center">
                                        Vào lớp ngay <i class="fa-solid fa-arrow-right ml-1"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- 3. BOOKING LIST SECTIONS --}}
                    {{-- Alpine Context --}}
                    <div class="space-y-10" x-data="{ showReviewModal: false, reviewRating: 0, reviewHover: 0 }">

                        {{-- PHẦN A: LỚP HỌC SẮP TỚI --}}
                        <div data-aos="fade-up" data-aos-duration="800" data-aos-delay="100">
                            <h3 class="text-lg font-bold text-gray-900 mb-4 flex items-center gap-2">
                                <span class="w-8 h-8 rounded-lg bg-blue-100 text-blue-600 flex items-center justify-center">
                                    <i class="fa-solid fa-calendar-days"></i>
                                </span>
                                Lớp học sắp tới
                            </h3>

                            <div
                                class="bg-white rounded-[2rem] shadow-sm border border-gray-100 overflow-hidden flex flex-col">
                                {{-- Table View for Desktop --}}
                                <div class="hidden md:block overflow-x-auto">
                                    <table class="w-full text-left border-collapse">
                                        <thead class="bg-blue-50/30 border-b border-gray-100">
                                            <tr>
                                                <th
                                                    class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider">
                                                    Giáo viên</th>
                                                <th
                                                    class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider">
                                                    Thời gian</th>
                                                <th
                                                    class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider">
                                                    Trạng thái</th>
                                                <th
                                                    class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider text-right">
                                                    Tác vụ</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-gray-50">
                                            <tr class="hover:bg-gray-50 transition duration-150">
                                                <td class="px-6 py-4">
                                                    <div class="flex items-center gap-3">
                                                        <img src="https://ui-avatars.com/api/?name=David+M&background=random"
                                                            class="w-10 h-10 rounded-full border border-gray-100">
                                                        <div>
                                                            <p class="font-bold text-sm text-gray-900">Mr. David</p>
                                                            <p class="text-xs text-gray-500">IELTS Speaking</p>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td class="px-6 py-4">
                                                    <p class="text-sm font-bold text-gray-900">Ngày mai, 27/12</p>
                                                    <p class="text-xs text-gray-500">09:00 - 09:45</p>
                                                </td>
                                                <td class="px-6 py-4">
                                                    <span
                                                        class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-bold bg-blue-100 text-blue-700 border border-blue-200">
                                                        <span
                                                            class="w-1.5 h-1.5 bg-blue-600 rounded-full mr-1.5 animate-pulse"></span>
                                                        Sắp diễn ra
                                                    </span>
                                                </td>
                                                <td class="px-6 py-4 text-right">
                                                    <button
                                                        class="px-3 py-1.5 text-xs font-bold text-red-500 bg-red-50 hover:bg-red-100 rounded-lg transition"
                                                        title="Hủy lớp">
                                                        Hủy lớp
                                                    </button>
                                                </td>
                                            </tr>
                                            {{-- Demo item --}}
                                            <tr class="hover:bg-gray-50 transition duration-150">
                                                <td class="px-6 py-4">
                                                    <div class="flex items-center gap-3">
                                                        <img src="https://ui-avatars.com/api/?name=Emily+R&background=random"
                                                            class="w-10 h-10 rounded-full border border-gray-100">
                                                        <div>
                                                            <p class="font-bold text-sm text-gray-900">Ms. Emily</p>
                                                            <p class="text-xs text-gray-500">Pronunciation</p>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td class="px-6 py-4">
                                                    <p class="text-sm font-bold text-gray-900">Thứ 7, 28/12</p>
                                                    <p class="text-xs text-gray-500">14:00 - 14:45</p>
                                                </td>
                                                <td class="px-6 py-4">
                                                    <span
                                                        class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-bold bg-gray-100 text-gray-600 border border-gray-200">
                                                        Chờ học
                                                    </span>
                                                </td>
                                                <td class="px-6 py-4 text-right">
                                                    <button
                                                        class="px-3 py-1.5 text-xs font-bold text-red-500 bg-red-50 hover:bg-red-100 rounded-lg transition"
                                                        title="Hủy lớp">
                                                        Hủy lớp
                                                    </button>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>

                                {{-- Card View for Mobile --}}
                                <div class="md:hidden">
                                    <div class="divide-y divide-gray-50">
                                        {{-- Mobile Item 1 --}}
                                        <div class="p-4 bg-white hover:bg-gray-50 transition duration-150">
                                            <div class="flex items-center justify-between mb-3">
                                                <div class="flex items-center gap-3">
                                                    <img src="https://ui-avatars.com/api/?name=David+M&background=random"
                                                        class="w-10 h-10 rounded-full border border-gray-100">
                                                    <div>
                                                        <p class="font-bold text-sm text-gray-900">Mr. David</p>
                                                        <p class="text-xs text-gray-500">IELTS Speaking</p>
                                                    </div>
                                                </div>
                                                <span
                                                    class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-bold bg-blue-100 text-blue-700 border border-blue-200">
                                                    Sắp diễn ra
                                                </span>
                                            </div>
                                            <div class="flex items-center justify-between">
                                                <div>
                                                    <p class="text-sm font-bold text-gray-900">Ngày mai, 27/12</p>
                                                    <p class="text-xs text-gray-500">09:00 - 09:45</p>
                                                </div>
                                                <button
                                                    class="px-3 py-1.5 text-xs font-bold text-red-500 bg-red-50 hover:bg-red-100 rounded-lg transition">
                                                    Hủy lớp
                                                </button>
                                            </div>
                                        </div>
                                        {{-- Mobile Item 2 --}}
                                        <div class="p-4 bg-white hover:bg-gray-50 transition duration-150">
                                            <div class="flex items-center justify-between mb-3">
                                                <div class="flex items-center gap-3">
                                                    <img src="https://ui-avatars.com/api/?name=Emily+R&background=random"
                                                        class="w-10 h-10 rounded-full border border-gray-100">
                                                    <div>
                                                        <p class="font-bold text-sm text-gray-900">Ms. Emily</p>
                                                        <p class="text-xs text-gray-500">Pronunciation</p>
                                                    </div>
                                                </div>
                                                <span
                                                    class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-bold bg-gray-100 text-gray-600 border border-gray-200">
                                                    Chờ học
                                                </span>
                                            </div>
                                            <div class="flex items-center justify-between">
                                                <div>
                                                    <p class="text-sm font-bold text-gray-900">Thứ 7, 28/12</p>
                                                    <p class="text-xs text-gray-500">14:00 - 14:45</p>
                                                </div>
                                                <button
                                                    class="px-3 py-1.5 text-xs font-bold text-red-500 bg-red-50 hover:bg-red-100 rounded-lg transition">
                                                    Hủy lớp
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                {{-- PAGINATION --}}
                                <div
                                    class="px-6 py-4 border-t border-gray-50 bg-gray-50/30 flex items-center justify-between">
                                    <p class="text-xs text-gray-500 hidden sm:block">Hiển thị <span
                                            class="font-bold text-gray-900">1-2</span> trên <span
                                            class="font-bold text-gray-900">2</span> lớp sắp tới</p>
                                    <p class="text-xs text-gray-500 sm:hidden">1-2 / 2 lớp</p>
                                    <div class="flex items-center gap-1">
                                        <button
                                            class="w-8 h-8 flex items-center justify-center rounded-lg border border-gray-200 bg-white text-gray-400 cursor-not-allowed"><i
                                                class="fa-solid fa-chevron-left text-xs"></i></button>
                                        <button
                                            class="w-8 h-8 flex items-center justify-center rounded-lg border border-blue-600 bg-blue-600 text-white text-xs font-bold shadow-sm">1</button>
                                        <button
                                            class="w-8 h-8 flex items-center justify-center rounded-lg border border-gray-200 bg-white text-gray-400 cursor-not-allowed"><i
                                                class="fa-solid fa-chevron-right text-xs"></i></button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- PHẦN B: LỊCH SỬ ĐÃ HỌC --}}
                        <div data-aos="fade-up" data-aos-duration="800" data-aos-delay="200">
                            <h3 class="text-lg font-bold text-gray-900 mb-4 flex items-center gap-2">
                                <span
                                    class="w-8 h-8 rounded-lg bg-green-100 text-green-600 flex items-center justify-center">
                                    <i class="fa-solid fa-check-double"></i>
                                </span>
                                Lịch sử đã học
                            </h3>

                            <div
                                class="bg-white rounded-[2rem] shadow-sm border border-gray-100 overflow-hidden flex flex-col">
                                {{-- Desktop Table --}}
                                <div class="hidden md:block overflow-x-auto">
                                    <table class="w-full text-left border-collapse">
                                        <thead class="bg-green-50/30 border-b border-gray-100">
                                            <tr>
                                                <th
                                                    class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider">
                                                    Giáo viên</th>
                                                <th
                                                    class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider">
                                                    Thời gian</th>
                                                <th
                                                    class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider">
                                                    Trạng thái</th>
                                                <th
                                                    class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider text-right">
                                                    Tài liệu & Đánh giá</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-gray-50">
                                            <tr class="hover:bg-gray-50 transition duration-150">
                                                <td class="px-6 py-4">
                                                    <div class="flex items-center gap-3">
                                                        <img src="https://ui-avatars.com/api/?name=Anna+K&background=random"
                                                            class="w-10 h-10 rounded-full grayscale opacity-80 border border-gray-100">
                                                        <div>
                                                            <p class="font-bold text-sm text-gray-600">Ms. Anna</p>
                                                            <p class="text-xs text-gray-400">Giao tiếp cơ bản</p>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td class="px-6 py-4">
                                                    <p class="text-sm font-bold text-gray-600">24/12/2025</p>
                                                    <p class="text-xs text-gray-400">14:00 - 14:45</p>
                                                </td>
                                                <td class="px-6 py-4">
                                                    <span
                                                        class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-bold bg-green-100 text-green-700 border border-green-200">
                                                        Đã hoàn thành
                                                    </span>
                                                </td>
                                                <td class="px-6 py-4 text-right">
                                                    <div class="flex items-center justify-end gap-2">
                                                        <button
                                                            class="group w-8 h-8 rounded-full bg-white border border-gray-200 hover:border-blue-400 hover:text-blue-600 transition flex items-center justify-center"
                                                            title="Xem lại Video">
                                                            <i
                                                                class="fa-solid fa-play text-xs text-gray-400 group-hover:text-blue-600"></i>
                                                        </button>
                                                        <button
                                                            class="group w-8 h-8 rounded-full bg-white border border-gray-200 hover:border-purple-400 hover:text-purple-600 transition flex items-center justify-center"
                                                            title="Tải tài liệu">
                                                            <i
                                                                class="fa-solid fa-file-arrow-down text-xs text-gray-400 group-hover:text-purple-600"></i>
                                                        </button>
                                                        <button @click="showReviewModal = true"
                                                            class="group px-3 py-1.5 rounded-full bg-yellow-50 text-yellow-600 text-xs font-bold hover:bg-yellow-400 hover:text-white transition flex items-center gap-1">
                                                            <i class="fa-regular fa-star"></i> Đánh giá
                                                        </button>
                                                    </div>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>

                                {{-- Mobile Card View --}}
                                <div class="md:hidden divide-y divide-gray-50">
                                    <div class="p-4 bg-white hover:bg-gray-50 transition duration-150">
                                        <div class="flex items-center justify-between mb-3">
                                            <div class="flex items-center gap-3">
                                                <img src="https://ui-avatars.com/api/?name=Anna+K&background=random"
                                                    class="w-10 h-10 rounded-full grayscale opacity-80 border border-gray-100">
                                                <div>
                                                    <p class="font-bold text-sm text-gray-600">Ms. Anna</p>
                                                    <p class="text-xs text-gray-400">Giao tiếp cơ bản</p>
                                                </div>
                                            </div>
                                            <span
                                                class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-bold bg-green-100 text-green-700 border border-green-200">
                                                Đã xong
                                            </span>
                                        </div>
                                        <div class="flex justify-between items-center mb-3">
                                            <div>
                                                <p class="text-sm font-bold text-gray-600">24/12/2025</p>
                                                <p class="text-xs text-gray-400">14:00 - 14:45</p>
                                            </div>
                                        </div>
                                        <div class="flex items-center justify-end gap-2 mt-2">
                                            <button
                                                class="w-8 h-8 flex items-center justify-center rounded-full border border-gray-200 text-gray-400"
                                                title="Video"><i class="fa-solid fa-play text-xs"></i></button>
                                            <button
                                                class="w-8 h-8 flex items-center justify-center rounded-full border border-gray-200 text-gray-400"
                                                title="Tài liệu"><i
                                                    class="fa-solid fa-file-arrow-down text-xs"></i></button>
                                            <button @click="showReviewModal = true"
                                                class="px-3 py-1.5 rounded-full bg-yellow-50 text-yellow-600 text-xs font-bold flex items-center gap-1">
                                                <i class="fa-regular fa-star"></i> Đánh giá
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                {{-- PAGINATION --}}
                                <div
                                    class="px-6 py-4 border-t border-gray-50 bg-gray-50/30 flex items-center justify-between">
                                    <p class="text-xs text-gray-500 hidden sm:block">Hiển thị <span
                                            class="font-bold text-gray-900">1-10</span> trên <span
                                            class="font-bold text-gray-900">45</span> lớp đã học</p>
                                    <p class="text-xs text-gray-500 sm:hidden">1-10 / 45 lớp</p>
                                    <div class="flex items-center gap-1">
                                        <button
                                            class="w-8 h-8 flex items-center justify-center rounded-lg border border-gray-200 bg-white text-gray-400 hover:bg-gray-50 transition"><i
                                                class="fa-solid fa-chevron-left text-xs"></i></button>
                                        <button
                                            class="w-8 h-8 flex items-center justify-center rounded-lg border border-blue-600 bg-blue-600 text-white text-xs font-bold shadow-sm">1</button>
                                        <button
                                            class="w-8 h-8 flex items-center justify-center rounded-lg border border-gray-200 bg-white text-gray-600 text-xs font-bold hover:bg-gray-50 transition hidden sm:flex">2</button>
                                        <span class="text-xs text-gray-400 px-1">...</span>
                                        <button
                                            class="w-8 h-8 flex items-center justify-center rounded-lg border border-gray-200 bg-white text-gray-600 text-xs font-bold hover:bg-gray-50 transition"><i
                                                class="fa-solid fa-chevron-right text-xs"></i></button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- PHẦN C: LỚP ĐÃ HỦY --}}
                        <div data-aos="fade-up" data-aos-duration="800" data-aos-delay="300">
                            <h3 class="text-lg font-bold text-gray-900 mb-4 flex items-center gap-2">
                                <span class="w-8 h-8 rounded-lg bg-red-100 text-red-600 flex items-center justify-center">
                                    <i class="fa-solid fa-ban"></i>
                                </span>
                                Lớp đã hủy
                            </h3>

                            <div
                                class="bg-white rounded-[2rem] shadow-sm border border-gray-100 overflow-hidden flex flex-col">
                                {{-- Desktop Table --}}
                                <div class="hidden md:block overflow-x-auto">
                                    <table class="w-full text-left border-collapse">
                                        <thead class="bg-red-50/30 border-b border-gray-100">
                                            <tr>
                                                <th
                                                    class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider">
                                                    Giáo viên</th>
                                                <th
                                                    class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider">
                                                    Thời gian</th>
                                                <th
                                                    class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider w-1/2">
                                                    Chi tiết hủy</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-gray-50">
                                            <tr class="hover:bg-gray-50 transition opacity-80">
                                                <td class="px-6 py-4">
                                                    <div class="flex items-center gap-3">
                                                        <img src="https://ui-avatars.com/api/?name=John+D&background=random"
                                                            class="w-10 h-10 rounded-full grayscale border border-gray-100">
                                                        <div>
                                                            <p class="font-bold text-sm text-gray-900">Mr. John</p>
                                                            <p class="text-xs text-gray-500">Business English</p>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td class="px-6 py-4">
                                                    <p class="text-sm font-bold text-gray-900">20/12/2025</p>
                                                    <p class="text-xs text-gray-500">10:00 - 10:45</p>
                                                </td>
                                                <td class="px-6 py-4">
                                                    <div
                                                        class="flex items-start gap-3 bg-red-50 p-3 rounded-xl border border-red-100">
                                                        <span
                                                            class="shrink-0 inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider bg-white text-red-700 border border-red-200 shadow-sm">Bạn
                                                            hủy</span>
                                                        <div>
                                                            <p class="text-sm font-bold text-gray-800">Bận việc đột xuất
                                                            </p>
                                                            <p class="text-xs text-gray-500 italic">"Em có lịch thi bất ngờ
                                                                nên xin phép..."</p>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                            {{-- ITEM 2 --}}
                                            <tr class="hover:bg-gray-50 transition opacity-80">
                                                <td class="px-6 py-4">
                                                    <div class="flex items-center gap-3">
                                                        <img src="https://ui-avatars.com/api/?name=Sarah+W&background=random"
                                                            class="w-10 h-10 rounded-full grayscale border border-gray-100">
                                                        <div>
                                                            <p class="font-bold text-sm text-gray-900">Ms. Sarah</p>
                                                            <p class="text-xs text-gray-500">Giao tiếp</p>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td class="px-6 py-4">
                                                    <p class="text-sm font-bold text-gray-900">18/12/2025</p>
                                                    <p class="text-xs text-gray-500">19:00 - 19:45</p>
                                                </td>
                                                <td class="px-6 py-4">
                                                    <div
                                                        class="flex items-start gap-3 bg-purple-50 p-3 rounded-xl border border-purple-100">
                                                        <span
                                                            class="shrink-0 inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider bg-white text-purple-700 border border-purple-200 shadow-sm">GV
                                                            hủy</span>
                                                        <div>
                                                            <p class="text-sm font-bold text-gray-800">Sức khỏe</p>
                                                            <p class="text-xs text-gray-500 italic">"Giáo viên bị ốm, xin
                                                                lỗi học viên."</p>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>

                                {{-- Mobile Card View --}}
                                <div class="md:hidden divide-y divide-gray-50 opacity-80">
                                    <div class="p-4 bg-white hover:bg-gray-50 transition duration-150">
                                        <div class="flex items-center justify-between mb-3">
                                            <div class="flex items-center gap-3">
                                                <img src="https://ui-avatars.com/api/?name=John+D&background=random"
                                                    class="w-10 h-10 rounded-full grayscale border border-gray-100">
                                                <div>
                                                    <p class="font-bold text-sm text-gray-900">Mr. John</p>
                                                    <p class="text-xs text-gray-500">Business English</p>
                                                </div>
                                            </div>
                                            <span
                                                class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider bg-red-50 text-red-700 border border-red-200">Bạn
                                                hủy</span>
                                        </div>
                                        <div class="mb-2">
                                            <p class="text-sm font-bold text-gray-900">20/12/2025</p>
                                            <p class="text-xs text-gray-500">10:00 - 10:45</p>
                                        </div>
                                        <div class="bg-red-50 p-3 rounded-xl border border-red-100 text-xs">
                                            <p class="font-bold text-gray-800">Bận việc đột xuất</p>
                                            <p class="text-gray-500 italic">"Em có lịch thi bất ngờ..."</p>
                                        </div>
                                    </div>
                                    <div class="p-4 bg-white hover:bg-gray-50 transition duration-150">
                                        <div class="flex items-center justify-between mb-3">
                                            <div class="flex items-center gap-3">
                                                <img src="https://ui-avatars.com/api/?name=Sarah+W&background=random"
                                                    class="w-10 h-10 rounded-full grayscale border border-gray-100">
                                                <div>
                                                    <p class="font-bold text-sm text-gray-900">Ms. Sarah</p>
                                                    <p class="text-xs text-gray-500">Giao tiếp</p>
                                                </div>
                                            </div>
                                            <span
                                                class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider bg-purple-50 text-purple-700 border border-purple-200">GV
                                                hủy</span>
                                        </div>
                                        <div class="mb-2">
                                            <p class="text-sm font-bold text-gray-900">18/12/2025</p>
                                            <p class="text-xs text-gray-500">19:00 - 19:45</p>
                                        </div>
                                        <div class="bg-purple-50 p-3 rounded-xl border border-purple-100 text-xs">
                                            <p class="font-bold text-gray-800">Sức khỏe</p>
                                            <p class="text-gray-500 italic">"Giáo viên bị ốm..."</p>
                                        </div>
                                    </div>
                                </div>

                                {{-- PAGINATION --}}
                                <div
                                    class="px-6 py-4 border-t border-gray-50 bg-gray-50/30 flex items-center justify-between">
                                    <p class="text-xs text-gray-500 hidden sm:block">Hiển thị <span
                                            class="font-bold text-gray-900">1-3</span> trên <span
                                            class="font-bold text-gray-900">3</span> lớp đã hủy</p>
                                    <p class="text-xs text-gray-500 sm:hidden">1-3 / 3 lớp</p>
                                    <div class="flex items-center gap-1">
                                        <button
                                            class="w-8 h-8 flex items-center justify-center rounded-lg border border-gray-200 bg-white text-gray-400 cursor-not-allowed"><i
                                                class="fa-solid fa-chevron-left text-xs"></i></button>
                                        <button
                                            class="w-8 h-8 flex items-center justify-center rounded-lg border border-blue-600 bg-blue-600 text-white text-xs font-bold shadow-sm">1</button>
                                        <button
                                            class="w-8 h-8 flex items-center justify-center rounded-lg border border-gray-200 bg-white text-gray-400 cursor-not-allowed"><i
                                                class="fa-solid fa-chevron-right text-xs"></i></button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- MODAL ĐÁNH GIÁ (Review Modal) --}}
                        <template x-teleport="body">
                            <div x-show="showReviewModal"
                                class="fixed inset-0 z-[150] flex items-center justify-center px-4" x-cloak>
                                <div x-show="showReviewModal" x-transition:enter="transition ease-out duration-300"
                                    x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                                    x-transition:leave="transition ease-in duration-200"
                                    x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
                                    @click="showReviewModal = false"
                                    class="absolute inset-0 bg-gray-900/60 backdrop-blur-sm"></div>
                                <div x-show="showReviewModal" x-transition:enter="transition ease-out duration-300"
                                    x-transition:enter-start="opacity-0 scale-95 translate-y-4"
                                    x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                                    x-transition:leave="transition ease-in duration-200"
                                    x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                                    x-transition:leave-end="opacity-0 scale-95 translate-y-4"
                                    class="relative bg-white w-full max-w-md rounded-3xl shadow-2xl overflow-hidden">
                                    <div
                                        class="bg-gradient-to-r from-blue-600 to-indigo-600 p-6 text-white text-center relative">
                                        <button @click="showReviewModal = false"
                                            class="absolute top-4 right-4 text-white/70 hover:text-white transition"><i
                                                class="fa-solid fa-xmark text-xl"></i></button>
                                        <h3 class="text-xl font-bold mb-1">Đánh giá buổi học</h3>
                                        <p class="text-blue-100 text-sm">Ý kiến của bạn giúp chúng tôi cải thiện chất
                                            lượng.</p>
                                    </div>
                                    <div class="p-6">
                                        <div
                                            class="flex items-start gap-4 mb-6 p-4 bg-gray-50 rounded-2xl border border-gray-100">
                                            <img src="https://ui-avatars.com/api/?name=Anna+K&background=random"
                                                class="w-12 h-12 rounded-xl object-cover border border-white shadow-sm">
                                            <div class="flex-1">
                                                <div class="flex justify-between items-start">
                                                    <div>
                                                        <p class="font-bold text-gray-900 text-sm">Ms. Anna</p>
                                                        <p class="text-xs text-gray-500 mb-2">24/12/2025 • 14:00 - 14:45
                                                        </p>
                                                    </div>
                                                </div>
                                                <div
                                                    class="inline-flex items-center px-2.5 py-1 rounded-lg bg-white border border-blue-100 text-blue-600 shadow-sm">
                                                    <i class="fa-solid fa-box-open text-[10px] mr-1.5"></i>
                                                    <span class="text-[10px] font-bold uppercase tracking-wider">Gói 10
                                                        Buổi (1-1)</span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="text-center mb-6">
                                            <p class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-3">Chấm
                                                điểm giáo viên</p>
                                            <div class="flex items-center justify-center gap-2 text-3xl cursor-pointer">
                                                <template x-for="i in 5">
                                                    <i class="fa-solid fa-star transition-all duration-200 hover:scale-110"
                                                        :class="(reviewHover >= i || reviewRating >= i) ? 'text-yellow-400' :
                                                        'text-gray-200'"
                                                        @mouseover="reviewHover = i" @mouseleave="reviewHover = 0"
                                                        @click="reviewRating = i"></i>
                                                </template>
                                            </div>
                                            <p class="text-sm font-bold text-yellow-500 mt-2 h-5"
                                                x-text="['','Tệ','Kém','Bình thường','Tốt','Tuyệt vời!'][reviewRating]">
                                            </p>
                                        </div>
                                        <div class="mb-6">
                                            <label class="block text-xs font-bold text-gray-700 mb-2">Nhận xét chi tiết
                                                (Không bắt buộc)</label>
                                            <textarea rows="3"
                                                class="w-full p-4 rounded-2xl border-gray-200 bg-gray-50 focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-50 transition text-sm resize-none placeholder-gray-400"
                                                placeholder="Giáo viên dạy thế nào? Đường truyền ổn định không?..."></textarea>
                                        </div>
                                        <button
                                            class="w-full py-3.5 bg-blue-600 text-white font-bold rounded-2xl shadow-lg shadow-blue-200 hover:bg-blue-700 active:scale-95 transition">Gửi
                                            đánh giá</button>
                                    </div>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>

                {{-- ==========================================
                     LEFT COLUMN (Sidebar)
                    ========================================== --}}
                <div class="lg:col-span-4 space-y-6 order-2 lg:order-1">

                    {{-- 1. PROFILE CARD --}}
                    <div data-aos="fade-down" data-aos-duration="800" data-aos-delay="100"
                        class="hidden lg:block bg-white p-6 rounded-[2rem] shadow-sm border border-gray-100 text-center relative overflow-hidden group">
                        <div class="absolute top-0 left-0 w-full h-24 bg-blue-50/50 rounded-t-[2rem]"></div>
                        <div class="relative z-10 mt-4">
                            <div class="inline-block p-1 bg-white rounded-full shadow-sm mb-3">
                                <img src="{{ $user->avatar_url }}" class="w-24 h-24 rounded-full object-cover">
                            </div>
                            <h3 class="text-xl font-black text-gray-900">{{ $user->name }}</h3>
                            <p class="text-sm text-gray-500 break-all">{{ $user->email }}</p>
                            <div
                                class="mt-4 inline-flex items-center gap-2 px-4 py-1.5 bg-gray-50 rounded-full border border-gray-100">
                                <i class="fa-solid fa-graduation-cap text-blue-600"></i>
                                <span class="text-xs font-bold text-gray-600">Học viên</span>
                            </div>
                        </div>
                        <div class="absolute top-4 right-4 z-20">
                            <a href="{{ route('student.profile.edit') }}"
                                class="text-gray-400 hover:text-blue-600 transition"><i
                                    class="fa-solid fa-pen-to-square"></i></a>
                        </div>
                    </div>

                    {{-- 2. MY PACKAGES --}}
                    <div data-aos="fade-right" data-aos-duration="800" data-aos-delay="200"
                        class="bg-white p-6 rounded-[2rem] shadow-sm border border-gray-100">
                        <div class="flex items-center justify-between mb-4">
                            <h4 class="font-bold text-gray-900 flex items-center gap-2">
                                <i class="fa-solid fa-layer-group text-blue-600"></i> Gói học của tôi
                            </h4>
                        </div>
                        <div class="space-y-5">
                            @forelse ($enrollments as $enrollment)
                                @php
                                    $statusEnrollment = $enrollment->status_label;
                                @endphp
                                <div class="{{ $statusEnrollment->classes }}">
                                    <div class="flex justify-between items-start mb-2">
                                        <div class="flex items-center gap-3">
                                            <div
                                                class="w-8 h-8 rounded-lg bg-{{ $statusEnrollment->color }}-50 text-{{ $statusEnrollment->color }}-600 flex items-center justify-center shrink-0">
                                                <i class="fa-solid fa-box-open text-xs"></i>
                                            </div>
                                            <div>
                                                <p
                                                    class="text-sm font-bold text-gray-900 leading-tight group-hover:text-{{ $statusEnrollment->color }}-600 transition">
                                                    {{ $enrollment->course_name }}</p>

                                                <span
                                                    class="text-[10px] font-bold bg-{{ $statusEnrollment->color }}-100 text-{{ $statusEnrollment->color }}-700 px-1.5 py-0.5 rounded">{{ $statusEnrollment->name }}</span>
                                            </div>
                                        </div>

                                    </div>
                                    <div class="w-full bg-gray-100 rounded-full h-1.5 mb-2">

                                        <div class="bg-{{ $statusEnrollment->color }}-600 h-1.5 rounded-full"
                                            style="width: {{ $enrollment->percent_remaining }}%"></div>
                                    </div>
                                    <div class="flex items-center justify-between">
                                        <div class="flex items-center justify-between text-xs">
                                            <span class="text-gray-500 flex items-center gap-1"><i
                                                    class="fa-regular fa-clock"></i>
                                                Hết hạn: {{ $enrollment->expired_at->format('d/m/Y') }}</span>
                                        </div>
                                        <div class="flex items-center justify-between">
                                            <p class="text-xs font-black text-gray-900 me-2">
                                                {{ $enrollment->remaining_sessions }}<span
                                                    class="text-gray-400 text-xs font-medium">/{{ $enrollment->total_sessions }}</span>
                                            </p>
                                            <p class="text-[10px] text-gray-500 font-bold">buổi</p>
                                        </div>
                                    </div>
                                </div>
                                @if (!$loop->last)
                                    <div class="border-t border-gray-50"></div>
                                @endif
                            @empty
                                <div class="text-center py-8 text-gray-400">
                                    <i class="fa-solid fa-box-open text-4xl mb-3 opacity-50"></i>
                                    <p class="text-sm">Bạn chưa có gói học nào.</p>
                                </div>
                            @endforelse

                            <div class="flex justify-end">
                                {{ $enrollments->links('vendor.pagination.client-small') }}
                            </div>
                        </div>
                    </div>

                    {{-- 2. MY ORDERS --}}
                    @include('student.index.order')

                    {{-- 3. SUPPORT BUTTON --}}
                    <div data-aos="fade-up" data-aos-duration="800" data-aos-delay="300"
                        class="bg-gradient-to-br from-gray-900 to-gray-800 rounded-[2rem] p-6 text-white text-center shadow-xl">
                        <div
                            class="w-12 h-12 bg-white/10 backdrop-blur-md rounded-2xl flex items-center justify-center mx-auto mb-3 text-xl">
                            <i class="fa-solid fa-headset text-white"></i>
                        </div>
                        <h3 class="font-bold mb-1">Cần hỗ trợ gấp?</h3>
                        <p class="text-xs text-gray-400 mb-4">Đội ngũ CSKH hoạt động 24/7.</p>
                        <a href="#"
                            class="flex items-center justify-center gap-2 w-full py-3 bg-white text-gray-900 font-bold rounded-xl text-sm hover:bg-blue-50 hover:text-blue-600 transition shadow-lg active:scale-95"><i
                                class="fa-brands fa-facebook-messenger"></i> Chat ngay</a>
                    </div>

                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/toastify-js"></script>
    <script src="{{ asset('js/index/toastify.js') }}"></script>
    @include('vendor.partials.toastify')
@endsection
