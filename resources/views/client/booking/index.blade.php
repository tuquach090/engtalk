@extends('layouts.app')

@section('title', 'Đặt Lịch Học | One2Eng Dashboard')

@section('styles')
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css">
    <link rel="stylesheet" href="{{ asset('css/index/custom-toastify.css') }}">
    <style>
        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }

        .no-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }

        [x-cloak] {
            display: none !important;
        }

        .teacher-card {
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        .teacher-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px -15px rgba(59, 130, 246, 0.15);
        }
    </style>
@endsection

@section('content')
    <div class="min-h-screen bg-gray-50/50 pb-20 content-wrapper pt-10" x-data="bookingSystem()">

        {{-- ================= HERO SEARCH SECTION ================= --}}
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mb-8" data-aos="fade-down">
            <div class="bg-white rounded-[2rem] p-6 md:p-10 shadow-sm border border-gray-100/80 relative overflow-hidden">
                <div class="absolute top-0 right-0 -mt-10 -mr-10 w-40 h-40 bg-blue-50 rounded-full blur-3xl opacity-60">
                </div>

                <div class="flex flex-col justify-between relative z-10">
                    <h1 class="text-3xl font-black text-gray-900 mb-2 tracking-tight">Chào buổi sáng! 👋</h1>
                    <p class="text-gray-500 mb-8 font-medium">Hôm nay bạn muốn luyện tập cùng giáo viên nào?</p>

                    <form method="GET" action="{{ route('booking') }}" class="grid grid-cols-1 md:grid-cols-12 gap-4">
                        {{-- Giữ lại ngày đang chọn khi Search --}}
                        <input type="hidden" name="date" value="{{ $currentDate }}">

                        <div class="md:col-span-6 relative group">
                            <span
                                class="absolute inset-y-0 left-0 pl-4 flex items-center text-gray-400 group-focus-within:text-blue-600 transition-colors">
                                <i class="fa-solid fa-magnifying-glass"></i>
                            </span>
                            <input type="text" name="keyword" value="{{ $keyword }}"
                                placeholder="Tìm tên giáo viên, kỹ năng (VD: IELTS, Kids)..."
                                class="w-full pl-12 pr-4 py-3.5 bg-gray-50 border-2 border-gray-100 focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 rounded-2xl transition-all outline-none text-sm font-medium placeholder-gray-400">
                        </div>

                        <div class="md:col-span-4 relative group">
                            <select name="region" onchange="this.form.submit()"
                                class="w-full pl-4 pr-10 py-3.5 bg-gray-50 border-2 border-gray-100 focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 rounded-2xl transition-all outline-none text-sm font-bold appearance-none cursor-pointer text-gray-700">
                                <option value="">🌍 Tất cả quốc gia</option>
                                @foreach ($countries as $country)
                                    <option value="{{ $country->code }}" {{ $region == $country->code ? 'selected' : '' }}>
                                        {{ $country->name }}
                                    </option>
                                @endforeach
                            </select>
                            <div
                                class="absolute inset-y-0 right-0 flex items-center px-4 pointer-events-none text-gray-400">
                                <i class="fa-solid fa-chevron-down text-xs"></i>
                            </div>
                        </div>

                        <div class="md:col-span-2">
                            <button type="submit"
                                class="w-full h-full py-3.5 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-2xl shadow-lg shadow-blue-600/30 transition-all active:scale-95 flex items-center justify-center gap-2">
                                <span>Tìm kiếm</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        {{-- ================= DATE SLIDER SECTION ================= --}}
        <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mb-10" data-aos="fade-up" data-aos-delay="100">
            <div class="flex items-center gap-3 mb-5 px-2">
                <div class="w-1.5 h-6 bg-blue-600 rounded-full"></div>
                <h2 class="text-xl font-black text-gray-900">Lịch giảng dạy</h2>
                <span
                    class="text-xs font-bold text-gray-400 uppercase tracking-tighter ml-auto bg-gray-100 px-3 py-1 rounded-full">7
                    ngày tới</span>
            </div>

            <div class="flex gap-3 overflow-x-auto no-scrollbar pb-4 pt-1 px-1">
                @foreach ($weekDates as $day)
                    <a href="?date={{ $day->full_date }}&keyword={{ $keyword }}&region={{ $region }}"
                        class="flex-1 min-w-[75px] md:min-w-0 group transition-all duration-300 outline-none">

                        <div
                            class="relative aspect-square md:aspect-auto md:h-24 rounded-2xl flex flex-col items-center justify-center border-2 transition-all duration-300 
                            {{ $day->is_active ? 'bg-gradient-to-br from-blue-600 to-blue-700 border-transparent shadow-xl shadow-blue-600/30 transform -translate-y-1' : 'bg-white border-gray-100 hover:border-blue-300 hover:shadow-md hover:-translate-y-1' }}">

                            <span
                                class="text-[10px] md:text-xs font-bold uppercase tracking-widest mb-1 {{ $day->is_active ? 'text-blue-100' : 'text-gray-400 group-hover:text-blue-500' }}">
                                {{ $day->label }}
                            </span>
                            <span
                                class="text-xl md:text-2xl font-black leading-none {{ $day->is_active ? 'text-white' : 'text-gray-800' }}">
                                {{ $day->day }}
                            </span>
                            <span
                                class="text-[9px] md:text-[10px] font-bold mt-1.5 {{ $day->is_active ? 'text-blue-200' : 'text-gray-400' }}">
                                Tháng {{ $day->month }}
                            </span>

                            @if ($day->is_active)
                                <div class="absolute bottom-1.5 w-5 h-1 bg-white/50 rounded-full"></div>
                            @endif
                        </div>
                    </a>
                @endforeach
            </div>
        </section>

        {{-- ================= TEACHER LIST SECTION ================= --}}
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            @forelse ($teachers as $key => $teacher)
                <div class="teacher-card bg-white rounded-[2rem] p-6 md:p-8 border border-gray-100 flex flex-col lg:flex-row gap-8 overflow-hidden relative"
                    data-aos="fade-up" data-aos-delay="{{ $key * 50 }}">

                    <div class="lg:w-72 flex-shrink-0">
                        <div class="relative mb-5 w-fit mx-auto lg:mx-0">
                            <div
                                class="w-28 h-28 md:w-32 md:h-32 rounded-3xl overflow-hidden hover:scale-105 transition-transform duration-500 border-4 border-white shadow-lg shadow-gray-200/50">
                                <img src="{{ $teacher->avatar_url }}" alt="Avatar" class="w-full h-full object-cover">
                            </div>
                            <div
                                class="absolute -bottom-3 -right-3 bg-white p-2 rounded-xl shadow-md border border-gray-50 flex items-center gap-1.5">
                                <img src="https://flagcdn.com/w20/{{ Str::lower($teacher->getCountry('code')) }}.png"
                                    class="w-5 rounded-sm">
                                <span
                                    class="text-[10px] font-black uppercase text-gray-700">{{ $teacher->getCountry('code') }}</span>
                            </div>
                        </div>

                        <div class="text-center lg:text-left">
                            <h3 class="font-black text-xl text-gray-900 mb-1">
                                <a href="{{ route('teachers.detail', ['slug' => $teacher->profile->slug ?? 'chua-cap-nhat-' . $teacher->id]) }}"
                                    class="hover:text-blue-600 transition-colors">
                                    {{ $teacher->name }}
                                </a>
                            </h3>

                            <div
                                class="flex items-center justify-center lg:justify-start gap-1 text-amber-400 text-xs mb-4">
                                <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                                    class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                                    class="fa-solid fa-star-half-stroke"></i>
                                <span class="text-gray-400 font-bold ml-1.5 text-[11px]">(4.8)</span>
                            </div>

                            <div class="space-y-3">
                                @if ($teacher->categories->isNotEmpty())
                                    <div class="flex flex-wrap justify-center lg:justify-start gap-1.5">
                                        @foreach ($teacher->categories as $cat)
                                            <span
                                                class="block text-[10px] font-bold text-blue-700 uppercase tracking-wider bg-blue-50 py-1.5 px-3 rounded-lg border border-blue-100/50">
                                                {{ $cat->name }}
                                            </span>
                                        @endforeach
                                    </div>
                                @endif

                                <div class="text-gray-500 text-xs space-y-1.5 pt-2 border-t border-gray-50">
                                    @if (isset($teacher->profile->job_titles) && is_array($teacher->profile->job_titles))
                                        @foreach ($teacher->profile->job_titles as $k => $title)
                                            <p
                                                class="flex items-center justify-center lg:justify-start text-gray-600 font-medium">
                                                <i
                                                    class="fa-solid {{ $k % 2 == 0 ? 'fa-graduation-cap text-blue-400' : 'fa-bolt text-amber-400' }} mr-2 w-4 text-center"></i>
                                                {{ $title }}
                                            </p>
                                        @endforeach
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Gọi partial hiển thị lịch --}}
                    @include('client.booking.schedules', ['schedules' => $teacher->schedules])
                </div>

            @empty
                <div class="col-span-full bg-white rounded-[2rem] p-10 md:p-16 shadow-sm border border-gray-100 flex flex-col items-center justify-center text-center"
                    data-aos="fade-up">
                    <div
                        class="w-20 h-20 bg-gray-50 rounded-full flex items-center justify-center mb-5 border border-gray-100">
                        <i class="fa-solid fa-user-slash text-3xl text-gray-300"></i>
                    </div>
                    <h3 class="text-xl md:text-2xl font-black text-gray-900 mb-2">Không tìm thấy giáo viên nào</h3>
                    <p class="text-gray-500 max-w-md mx-auto mb-8 text-sm">
                        Hiện tại không có giáo viên nào mở lịch dạy khớp với tìm kiếm của bạn. Vui lòng thử chọn ngày khác
                        hoặc đổi từ khóa.
                    </p>
                    <a href="{{ route('booking') }}"
                        class="px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-xl shadow-lg shadow-blue-600/30 transition-all duration-300 flex items-center gap-2">
                        <i class="fa-solid fa-rotate-left"></i> Xóa bộ lọc
                    </a>
                </div>
            @endforelse

            <div class="pt-6">
                {{ $teachers->links() }}
            </div>
        </div>

        {{-- INJECT MODAL BOOKING TỪ FILE PARTIAL --}}
        @include('client.booking.partials.modal_booking')

    </div>
@endsection

@section('scripts')
    <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/toastify-js"></script>
    <script src="{{ asset('js/index/toastify.js') }}"></script>
    @include('vendor.partials.toastify')

    <script>
        function bookingSystem() {
            return {
                selectedDate: `{{ $currentDate }}`,
                hasPackages: {{ $hasPackages ? 'true' : 'false' }},
                packages: @json($activePackages),

                isModalOpen: {{ $errors->any() || session()->has('booking_success_data') ? 'true' : 'false' }},
                modalTime: "{{ old('time', '') }}",
                modalTeacher: '',
                modalTeacherId: `{{ old('teacher_id', null) }}`,
                selectedPackage: `{{ old('enrollment_id', '') }}`,
                studentNote: `{{ old('note', '') }}`,

                bookingSuccess: {{ session()->has('booking_success_data') ? 'true' : 'false' }},
                successData: @json(session('booking_success_data', [])),

                formatDate(dateStr) {
                    if (!dateStr) return '';
                    const date = new Date(dateStr);
                    return date.toLocaleDateString('vi-VN', {
                        day: '2-digit',
                        month: '2-digit',
                        year: 'numeric'
                    });
                },

                openConfirmModal(time, teacherName, teacherId) {
                    this.modalTime = time;
                    this.modalTeacher = teacherName;
                    this.modalTeacherId = teacherId;
                    this.selectedPackage = this.packages.length === 1 ? this.packages[0].id : '';
                    this.studentNote = '';
                    this.isModalOpen = true;
                },

                closeModal() {
                    this.isModalOpen = false;
                    this.bookingSuccess = false;
                    document.querySelectorAll('.error-message').forEach(el => el.remove());
                },

            }
        }
    </script>
@endsection
