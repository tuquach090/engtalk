<div data-aos="fade-up" data-aos-duration="800" data-aos-delay="100">
    <h3 class="text-lg font-bold text-gray-900 mb-4 flex items-center gap-2">
        <span class="w-8 h-8 rounded-lg bg-blue-100 text-blue-600 flex items-center justify-center">
            <i class="fa-solid fa-calendar-check"></i>
        </span>
        {{ __('teacher.dashboard.upcoming_schedule') }}
    </h3>

    <div class="bg-white rounded-[2rem] shadow-sm border border-gray-100 overflow-hidden flex flex-col">

        <div class="divide-y divide-gray-50">
            @forelse ($upcomingBookings as $booking)
                <div
                    class="p-4 sm:p-6 hover:bg-gray-50 transition duration-150 flex flex-col md:flex-row gap-4 md:gap-6 md:items-center justify-between">

                    {{-- Khối 1: Thông tin Học viên (Trên Mobile sẽ kẹp thêm Status ở góc phải) --}}
                    <div class="flex items-center justify-between md:w-1/3">
                        <div class="flex items-center gap-3">
                            <div
                                class="w-10 h-10 shrink-0 rounded-full overflow-hidden border border-gray-100 bg-gray-50 flex items-center justify-center">
                                <img src="{{ $booking->student->avatar_url ?? 'https://ui-avatars.com/api/?name=' . urlencode($booking->student->name) . '&background=random' }}"
                                    class="w-full h-full object-cover" alt="{{ $booking->student->name }}">
                            </div>
                            <div>
                                <p class="font-bold text-sm text-gray-900">{{ $booking->student->name }}</p>
                                <p class="text-xs text-gray-500 line-clamp-1">
                                    {{ $booking->enrollment->course_name ?? 'Khóa học hệ thống' }}</p>
                            </div>
                        </div>

                        {{-- Badge trạng thái (Chỉ hiện ở khối này trên Mobile) --}}
                        <div class="md:hidden shrink-0 flex items-center justify-center">
                            <span
                                class="{{ $booking->ui_badge->class ?? 'bg-blue-50 text-blue-600 border border-blue-100' }} px-2 py-0.5 rounded-md font-bold uppercase tracking-wide leading-none whitespace-nowrap shadow-sm flex items-center"
                                style="font-size: 10px !important;">
                                @if (($booking->ui_badge->text ?? '') === 'Sắp diễn ra')
                                    <span
                                        class="w-1.5 h-1.5 bg-blue-600 rounded-full mr-1 animate-pulse inline-block"></span>
                                @endif
                                {{ $booking->ui_badge->text ?? 'Sắp tới' }}
                            </span>
                        </div>
                    </div>

                    {{-- Khối 2: Thời gian + Badge (Desktop) + Nút Hành động --}}
                    <div class="flex flex-row items-center justify-between md:w-2/3">

                        {{-- Thời gian --}}
                        <div class="w-1/2 md:w-auto">
                            <p class="text-sm font-bold text-gray-900">
                                {{ Str::ucwords($booking->schedule->full_formatted_date) }}
                            </p>
                            <p class="text-xs text-gray-500 mt-0.5">
                                {{ $booking->schedule->formatted_time }} - {{ $booking->schedule->formatted_end_time }}
                            </p>
                        </div>

                        {{-- Badge trạng thái (Chỉ hiện ở đây trên Desktop, nằm giữa Thời gian và Nút) --}}
                        <div class="hidden md:flex items-center justify-center shrink-0 mx-4">
                            <span
                                class="{{ $booking->ui_badge->class ?? 'bg-blue-50 text-blue-600 border border-blue-100' }} px-2 py-0.5 rounded-md font-bold uppercase tracking-wide shrink-0 leading-none whitespace-nowrap shadow-sm flex items-center"
                                style="font-size: 10px !important;">
                                @if (($booking->ui_badge->text ?? '') === 'Sắp diễn ra')
                                    <span
                                        class="w-1.5 h-1.5 bg-blue-600 rounded-full mr-1 animate-pulse inline-block"></span>
                                @endif
                                {{ $booking->ui_badge->text ?? 'Sắp tới' }}
                            </span>
                        </div>

                        {{-- Nút thao tác --}}
                        <div class="flex items-center justify-end gap-2 shrink-0">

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

                                <i class="fa-solid fa-address-card text-xs"></i>
                            </button>

                            {{-- Nút Hủy lớp --}}
                            @if ($booking->can_cancel)
                                <button @click="openCancelModal({{ $booking->id }})"
                                    class="px-3 py-1.5 text-xs font-bold text-red-500 bg-red-50 hover:bg-red-100 rounded-xl transition shadow-sm flex items-center gap-1.5"
                                    title="Hủy lớp">
                                    <i class="fa-solid fa-xmark"></i> <span class="hidden lg:inline">Hủy lớp</span>
                                </button>
                            @else
                                <button disabled
                                    class="px-3 py-1.5 text-xs font-bold text-gray-400 bg-gray-100 rounded-xl cursor-not-allowed opacity-70 flex items-center gap-1.5"
                                    title="Quá hạn hủy (chỉ được hủy trước 1 tiếng)">
                                    <i class="fa-solid fa-ban"></i> <span class="hidden lg:inline">Hủy lớp</span>
                                </button>
                            @endif

                        </div>
                    </div>
                </div>
            @empty
                <div class="p-8 text-center text-gray-500 flex flex-col items-center justify-center">
                    <i class="fa-regular fa-calendar-xmark text-3xl text-gray-300 mb-2"></i>
                    <p>Hiện tại chưa có ca học nào sắp diễn ra.</p>
                </div>
            @endforelse
        </div>

        {{-- PAGINATION --}}
        @if ($upcomingBookings->hasPages())
            <div class="px-6 py-4 border-t border-gray-50 bg-gray-50/30 flex items-center justify-between">
                <p class="text-[11px] text-gray-500 italic hidden sm:block">
                    {{ __('teacher.dashboard.upcoming_note', ['count' => $upcomingBookings->count()]) }}
                </p>
                <div class="overflow-x-auto">
                    {{ $upcomingBookings->appends(request()->except('upcoming_page'))->links('vendor.pagination.client-small') }}
                </div>
            </div>
        @endif

    </div>
</div>
