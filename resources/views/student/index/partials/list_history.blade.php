<div data-aos="fade-up" data-aos-duration="800" data-aos-delay="200">
    <h3 class="text-lg font-bold text-gray-900 mb-4 flex items-center gap-2">
        <span class="w-8 h-8 rounded-lg bg-green-100 text-green-600 flex items-center justify-center">
            <i class="fa-solid fa-check-double"></i>
        </span>
        Lịch sử đã học
    </h3>

    <div class="bg-white rounded-[2rem] shadow-sm border border-gray-100 overflow-hidden flex flex-col">

        <div class="divide-y divide-gray-50">
            @forelse ($bookings as $booking)
                <div
                    class="p-4 sm:p-6 hover:bg-gray-50 transition duration-150 flex flex-col md:flex-row gap-4 md:gap-6 md:items-center justify-between">

                    {{-- Khối 1: Thông tin Giáo viên (Trên Mobile sẽ kẹp thêm Status ở góc phải) --}}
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

                        {{-- Badge trạng thái (Chỉ hiện ở khối này trên Mobile) --}}
                        <span class="{{ $booking->ui_badge->class ?? '' }} md:hidden shrink-0">
                            {{ $booking->ui_badge->text ?? '' }}
                        </span>
                    </div>

                    {{-- Khối 2: Thời gian + Badge (Desktop) + Hành động --}}
                    <div class="flex flex-row items-center justify-between md:w-2/3">

                        {{-- Thời gian --}}
                        <div class="w-1/2 md:w-auto">
                            <p class="text-sm font-bold text-gray-900">
                                {{ $booking->schedule->formatted_date }}
                            </p>
                            <p class="text-xs text-gray-500 mt-0.5">
                                {{ $booking->schedule->formatted_time }} - {{ $booking->schedule->formatted_end_time }}
                            </p>
                        </div>

                        {{-- Badge trạng thái (Chỉ hiện ở đây trên Desktop, nằm giữa Thời gian và Nút) --}}
                        <span class="{{ $booking->ui_badge->class ?? '' }} hidden md:inline-flex shrink-0">
                            {{ $booking->ui_badge->text ?? '' }}
                        </span>

                        {{-- Nút thao tác --}}
                        <div class="flex items-center justify-end gap-2 shrink-0">
                            <button
                                class="w-8 h-8 flex items-center justify-center rounded-full bg-white border border-gray-200 text-gray-400 hover:border-blue-400 hover:text-blue-600 hover:shadow-sm transition"
                                title="Xem lại Video">
                                <i class="fa-solid fa-play text-xs"></i>
                            </button>

                            {{-- Chỉ hiển thị nút nếu ca học này ĐÃ CÓ đánh giá --}}
                            @if ($booking->evaluation)
                                <button type="button" {{-- Gọi hàm AlpineJS và ném nguyên cục data đánh giá vào --}}
                                    @click='openStudentEvalModal(@json($booking->evaluation))'
                                    class="w-8 h-8 flex items-center justify-center rounded-full bg-amber-50 border border-amber-200 text-amber-500 hover:bg-amber-500 hover:text-white hover:border-amber-500 hover:shadow-md transition-all group"
                                    title="Xem đánh giá của Giáo viên">
                                    <i
                                        class="fa-solid fa-comment-dots text-xs group-hover:scale-110 transition-transform"></i>
                                </button>
                            @endif
                            @if (!$booking->review)
                                <button type="button" @click="openReviewModal({{ $booking->id }})"
                                    class="w-8 h-8 flex items-center justify-center rounded-full bg-white border border-gray-200 text-gray-400 hover:border-yellow-400 hover:text-yellow-600 hover:bg-yellow-50 hover:shadow-sm transition-all duration-300 group"
                                    title="Đánh giá buổi học này">
                                    <i
                                        class="fa-regular fa-star text-xs group-hover:scale-110 transition-transform"></i>
                                </button>
                            @else
                                <button type="button"
                                    title="Bạn đã đánh giá {{ $booking->review->rating }} sao cho buổi học này"
                                    class="w-10 h-8 flex items-center justify-center gap-0.5 rounded-full bg-orange-50 border border-orange-100 text-orange-700 text-[11px] font-black hover:bg-orange-100 transition-all duration-200 shadow-sm group">
                                    <span>{{ $booking->review->rating }}</span>
                                    <i
                                        class="fa-solid fa-star text-[10px] text-orange-400 group-hover:scale-110 group-hover:rotate-12 transition-all duration-300"></i>
                                </button>
                            @endif
                        </div>

                    </div>
                </div>
            @empty
                <div class="p-8 text-center text-gray-500 flex flex-col items-center justify-center">
                    <i class="fa-solid fa-clock-rotate-left text-3xl text-gray-300 mb-2"></i>
                    <p>Chưa có lịch sử học tập nào.</p>
                </div>
            @endforelse
        </div>

        {{-- PAGINATION --}}
        @if ($bookings->hasPages())
            <div class="px-6 py-4 border-t border-gray-50 bg-gray-50/30">
                {{ $bookings->appends(request()->except('history_page'))->links('vendor.pagination.client-small') }}
            </div>
        @endif

    </div>
</div>
