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
                <div x-show="viewMode === 'month'" class="flex gap-2">
                    <!-- Chọn Tháng -->
                    <select x-model="selectedMonth" @change="updateMonthYear()"
                        class="px-4 py-2.5 bg-blue-50 border border-blue-100 rounded-xl text-sm font-bold text-blue-700 outline-none focus:ring-2 focus:ring-blue-200 cursor-pointer min-w-[100px]">
                        <template x-for="m in 12" :key="m">
                            <option :value="m - 1" x-text="'Tháng ' + m"></option>
                        </template>
                    </select>
                    <!-- Chọn Năm -->
                    <select x-model="selectedYear" @change="updateMonthYear()"
                        class="px-4 py-2.5 bg-blue-50 border border-blue-100 rounded-xl text-sm font-bold text-blue-700 outline-none focus:ring-2 focus:ring-blue-200 cursor-pointer min-w-[80px]">
                        <template x-for="y in yearsList" :key="y">
                            <option :value="y" x-text="y"></option>
                        </template>
                    </select>
                </div>

                <div class="w-px h-8 bg-gray-200 mx-1"></div>

                <!-- --- BỘ LỌC DỮ LIỆU --- -->

                <!-- Search Text -->
                <div class="relative flex-1 min-w-[200px]">
                    <i class="fa-solid fa-magnifying-glass absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                    <input type="text" x-model="filters.keyword" placeholder="Tìm kiếm lớp học..."
                        class="w-full pl-10 pr-4 py-2.5 bg-gray-50 border-none rounded-xl text-sm focus:ring-2 focus:ring-blue-100 outline-none transition font-bold text-gray-700 placeholder-gray-400">
                </div>

                <!-- Filter: Giáo viên -->
                <select x-model="filters.teacher"
                    class="px-4 py-2.5 bg-gray-50 border-none rounded-xl text-xs font-bold text-gray-600 outline-none focus:ring-2 focus:ring-blue-100 cursor-pointer hover:bg-gray-100 transition min-w-[140px]">
                    <option value="">👨‍🏫 Tất cả giáo viên</option>
                    <option value="Ms. Sarah">Ms. Sarah</option>
                    <option value="Mr. David">Mr. David</option>
                    <option value="Mr. John">Mr. John</option>
                </select>

                <!-- Filter: Học viên -->
                <select x-model="filters.student"
                    class="px-4 py-2.5 bg-gray-50 border-none rounded-xl text-xs font-bold text-gray-600 outline-none focus:ring-2 focus:ring-blue-100 cursor-pointer hover:bg-gray-100 transition min-w-[140px]">
                    <option value="">🎓 Tất cả học viên</option>
                    <option value="Nguyễn Văn An">Nguyễn Văn An</option>
                    <option value="Trần Thị Bích">Trần Thị Bích</option>
                </select>

                <!-- Filter: Gói học -->
                <select x-model="filters.package"
                    class="px-4 py-2.5 bg-gray-50 border-none rounded-xl text-xs font-bold text-gray-600 outline-none focus:ring-2 focus:ring-blue-100 cursor-pointer hover:bg-gray-100 transition min-w-[140px]">
                    <option value="">📦 Tất cả gói học</option>
                    <option value="IELTS">IELTS Intensive</option>
                    <option value="TOEIC">TOEIC Listening</option>
                    <option value="Communication">Giao tiếp</option>
                </select>

                <!-- Reset Button -->
                <button @click="resetFilters()"
                    class="w-9 h-9 flex items-center justify-center rounded-xl bg-gray-100 text-gray-500 hover:bg-red-50 hover:text-red-500 transition"
                    title="Xóa bộ lọc">
                    <i class="fa-solid fa-filter-circle-xmark"></i>
                </button>
            </div>
        </div>

        <!-- VIEW: TODAY TIMELINE (Dạng Cây) -->
        <div x-show="viewMode === 'today'" x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 translate-y-2">
            <div class="bg-white rounded-[2rem] shadow-sm border border-gray-100 p-6 md:p-8">
                <div class="flex justify-between items-center mb-8">
                    <h3 class="font-black text-gray-800 text-xl flex items-center gap-3">
                        <span
                            class="w-10 h-10 rounded-xl bg-blue-100 text-blue-600 flex items-center justify-center text-lg shadow-sm"><i
                                class="fa-solid fa-calendar-day"></i></span>
                        Lịch trình ngày <span x-text="formatDate(selectedDate)"></span>
                    </h3>
                </div>

                <div class="timeline-container">
                    <template x-for="event in todayEvents" :key="event.id">
                        <div class="timeline-item group">
                            <!-- Dot Indicator -->
                            <div class="timeline-dot" :class="getDotColor(event.status)"></div>

                            <!-- Time Header -->
                            <div class="timeline-time">
                                <span x-text="event.time"></span>
                                <span class="text-xs font-medium text-gray-400 font-normal ml-2"
                                    x-text="'('+event.duration+' phút)'"></span>
                                <!-- Status Badge -->
                                <span class="ml-auto px-2 py-0.5 rounded text-[10px] uppercase font-bold border"
                                    :class="getStatusBadgeClass(event.status)" x-text="getStatusLabel(event.status)"></span>
                            </div>

                            <!-- Card Content -->
                            <div class="bg-gray-50 rounded-2xl border border-gray-200 p-5 hover:bg-white hover:shadow-lg hover:border-blue-200 transition-all duration-300 cursor-pointer"
                                @click="openDetailModal(event)">
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <!-- Teacher -->
                                    <div class="flex items-center gap-3">
                                        <div class="relative">
                                            <img :src="event.teacher_avatar"
                                                class="w-12 h-12 rounded-full border-2 border-white shadow-sm object-cover">
                                            <div
                                                class="absolute -bottom-1 -right-1 bg-blue-100 text-blue-600 text-[10px] font-bold px-1.5 py-0.5 rounded-full border border-white">
                                                GV</div>
                                        </div>
                                        <div>
                                            <p class="text-sm font-bold text-gray-900" x-text="event.teacher_name"></p>
                                            <p class="text-xs text-gray-500">IELTS Expert</p>
                                        </div>
                                    </div>

                                    <!-- Student -->
                                    <div class="flex items-center gap-3 md:border-l md:border-gray-200 md:pl-6">
                                        <div class="relative">
                                            <img :src="event.student_avatar"
                                                class="w-12 h-12 rounded-full border-2 border-white shadow-sm object-cover">
                                            <div
                                                class="absolute -bottom-1 -right-1 bg-purple-100 text-purple-600 text-[10px] font-bold px-1.5 py-0.5 rounded-full border border-white">
                                                HV</div>
                                        </div>
                                        <div>
                                            <p class="text-sm font-bold text-gray-900" x-text="event.student_name"></p>
                                            <span
                                                class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-blue-50 text-blue-600 mt-1"
                                                x-text="event.package"></span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </template>

                    <!-- Empty State -->
                    <div x-show="todayEvents.length === 0" class="text-center py-10 text-gray-400">
                        <div class="w-16 h-16 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-3">
                            <i class="fa-regular fa-calendar-xmark text-2xl text-gray-300"></i>
                        </div>
                        <p>Không có lớp học nào trong ngày này.</p>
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
                                                :class="getDotColor(event.status, true)" x-text="event.time"></span>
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
                            :class="getStatusBadgeClass(selectedEvent.status, true)"
                            x-text="getStatusLabel(selectedEvent.status)"></span>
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
                        <!-- Nút Hủy lớp: Chỉ hiện nếu lớp chưa hủy và chưa kết thúc -->
                        <template x-if="selectedEvent.status !== 'cancelled' && selectedEvent.status !== 'finished'">
                            <button @click="openCancelModal()"
                                class="w-full py-3.5 bg-red-50 text-red-600 font-bold rounded-xl border border-red-100 hover:bg-red-100 transition flex items-center justify-center gap-2">
                                <i class="fa-solid fa-ban"></i> Yêu cầu hủy lớp học này
                            </button>
                        </template>
                        <template x-if="selectedEvent.status === 'cancelled'">
                            <div
                                class="text-center p-3 bg-gray-50 rounded-xl text-gray-500 text-sm italic border border-gray-100">
                                Lớp học này đã bị hủy.
                            </div>
                        </template>
                    </div>
                </div>
            </div>
        </div>

        <!-- MODAL 2: XÁC NHẬN HỦY (Cancel Reason Modal) -->
        <div x-show="showCancelModal" class="fixed inset-0 z-[60] flex items-center justify-center px-4" x-cloak>
            <div class="absolute inset-0 bg-black/70 backdrop-blur-sm" @click="showCancelModal = false"
                x-transition.opacity></div>

            <div class="bg-white w-full max-w-md rounded-[2rem] p-6 shadow-2xl relative z-10 text-center"
                x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0 scale-95 translate-y-4"
                x-transition:enter-end="opacity-100 scale-100 translate-y-0">

                <div
                    class="w-16 h-16 bg-red-50 rounded-full flex items-center justify-center mx-auto mb-4 text-red-500 text-3xl shadow-sm border border-red-100">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                </div>

                <h3 class="text-xl font-black text-gray-900 mb-2">Xác nhận hủy lớp?</h3>
                <p class="text-sm text-gray-500 mb-6 px-4">Hành động này sẽ gửi thông báo đến giáo viên và học viên. Vui
                    lòng nhập lý do hủy.</p>

                <div class="mb-6 text-left">
                    <label class="block text-xs font-bold text-gray-700 mb-2 ml-1">Lý do hủy lớp <span
                            class="text-red-500">*</span></label>
                    <textarea x-model="cancelReason" rows="3"
                        class="w-full px-4 py-3 bg-gray-50 border-none rounded-xl text-sm focus:ring-2 focus:ring-red-100 resize-none font-medium text-gray-800 placeholder-gray-400"
                        placeholder="VD: Giáo viên có việc đột xuất..."></textarea>
                </div>

                <div class="flex gap-3">
                    <button @click="showCancelModal = false"
                        class="flex-1 py-3 bg-white border border-gray-200 text-gray-600 font-bold rounded-xl hover:bg-gray-50 transition">Quay
                        lại</button>
                    <button @click="confirmCancel()"
                        class="flex-1 py-3 bg-red-600 text-white font-bold rounded-xl shadow-lg hover:bg-red-700 transition active:scale-95">Xác
                        nhận Hủy</button>
                </div>
            </div>
        </div>

    </div>

    <script>
        function customCalendar() {
            return {
                viewMode: 'today', // 'today' | 'month'
                currentDate: new Date(),
                days: [],
                blanks: [],
                yearsList: [], // Danh sách năm cho select box

                // Model bindings cho Selectbox Month/Year
                selectedMonth: new Date().getMonth(), // 0-11
                selectedYear: new Date().getFullYear(),
                selectedDate: new Date().toISOString().slice(0, 10), // Cho View Today

                // Modal States
                showDetailModal: false,
                showCancelModal: false,
                selectedEvent: {},
                cancelReason: '',

                // Bộ lọc
                filters: {
                    keyword: '',
                    teacher: '',
                    student: '',
                    package: ''
                },

                // Mock Data
                allEvents: [{
                        id: 101,
                        date: new Date().toISOString().slice(0, 10),
                        time: '09:00',
                        duration: 45,
                        teacher_name: 'Ms. Sarah',
                        teacher_avatar: 'https://ui-avatars.com/api/?name=Sarah&background=random',
                        student_name: 'Nguyễn Văn An',
                        student_avatar: 'https://ui-avatars.com/api/?name=A&background=random',
                        package: 'IELTS',
                        status: 'upcoming'
                    },
                    {
                        id: 102,
                        date: new Date().toISOString().slice(0, 10),
                        time: '14:00',
                        duration: 45,
                        teacher_name: 'Mr. David',
                        teacher_avatar: 'https://ui-avatars.com/api/?name=David&background=random',
                        student_name: 'Trần Thị Bích',
                        student_avatar: 'https://ui-avatars.com/api/?name=B&background=random',
                        package: 'TOEIC',
                        status: 'ongoing'
                    },
                    {
                        id: 201,
                        date: new Date().toISOString().slice(0, 8) + '15',
                        time: '10:00',
                        duration: 60,
                        teacher_name: 'Mr. John',
                        teacher_avatar: 'https://ui-avatars.com/api/?name=John&background=random',
                        student_name: 'Lê Văn C',
                        student_avatar: 'https://ui-avatars.com/api/?name=C&background=random',
                        package: 'Communication',
                        status: 'finished'
                    }
                ],

                init() {
                    this.generateYearsList();
                    this.renderCalendar();
                },

                // Tạo danh sách năm (ví dụ: -2 năm đến +2 năm hiện tại)
                generateYearsList() {
                    const current = new Date().getFullYear();
                    for (let i = current - 2; i <= current + 2; i++) {
                        this.yearsList.push(i);
                    }
                },

                // --- FILTER LOGIC ---
                get filteredEvents() {
                    return this.allEvents.filter(event => {
                        const matchKeyword = !this.filters.keyword ||
                            event.teacher_name.toLowerCase().includes(this.filters.keyword.toLowerCase()) ||
                            event.student_name.toLowerCase().includes(this.filters.keyword.toLowerCase());

                        const matchTeacher = !this.filters.teacher || event.teacher_name.includes(this.filters
                            .teacher);
                        const matchStudent = !this.filters.student || event.student_name.includes(this.filters
                            .student);
                        const matchPackage = !this.filters.package || event.package.includes(this.filters
                            .package);

                        return matchKeyword && matchTeacher && matchStudent && matchPackage;
                    });
                },

                get todayEvents() {
                    // Ở chế độ Today View, lọc theo selectedDate thay vì luôn là hôm nay
                    const targetDate = this.selectedDate;
                    return this.filteredEvents
                        .filter(e => e.date === targetDate)
                        .sort((a, b) => a.time.localeCompare(b.time));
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

                // Khi date picker ở view Today thay đổi -> tự động refresh list (qua computed todayEvents)
                renderTodayView() {
                    // Không cần làm gì vì x-model đã bind vào selectedDate và computed todayEvents tự track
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
                        teacher: '',
                        student: '',
                        package: ''
                    };
                },

                // --- UI HELPERS ---
                getDotColor(status, isBackground = false) {
                    const colors = {
                        'upcoming': isBackground ? 'bg-blue-500' : 'border-blue-500',
                        'ongoing': isBackground ? 'bg-green-500' : 'border-green-500',
                        'finished': isBackground ? 'bg-gray-400' : 'border-gray-400',
                        'cancelled': isBackground ? 'bg-red-500' : 'border-red-500',
                    };
                    return colors[status] || (isBackground ? 'bg-gray-300' : 'border-gray-300');
                },

                getStatusLabel(status) {
                    const map = {
                        'upcoming': 'Sắp diễn ra',
                        'ongoing': 'Đang học',
                        'finished': 'Hoàn thành',
                        'cancelled': 'Đã hủy'
                    };
                    return map[status] || status;
                },

                getStatusBadgeClass(status, isDark = false) {
                    const map = {
                        'upcoming': isDark ? 'bg-blue-500 text-white border-blue-400' :
                            'bg-blue-100 text-blue-700 border-blue-200',
                        'ongoing': isDark ? 'bg-green-500 text-white border-green-400' :
                            'bg-green-100 text-green-700 border-green-200',
                        'finished': isDark ? 'bg-gray-600 text-gray-200 border-gray-500' :
                            'bg-gray-100 text-gray-600 border-gray-200',
                        'cancelled': isDark ? 'bg-red-500 text-white border-red-400' :
                            'bg-red-100 text-red-700 border-red-200',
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
                    this.cancelReason = '';
                    this.showCancelModal = true;
                },

                confirmCancel() {
                    if (!this.cancelReason.trim()) {
                        alert('Vui lòng nhập lý do hủy lớp.');
                        return;
                    }

                    // Demo Update
                    const eventIndex = this.allEvents.findIndex(e => e.id === this.selectedEvent.id);
                    if (eventIndex !== -1) {
                        this.allEvents[eventIndex].status = 'cancelled';
                    }

                    alert('Đã hủy lớp thành công!');
                    this.showCancelModal = false;
                }
            }
        }
    </script>
@endsection
