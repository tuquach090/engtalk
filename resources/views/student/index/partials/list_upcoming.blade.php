<div data-aos="fade-up" data-aos-duration="800" data-aos-delay="100">
    <h3 class="text-lg font-bold text-gray-900 mb-4 flex items-center gap-2">
        <span class="w-8 h-8 rounded-lg bg-blue-100 text-blue-600 flex items-center justify-center">
            <i class="fa-solid fa-calendar-days"></i>
        </span>
        Lớp học sắp tới
    </h3>

    <div class="bg-white rounded-[2rem] shadow-sm border border-gray-100 overflow-hidden flex flex-col">

        <div class="divide-y divide-gray-50">
            @forelse ($bookings as $booking)
                <div
                    class="p-4 sm:p-6 hover:bg-gray-50 transition duration-150 flex flex-col md:flex-row gap-4 md:gap-6 md:items-center justify-between">

                    {{-- Khối 1: Thông tin Giáo viên --}}
                    <div class="flex items-center justify-between md:w-1/3">
                        <div class="flex items-center gap-3">
                            <div
                                class="w-10 h-10 shrink-0 rounded-full overflow-hidden border border-gray-100 bg-gray-50 flex items-center justify-center">
                                <img src="{{ $booking->teacher->avatar_url }}"
                                    class="w-full h-full object-cover grayscale opacity-80"
                                    alt="{{ $booking->teacher->name }}">
                            </div>
                            <div>
                                <p class="font-bold text-sm text-gray-900">{{ $booking->teacher->name }}</p>
                                <p class="text-xs text-gray-500">{{ $booking->enrollment->course_name ?? 'Khóa học' }}
                                </p>
                            </div>
                        </div>

                        {{-- Badge trạng thái (Mobile) --}}
                        <span class="{{ $booking->ui_badge->class ?? '' }} md:hidden shrink-0">
                            @if (($booking->ui_badge->text ?? '') === 'Sắp diễn ra')
                                <span
                                    class="w-1.5 h-1.5 bg-blue-600 rounded-full mr-1.5 animate-pulse inline-block"></span>
                            @endif
                            {{ $booking->ui_badge->text ?? '' }}
                        </span>
                    </div>

                    {{-- Khối 2: Thời gian + Nút Hủy --}}
                    <div class="flex flex-row items-center justify-between md:w-2/3">

                        {{-- Thời gian (Sử dụng Accessor từ Schedule) --}}
                        <div class="w-1/2 md:w-auto">
                            <p class="text-sm font-bold text-gray-900">
                                {{ Str::ucwords($booking->schedule->full_formatted_date) }}
                            </p>
                            <p class="text-xs text-gray-500 mt-0.5">
                                {{ $booking->schedule->formatted_time }} - {{ $booking->schedule->formatted_end_time }}
                            </p>
                        </div>

                        {{-- Badge trạng thái (Desktop) --}}
                        <span class="{{ $booking->ui_badge->class ?? '' }} hidden md:inline-flex shrink-0">
                            @if (($booking->ui_badge->text ?? '') === 'Sắp diễn ra')
                                <span
                                    class="w-1.5 h-1.5 bg-blue-600 rounded-full mr-1.5 animate-pulse inline-block"></span>
                            @endif
                            {{ $booking->ui_badge->text ?? '' }}
                        </span>

                        {{-- Nút thao tác (Sử dụng Accessor từ Booking) --}}
                        <div class="flex items-center justify-end shrink-0">
                            @if ($booking->can_cancel)
                                <button @click="openCancelModal({{ $booking->id }})"
                                    class="px-4 py-2 text-xs font-bold text-red-500 bg-red-50 hover:bg-red-100 rounded-xl transition shadow-sm"
                                    title="Hủy lớp">
                                    Hủy lớp
                                </button>
                            @else
                                <button disabled
                                    class="px-4 py-2 text-xs font-bold text-gray-400 bg-gray-100 rounded-xl cursor-not-allowed opacity-70"
                                    title="Quá hạn hủy (chỉ được hủy trước 1 tiếng)">
                                    Hủy lớp
                                </button>
                            @endif
                        </div>

                    </div>
                </div>
            @empty
                <div class="p-8 text-center text-gray-500 flex flex-col items-center justify-center">
                    <i class="fa-regular fa-calendar-xmark text-3xl text-gray-300 mb-2"></i>
                    <p>Bạn chưa có lịch học nào sắp diễn ra.</p>
                </div>
            @endforelse
        </div>

        {{-- PAGINATION --}}
        @if ($bookings->hasPages())
            <div class="px-6 py-4 border-t border-gray-50 bg-gray-50/30">
                {{ $bookings->appends(request()->except('upcoming_page'))->links('vendor.pagination.client-small') }}
            </div>
        @endif

    </div>
</div>
