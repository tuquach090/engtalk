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

                    {{-- HERO SECTION: Cập nhật tự động ngầm bằng AlpineJS --}}
                    <div id="hero-upcoming-container">
                        @if ($nearestBooking)
                            @include('student.index.partials.hero_upcoming')
                        @endif
                    </div>

                    {{-- 3 BOOKING LIST SECTIONS --}}
                    <div class="space-y-10" x-data="bookingActions()">

                        {{-- A. Lớp học sắp tới --}}
                        @include('student.index.partials.list_upcoming', [
                            'bookings' => $upcomingBookings,
                        ])

                        {{-- B. Lịch sử đã học --}}
                        @include('student.index.partials.list_history', [
                            'bookings' => $completedBookings,
                        ])

                        {{-- C. Lớp đã hủy --}}
                        @include('student.index.partials.list_cancelled', [
                            'bookings' => $cancelledBookings,
                        ])

                        {{-- MODAL ĐÁNH GIÁ --}}
                        @include('student.index.partials.modal_review')
                        {{-- MODAL HỦY LỚP --}}
                        @include('student.index.partials.modal_cancel')
                        {{-- MODAL ĐÁNH GIÁ --}}
                        @include('student.index.partials.modal_evaluate')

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

                    {{-- 2. MY COURSES --}}
                    @include('student.index.courses')

                    {{-- 2. MY ORDERS --}}
                    @include('student.index.orders')

                    {{-- 3. SUPPORT BUTTON --}}
                    <div data-aos="fade-up" data-aos-duration="800" data-aos-delay="300"
                        class="bg-gradient-to-br from-gray-900 to-gray-800 rounded-[2rem] p-6 text-white text-center shadow-xl">
                        <div
                            class="w-12 h-12 bg-white/10 backdrop-blur-md rounded-2xl flex items-center justify-center mx-auto mb-3 text-xl">
                            <i class="fa-solid fa-headset text-white"></i>
                        </div>
                        <h3 class="font-bold mb-1">Cần hỗ trợ gấp?</h3>
                        <p class="text-xs text-gray-400 mb-4">Đội ngũ CSKH hoạt động 24/7.</p>
                        <a href="{{ route('student.chat') }}" target="_blank"
                            class="flex items-center justify-center gap-2 w-full py-3 bg-white text-gray-900 font-bold rounded-xl text-sm hover:bg-blue-50 hover:text-blue-600 transition shadow-lg active:scale-95">
                            <i class="fa-brands fa-facebook-messenger"></i> Chat ngay
                        </a>
                    </div>

                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/toastify-js"></script>
    <script src="{{ asset('js/index/toastify.js') }}"></script>
    <script src="{{ asset('js/index/heroCountdown.js') }}"></script>
    @include('vendor.partials.toastify')

    <script>
        function bookingActions() {
            return {
                // ==========================================
                // 1. STATE CHO MODAL HỦY LỚP
                // ==========================================
                showCancelModal: false,
                cancelBookingId: '',
                cancelReason: '',

                openCancelModal(id) {
                    this.cancelBookingId = id;
                    this.cancelReason = ''; // Reset lại lý do
                    this.showCancelModal = true;
                },

                closeCancelModal() {
                    this.showCancelModal = false;
                    this.cancelBookingId = null;
                },

                // ==========================================
                // 2. STATE CHO MODAL ĐÁNH GIÁ GIÁO VIÊN
                // ==========================================
                showReviewModal: @json($errors->has('rating') || $errors->has('content') || $errors->has('booking_id')),
                reviewBookingId: @json(old('booking_id')),
                reviewRating: @json((int) old('rating', 0)),
                reviewContent: @json(old('content', '')),
                reviewHover: 0,

                openReviewModal(id) {
                    this.reviewBookingId = id;
                    this.reviewRating = 0; // Reset lại sao
                    this.reviewHover = 0;
                    this.reviewContent = ''; // Reset lại text
                    this.showReviewModal = true;
                },

                closeReviewModal() {
                    this.showReviewModal = false;
                    this.reviewBookingId = null;
                },

                setRating(star) {
                    this.reviewRating = star;
                },

                // ==========================================
                // 3. STATE CHO MODAL XEM ĐÁNH GIÁ TỪ GIÁO VIÊN (MỚI)
                // ==========================================
                showEvalModal: false,
                evalData: null, // Nơi chứa toàn bộ cục data evaluation (điểm số, feedback...)

                openStudentEvalModal(evaluation) {
                    this.evalData = evaluation;
                    this.showEvalModal = true; // Bật modal lên
                },

                closeStudentEvalModal() {
                    this.showEvalModal = false;
                    // Đợi 300ms cho hiệu ứng mờ dần (fade out) của Alpine chạy xong rồi mới xóa data
                    // Để tránh tình trạng chữ biến mất trước khi modal đóng hẳn nhìn rất giật
                    setTimeout(() => {
                        this.evalData = null;
                    }, 300);
                }
            };
        }
    </script>
@endsection
