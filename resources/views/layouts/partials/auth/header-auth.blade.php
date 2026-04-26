<div class="flex items-center gap-4">

    @if (!$user)
        {{-- A. KHÁCH (GUEST) --}}
        <div class="hidden md:flex items-center gap-3">
            <button @click="showLogin = true"
                class="px-5 py-2.5 text-sm font-bold text-gray-600 hover:text-blue-600 hover:bg-blue-50 rounded-xl transition-all">
                Đăng nhập
            </button>
            <button @click="showRegister = true"
                class="px-5 py-2.5 bg-blue-600 text-white text-sm font-bold rounded-xl shadow-lg shadow-blue-200 hover:bg-blue-700 hover:-translate-y-0.5 transition-all">
                Đăng ký miễn phí
            </button>
        </div>
    @else
        {{-- B. ĐÃ ĐĂNG NHẬP (AUTH) --}}
        <div class="hidden md:relative md:block" x-data="{ open: false }" @click.away="open = false">

            {{-- Nút kích hoạt Dropdown --}}
            <button @click="open = !open"
                class="flex items-center gap-3 pl-4 pr-1 py-1 rounded-full border border-gray-200 hover:border-blue-300 hover:bg-blue-50/50 transition-all group bg-white">
                <div class="text-right hidden lg:block">
                    <p class="text-sm font-bold text-gray-900 leading-tight">{{ $user->name }}</p>
                    <p class="text-[10px] font-bold text-blue-500 uppercase tracking-wider text-right">
                        {{ Auth::guard('teacher')->check() ? 'Giáo viên' : 'Học viên' }}
                    </p>
                </div>
                <div class="relative">
                    <img src="{{ $user->avatar_url }}"
                        class="w-9 h-9 rounded-full object-cover border border-white shadow-sm group-hover:scale-105 transition">
                    <span
                        class="absolute bottom-0 right-0 w-2.5 h-2.5 bg-green-500 border-2 border-white rounded-full"></span>
                </div>
                <i class="fa-solid fa-chevron-down text-xs text-gray-400 px-2 group-hover:text-blue-500 transition"></i>
            </button>

            {{-- Dropdown Content --}}
            <div x-show="open" x-cloak x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="opacity-0 scale-95 translate-y-2"
                x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                x-transition:leave="transition ease-in duration-150"
                x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                x-transition:leave-end="opacity-0 scale-95 translate-y-2"
                class="absolute right-0 mt-2 w-72 bg-white rounded-2xl shadow-2xl ring-1 ring-black/5 py-2 z-[110] origin-top-right">

                {{-- Header Dropdown --}}
                <div class="px-5 py-4 border-b border-gray-50 flex items-center gap-3">
                    <img src="{{ $user->avatar_url }}" class="w-10 h-10 rounded-full object-cover">
                    <div class="overflow-hidden">
                        <p class="text-sm font-black text-gray-900 truncate">{{ $user->name }}</p>
                        <p class="text-xs text-gray-500 truncate">{{ $user->email }}</p>
                    </div>
                </div>

                {{-- Menu Links --}}
                <div class="p-2 space-y-1">
                    {{-- 1. Dashboard (Chung cho cả 2) --}}
                    <a href="{{ $dashboardRoute }}"
                        class="flex items-center gap-3 px-3 py-2.5 text-gray-700 font-bold text-sm rounded-xl hover:bg-gray-50 hover:text-blue-600 transition group">
                        <span
                            class="w-8 h-8 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center group-hover:bg-blue-600 group-hover:text-white transition">
                            <i
                                class="{{ Auth::guard('teacher')->check() ? 'fa-solid fa-chalkboard-user' : 'fa-solid fa-gauge-high' }}"></i>
                        </span>
                        {{ Auth::guard('teacher')->check() ? 'Quản lý lớp học' : 'Trang Cá Nhân' }}
                    </a>

                    {{-- 2. Chỉ hiển thị cho Học viên --}}
                    @if (!Auth::guard('teacher')->check())
                        <a href="{{ route('booking') }}"
                            class="flex items-center gap-3 px-3 py-2.5 text-gray-700 font-bold text-sm rounded-xl hover:bg-gray-50 hover:text-blue-600 transition group">
                            <span
                                class="w-8 h-8 rounded-lg bg-orange-50 text-orange-600 flex items-center justify-center group-hover:bg-orange-600 group-hover:text-white transition">
                                <i class="fa-solid fa-calendar-plus"></i>
                            </span>
                            Đặt lịch học
                        </a>
                    @else
                        <a href="{{ route('teacher.calendar') }}"
                            class="flex items-center gap-3 px-3 py-2.5 text-gray-700 font-bold text-sm rounded-xl hover:bg-gray-50 hover:text-blue-600 transition group">
                            <span
                                class="w-8 h-8 rounded-lg bg-orange-50 text-orange-600 flex items-center justify-center group-hover:bg-orange-600 group-hover:text-white transition">
                                <i class="fa-solid fa-calendar-plus"></i>
                            </span>
                            Mở lịch dạy
                        </a>
                    @endif
                    {{-- 3. Chat --}}
                    <a href="{{ Auth::guard('teacher')->check() ? route('teacher.chat') : route('student.chat') }}"
                        target="_blank"
                        class="flex items-center gap-3 px-3 py-2.5 text-gray-700 font-bold text-sm rounded-xl hover:bg-gray-50 hover:text-blue-600 transition group">
                        <span
                            class="w-8 h-8 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center group-hover:bg-blue-600 group-hover:text-white transition">
                            <i class="fa-solid fa-comments"></i>
                        </span>
                        Tin nhắn
                    </a>

                    {{-- 3. Profile Setting --}}
                    <a href="{{ Auth::guard('teacher')->check() ? route('teacher.profile') : route('student.profile.edit') }}"
                        class="flex items-center gap-3 px-3 py-2.5 text-gray-700 font-bold text-sm rounded-xl hover:bg-gray-50 hover:text-blue-600 transition group">
                        <span
                            class="w-8 h-8 rounded-lg bg-gray-50 text-gray-500 flex items-center justify-center group-hover:bg-gray-600 group-hover:text-white transition">
                            <i class="fa-solid fa-user-gear"></i>
                        </span>
                        Cài đặt tài khoản
                    </a>
                </div>

                {{-- Footer Dropdown (Logout) --}}
                <div class="p-2 border-t border-gray-50">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <input type="hidden" name="guard"
                            value="{{ Auth::guard('teacher')->check() ? 'teacher' : 'student' }}">
                        <button type="submit"
                            class="w-full flex items-center gap-3 px-3 py-2.5 text-red-600 font-bold text-sm rounded-xl hover:bg-red-50 transition group">
                            <span
                                class="w-8 h-8 rounded-lg bg-red-50 text-red-500 flex items-center justify-center group-hover:bg-red-500 group-hover:text-white transition">
                                <i class="fa-solid fa-arrow-right-from-bracket"></i>
                            </span>
                            Đăng xuất
                        </button>
                    </form>
                </div>
            </div>
        </div>
    @endif

    {{-- Mobile Menu Trigger --}}
    <button @click="mobileMenuOpen = true"
        class="md:hidden w-10 h-10 flex items-center justify-center rounded-xl bg-gray-50 text-gray-600 hover:bg-blue-50 hover:text-blue-600 transition">
        <i class="fa-solid fa-bars text-xl"></i>
    </button>
</div>
