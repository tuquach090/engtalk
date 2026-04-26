@if ($nearestBooking)
    {{-- Khởi tạo AlpineJS và truyền data thời gian thực vào --}}
    <div class="bg-white rounded-[2rem] p-1 shadow-sm border border-gray-100" x-data="heroCountdown('{{ $nearestBooking->schedule->iso_start_time }}', '{{ $nearestBooking->schedule->iso_end_time }}')"
        x-init="init()">

        <div
            class="bg-gradient-to-r from-indigo-900 to-blue-900 rounded-[1.8rem] p-6 md:p-8 text-white relative overflow-hidden group">

            {{-- Background Decor --}}
            <div class="absolute top-0 right-0 w-64 h-64 bg-white/5 rounded-full blur-3xl -mr-16 -mt-16">
            </div>

            <div class="relative z-10">
                {{-- Header: Trạng thái & ID --}}
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6">

                    {{-- Khu vực Badge trạng thái do AlpineJS quyết định --}}
                    <div class="flex items-center gap-3 h-8">
                        {{-- ĐANG DIỄN RA --}}
                        <template x-if="status === 'now'">
                            <span
                                class="px-3 py-1 bg-red-500 text-white text-xs font-bold rounded-lg animate-pulse shrink-0 flex items-center">
                                <i class="fa-solid fa-circle-play mr-1.5"></i>
                                {{ __('teacher.dashboard.teaching_now') }}
                            </span>
                        </template>

                        {{-- SẮP DIỄN RA --}}
                        <template x-if="status === 'upcoming'">
                            <span
                                class="px-3 py-1 bg-orange-500 text-white text-xs font-bold rounded-lg animate-bounce shrink-0 flex items-center">
                                <i class="fa-solid fa-video mr-1.5"></i> Sắp diễn ra
                            </span>
                        </template>

                        <div
                            class="flex items-center gap-2 text-indigo-100 text-sm font-medium bg-white/10 px-3 py-1 rounded-lg">
                            <i class="fa-regular fa-clock"></i>
                            <span class="text-white font-bold">
                                {{ $nearestBooking->schedule->formatted_time }} -
                                {{ $nearestBooking->schedule->formatted_end_time }}
                            </span>
                            <span class="opacity-80 border-l border-white/20 pl-2 ml-1">
                                {{ __('teacher.dashboard.today') }},
                                {{ $nearestBooking->schedule->full_formatted_date }}
                            </span>
                        </div>
                    </div>

                    <span class="text-xs font-bold text-indigo-300">ID: #{{ $nearestBooking->id }}</span>
                </div>

                {{-- Main Info: Học viên & Gói học --}}
                <div class="flex flex-col md:flex-row gap-6 md:items-center">

                    {{-- Student Info --}}
                    <div class="flex items-center gap-4">
                        <img src="{{ $nearestBooking->student->avatar_url }}"
                            class="w-16 h-16 rounded-2xl border-2 border-white/30 shadow-md object-cover">
                        <div>
                            <p class="text-indigo-300 text-xs font-bold uppercase tracking-wider mb-1">
                                {{ __('teacher.dashboard.student') }}
                            </p>
                            <h3 class="text-xl font-bold leading-tight">{{ $nearestBooking->student->name }}</h3>
                            {{-- Email Học viên --}}
                            <p class="text-xs text-indigo-200 mt-1">{{ $nearestBooking->student->email }}</p>
                        </div>
                    </div>

                    {{-- Divider --}}
                    <div class="hidden md:block w-px h-12 bg-white/20 mx-2"></div>

                    {{-- Package Info --}}
                    <div>
                        <p class="text-indigo-300 text-xs font-bold uppercase tracking-wider mb-1">
                            {{ __('teacher.dashboard.package') }}
                        </p>
                        <h3 class="text-xl font-bold leading-tight">
                            {{ $nearestBooking->enrollment->course_name ?? 'Khóa học hệ thống' }}</h3>
                    </div>
                </div>

                {{-- Action Buttons --}}
                <div class="mt-8 border-t border-white/10 pt-6">

                    {{-- Nút VÀO LỚP: Chỉ hiện khi JS báo canJoin = true --}}
                    <a href="{{ route('video.room', $nearestBooking->meeting_link) }}" target="_blank" x-show="canJoin"
                        x-cloak
                        class="w-full md:w-auto px-8 py-3.5 bg-white text-indigo-900 font-black rounded-xl hover:bg-blue-50 transition shadow-lg inline-flex items-center justify-center gap-2 active:scale-95">
                        <i class="fa-solid fa-video text-lg"></i> {{ __('teacher.dashboard.enter_class') }}
                    </a>

                    {{-- Nút ĐẾM NGƯỢC: Hiện khi khóa nút (canJoin = false) --}}
                    <button disabled x-show="!canJoin" x-cloak
                        class="w-full md:w-auto px-8 py-3.5 bg-white/10 text-white font-bold rounded-xl cursor-not-allowed inline-flex items-center justify-center gap-2">
                        <i class="fa-solid fa-hourglass-half animate-pulse" x-show="status === 'upcoming'"></i>
                        <span x-text="statusText">Đang tải...</span>
                    </button>

                </div>
            </div>
        </div>
    </div>
@endif
