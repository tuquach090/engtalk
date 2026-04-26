<div data-aos="fade-up" data-aos-duration="800" data-aos-delay="300">
    <h3 class="text-lg font-bold text-gray-900 mb-4 flex items-center gap-2">
        <span class="w-8 h-8 rounded-lg bg-red-100 text-red-600 flex items-center justify-center">
            <i class="fa-solid fa-ban"></i>
        </span>
        Lớp đã hủy
    </h3>

    <div class="bg-white rounded-[2rem] shadow-sm border border-gray-100 overflow-hidden flex flex-col">

        {{-- UNIFIED VIEW: 1 Vòng lặp duy nhất cho cả Desktop & Mobile --}}
        <div class="divide-y divide-gray-50">
            @forelse ($bookings as $booking)
                {{-- Item Wrapper: Flex cột trên mobile, Flex ngang trên desktop --}}
                <div
                    class="p-4 sm:p-6 hover:bg-gray-50 transition duration-150 flex flex-col md:flex-row gap-4 md:items-center justify-between opacity-90">

                    {{-- 1. Thông tin Giáo viên (Cột 1) --}}
                    <div class="flex items-center gap-3 md:w-1/3">
                        <div
                            class="w-10 h-10 shrink-0 rounded-full overflow-hidden border border-gray-100 bg-gray-50 flex items-center justify-center">
                            <img src="{{ $booking->teacher->avatar_url }}"
                                class="w-full h-full object-cover grayscale opacity-80"
                                alt="{{ $booking->teacher->name }}">
                        </div>
                        <div>
                            <p class="font-bold text-sm text-gray-900">{{ $booking->teacher->name }}</p>
                            <p class="text-xs text-gray-500">{{ $booking->enrollment->course_name ?? 'Khóa học' }}</p>
                        </div>
                    </div>

                    {{-- 2. Thời gian (Cột 2) --}}
                    <div
                        class="md:w-1/4 flex flex-row md:flex-col justify-between md:justify-start items-center md:items-start">
                        <p class="text-sm font-bold text-gray-900">
                            {{ $booking->schedule->formatted_date }}
                        </p>
                        <p class="text-xs text-gray-500 mt-0.5">
                            {{ $booking->schedule->formatted_time }} -
                            {{ $booking->schedule->formatted_end_time }}
                        </p>
                    </div>

                    {{-- 3. Chi tiết Hủy (Cột 3) --}}
                    @php
                        // Logic chọn màu nền một lần duy nhất
                        $bgClass = 'bg-gray-50 border-gray-100';
                        if (Str::contains($booking->ui_badge->class ?? '', 'red')) {
                            $bgClass = 'bg-red-50 border-red-100';
                        }
                        if (Str::contains($booking->ui_badge->class ?? '', 'purple')) {
                            $bgClass = 'bg-purple-50 border-purple-100';
                        }
                    @endphp

                    <div
                        class="md:w-5/12 flex items-start sm:items-center gap-3 p-3 rounded-xl border {{ $bgClass }}">
                        <span class="{{ $booking->ui_badge->class ?? 'text-gray-500' }} shrink-0">
                            {{ $booking->ui_badge->text ?? 'Đã hủy' }}
                        </span>
                        <div>
                            <p class="text-sm font-bold text-gray-800">Lý do: </p>
                            <p class="text-xs text-gray-500 italic mt-0.5">
                                "{{ $booking->cancel_note ?? 'Không có ghi chú' }}"</p>
                        </div>
                    </div>

                </div>
            @empty
                <div class="p-8 text-center text-gray-500 flex flex-col items-center justify-center">
                    <i class="fa-regular fa-folder-open text-3xl text-gray-300 mb-2"></i>
                    <p>Không có lớp học nào bị hủy.</p>
                </div>
            @endforelse
        </div>

        {{-- PAGINATION --}}
        @if ($bookings->hasPages())
            <div class="px-6 py-4 border-t border-gray-50 bg-gray-50/30">
                {{ $bookings->appends(request()->except('cancelled_page'))->links('vendor.pagination.client-small') }}
            </div>
        @endif

    </div>
</div>
