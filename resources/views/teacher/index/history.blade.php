<div data-aos="fade-up" data-aos-duration="800" data-aos-delay="200">

    {{-- HEADER & BỘ LỌC --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-4">
        <h3 class="text-lg font-bold text-gray-900 flex items-center gap-2">
            <span class="w-8 h-8 rounded-lg bg-green-100 text-green-600 flex items-center justify-center">
                <i class="fa-solid fa-history"></i>
            </span>
            {{ __('teacher.dashboard.history_title') }}
        </h3>

        <form action="{{ url()->current() }}" method="GET"
            class="flex items-center gap-2 bg-white p-1.5 rounded-xl border border-gray-100 shadow-sm">
            @foreach (request()->except(['history_date_from', 'history_date_to', 'history_page']) as $key => $value)
                <input type="hidden" name="{{ $key }}" value="{{ $value }}">
            @endforeach
            <input type="date" name="history_date_from" value="{{ request('history_date_from') }}"
                class="text-xs border-none focus:ring-0 text-gray-600 p-1 bg-transparent cursor-pointer outline-none">
            <span class="text-gray-300">|</span>
            <input type="date" name="history_date_to" value="{{ request('history_date_to') }}"
                class="text-xs border-none focus:ring-0 text-gray-600 p-1 bg-transparent cursor-pointer outline-none">
            <button type="submit"
                class="bg-blue-600 text-white px-3 py-1.5 rounded-lg text-xs font-bold hover:bg-blue-700 transition active:scale-95">
                <i class="fa-solid fa-magnifying-glass"></i>
            </button>
        </form>
    </div>

    <div class="bg-white rounded-[2rem] shadow-sm border border-gray-100 overflow-hidden flex flex-col">

        <div class="divide-y divide-gray-50">
            @forelse ($historyBookings as $booking)
                <div
                    class="p-4 sm:p-6 hover:bg-gray-50 transition duration-150 flex flex-col md:flex-row gap-4 md:gap-6 md:items-center justify-between">

                    {{-- Khối 1: Thông tin Học viên (Trên Mobile sẽ kẹp thêm Status ở góc phải) --}}
                    <div class="flex items-center justify-between md:w-1/3">
                        <div class="flex items-center gap-3">
                            <div
                                class="w-10 h-10 shrink-0 rounded-full overflow-hidden border border-gray-100 bg-gray-50 flex items-center justify-center">
                                <img src="{{ $booking->student->avatar_url }}" class="w-full h-full object-cover"
                                    alt="{{ $booking->student->name }}">
                            </div>
                            <div>
                                <p class="font-bold text-sm text-gray-900">{{ $booking->student->name }}</p>
                                <p class="text-xs text-gray-500 line-clamp-1">
                                    {{ $booking->enrollment->course_name ?? 'Khóa học hệ thống' }}</p>
                            </div>
                        </div>

                        {{-- Badge trạng thái (Chỉ hiện ở khối này trên Mobile) --}}
                        <span
                            class="{{ $booking->ui_badge->class ?? 'bg-gray-100 text-gray-600' }} px-2 py-0.5 rounded font-bold uppercase tracking-wider md:hidden shrink-0">
                            {{ $booking->ui_badge->text ?? 'Hoàn thành' }}
                        </span>
                    </div>

                    {{-- Khối 2: Thời gian + Badge (Desktop) + Hành động --}}
                    <div class="flex flex-row items-center justify-between md:w-2/3">

                        {{-- Thời gian --}}
                        <div class="w-1/2 md:w-auto">
                            <p class="text-sm font-bold text-gray-900">
                                {{ Str::ucwords($booking->schedule->full_formatted_date) }}
                            </p>
                            <p class="text-xs text-gray-500 mt-0.5">
                                {{ $booking->schedule->formatted_time }} -
                                {{ $booking->schedule->formatted_end_time }}
                            </p>
                        </div>

                        {{-- Badge trạng thái (Chỉ hiện ở đây trên Desktop, nằm giữa Thời gian và Nút) --}}
                        <span
                            class="{{ $booking->ui_badge->class ?? 'bg-gray-100 text-gray-600' }} px-2 py-0.5 rounded font-bold uppercase tracking-wider hidden md:inline-flex shrink-0">
                            {{ $booking->ui_badge->text ?? 'Hoàn thành' }}
                        </span>

                        {{-- Nút thao tác --}}
                        <div class="flex items-center justify-end gap-2 shrink-0">

                            {{-- Nút Xem lại Video (Play) --}}
                            <button
                                class="w-8 h-8 flex items-center justify-center rounded-full bg-white border border-gray-200 text-gray-400 hover:border-blue-400 hover:text-blue-600 hover:shadow-sm transition"
                                title="{{ __('teacher.dashboard.view_replay') }}">
                                <i class="fa-solid fa-play text-xs"></i>
                            </button>

                            {{-- MỚI: NÚT ĐÁNH GIÁ HỌC VIÊN --}}
                            <button type="button"
                                @click='openEvaluateModal({{ $booking->id }}, @json($booking->student->name), @json($booking->enrollment->course_name), @json($booking->evaluation))'
                                title="{{ $booking->evaluation ? 'Xem & Sửa đánh giá' : 'Đánh giá học viên' }}"
                                class="w-8 h-8 flex items-center justify-center rounded-full transition-all shadow-sm
                                    {{-- Đổi style nút dựa trên trạng thái --}}
                                    @if ($booking->evaluation) bg-green-50 border border-green-200 text-green-600 hover:bg-green-100 hover:border-green-300 
                                    @else 
                                        bg-white border border-gray-200 text-gray-400 hover:border-green-400 hover:text-green-600 hover:bg-green-50 @endif
                                    ">

                                {{-- Đổi Icon dựa trên trạng thái --}}
                                @if ($booking->evaluation)
                                    {{-- ĐÃ ĐÁNH GIÁ: Hiện bảng kẹp dấu tick --}}
                                    <i class="fa-solid fa-clipboard-check text-xs"></i>
                                @else
                                    {{-- CHƯA ĐÁNH GIÁ: Hiện file giấy và cây bút --}}
                                    <i class="fa-solid fa-file-pen text-xs"></i>
                                @endif
                            </button>

                            {{-- Nút Xem Hồ Sơ (Gọi Modal) --}}
                            <button type="button"
                                @click='openClassDetail({ 
                                    time: @json($booking->schedule->formatted_time . ' - ' . $booking->schedule->formatted_end_time), 
                                    date: @json($booking->schedule->full_formatted_date ?? $booking->schedule->date), 
                                    studentName: @json($booking->student->name), 
                                    studentAvatar: @json($booking->student->avatar_url), 
                                    courseName: @json($booking->enrollment->course_name ?? 'Khóa học hệ thống'), 
                                    note: @json($booking->note),
                                    adminNote: @json($booking->student->profile->admin_note ?? '')
                                })'
                                class="w-8 h-8 flex items-center justify-center rounded-full bg-white border border-gray-200 text-gray-400 hover:border-blue-400 hover:text-blue-600 hover:shadow-sm hover:bg-blue-50 transition-all"
                                title="Chi tiết ca học">

                                <i class="fa-solid fa-eye text-xs"></i>
                            </button>

                            {{-- Hiển thị số Sao nếu học viên đã đánh giá giáo viên --}}
                            @if ($booking->review)
                                <div title="Học viên đã đánh giá {{ $booking->review->rating }} sao"
                                    class="px-2.5 py-1.5 rounded-xl bg-orange-50 border border-orange-100 text-orange-600 text-xs font-black flex items-center gap-1 cursor-help">
                                    <span>{{ $booking->review->rating }}</span>
                                    <i class="fa-solid fa-star text-orange-400"></i>
                                </div>
                            @endif

                        </div>


                    </div>
                </div>
            @empty
                <div class="p-8 text-center text-gray-500 flex flex-col items-center justify-center">
                    <i class="fa-solid fa-clock-rotate-left text-3xl text-gray-300 mb-2"></i>
                    <p>Chưa có lịch sử giảng dạy nào.</p>
                </div>
            @endforelse
        </div>

        {{-- PAGINATION --}}
        @if ($historyBookings->hasPages())
            <div class="px-6 py-4 border-t border-gray-50 bg-gray-50/30 flex items-center justify-between">
                <p class="text-xs text-gray-500 hidden sm:block">
                    {{ __('teacher.dashboard.showing_classes', ['start' => $historyBookings->firstItem(), 'end' => $historyBookings->lastItem(), 'total' => $historyBookings->total()]) }}
                </p>
                <div class="overflow-x-auto">
                    {{ $historyBookings->appends(request()->except('history_page'))->links('vendor.pagination.client-small') }}
                </div>
            </div>
        @endif

    </div>
</div>
