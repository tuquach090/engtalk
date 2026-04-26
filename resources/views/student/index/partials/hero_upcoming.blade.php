<div data-aos="zoom-in-up" data-aos-duration="800" data-aos-easing="ease-in-sine"
    class="bg-white rounded-[2rem] p-1 shadow-sm border border-gray-100 hover:shadow-md" x-data="heroCountdown('{{ $nearestBooking->schedule->iso_start_time }}', '{{ $nearestBooking->schedule->iso_end_time }}')">

    <div
        class="bg-gradient-to-r from-blue-600 to-indigo-700 rounded-[1.8rem] p-6 md:p-8 text-white relative overflow-hidden">
        {{-- Trang trí nền --}}
        <div class="absolute top-0 right-0 w-64 h-64 bg-white/10 rounded-full blur-3xl -mr-16 -mt-16 animate-pulse">
        </div>

        <div class="relative z-10">
            <div class="flex items-center gap-3 mb-6 h-8">

                {{-- SẮP DIỄN RA --}}
                <template x-if="status === 'upcoming'">
                    <span
                        class="px-3 py-1.5 bg-gradient-to-r from-orange-400 to-orange-500 text-white text-xs font-bold rounded-lg animate-bounce flex items-center shadow-md shadow-orange-200/50">
                        <i class="fa-solid fa-video mr-1.5"></i> Sắp diễn ra
                    </span>
                </template>

                {{--  ĐANG DIỄN RA  --}}
                <template x-if="status === 'now'">
                    <span
                        class="px-3 py-1.5 bg-red-50 text-red-600 border border-red-200 text-xs font-black rounded-lg flex items-center shadow-sm shadow-red-100">
                        <span class="relative flex h-2.5 w-2.5 mr-2">
                            <span
                                class="animate-ping absolute inline-flex h-full w-full rounded-full bg-red-400 opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-red-500"></span>
                        </span>
                        Đang diễn ra
                    </span>
                </template>

                {{--  ĐÃ KẾT THÚC  --}}
                <template x-if="status === 'past'">
                    <span
                        class="px-3 py-1.5 bg-gray-100/20 text-white border border-white/20 text-xs font-bold rounded-lg flex items-center">
                        <i class="fa-solid fa-check-double mr-1.5"></i> Đã kết thúc
                    </span>
                </template>

            </div>

            <div class="flex flex-col sm:flex-row gap-6 sm:items-center">
                <div class="flex items-center gap-4">
                    <div
                        class="w-10 h-10 shrink-0 rounded-full overflow-hidden border border-gray-100 bg-gray-50 flex items-center justify-center">
                        <img src="{{ $nearestBooking->teacher->avatar_url }}"
                            class="w-full h-full object-cover grayscale opacity-80"
                            alt="{{ $nearestBooking->teacher->name }}">
                    </div>

                    <div>
                        <p class="text-blue-200 text-xs font-bold uppercase tracking-wider mb-1">Giáo viên</p>
                        <h3 class="text-xl font-bold">{{ $nearestBooking->teacher->name }}</h3>
                    </div>
                </div>
                <div class="hidden sm:block w-px h-12 bg-white/20 mx-2"></div>
                <div class="border-t border-white/20 pt-4 sm:border-t-0 sm:pt-0">
                    <p class="text-blue-200 text-xs font-bold uppercase tracking-wider mb-1">Gói học</p>
                    <h3 class="text-xl font-bold">{{ $nearestBooking->enrollment->course_name ?? 'Khóa học 1 kèm 1' }}
                    </h3>
                </div>
            </div>

            <div class="mt-8 flex flex-wrap items-center justify-between gap-4 border-t border-white/10 pt-6">
                <div class="flex items-center gap-2 text-sm font-medium">
                    <i class="fa-regular fa-clock text-blue-300"></i>
                    <span>
                        {{ $nearestBooking->schedule->formatted_time }} -
                        {{ $nearestBooking->schedule->formatted_end_time }}
                        ({{ $nearestBooking->schedule->full_formatted_date }})
                    </span>
                </div>

                {{-- Khu vực nút hành động được điều khiển bởi AlpineJS --}}
                <div>

                    <a href="{{ route('video.room', $nearestBooking->meeting_link) }}" target="_blank" x-show="canJoin"
                        x-cloak style="display: none;"
                        class="block w-full sm:w-auto px-6 py-2.5 bg-white text-blue-700 font-black rounded-xl hover:bg-blue-50 shadow-lg active:scale-95 text-center transition-all">
                        Vào lớp ngay <i class="fa-solid fa-arrow-right ml-1"></i>
                    </a>

                    {{-- Nút Đếm Ngược: Hiển thị trạng thái chờ --}}
                    <button disabled x-show="!canJoin" x-cloak
                        class="w-full sm:w-auto px-6 py-2.5 bg-white/20 text-white font-bold rounded-xl cursor-not-allowed text-center transition-all">
                        <i class="fa-solid fa-hourglass-half animate-pulse mr-1"
                            x-show="statusText !== 'Đang tải...'"></i>
                        <span x-text="statusText">Đang tải...</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
