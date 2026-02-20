<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Dashboard') - EngTalk</title>

    {{-- Favicon --}}
    <link rel="icon" href="{{ asset(env('APP_FAVICON', 'engtalk-favicon.ico')) }}" type="image/x-icon">
    <link rel="shortcut icon" href="{{ asset(env('APP_FAVICON', 'engtalk-favicon.ico')) }}" type="image/x-icon">

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Font Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap"
        rel="stylesheet">

    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <!-- jQuery -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

    <link rel="stylesheet" href="{{ asset('css/admin/common.css') }}">
    @yield('styles')

</head>

<body class="text-gray-800 antialiased h-screen overflow-hidden flex flex-col lg:flex-row" x-data="{ sidebarOpen: false, ...confirmModal() }">

    <!-- 1. LOADING OVERLAY -->
    <div id="page-loader">
        <div class="flex flex-col items-center gap-3">
            <div class="spinner"></div>
            <div class="text-blue-600 font-bold text-sm tracking-wider animate-pulse">
                <div class="flex items-center gap-2">
                    <div
                        class="w-8 h-8 bg-blue-600 rounded-lg flex items-center justify-center text-white text-sm shadow-lg">
                        <i class="fa-solid fa-graduation-cap"></i>
                    </div>
                    <div class="text-xl font-extrabold text-blue-600 tracking-tighter">
                        Eng<span class="text-gray-900">Talk</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- MOBILE HEADER (Visible on Mobile Only) -->
    <header class="lg:hidden flex justify-between items-center bg-white p-4 shadow-sm z-20 relative">
        <div class="flex items-center gap-2">
            <div class="w-8 h-8 bg-blue-600 rounded-lg flex items-center justify-center text-white text-sm shadow-lg">
                <i class="fa-solid fa-graduation-cap"></i>
            </div>
            <a href="{{ route('admin.index') }}" class="text-xl font-extrabold text-blue-600 tracking-tighter">
                Eng<span class="text-gray-900">Talk</span>
            </a>
        </div>
        <button @click="sidebarOpen = true" class="text-gray-600 focus:outline-none p-2 rounded-lg hover:bg-gray-100">
            <i class="fa-solid fa-bars text-2xl"></i>
        </button>
    </header>

    <!-- SIDEBAR WRAPPER -->
    <!-- Mobile: Fixed Full Screen | Desktop: Static Width -->
    @include('layouts.partials.sidebar.admin_sidebar')

    <!-- MAIN CONTENT -->
    <div class="flex-1 flex flex-col h-full overflow-hidden">

        <!-- HEADER (Desktop Only) -->
        <header
            class="h-20 bg-white border-b border-gray-100 hidden lg:flex items-center justify-end px-8 z-10 flex-shrink-0 gap-4">

            <!-- Home Button -->
            <a href="{{ url('/') }}" target="_blank"
                class="flex items-center gap-2 px-4 py-2.5 bg-gray-50 text-gray-600 rounded-xl hover:bg-blue-50 hover:text-blue-600 transition font-bold text-sm group">
                <i class="fa-solid fa-arrow-up-right-from-square text-gray-400 group-hover:text-blue-600"></i>
                <span>Xem trang chủ</span>
            </a>

            <!-- Notification Dropdown -->
            <div class="relative" x-data="{ open: false }">
                <button @click="open = !open"
                    class="w-10 h-10 rounded-xl bg-white border border-gray-100 text-gray-500 hover:text-blue-600 hover:bg-blue-50 transition flex items-center justify-center relative">
                    <i class="fa-regular fa-bell"></i>
                    <!-- Red Dot Indicator -->
                    <span class="absolute top-2 right-2.5 w-2 h-2 bg-red-500 rounded-full border border-white"></span>
                </button>

                <!-- Dropdown Menu -->
                <div x-show="open" @click.away="open = false" x-transition:enter="transition ease-out duration-200"
                    x-transition:enter-start="opacity-0 translate-y-2"
                    x-transition:enter-end="opacity-100 translate-y-0"
                    x-transition:leave="transition ease-in duration-150"
                    x-transition:leave-start="opacity-100 translate-y-0"
                    x-transition:leave-end="opacity-0 translate-y-2"
                    class="absolute right-0 mt-3 w-80 bg-white rounded-2xl shadow-2xl border border-gray-100 z-50 overflow-hidden"
                    style="display: none;">

                    <!-- Header -->
                    <div class="px-4 py-3 border-b border-gray-50 flex justify-between items-center bg-gray-50/50">
                        <h3 class="text-sm font-bold text-gray-800">Thông báo</h3>
                        <button class="text-[10px] text-blue-600 font-bold hover:underline">Đánh dấu đã đọc</button>
                    </div>

                    <!-- List -->
                    <div class="max-h-80 overflow-y-auto custom-scrollbar">
                        <!-- Item 1 (Unread) -->
                        <a href="#"
                            class="block px-4 py-3 hover:bg-gray-50 transition border-b border-gray-50 bg-blue-50/30">
                            <div class="flex gap-3">
                                <div
                                    class="flex-shrink-0 w-8 h-8 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center text-xs">
                                    <i class="fa-solid fa-user-plus"></i>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-800 font-medium">Học viên mới đăng ký: <span
                                            class="font-bold">Nguyễn Văn A</span></p>
                                    <p class="text-[10px] text-gray-400 mt-1">2 phút trước</p>
                                </div>
                            </div>
                        </a>

                        <!-- Item 2 -->
                        <a href="#" class="block px-4 py-3 hover:bg-gray-50 transition border-b border-gray-50">
                            <div class="flex gap-3">
                                <div
                                    class="flex-shrink-0 w-8 h-8 rounded-full bg-green-100 text-green-600 flex items-center justify-center text-xs">
                                    <i class="fa-solid fa-sack-dollar"></i>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-800 font-medium">Thanh toán thành công #ORD-2025</p>
                                    <p class="text-[10px] text-gray-400 mt-1">1 giờ trước</p>
                                </div>
                            </div>
                        </a>

                        <!-- Item 3 -->
                        <a href="#" class="block px-4 py-3 hover:bg-gray-50 transition">
                            <div class="flex gap-3">
                                <div
                                    class="flex-shrink-0 w-8 h-8 rounded-full bg-orange-100 text-orange-600 flex items-center justify-center text-xs">
                                    <i class="fa-solid fa-triangle-exclamation"></i>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-800 font-medium">Cảnh báo hệ thống: Server load cao</p>
                                    <p class="text-[10px] text-gray-400 mt-1">5 giờ trước</p>
                                </div>
                            </div>
                        </a>
                    </div>

                    <!-- Footer -->
                    <a href="#"
                        class="block py-2 text-center text-xs font-bold text-gray-500 hover:bg-gray-50 hover:text-blue-600 transition border-t border-gray-100">
                        Xem tất cả thông báo
                    </a>
                </div>
            </div>
        </header>

        <!-- SCROLLABLE CONTENT AREA -->
        <main class="flex-1 overflow-x-hidden overflow-y-auto bg-[#F5F7FA] p-4 md:p-8 custom-scrollbar">
            @yield('content')

            <footer class="mt-12 mb-4 text-center text-xs text-gray-400 font-medium">
                &copy; 2025 EngTalk Education. All rights reserved.
            </footer>
        </main>

    </div>


    @include('layouts.partials.alerts.admin-toast')
    {{-- GLOBAL MODAL COFIRM (DELETE...) --}}
    <div x-show="isConfirmOpen" class="fixed inset-0 z-[100] flex items-center justify-center px-4" x-cloak>

        <div class="absolute inset-0 bg-gray-900/60 backdrop-blur-sm" @click="closeConfirm()" x-show="isConfirmOpen"
            x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0">
        </div>

        <div class="bg-white w-full max-w-sm rounded-[2rem] p-6 shadow-2xl relative z-10 text-center"
            x-show="isConfirmOpen" x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 scale-95 md:translate-y-10"
            x-transition:enter-end="opacity-100 scale-100 md:translate-y-0"
            x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 scale-100"
            x-transition:leave-end="opacity-0 scale-95 md:translate-y-10">

            <div class="w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4 text-3xl shadow-sm border transition-colors duration-300"
                :class="confirmConfig.colorClass">
                <i class="fa-solid" :class="confirmConfig.icon"></i>
            </div>

            <h3 class="text-xl font-black text-gray-900 mb-2" x-text="confirmConfig.title"></h3>

            <p class="text-sm text-gray-500 mb-6" x-html="confirmConfig.message"></p>

            <div class="flex gap-3 justify-center">
                <button @click="closeConfirm()"
                    class="px-5 py-2.5 bg-gray-100 text-gray-600 font-bold rounded-xl hover:bg-gray-200 transition">
                    Hủy bỏ
                </button>

                <form :action="confirmConfig.action" method="POST">
                    @csrf
                    <input type="hidden" name="_method" :value="confirmConfig.method">

                    <button type="submit"
                        class="px-5 py-2.5 text-white font-bold rounded-xl shadow-lg transition active:scale-95"
                        :class="confirmConfig.btnClass" x-text="confirmConfig.buttonText">
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Loading Script -->
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const loader = document.getElementById('page-loader');

            // Ẩn loader khi trang tải xong
            if (loader) {
                loader.classList.add('loader-hidden');
                setTimeout(() => {
                    loader.style.display = 'none';
                }, 500);
            }

            // Hiện loader khi click link nội bộ
            const links = document.querySelectorAll('a[href^="/"], a[href^="' + window.location.origin + '"]');
            links.forEach(link => {
                link.addEventListener('click', function(e) {
                    if (this.target === '_blank' || this.getAttribute('href').startsWith('#') ||
                        this.getAttribute('href').startsWith('javascript')) return;

                    if (loader) {
                        loader.style.display = 'flex';
                        setTimeout(() => {
                            loader.classList.remove('loader-hidden');
                        }, 10);
                    }
                });
            });
        });

        // Fix nút Back
        window.addEventListener('pageshow', function(event) {
            const loader = document.getElementById('page-loader');
            if (event.persisted && loader) {
                loader.classList.add('loader-hidden');
            }
        });
    </script>
    <script src="{{ asset('js/admin/confirm-modal.js') }}"></script>
    @stack('scripts')
    <!-- Alpine.js (Thêm defer) -->
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

</body>

</html>
