@extends('layouts.admin')
@section('title', 'Cài đặt lịc dạy: ' . $teacher->name)

@section('styles')
    <link href='https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.css' rel='stylesheet' />
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css">
    <link rel="stylesheet" href="{{ asset('css/index/custom-toastify.css') }}">
    <link rel="stylesheet" href="{{ asset('css/teacher/calendar.css') }}">
@endsection

@section('content')
    <div x-data="calendarManager()" x-init="initCalendar()">

        {{-- ================= 1. HEADER ================= --}}
        <div data-aos="fade-down" data-aos-duration="800" class="mb-8">

            <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
                {{-- Avatar Teacher & Title --}}
                <div class="flex items-center gap-4">
                    <img src="{{ $teacher->avatar_url }}" alt="Avatar"
                        class="w-16 h-16 rounded-full border-4 border-white shadow-sm object-cover">
                    <div>
                        <h2 class="text-2xl font-black text-gray-800 flex items-center gap-2">
                            Lịch dạy của {{ $teacher->name }}
                        </h2>
                        <p class="text-blue-600 font-bold text-sm mt-1 flex flex-wrap items-center gap-2">
                            <i class="fa-solid fa-chalkboard-user mr-1"></i>
                            @php
                                $titles = $teacher->profile->job_titles ?? [];
                                if (is_string($titles)) {
                                    $titles = json_decode($titles, true) ?? explode(',', $titles);
                                }
                            @endphp
                            @if (!empty($titles) && is_array($titles))
                                @foreach ($titles as $title)
                                    <span
                                        class="bg-blue-100 text-blue-700 px-2 py-0.5 rounded text-xs">{{ trim($title) }}</span>
                                @endforeach
                            @else
                                <span>Giáo viên phụ trách</span>
                            @endif
                        </p>
                    </div>
                </div>

                {{-- Navigator Tháng --}}
                <div class="flex items-center gap-4">
                    <div
                        class="bg-white p-2 rounded-2xl border border-gray-100 shadow-sm flex items-center justify-between md:justify-start gap-2">
                        <div class="flex items-center gap-3 bg-gray-50/80 px-4 py-2.5 rounded-xl border border-gray-100">
                            <i class="fa-regular fa-calendar-days text-blue-500"></i>
                            <input type="month" x-model="currentMonth" @change="gotoMonth()"
                                class="bg-transparent border-none text-sm font-bold text-gray-700 focus:ring-0 p-0 cursor-pointer outline-none">
                        </div>
                        <div class="flex items-center gap-1">
                            <button @click="prevMonth"
                                class="w-10 h-10 flex items-center justify-center rounded-xl hover:bg-gray-100 text-gray-500 transition active:scale-95">
                                <i class="fa-solid fa-chevron-left text-sm"></i>
                            </button>
                            <button @click="nextMonth"
                                class="w-10 h-10 flex items-center justify-center rounded-xl hover:bg-gray-100 text-gray-500 transition active:scale-95">
                                <i class="fa-solid fa-chevron-right text-sm"></i>
                            </button>
                        </div>
                    </div>
                    <a href="{{ route('admin.teachers') }}"
                        class="px-5 py-3 h-full bg-white border border-gray-200 text-gray-600 rounded-2xl text-sm font-bold shadow-sm hover:bg-gray-50 transition flex items-center">
                        <i class="fa-solid fa-arrow-left mr-1"></i> Quay lại
                    </a>
                </div>

            </div>
        </div>

        {{-- ================= 2. QUICK STATS ================= --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8" data-aos="fade-up" data-aos-duration="800"
            data-aos-delay="100">
            {{-- Stat 1: Ca dạy hôm nay --}}
            <div
                class="bg-white p-6 rounded-[1.5rem] border border-gray-100 shadow-sm flex items-center gap-5 hover:shadow-md transition">
                <div class="w-14 h-14 rounded-2xl bg-orange-50 text-orange-500 flex items-center justify-center text-2xl">
                    <i class="fa-solid fa-chalkboard-user"></i>
                </div>
                <div>
                    <p class="text-sm font-bold text-gray-500 mb-1">Ca dạy hôm nay</p>
                    <h3 class="text-2xl font-black text-gray-900">
                        {{ $classesToday }} <span class="text-sm font-bold text-gray-400">ca</span>
                    </h3>
                </div>
            </div>

            {{-- Stat 2: Giờ mở trống --}}
            <div
                class="bg-white p-6 rounded-[1.5rem] border border-gray-100 shadow-sm flex items-center gap-5 hover:shadow-md transition">
                <div class="w-14 h-14 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center text-2xl">
                    <i class="fa-solid fa-clock-rotate-left"></i>
                </div>
                <div>
                    <p class="text-sm font-bold text-gray-500 mb-1">Giờ mở trống (Tháng)</p>
                    <h3 class="text-2xl font-black text-gray-900">
                        {{ $availableSlotsThisMonth }} <span class="text-sm font-bold text-gray-400">giờ</span>
                    </h3>
                </div>
            </div>

            {{-- Stat 3: Học viên đã book --}}
            <div
                class="bg-white p-6 rounded-[1.5rem] border border-gray-100 shadow-sm flex items-center gap-5 hover:shadow-md transition">
                <div class="w-14 h-14 rounded-2xl bg-green-50 text-green-500 flex items-center justify-center text-2xl">
                    <i class="fa-solid fa-users"></i>
                </div>
                <div>
                    <p class="text-sm font-bold text-gray-500 mb-1">Đã được book (Tháng)</p>
                    <h3 class="text-2xl font-black text-gray-900">
                        {{ $bookedStudentsThisMonth }} <span class="text-sm font-bold text-gray-400">học viên</span>
                    </h3>
                </div>
            </div>
        </div>

        {{-- ================= 3. LỊCH CHÍNH & CHÚ THÍCH ================= --}}
        <div data-aos="fade-up" data-aos-duration="800" data-aos-delay="200">
            <div class="flex flex-wrap items-center justify-between gap-4 mb-4 px-2">
                <h3 class="text-lg font-bold text-gray-800">Cài đặt lịch trình chi tiết</h3>

                {{-- Legend (Chú thích màu) --}}
                <div
                    class="flex items-center gap-4 bg-white px-4 py-2.5 rounded-xl border border-gray-100 shadow-sm text-xs font-bold text-gray-600">
                    <div class="flex items-center gap-2">
                        <span class="w-3 h-3 rounded-full bg-blue-500 shadow-sm"></span> Admin/GV mở
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="w-3 h-3 rounded-full bg-red-500 shadow-sm"></span> Học viên book
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="w-3 h-3 rounded-full bg-gray-300 shadow-sm"></span> Lịch tắt
                    </div>
                </div>
            </div>

            {{-- Calendar Wrapper (Bọc Card cho đẹp) --}}
            <div class="bg-white p-3 sm:p-6 rounded-[2rem] shadow-sm border border-gray-100">
                <div class="calendar-wrapper">
                    <div id="teacherCalendar"></div>
                </div>
            </div>
        </div>

        {{-- ================= MODAL QUẢN LÝ SLOT ================= --}}
        <div x-show="isModalOpen" style="display: none;" class="fixed inset-0 z-[100] overflow-y-auto"
            aria-labelledby="modal-title" role="dialog" aria-modal="true">
            {{-- Backdrop --}}
            <div x-show="isModalOpen" x-transition.opacity
                class="fixed inset-0 bg-gray-900/40 backdrop-blur-sm transition-opacity" @click="closeModal()"></div>

            <div class="flex min-h-full items-center justify-center p-4 text-center sm:p-0">
                <div x-show="isModalOpen" x-transition:enter="ease-out duration-300"
                    x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                    x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                    x-transition:leave="ease-in duration-200"
                    x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                    x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                    class="relative transform overflow-hidden rounded-[2rem] bg-white text-left shadow-2xl transition-all sm:my-8 w-full max-w-2xl border border-gray-100">

                    {{-- Modal Header --}}
                    <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between bg-gray-50">
                        <h3 class="text-lg font-black text-gray-900 flex items-center gap-2">
                            <i class="fa-regular fa-calendar-plus text-blue-600"></i> Cài đặt giờ dạy ngày <span
                                class="text-blue-600" x-text="formatDate(selectedDate)"></span>
                        </h3>
                        <button @click="closeModal()"
                            class="text-gray-400 hover:text-gray-600 bg-white hover:bg-gray-100 w-8 h-8 rounded-full flex items-center justify-center transition border border-gray-200">
                            <i class="fa-solid fa-xmark"></i>
                        </button>
                    </div>

                    {{-- Modal Body (Lưới các slot) --}}
                    <div class="p-6">
                        <p class="text-sm text-gray-500 mb-4">Click để đóng/mở nhanh các khung giờ dạy thay cho Giáo viên
                            trong ngày
                            này.</p>

                        <div class="grid grid-cols-3 md:grid-cols-4 gap-3">
                            <template x-for="time in timeSlots" :key="time">
                                <button type="button" @click="toggleSlot(time)"
                                    :disabled="getSlotStatus(time) === SCHEDULE_STATUSES.BOOKED || isPastSlot(time)"
                                    :class="{
                                        /* 1. Trạng thái Chưa mở (Null) */
                                        'bg-white border-gray-200 text-gray-600': getSlotStatus(time) === null,
                                        'hover:border-blue-400 hover:bg-blue-50': getSlotStatus(time) === null && !
                                            isPastSlot(time),
                                    
                                        /* 2. Trạng thái Đang mở (Available) */
                                        'bg-blue-50 border-blue-400 text-blue-700 font-bold shadow-sm ring-2 ring-blue-100': getSlotStatus(
                                            time) === SCHEDULE_STATUSES.AVAILABLE,
                                    
                                        /* 3. Trạng thái Bị tắt (Disabled) */
                                        'bg-gray-100 border-gray-300 text-gray-400 line-through': getSlotStatus(
                                            time) === SCHEDULE_STATUSES.DISABLED,
                                    
                                        /* 4. Trạng thái Đã có khách (Booked) */
                                        'bg-red-50 border-red-200 text-red-600 font-bold': getSlotStatus(time) ===
                                            SCHEDULE_STATUSES.BOOKED,
                                    
                                        /* 5. HIỆU ỨNG QUÁ KHỨ VÀ CON CHUỘT */
                                        'opacity-40 cursor-not-allowed': isPastSlot(time) && getSlotStatus(time) !==
                                            SCHEDULE_STATUSES.BOOKED,
                                        'opacity-80 cursor-not-allowed': getSlotStatus(time) === SCHEDULE_STATUSES
                                            .BOOKED || (isPastSlot(time) && getSlotStatus(time) === SCHEDULE_STATUSES
                                                .BOOKED)
                                    }"
                                    class="border rounded-[1rem] py-3 px-2 text-sm transition-all flex flex-col items-center justify-center gap-1">
                                    <span x-text="time"></span>

                                    <span class="text-[9px] uppercase tracking-wider font-bold"
                                        :class="{
                                            'text-blue-500': getSlotStatus(time) === SCHEDULE_STATUSES.AVAILABLE,
                                            'text-red-500': getSlotStatus(time) === SCHEDULE_STATUSES.BOOKED,
                                            'text-gray-400': getSlotStatus(time) === SCHEDULE_STATUSES.DISABLED ||
                                                getSlotStatus(time) === null
                                        }"
                                        x-text="getSlotStatus(time) ? getSlotStatus(time) : 'Mở lịch'">
                                    </span>
                                </button>
                            </template>
                        </div>
                    </div>

                    {{-- Modal Footer --}}
                    <div class="bg-gray-50 px-6 py-4 border-t border-gray-100 flex justify-end gap-3 rounded-b-[2rem]">
                        <button @click="closeModal()"
                            class="px-5 py-2.5 text-sm font-bold text-gray-600 bg-white border border-gray-200 rounded-xl hover:bg-gray-50 transition">Hủy</button>
                        <button @click="saveDailySlots()"
                            class="px-5 py-2.5 text-sm font-bold text-white bg-blue-600 rounded-xl hover:bg-blue-700 shadow-lg shadow-blue-200 transition">
                            <i class="fa-solid fa-floppy-disk mr-1"></i> Cập nhật thay đổi
                        </button>
                    </div>
                </div>
            </div>
        </div>

        {{-- ================= MODAL XÁC NHẬN HỦY SLOT (TẮT LỊCH) ================= --}}
        <div x-show="isConfirmOpen" style="display: none;" class="fixed inset-0 z-[110] overflow-y-auto"
            aria-labelledby="modal-title" role="dialog" aria-modal="true">

            <div x-show="isConfirmOpen" x-transition.opacity
                class="fixed inset-0 bg-gray-900/60 backdrop-blur-sm transition-opacity" @click="closeConfirm()"></div>

            <div class="flex min-h-full items-center justify-center p-4 text-center sm:p-0">
                <div x-show="isConfirmOpen" x-transition:enter="ease-out duration-300"
                    x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                    x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                    x-transition:leave="ease-in duration-200"
                    x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                    x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                    class="relative transform overflow-hidden rounded-[2rem] bg-white text-left shadow-2xl transition-all sm:my-8 w-full max-w-sm border border-gray-100 p-6">

                    <div class="flex flex-col items-center text-center">
                        <div
                            class="w-14 h-14 rounded-full bg-red-50 flex items-center justify-center mb-4 text-red-500 ring-4 ring-red-50/50">
                            <i class="fa-solid fa-triangle-exclamation text-2xl"></i>
                        </div>

                        <h3 class="text-xl font-black text-gray-900 mb-2">Vô hiệu hóa giờ dạy?</h3>
                        <p class="text-sm text-gray-500 mb-8 leading-relaxed">
                            Admin đang muốn đóng khung giờ <span class="font-black text-red-600 text-base"
                                x-text="slotToDisable"></span> của Giáo viên. Học viên sẽ không thể nhìn thấy và đặt lịch
                            vào giờ này nữa.
                        </p>

                        <div class="flex gap-3 w-full">
                            <button @click="closeConfirm()" type="button"
                                class="flex-1 px-4 py-3 bg-gray-50 text-gray-700 font-bold text-sm rounded-xl hover:bg-gray-100 transition border border-gray-200">
                                Giữ lại
                            </button>
                            <button @click="confirmDisable()" type="button"
                                class="flex-1 px-4 py-3 bg-red-600 text-white font-bold text-sm rounded-xl hover:bg-red-700 shadow-lg shadow-red-200 transition">
                                Vô hiệu hóa
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <form x-ref="scheduleForm" method="POST" action="{{ route('admin.teachers.calendar.update', $teacher->id) }}"
            class="hidden">
            @csrf
            <input type="hidden" name="date" x-bind:value="selectedDate">
            <input type="hidden" name="slots" x-bind:value="JSON.stringify(dailyState)">
        </form>
    </div>
@endsection

@push('scripts')
    <script src='https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.js'></script>
    <script src='https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/locales/vi.js'></script>
    <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/toastify-js"></script>
    <script src="{{ asset('js/index/toastify.js') }}"></script>
    @include('vendor.partials.toastify')

    <script>
        const MASTER_TIME_SLOTS = @json($timeSlots);
        const SCHEDULE_STATUSES = @json($scheduleStatuses);
    </script>

    <script>
        window.addEventListener('open-slot-modal', event => {
            const date = event.detail.date;
            const el = document.querySelector('[x-data="calendarManager()"]');
            if (el) {
                Alpine.$data(el).openModal(date).catch(err => {
                    console.error("Lỗi ngoài ý muốn khi mở modal:", err);
                });
            }
        });

        function calendarManager() {
            return {
                calendar: null,
                currentMonth: new Date().toISOString().slice(0, 7),
                timeSlots: MASTER_TIME_SLOTS,
                isConfirmOpen: false,
                isModalOpen: false,
                selectedDate: null,
                slotToDisable: null,

                dailyState: {},
                originalState: null,

                initCalendar() {
                    const calendarEl = document.getElementById('teacherCalendar');
                    if (!calendarEl) return;

                    this.calendar = new FullCalendar.Calendar(calendarEl, {
                        initialView: 'dayGridMonth',
                        locale: 'en',
                        firstDay: 1,
                        headerToolbar: false,
                        dayMaxEvents: false,

                        dayCellContent: function(arg) {
                            if (arg.isOther) return {
                                html: `<span class="fc-daygrid-day-number">${arg.dayNumberText}</span>`
                            };

                            const d = arg.date;
                            const year = d.getFullYear();
                            const month = String(d.getMonth() + 1).padStart(2, '0');
                            const day = String(d.getDate()).padStart(2, '0');
                            const localDateStr = `${year}-${month}-${day}`;

                            const today = new Date();
                            today.setHours(0, 0, 0, 0);

                            const cellDate = new Date(d);
                            cellDate.setHours(0, 0, 0, 0);

                            const isPast = cellDate < today;

                            let buttonHtml = '';

                            @can('teachers.calendar.edit')
                                if (isPast) {
                                    buttonHtml = `
                                        <button type="button" class="add-slot-btn opacity-40 cursor-not-allowed" disabled title="Quá khứ không thể chỉnh sửa">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </button>
                                    `;
                                } else {
                                    buttonHtml = `
                                        <button type="button" class="add-slot-btn" onclick="window.dispatchEvent(new CustomEvent('open-slot-modal', {detail: {date: '${localDateStr}'}}))" title="Chỉnh sửa giờ dạy">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </button>
                                    `;
                                }
                            @endcan

                            return {
                                html: `
                                    <span class="fc-daygrid-day-number">${arg.dayNumberText}</span>
                                    ${buttonHtml}
                                `
                            };
                        },

                        eventContent: function(arg) {
                            const status = arg.event.extendedProps.status;
                            const studentName = arg.event.extendedProps.studentName;

                            let cssClass = '';
                            let displayTitle = arg.event.title;

                            if (status === SCHEDULE_STATUSES.AVAILABLE) {
                                cssClass = 'slot-available';
                            } else if (status === SCHEDULE_STATUSES.BOOKED) {
                                cssClass = 'slot-booked';
                                displayTitle += ` - ${studentName}`;
                            } else if (status === SCHEDULE_STATUSES.DISABLED) {
                                cssClass = 'slot-disabled';
                            }

                            return {
                                html: `<button type="button" class="custom-event-slot ${cssClass} flex items-center justify-between gap-1 w-full overflow-hidden" title="${displayTitle}">
                                            <span class="truncate text-left flex-1 font-medium">${displayTitle}</span>
                                            ${status === SCHEDULE_STATUSES.BOOKED ? '<i class="fa-solid fa-user-check text-[10px] shrink-0"></i>' : ''}
                                    </button>`
                            };
                        },

                        events: `{{ route('admin.teachers.calendar.events', $teacher->id) }}`,
                    });

                    this.calendar.render();
                },

                async openModal(dateStr) {
                    this.selectedDate = dateStr;
                    this.isModalOpen = true;
                    this.dailyState = {};
                    try {
                        const response = await fetch(
                            `{{ route('admin.teachers.calendar.edit', $teacher->id) }}`, {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'Accept': 'application/json',
                                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute(
                                        'content')
                                },
                                body: JSON.stringify({
                                    date: dateStr
                                })
                            });

                        if (!response.ok) {
                            throw new Error('Lỗi mạng hoặc lỗi server');
                        }

                        const data = await response.json();
                        this.dailyState = data;
                        this.originalState = JSON.stringify(data);

                    } catch (error) {
                        console.error('Lỗi khi tải lịch:', error);
                        alert('Không thể tải dữ liệu lịch. Vui lòng thử lại!');
                        this.closeModal();
                    }
                },

                getSlotStatus(time) {
                    return this.dailyState[time] || null;
                },

                toggleSlot(time) {
                    if (this.isPastSlot(time)) return;
                    const currentStatus = this.getSlotStatus(time);

                    if (currentStatus === SCHEDULE_STATUSES.BOOKED) return;

                    if (currentStatus === SCHEDULE_STATUSES.AVAILABLE) {
                        this.slotToDisable = time;
                        this.isConfirmOpen = true;
                    } else if (currentStatus === SCHEDULE_STATUSES.DISABLED || !currentStatus) {
                        this.dailyState = {
                            ...this.dailyState,
                            [time]: SCHEDULE_STATUSES.AVAILABLE
                        };
                    }
                },

                saveDailySlots() {
                    if (JSON.stringify(this.dailyState) === this.originalState) {
                        this.closeModal();
                        return;
                    }
                    this.$refs.scheduleForm.submit();
                },

                formatDate(dateStr) {
                    if (!dateStr) return '';
                    const parts = dateStr.split('-');
                    return `${parts[2]}/${parts[1]}/${parts[0]}`;
                },

                isPastSlot(time) {
                    if (!this.selectedDate) return false;
                    const now = new Date();
                    const [year, month, day] = this.selectedDate.split('-');
                    const [hour, minute] = time.split(':');
                    const slotDateTime = new Date(year, month - 1, day, hour, minute, 0);
                    return slotDateTime <= now;
                },

                gotoMonth() {
                    if (this.calendar && this.currentMonth) this.calendar.gotoDate(this.currentMonth + '-01');
                },
                prevMonth() {
                    this.calendar.next(); // Wait! I will fix prev->prev and next->next logic
                    this.calendar.prev();
                    this.updateCurrentMonthValue();
                },
                nextMonth() {
                    this.calendar.next();
                    this.updateCurrentMonthValue();
                },

                updateCurrentMonthValue() {
                    const date = this.calendar.getDate();
                    this.currentMonth = `${date.getFullYear()}-${String(date.getMonth() + 1).padStart(2, '0')}`;
                },

                confirmDisable() {
                    if (this.slotToDisable) {
                        this.dailyState = {
                            ...this.dailyState,
                            [this.slotToDisable]: SCHEDULE_STATUSES.DISABLED
                        };
                    }
                    this.closeConfirm();
                },

                closeConfirm() {
                    this.isConfirmOpen = false;
                    this.slotToDisable = null;
                },

                closeModal() {
                    this.isModalOpen = false;
                    this.selectedDate = null;
                    this.dailyState = {};
                    this.closeConfirm();
                },
            }
        }
    </script>
@endpush
