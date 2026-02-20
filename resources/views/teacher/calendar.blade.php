@extends('layouts.app')
@section('title', 'Quản lý lịch dạy')

@section('styles')
    {{-- FullCalendar CSS --}}
    <link href='https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.css' rel='stylesheet' />
    {{-- FontAwesome --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Container chính */
        .calendar-wrapper {
            background: #ffffff;
            border-radius: 24px;
            box-shadow: 0 4px 20px -5px rgba(0, 0, 0, 0.05);
            padding: 24px;
            font-family: 'Inter', system-ui, sans-serif;
            border: 1px solid #f3f4f6;
        }

        /* Tùy chỉnh FullCalendar Base */
        #teacherCalendar {
            min-height: 750px;
        }

        /* Ẩn Toolbar mặc định của FullCalendar để dùng Custom Header */
        .fc-header-toolbar {
            display: none !important;
        }

        /* Tùy chỉnh Header Cột (Thứ) */
        .fc-col-header-cell {
            padding: 20px 0 !important;
            background-color: #f8fafc;
            border: none !important;
            border-bottom: 1px solid #e2e8f0 !important;
        }

        .fc-col-header-cell-cushion {
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 0.1em;
            font-weight: 700;
            color: #64748b;
            text-decoration: none !important;
        }

        /* Tùy chỉnh Ô ngày */
        .fc-scrollgrid {
            border: none !important;
        }

        .fc-daygrid-day {
            border: 1px solid #f1f5f9 !important;
            transition: all 0.2s ease;
        }

        .fc-daygrid-day-frame {
            padding: 8px !important;
            min-height: 120px !important;
            /* Chiều cao tối thiểu cho mỗi ô */
        }

        /* Số ngày */
        .fc-daygrid-day-top {
            flex-direction: row !important;
        }

        .fc-daygrid-day-number {
            font-size: 0.9rem;
            font-weight: 600;
            color: #475569;
            width: 32px;
            height: 32px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            text-decoration: none !important;
        }

        /* Hover hiệu ứng */
        .fc-daygrid-day:not(.fc-day-other):hover {
            background-color: #eff6ff;
            cursor: pointer;
        }

        .fc-daygrid-day:not(.fc-day-other):hover .fc-daygrid-day-number {
            background-color: #3b82f6;
            color: white;
        }

        /* Ngày hôm nay */
        .fc-day-today {
            background-color: #f0f9ff !important;
        }

        .fc-day-today .fc-daygrid-day-number {
            background-color: #3b82f6;
            color: white;
            box-shadow: 0 4px 6px -1px rgba(59, 130, 246, 0.3);
        }

        /* Ngày thuộc tháng khác (Làm mờ) */
        .fc-day-other {
            background-color: #fafafa !important;
            opacity: 0.5;
            pointer-events: none;
            /* Không cho click */
        }

        .fc-day-other .fc-daygrid-day-number {
            color: #cbd5e1;
        }

        /* Custom Input Date */
        input[type="month"]::-webkit-calendar-picker-indicator {
            cursor: pointer;
        }
    </style>

@endsection

@section('content')
    <div class="min-h-screen bg-gray-50 py-8" x-data="calendarManager()" x-init="initCalendar()">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Custom Header Area --}}
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-6">
                <div>
                    <h1 class="text-2xl font-black text-gray-900 flex items-center gap-3">
                        <span
                            class="w-10 h-10 flex items-center justify-center bg-blue-600 rounded-xl text-white shadow-lg shadow-blue-200">
                            <i class="fa-solid fa-calendar-check"></i>
                        </span>
                        {{ __('teacher.calendar.title') }}
                    </h1>
                    <p class="text-gray-500 text-sm mt-2 ml-1 font-medium">{{ __('teacher.calendar.subtitle') }}</p>
                </div>

                {{-- Month Selector Widget --}}
                <div class="bg-white p-1.5 pr-4 rounded-xl border border-gray-200 shadow-sm flex items-center gap-3">
                    <div class="flex items-center gap-2 bg-gray-50 px-3 py-2 rounded-lg border border-gray-100">
                        <i class="fa-regular fa-calendar text-gray-400"></i>
                        <input type="month" x-model="currentMonth" @change="gotoMonth()"
                            class="bg-transparent border-none text-sm font-bold text-gray-700 focus:ring-0 p-0 cursor-pointer">
                    </div>

                    {{-- Mini Navigation Buttons --}}
                    <div class="flex items-center gap-1">
                        <button @click="prevMonth"
                            class="w-8 h-8 flex items-center justify-center rounded-lg hover:bg-gray-100 text-gray-500 transition">
                            <i class="fa-solid fa-chevron-left text-xs"></i>
                        </button>
                        <button @click="nextMonth"
                            class="w-8 h-8 flex items-center justify-center rounded-lg hover:bg-gray-100 text-gray-500 transition">
                            <i class="fa-solid fa-chevron-right text-xs"></i>
                        </button>
                    </div>
                </div>
            </div>

            {{-- Calendar Wrapper --}}
            <div class="calendar-wrapper">
                <div id="teacherCalendar"></div>
            </div>

        </div>
    </div>
@endsection

@section('scripts')
    {{-- FullCalendar JS --}}
    <script src='https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.js'></script>
    <script src='https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/locales/vi.js'></script>

    <script>
        function calendarManager() {
            return {
                calendar: null,
                currentMonth: new Date().toISOString().slice(0, 7), // YYYY-MM

                initCalendar() {
                    const calendarEl = document.getElementById('teacherCalendar');

                    if (!calendarEl) return;

                    this.calendar = new FullCalendar.Calendar(calendarEl, {
                        initialView: 'dayGridMonth',
                        locale: 'vi',
                        firstDay: 1, // Thứ 2 là đầu tuần
                        headerToolbar: false, // Tắt toolbar mặc định để dùng custom header

                        // Style hiển thị
                        dayMaxEvents: 3,

                        // Sự kiện click vào ngày
                        dateClick: (info) => {
                            // Chặn click vào ngày của tháng khác (đã ẩn bằng CSS nhưng check thêm logic)
                            if (info.dayEl.classList.contains('fc-day-other')) return;

                            alert('Bạn đã chọn ngày: ' + info.dateStr);
                        }
                    });

                    this.calendar.render();
                },

                // Hàm chuyển đến tháng được chọn từ Input
                gotoMonth() {
                    if (this.calendar && this.currentMonth) {
                        this.calendar.gotoDate(this.currentMonth + '-01');
                    }
                },

                // Nút lùi tháng
                prevMonth() {
                    this.calendar.prev();
                    this.updateCurrentMonthValue();
                },

                // Nút tiến tháng
                nextMonth() {
                    this.calendar.next();
                    this.updateCurrentMonthValue();
                },

                // Cập nhật giá trị input khi bấm nút prev/next
                updateCurrentMonthValue() {
                    const date = this.calendar.getDate();
                    // Format YYYY-MM
                    const year = date.getFullYear();
                    const month = String(date.getMonth() + 1).padStart(2, '0');
                    this.currentMonth = `${year}-${month}`;
                }
            }
        }
    </script>
@endsection
