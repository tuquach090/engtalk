<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Dashboard') - One2Eng</title>

    {{-- Favicon --}}
    <link rel="icon" href="{{ asset(env('APP_FAVICON', 'one2eng-favicon.ico')) }}" type="image/x-icon">
    <link rel="shortcut icon" href="{{ asset(env('APP_FAVICON', 'one2eng-favicon.ico')) }}" type="image/x-icon">


    <!-- Font Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap"
        rel="stylesheet">

    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <!-- jQuery -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

    <link rel="stylesheet" href="{{ asset('css/admin/common.css') }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    @yield('styles')

</head>

<body class="text-gray-800 antialiased h-screen overflow-hidden flex flex-col lg:flex-row" x-data="{ sidebarOpen: false, sidebarCollapsed: false, notifyOpen: false, ...confirmModal() }">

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
                        One2<span class="text-gray-900">Eng</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- MOBILE HEADER (Visible on Mobile Only) -->
    <header class="lg:hidden flex justify-between items-center bg-white px-4 py-3 shadow-sm z-40 relative">
        <div class="flex items-center gap-2">
            <div class="w-8 h-8 bg-blue-600 rounded-lg flex items-center justify-center text-white text-sm shadow-lg">
                <i class="fa-solid fa-graduation-cap"></i>
            </div>
            <a href="{{ route('admin.index') }}" class="text-xl font-extrabold text-blue-600 tracking-tighter">
                One2<span class="text-gray-900">Eng</span>
            </a>
        </div>

        <!-- Mobile Quick Actions -->
        <div class="flex items-center gap-1">
            <!-- Xem trang chủ -->
            <a href="{{ url('/') }}" target="_blank"
                class="w-9 h-9 flex items-center justify-center rounded-xl text-gray-400 hover:bg-gray-100 hover:text-blue-600 transition">
                <i class="fa-solid fa-arrow-up-right-from-square text-sm"></i>
            </a>

            <!-- Phòng chat -->
            <a href="{{ route('admin.chat') }}" target="_blank"
                class="w-9 h-9 flex items-center justify-center rounded-xl text-gray-400 hover:bg-blue-50 hover:text-blue-600 transition">
                <i class="fa-solid fa-comments text-sm"></i>
            </a>

            <!-- Notification Bell (Mobile) -->
            @php
                $mobileUnread = auth('admin')->user() ? auth('admin')->user()->unreadNotifications()->count() : 0;
            @endphp
            <button @click="notifyOpen = true"
                class="relative w-9 h-9 flex items-center justify-center rounded-xl text-gray-400 hover:bg-gray-100 hover:text-blue-600 transition">
                <i class="fa-solid fa-bell text-sm"></i>
                @if ($mobileUnread > 0)
                    <span
                        class="absolute top-1 right-1 w-4 h-4 bg-red-500 text-white text-[9px] font-bold rounded-full flex items-center justify-center border-2 border-white">
                        {{ $mobileUnread > 9 ? '9+' : $mobileUnread }}
                    </span>
                @endif
            </button>

            <!-- Sidebar Toggle -->
            <button @click="sidebarOpen = true"
                class="w-9 h-9 flex items-center justify-center rounded-xl text-gray-600 hover:bg-gray-100 transition ml-1">
                <i class="fa-solid fa-bars text-lg"></i>
            </button>
        </div>
    </header>

    <!-- SIDEBAR WRAPPER -->
    <!-- Mobile: Fixed Full Screen | Desktop: Static Width -->
    @include('layouts.partials.sidebar.admin_sidebar')

    <!-- MAIN CONTENT -->
    <div class="flex-1 flex flex-col h-full overflow-hidden">

        <!-- HEADER (Desktop Only) -->
        <header
            class="h-20 bg-white border-b border-gray-100 hidden lg:flex items-center justify-between px-8 z-40 flex-shrink-0 gap-4">

            <!-- Sidebar Toggle Button (Desktop) -->
            <button @click="sidebarCollapsed = !sidebarCollapsed"
                class="flex items-center justify-center w-10 h-10 rounded-xl bg-gray-50 text-gray-500 hover:bg-blue-50 hover:text-blue-600 transition-all"
                :title="sidebarCollapsed ? 'Mở sidebar' : 'Thu gọn sidebar'">
                <i class="fa-solid fa-bars text-lg"></i>
            </button>

            <div class="flex items-center gap-4">

                <!-- Home Button -->
                <a href="{{ url('/') }}" target="_blank"
                    class="flex items-center gap-2 px-4 py-2.5 bg-gray-50 text-gray-600 rounded-xl hover:bg-blue-50 hover:text-blue-600 transition font-bold text-sm group">
                    <i class="fa-solid fa-arrow-up-right-from-square text-gray-400 group-hover:text-blue-600"></i>
                    <span>Xem trang chủ</span>
                </a>

                <!-- Chat Room Button -->
                <a href="{{ route('admin.chat') }}" target="_blank"
                    class="flex items-center gap-2 px-4 py-2.5 bg-blue-50 text-blue-600 rounded-xl hover:bg-blue-600 hover:text-white transition font-bold text-sm group">
                    <i class="fa-solid fa-comments text-blue-400 group-hover:text-white"></i>
                    <span>Phòng chat</span>
                </a>

                <!-- Notification Bell (Desktop) -->
                @php
                    $desktopUnread = auth('admin')->user() ? auth('admin')->user()->unreadNotifications()->count() : 0;
                @endphp
                <button @click="notifyOpen = true"
                    class="relative p-2 text-gray-500 hover:text-blue-600 transition-colors">
                    <i class="fa-solid fa-bell text-xl"></i>
                    @if ($desktopUnread > 0)
                        <span
                            class="absolute top-1.5 right-1.5 w-4 h-4 bg-red-500 text-white text-[10px] font-bold rounded-full flex items-center justify-center border-2 border-white shadow-sm">
                            {{ $desktopUnread > 9 ? '9+' : $desktopUnread }}
                        </span>
                    @endif
                </button>
            </div>
        </header>

        <!-- SCROLLABLE CONTENT AREA -->
        <main class="flex-1 overflow-x-hidden overflow-y-auto bg-[#F5F7FA] p-4 md:p-8 custom-scrollbar">
            @yield('content')

            <footer class="mt-12 mb-4 text-center text-xs text-gray-400 font-medium">
                &copy; 2025 One2Eng Education. All rights reserved.
            </footer>
        </main>

    </div>


    {{-- ADMIN NOTIFICATION SIDEBAR (OFF-CANVAS) --}}
    @include('layouts.partials.notifications.admin_sidebar')

    @include('layouts.partials.alerts.admin-toast')
    {{-- GLOBAL MODAL COFIRM (DELETE...) --}}
    @include('layouts.partials.modals.confirm-modal')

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
    <!-- Alpine.js is loaded by Livewire -->

</body>

</html>
