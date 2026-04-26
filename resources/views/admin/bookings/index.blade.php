@extends('layouts.admin')

@section('title', 'Lịch giảng dạy')

@section('styles')
    <style>
        /* Ẩn scrollbar */
        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }

        .no-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }

        /* Calendar Day Grid */
        .calendar-day {
            min-height: 120px;
            transition: all 0.2s;
        }

        .calendar-day:hover {
            background-color: #f9fafb;
        }

        /* Hiệu ứng hiển thị nút Hủy khi hover */
        .class-card .btn-cancel {
            opacity: 0;
            transition: opacity 0.2s;
        }

        .class-card:hover .btn-cancel {
            opacity: 1;
        }

        /* Timeline Styles */
        .timeline-container {
            position: relative;
            padding-left: 2rem;
        }

        .timeline-container::before {
            content: '';
            position: absolute;
            left: 0.5rem;
            top: 0;
            bottom: 0;
            width: 2px;
            background-color: #e5e7eb;
            /* gray-200 */
            border-radius: 99px;
        }

        .timeline-item {
            position: relative;
            margin-bottom: 2rem;
        }

        .timeline-dot {
            position: absolute;
            left: -2.35rem;
            /* Căn chỉnh với đường kẻ */
            top: 0.25rem;
            width: 1rem;
            height: 1rem;
            border-radius: 50%;
            background-color: white;
            border: 2px solid #3b82f6;
            /* blue-500 */
            z-index: 10;
        }

        .timeline-time {
            font-weight: 800;
            font-size: 1.125rem;
            /* text-lg */
            color: #1f2937;
            /* gray-800 */
            margin-bottom: 0.5rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
    </style>
@endsection

@section('content')
    <div x-data="customCalendar()">

        <!-- HEADER & NAVIGATOR -->
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6">
            <div>
                <h2 class="text-2xl font-black text-gray-800">Lịch giảng dạy</h2>
                <p class="text-gray-500 text-sm mt-1">Quản lý lịch học của giáo viên và học viên.</p>
            </div>

            <!-- View Switcher -->
            <div class="bg-gray-100 p-1 rounded-xl flex">
                <button @click="switchView('today')"
                    :class="viewMode === 'today' ? 'bg-white text-blue-600 shadow-sm' : 'text-gray-500 hover:text-gray-700'"
                    class="px-4 py-2 rounded-lg text-sm font-bold transition flex items-center gap-2">
                    <i class="fa-solid fa-list-ul"></i> Hôm nay
                </button>
                <button @click="switchView('month')"
                    :class="viewMode === 'month' ? 'bg-white text-blue-600 shadow-sm' : 'text-gray-500 hover:text-gray-700'"
                    class="px-4 py-2 rounded-lg text-sm font-bold transition flex items-center gap-2">
                    <i class="fa-regular fa-calendar"></i> Lịch tháng
                </button>
            </div>
        </div>

        <!-- FILTER TOOLBAR -->
        <div class="bg-white p-4 rounded-[1.5rem] shadow-sm border border-gray-100 mb-6">
            <div class="flex flex-wrap gap-3 items-center">

                <!-- --- BỘ CHỌN THỜI GIAN (Thay đổi tùy theo View) --- -->

                <!-- Case 1: Xem theo Ngày (Today View) -->
                <div x-show="viewMode === 'today'" class="relative min-w-[160px]">
                    <input type="date" x-model="selectedDate" @change="renderTodayView()"
                        class="w-full px-4 py-2.5 bg-blue-50 border border-blue-100 rounded-xl text-sm font-bold text-blue-700 focus:ring-2 focus:ring-blue-200 outline-none cursor-pointer">
                </div>

                <!-- Case 2: Xem theo Tháng (Month View) -->
                <div x-show="viewMode === 'month'" class="relative min-w-[160px]">
                    <input type="month" x-model="monthPickerValue" @change="updateFromMonthPicker()"
                        class="w-full px-4 py-2.5 bg-blue-50 border border-blue-100 rounded-xl text-sm font-bold text-blue-700 focus:ring-2 focus:ring-blue-200 outline-none cursor-pointer uppercase">
                </div>

                <div class="w-px h-8 bg-gray-200 mx-1"></div>

                <!-- --- BỘ LỌC DỮ LIỆU --- -->

                <!-- Search Text -->
                <div class="relative flex-1 min-w-[200px]">
                    <i class="fa-solid fa-magnifying-glass absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                    <input type="text" x-model="filters.keyword" @input.debounce.500ms="updateFiltersUrl()"
                        placeholder="Tìm kiếm lớp học..."
                        class="w-full pl-10 pr-4 py-2.5 bg-gray-50 border-none rounded-xl text-sm focus:ring-2 focus:ring-blue-100 outline-none transition font-bold text-gray-700 placeholder-gray-400">
                </div>

                <!-- Filter: Giáo viên -->
                <select x-model="filters.teacher" @change="updateFiltersUrl()"
                    class="px-4 py-2.5 bg-gray-50 border-none rounded-xl text-xs font-bold text-gray-600 outline-none focus:ring-2 focus:ring-blue-100 cursor-pointer hover:bg-gray-100 transition min-w-[140px]">
                    <option value="">👨‍🏫 Tất cả giáo viên</option>
                    <template x-for="teacherName in uniqueTeachers" :key="teacherName">
                        <option :value="teacherName" x-text="teacherName"></option>
                    </template>
                </select>

                <!-- Filter: Gói học -->
                <select x-model="filters.package" @change="updateFiltersUrl()"
                    class="px-4 py-2.5 bg-gray-50 border-none rounded-xl text-xs font-bold text-gray-600 outline-none focus:ring-2 focus:ring-blue-100 cursor-pointer hover:bg-gray-100 transition min-w-[140px]">
                    <option value="">📦 Tất cả gói học</option>
                    @foreach ($coursePackages as $package)
                        <option value="{{ $package }}">{{ $package }}</option>
                    @endforeach
                </select>

                <!-- Reset Button -->
                <button @click="resetFilters()"
                    class="w-9 h-9 flex items-center justify-center rounded-xl bg-gray-100 text-gray-500 hover:bg-red-50 hover:text-red-500 transition"
                    title="Xóa bộ lọc">
                    <i class="fa-solid fa-filter-circle-xmark"></i>
                </button>
            </div>
        </div>

        <!-- VIEW: TODAY KANBAN -->
        <div x-show="viewMode === 'today'" x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 translate-y-2">

            <div class="flex justify-between items-center mb-6 pl-2">
                <h3 class="font-black text-gray-800 text-xl flex items-center gap-3">
                    <span
                        class="w-10 h-10 rounded-xl bg-blue-100 text-blue-600 flex items-center justify-center text-lg shadow-sm"><i
                            class="fa-solid fa-layer-group"></i></span>
                    Danh sách lớp ngày <span x-text="formatDate(selectedDate)"></span>
                </h3>
            </div>

            <!-- Kanban Grid -->
            <div class="grid grid-cols-1 xl:grid-cols-3 gap-6 items-start">

                <!-- CỘT 1: ĐANG DIỄN RA -->
                <div class="bg-white rounded-[1.5rem] shadow-sm border-2 border-green-200 flex flex-col overflow-hidden">
                    <div class="px-5 py-4 bg-green-50/80 border-b border-green-100 flex justify-between items-center">
                        <h4 class="font-bold text-green-700 flex items-center gap-2">
                            <span class="inline-flex relative h-2.5 w-2.5">
                                <span
                                    class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
                                <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-green-500"></span>
                            </span>
                            Đang diễn ra
                        </h4>
                        <span class="px-2 py-0.5 rounded-full bg-green-200 text-green-800 text-xs font-bold"
                            x-text="ongoingEvents.length"></span>
                    </div>
                    <div class="p-4 space-y-4 min-h-[150px] bg-green-50/30">
                        <template x-for="event in ongoingEvents" :key="event.id">
                            <div @click="openDetailModal(event)"
                                class="bg-white rounded-xl border border-green-200 p-4 shadow-[0_4px_20px_-4px_rgba(34,197,94,0.15)] hover:shadow-md hover:border-green-400 cursor-pointer transition-all">
                                <div
                                    class="flex justify-between items-center mb-3 pb-3 border-b border-gray-100 border-dashed">
                                    <div class="font-black text-gray-800 text-lg flex items-center gap-2">
                                        <i class="fa-regular fa-clock text-green-500"></i> <span x-text="event.time"></span>
                                    </div>
                                    <span
                                        class="px-2 py-0.5 rounded text-[10px] font-bold bg-green-100 text-green-700 border border-green-200">Trực
                                        tiếp</span>
                                </div>
                                <div class="flex items-center gap-3 mb-2">
                                    <img :src="event.teacher_avatar"
                                        class="w-8 h-8 rounded-full object-cover border border-gray-200">
                                    <div class="min-w-0">
                                        <span class="text-[10px] font-black uppercase text-gray-400 tracking-wider">Giáo
                                            viên</span>
                                        <p class="text-sm font-bold text-gray-900 truncate -mt-0.5"
                                            x-text="event.teacher_name"></p>
                                    </div>
                                </div>
                                <div class="flex items-center gap-3">
                                    <img :src="event.student_avatar"
                                        class="w-8 h-8 rounded-full object-cover border border-gray-200">
                                    <div class="min-w-0 flex-1">
                                        <span class="text-[10px] font-black uppercase text-gray-400 tracking-wider">Học
                                            viên</span>
                                        <p class="text-sm font-bold text-gray-900 truncate -mt-0.5"
                                            x-text="event.student_name"></p>
                                    </div>
                                </div>
                                <div class="mt-3 pt-3 border-t border-gray-50 flex justify-end">
                                    <span
                                        class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-gray-50 text-gray-500 border border-gray-100"
                                        x-text="event.package"></span>
                                </div>
                            </div>
                        </template>
                        <div x-show="ongoingEvents.length === 0"
                            class="text-center py-8 text-green-600/50 text-sm font-medium">
                            Trống
                        </div>
                    </div>
                </div>

                <!-- CỘT 2: SẮP DIỄN RA -->
                <div class="bg-white rounded-[1.5rem] shadow-sm border-2 border-blue-200 flex flex-col overflow-hidden">
                    <div class="px-5 py-4 bg-blue-50/80 border-b border-blue-100 flex justify-between items-center">
                        <h4 class="font-bold text-blue-700 flex items-center gap-2">
                            <i class="fa-solid fa-hourglass-half"></i> Sắp diễn ra
                        </h4>
                        <span class="px-2 py-0.5 rounded-full bg-blue-200 text-blue-800 text-xs font-bold"
                            x-text="upcomingEvents.length"></span>
                    </div>
                    <div class="p-4 space-y-4 min-h-[150px] bg-blue-50/30">
                        <template x-for="event in upcomingEvents" :key="event.id">
                            <div @click="openDetailModal(event)"
                                class="bg-white rounded-xl border border-blue-200 p-4 shadow-[0_4px_20px_-4px_rgba(59,130,246,0.15)] hover:shadow-md hover:border-blue-400 cursor-pointer transition-all">
                                <div
                                    class="flex justify-between items-center mb-3 pb-3 border-b border-gray-100 border-dashed">
                                    <div class="font-black text-gray-800 text-lg flex items-center gap-2">
                                        <i class="fa-regular fa-clock text-blue-500"></i> <span
                                            x-text="event.time"></span>
                                    </div>
                                    <span
                                        class="px-2 py-0.5 rounded text-[10px] font-bold bg-blue-100 text-blue-700 border border-blue-200">
                                        Vào sau <span x-text="event.starts_in"></span>p
                                    </span>
                                </div>
                                <div class="flex items-center gap-3 mb-2">
                                    <img :src="event.teacher_avatar"
                                        class="w-8 h-8 rounded-full object-cover border border-gray-200">
                                    <div class="min-w-0">
                                        <span class="text-[10px] font-black uppercase text-gray-400 tracking-wider">Giáo
                                            viên</span>
                                        <p class="text-sm font-bold text-gray-900 truncate -mt-0.5"
                                            x-text="event.teacher_name"></p>
                                    </div>
                                </div>
                                <div class="flex items-center gap-3">
                                    <img :src="event.student_avatar"
                                        class="w-8 h-8 rounded-full object-cover border border-gray-200">
                                    <div class="min-w-0 flex-1">
                                        <span class="text-[10px] font-black uppercase text-gray-400 tracking-wider">Học
                                            viên</span>
                                        <p class="text-sm font-bold text-gray-900 truncate -mt-0.5"
                                            x-text="event.student_name"></p>
                                    </div>
                                </div>
                            </div>
                        </template>
                        <div x-show="upcomingEvents.length === 0"
                            class="text-center py-8 text-blue-600/50 text-sm font-medium">
                            Trống
                        </div>
                    </div>
                </div>

                <!-- CỘT 3: CÁC CA KHÁC -->
                <div class="bg-white rounded-[1.5rem] shadow-sm border border-gray-200 flex flex-col overflow-hidden">
                    <div class="px-5 py-4 bg-gray-50 border-b border-gray-100 flex justify-between items-center">
                        <h4 class="font-bold text-gray-600 flex items-center gap-2">
                            <i class="fa-regular fa-calendar-check"></i> Các ca khác
                        </h4>
                        <span class="px-2 py-0.5 rounded-full bg-gray-200 text-gray-700 text-xs font-bold"
                            x-text="otherEvents.length"></span>
                    </div>
                    <div class="p-4 space-y-4 min-h-[150px] bg-gray-50/50">
                        <template x-for="event in otherEvents" :key="event.id">
                            <div @click="openDetailModal(event)"
                                class="bg-white rounded-xl border border-gray-200 p-4 hover:shadow-md hover:border-blue-300 cursor-pointer transition-all opacity-90 hover:opacity-100 group/other">
                                <div
                                    class="flex justify-between items-center mb-3 pb-2 border-b border-gray-100 border-dashed">
                                    <div
                                        class="font-bold text-gray-700 text-base flex items-center gap-2 group-hover/other:text-blue-600 transition">
                                        <i class="fa-regular fa-clock text-gray-400 group-hover/other:text-blue-400"></i>
                                        <span x-text="event.time"></span>
                                    </div>
                                    <span class="px-2 py-0.5 rounded text-[10px] uppercase font-bold border"
                                        :class="getStatusBadgeClass(event.live_status)"
                                        x-text="getStatusLabel(event.live_status)"></span>
                                </div>
                                <div class="flex items-center gap-2 mb-1.5">
                                    <img :src="event.teacher_avatar"
                                        class="w-6 h-6 rounded-full object-cover border border-gray-100">
                                    <p class="text-xs font-bold text-gray-700 truncate" x-text="event.teacher_name"></p>
                                </div>
                                <div class="flex items-center gap-2">
                                    <img :src="event.student_avatar"
                                        class="w-6 h-6 rounded-full object-cover border border-gray-100">
                                    <p class="text-xs text-gray-500 truncate" x-text="event.student_name"></p>
                                </div>
                            </div>
                        </template>
                        <div x-show="otherEvents.length === 0" class="text-center py-8 text-gray-400 text-sm">
                            Trống
                        </div>
                    </div>
                </div>

            </div>
        </div>

        <!-- VIEW: MONTH CALENDAR (Grid) -->
        <div x-show="viewMode === 'month'" x-cloak x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 translate-y-2">
            <div class="bg-white rounded-[1.5rem] shadow-sm border border-gray-100 overflow-hidden">

                <!-- Grid Header -->
                <div class="grid grid-cols-7 border-b border-gray-100 bg-gray-50/50 text-center">
                    <template x-for="day in ['CN', 'Hai', 'Ba', 'Tư', 'Năm', 'Sáu', 'Bảy']">
                        <div class="py-3 text-xs font-bold text-gray-400 uppercase tracking-wider" x-text="day"></div>
                    </template>
                </div>

                <!-- Grid Body -->
                <div class="grid grid-cols-1 md:grid-cols-7 border-l border-gray-100">
                    <!-- Blanks -->
                    <template x-for="blank in blanks" :key="'blank-' + blank">
                        <div class="hidden md:block bg-gray-50/20 border-b border-r border-gray-100 min-h-[120px]"></div>
                    </template>

                    <!-- Days -->
                    <template x-for="day in days" :key="day.date">
                        <div class="calendar-day border-b border-r border-gray-100 p-2 relative group"
                            :class="isToday(day.date) ? 'bg-blue-50/20' : ''">

                            <div class="flex justify-between items-start mb-2">
                                <span class="text-sm font-bold w-7 h-7 flex items-center justify-center rounded-full"
                                    :class="isToday(day.date) ? 'bg-blue-600 text-white shadow-sm' : 'text-gray-700'">
                                    <span x-text="day.dayNumber"></span>
                                </span>
                            </div>

                            <!-- Event List in Day -->
                            <div class="space-y-1.5">
                                <template x-for="event in getEventsForDay(day.date)" :key="event.id">
                                    <!-- Card: Click để xem chi tiết -->
                                    <div @click="openDetailModal(event)"
                                        class="class-card bg-white rounded border border-gray-200 p-1.5 shadow-sm hover:border-blue-400 hover:shadow-md transition cursor-pointer relative group/card">

                                        <div class="flex justify-between items-center mb-1">
                                            <span class="text-[10px] font-bold text-white px-1.5 rounded-sm"
                                                :class="getDotColor(event.live_status, true)" x-text="event.time"></span>
                                        </div>

                                        <div class="flex items-center gap-1.5 mb-0.5">
                                            <img :src="event.teacher_avatar"
                                                class="w-4 h-4 rounded-full border border-gray-100">
                                            <span class="text-[10px] font-bold text-gray-700 truncate"
                                                x-text="event.teacher_name"></span>
                                        </div>
                                        <div class="flex items-center gap-1.5">
                                            <img :src="event.student_avatar"
                                                class="w-4 h-4 rounded-full border border-gray-100">
                                            <span class="text-[10px] text-gray-500 truncate"
                                                x-text="event.student_name"></span>
                                        </div>
                                    </div>
                                </template>
                            </div>
                        </div>
                    </template>
                </div>
            </div>
        </div>

        <!-- MODAL 1: CHI TIẾT LỚP HỌC (Info Modal) -->
        <div x-show="showDetailModal" class="fixed inset-0 z-50 flex items-center justify-center px-4" x-cloak>
            <div class="absolute inset-0 bg-gray-900/60 backdrop-blur-sm" @click="showDetailModal = false"
                x-transition.opacity></div>

            <div class="bg-white w-full max-w-lg rounded-[2rem] shadow-2xl relative z-10 overflow-hidden"
                x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0 scale-95 translate-y-4"
                x-transition:enter-end="opacity-100 scale-100 translate-y-0">

                <!-- Header -->
                <div class="bg-gray-900 p-6 text-white relative">
                    <button @click="showDetailModal = false"
                        class="absolute top-5 right-5 text-gray-400 hover:text-white transition bg-white/10 w-8 h-8 rounded-full flex items-center justify-center">
                        <i class="fa-solid fa-xmark text-lg"></i>
                    </button>
                    <p class="text-gray-400 text-xs font-bold uppercase tracking-wider mb-1">Thông tin lớp học</p>
                    <h3 class="text-2xl font-black flex items-center gap-3">
                        <span x-text="selectedEvent.time"></span>
                        <span class="text-lg font-normal text-gray-400" x-text="formatDate(selectedEvent.date)"></span>
                    </h3>
                    <div class="mt-3 flex gap-2">
                        <span class="px-3 py-1 rounded-full text-xs font-bold border"
                            :class="getStatusBadgeClass(selectedEvent.live_status, true)"
                            x-text="getStatusLabel(selectedEvent.live_status)"></span>
                        <span
                            class="px-3 py-1 rounded-full bg-gray-800 text-gray-300 text-xs font-bold border border-gray-700"
                            x-text="selectedEvent.package"></span>
                    </div>
                </div>

                <!-- Body -->
                <div class="p-8 space-y-6">
                    <!-- Teacher & Student Info Grid -->
                    <div class="grid grid-cols-2 gap-6">
                        <div class="text-center p-4 rounded-2xl bg-blue-50/50 border border-blue-100">
                            <img :src="selectedEvent.teacher_avatar"
                                class="w-20 h-20 rounded-full mx-auto mb-3 border-4 border-white shadow-sm object-cover">
                            <p class="text-xs font-bold text-gray-400 uppercase mb-1">Giáo viên</p>
                            <h4 class="font-bold text-gray-900" x-text="selectedEvent.teacher_name"></h4>
                        </div>
                        <div class="text-center p-4 rounded-2xl bg-purple-50/50 border border-purple-100">
                            <img :src="selectedEvent.student_avatar"
                                class="w-20 h-20 rounded-full mx-auto mb-3 border-4 border-white shadow-sm object-cover">
                            <p class="text-xs font-bold text-gray-400 uppercase mb-1">Học viên</p>
                            <h4 class="font-bold text-gray-900" x-text="selectedEvent.student_name"></h4>
                        </div>
                    </div>

                    <!-- Footer Actions -->
                    <div class="pt-2">
                        <!-- Nút Hủy lớp: Tắt nếu lớp đang diễn ra, hoàn thành, hoặc sắp diễn ra (trong 60p) -->
                        <template x-if="selectedEvent.live_status === 'upcoming'">
                            <button @click="openCancelModal()"
                                class="w-full py-3.5 bg-red-50 text-red-600 font-bold rounded-xl border border-red-100 hover:bg-red-100 transition flex items-center justify-center gap-2">
                                <i class="fa-solid fa-ban"></i> Yêu cầu hủy lớp học này
                            </button>
                        </template>
                        <template x-if="['finished', 'ongoing', 'upcoming_soon'].includes(selectedEvent.live_status)">
                            <div
                                class="text-center p-3 bg-gray-50 rounded-xl text-gray-500 text-sm italic border border-gray-100">
                                Không thể hủy lớp học <span
                                    x-text="(getStatusLabel(selectedEvent.live_status) || '').toLowerCase()"></span>.
                            </div>
                        </template>
                    </div>
                </div>
            </div>
        </div>

        <!-- MODAL 2: XÁC NHẬN HỦY (Cancel Reason Modal) -->
        @include('admin.students.partials.modal-cancel-booking')

    </div>


    <script>
        const serverTimeAtLoad = {{ now()->timezone('Asia/Ho_Chi_Minh')->timestamp * 1000 }};
        const clientTimeAtLoad = new Date().getTime();
        const serverClientOffset = serverTimeAtLoad - clientTimeAtLoad;

        function customCalendar() {
            return {
                viewMode: 'today', // 'today' | 'month'
                currentDate: new Date(),
                days: [],
                blanks: [],

                // Model bindings
                monthPickerValue: new Date().toISOString().slice(0, 7), // "YYYY-MM"
                selectedMonth: String(new Date().getMonth()), // 0-11
                selectedYear: String(new Date().getFullYear()),
                selectedDate: new Date().toISOString().slice(0, 10), // Default

                // Modal States
                showDetailModal: false,
                isCancelModalOpen: false,
                selectedEvent: {},
                cancelForm: {
                    action: '',
                    reason: '',
                    note: ''
                },

                // Bộ lọc
                filters: {
                    keyword: '',
                    package: '',
                    teacher: ''
                },

                // Lấy Events Data
                allEvents: [],

                timerInterval: null,

                init() {

                    // Cập nhật ngày từ param URL nếu có để giữ state
                    const urlParams = new URLSearchParams(window.location.search);
                    if (urlParams.has('date')) {
                        const pDate = urlParams.get('date');
                        const d = new Date(pDate);
                        if (!isNaN(d.getTime())) {
                            this.selectedDate = pDate;
                            this.selectedMonth = String(d.getMonth());
                            this.selectedYear = String(d.getFullYear());
                            this.monthPickerValue = pDate.slice(0, 7);
                        }
                    }

                    if (urlParams.has('keyword')) this.filters.keyword = urlParams.get('keyword');
                    if (urlParams.has('package')) this.filters.package = urlParams.get('package');
                    if (urlParams.has('teacher')) this.filters.teacher = urlParams.get('teacher');

                    this.renderCalendar();
                    this.fetchEvents();

                    // Khởi tạo Interval thời gian thực mỗi 10s
                    this.updateRealTimeStatuses();
                    this.timerInterval = setInterval(() => {
                        this.updateRealTimeStatuses();
                    }, 10000);
                },

                // --- REAL-TIME LOGIC ---
                getVNTime() {
                    return new Date(new Date().getTime() + serverClientOffset);
                },

                updateRealTimeStatuses() {
                    const nowVN = this.getVNTime();

                    this.allEvents.forEach(event => {
                        // Tính toán lại trạng thái live_status
                        const [hour, minute] = event.time.split(':');
                        const startTime = new Date(event.date); // Event date assumed YYYY-MM-DD
                        startTime.setHours(hour, minute, 0, 0);

                        const endTime = new Date(startTime.getTime() + event.duration * 60000);

                        if (nowVN >= startTime && nowVN <= endTime) {
                            event.live_status = 'ongoing';
                        } else if (nowVN > endTime) {
                            event.live_status = 'finished';
                        } else {
                            const diffMins = (startTime - nowVN) / 60000;
                            if (diffMins > 0 && diffMins <= 60) {
                                event.live_status = 'upcoming_soon';
                                event.starts_in = Math.ceil(diffMins);
                            } else {
                                event.live_status = 'upcoming';
                            }
                        }
                    });
                },

                updateUrlParam(key, value) {
                    const url = new URL(window.location.href);
                    if (value) {
                        url.searchParams.set(key, value);
                    } else {
                        url.searchParams.delete(key);
                    }
                    window.history.replaceState({}, '', url);
                },

                updateFiltersUrl() {
                    this.updateUrlParam('keyword', this.filters.keyword);
                    this.updateUrlParam('package', this.filters.package);
                    this.updateUrlParam('teacher', this.filters.teacher);
                },

                // Khi Input Month thay đổi
                updateFromMonthPicker() {
                    if (this.monthPickerValue) {
                        const parts = this.monthPickerValue.split('-');
                        this.selectedYear = parts[0];
                        this.selectedMonth = String(parseInt(parts[1], 10) - 1);
                        this.updateMonthYear();
                    }
                },

                fetchEvents() {
                    fetch(`/admin/bookings/events?month=${this.selectedMonth}&year=${this.selectedYear}`)
                        .then(res => res.json())
                        .then(data => {
                            this.allEvents = data;
                            this.updateRealTimeStatuses(); // Tính toán status ngay khi render xong data
                        })
                        .catch(err => console.error("Error fetching admin events:", err));
                },

                get uniqueTeachers() {
                    const teachers = new Set();
                    this.allEvents.forEach(e => teachers.add(e.teacher_name));
                    return Array.from(teachers).sort();
                },

                // --- FILTER LOGIC ---
                get filteredEvents() {
                    return this.allEvents.filter(event => {
                        const matchKeyword = !this.filters.keyword ||
                            event.teacher_name.toLowerCase().includes(this.filters.keyword.toLowerCase()) ||
                            event.student_name.toLowerCase().includes(this.filters.keyword.toLowerCase());

                        const matchPackage = !this.filters.package || event.package.includes(this.filters
                            .package);
                        const matchTeacher = !this.filters.teacher || event.teacher_name === this.filters
                            .teacher;

                        return matchKeyword && matchPackage && matchTeacher;
                    });
                },

                get todayEvents() {
                    // Ở chế độ Today View, lọc theo selectedDate thay vì luôn là hôm nay
                    const targetDate = this.selectedDate;
                    return this.filteredEvents
                        .filter(e => e.date === targetDate)
                        .sort((a, b) => a.time.localeCompare(b.time));
                },

                // KANBAN GETTERS
                get ongoingEvents() {
                    return this.todayEvents.filter(e => e.live_status === 'ongoing');
                },
                get upcomingEvents() {
                    return this.todayEvents.filter(e => e.live_status === 'upcoming_soon');
                },
                get otherEvents() {
                    return this.todayEvents.filter(e => !['ongoing', 'upcoming_soon'].includes(e.live_status));
                },

                // --- CALENDAR LOGIC ---
                renderCalendar() {
                    // Dùng selectedMonth và selectedYear để render
                    const year = parseInt(this.selectedYear);
                    const month = parseInt(this.selectedMonth);

                    const firstDayOfMonth = new Date(year, month, 1).getDay();
                    const daysInMonth = new Date(year, month + 1, 0).getDate();

                    this.blanks = Array.from({
                        length: firstDayOfMonth
                    }, (_, i) => i);
                    this.days = Array.from({
                        length: daysInMonth
                    }, (_, i) => {
                        const dayNum = i + 1;
                        return {
                            dayNumber: dayNum,
                            date: `${year}-${String(month + 1).padStart(2, '0')}-${String(dayNum).padStart(2, '0')}`
                        };
                    });
                },

                // Khi Selectbox Tháng/Năm thay đổi
                updateMonthYear() {
                    this.renderCalendar();
                    this.fetchEvents();
                },

                // Chuyển đổi View
                switchView(mode) {
                    this.viewMode = mode;
                    if (mode === 'today') {
                        // Reset về hôm nay khi chuyển sang tab Today (tuỳ chọn)
                        this.selectedDate = new Date().toISOString().slice(0, 10);
                    } else {
                        // Đồng bộ lại Calendar nếu cần
                        this.renderCalendar();
                    }
                },

                // Khi date picker ở view Today thay đổi -> tự động refresh list
                renderTodayView() {
                    this.updateUrlParam('date', this.selectedDate);

                    const selected = new Date(this.selectedDate);
                    const newMonth = selected.getMonth();
                    const newYear = selected.getFullYear();

                    if (newMonth != this.selectedMonth || newYear != this.selectedYear) {
                        this.selectedMonth = newMonth;
                        this.selectedYear = newYear;
                        this.updateMonthYear(); // Sẽ chạy renderCalendar() & fetchEvents()
                    }
                },

                isToday(dateStr) {
                    return dateStr === new Date().toISOString().slice(0, 10);
                },

                getEventsForDay(dateStr) {
                    return this.filteredEvents.filter(e => e.date === dateStr);
                },

                formatDate(dateStr) {
                    if (!dateStr) return '';
                    const date = new Date(dateStr);
                    return date.toLocaleDateString('vi-VN', {
                        weekday: 'long',
                        day: '2-digit',
                        month: '2-digit',
                        year: 'numeric'
                    });
                },

                resetFilters() {
                    this.filters = {
                        keyword: '',
                        package: '',
                        teacher: ''
                    };
                    this.updateFiltersUrl();
                },

                // --- UI HELPERS ---
                getDotColor(status, isBackground = false) {
                    const colors = {
                        'upcoming': isBackground ? 'bg-blue-500' : 'border-blue-500',
                        'upcoming_soon': isBackground ? 'bg-amber-500' : 'border-amber-500',
                        'ongoing': isBackground ? 'bg-green-500' : 'border-green-500',
                        'finished': isBackground ? 'bg-gray-400' : 'border-gray-400',
                    };
                    return colors[status] || (isBackground ? 'bg-gray-300' : 'border-gray-300');
                },

                getStatusLabel(status) {
                    const map = {
                        'upcoming': 'Sắp tới',
                        'upcoming_soon': 'Sắp diễn ra',
                        'ongoing': 'Đang học',
                        'finished': 'Hoàn thành'
                    };
                    return map[status] || status || '';
                },

                getStatusBadgeClass(status, isDark = false) {
                    const map = {
                        'upcoming': isDark ? 'bg-blue-500 text-white border-blue-400' :
                            'bg-blue-100 text-blue-700 border-blue-200',
                        'upcoming_soon': isDark ? 'bg-amber-500 text-white border-amber-400' :
                            'bg-amber-100 text-amber-700 border-amber-200',
                        'ongoing': isDark ? 'bg-green-500 text-white border-green-400' :
                            'bg-green-100 text-green-700 border-green-200',
                        'finished': isDark ? 'bg-gray-600 text-gray-200 border-gray-500' :
                            'bg-gray-100 text-gray-600 border-gray-200',
                    };
                    return map[status] || '';
                },

                // --- MODAL ACTIONS ---
                openDetailModal(event) {
                    this.selectedEvent = event;
                    this.showDetailModal = true;
                },

                openCancelModal() {
                    this.showDetailModal = false;
                    this.cancelForm.action = `{{ url('admin/bookings') }}/${this.selectedEvent.id}/change-status`;
                    this.cancelForm.reason = '';
                    this.cancelForm.note = '';
                    this.isCancelModalOpen = true;
                },

                closeCancelModal() {
                    this.isCancelModalOpen = false;
                },

                submitCancel() {
                    if (!this.cancelForm.reason || this.cancelForm.note.trim() === '') {
                        window.Swal ? Swal.fire('Lỗi', 'Vui lòng chọn trạng thái và nhập ghi chú hủy!', 'error') : alert(
                            'Vui lòng chọn trạng thái và nhập ghi chú hủy!');
                        return;
                    }

                    this.$refs.cancelFormElement.submit();
                }
            }
        }
    </script>
@endsection
