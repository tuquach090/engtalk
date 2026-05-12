<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    {{-- Favicon từ .env --}}
    <link rel="icon" href="{{ asset(env('APP_FAVICON', 'one2eng-favicon.ico')) }}" type="image/x-icon">
    <link rel="shortcut icon" href="{{ asset(env('APP_FAVICON', 'one2eng-favicon.ico')) }}" type="image/x-icon">
    <title>@yield('title', 'One2Eng - Học Tiếng Anh Trực Tuyến')</title>
    <meta name="description" content="@yield('meta_desc', 'Nền tảng học tiếng Anh giao tiếp, luyện thi TOEIC/IELTS tốt nhất hiện nay.')">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Alpine.js -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- AOS CSS -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <style>
        [x-cloak] {
            display: none !important;
        }

        /* --- PRELOADER STYLES --- */
        #page-loader {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: #ffffff;
            /* Nền trắng che phủ */
            z-index: 9999;
            /* Luôn nằm trên cùng */
            display: flex;
            align-items: center;
            justify-content: center;
            transition: opacity 0.5s ease, visibility 0.5s ease;
        }

        /* Hiệu ứng Spinner đẹp mắt */
        .spinner {
            width: 50px;
            height: 50px;
            border: 4px solid #f3f3f3;
            /* Màu xám nhạt */
            border-top: 4px solid #2563eb;
            /* Màu xanh chủ đạo */
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }

        /* Class để ẩn loader */
        .loader-hidden {
            opacity: 0;
            visibility: hidden;
        }
    </style>

    @yield('link')
    @yield('styles')
    @if(!empty($globalData['settings']['google_analytics_id']))
        @if(str_contains($globalData['settings']['google_analytics_id'], '<script'))
            {!! $globalData['settings']['google_analytics_id'] !!}
        @else
            <!-- Google tag (gtag.js) -->
            <script async src="https://www.googletagmanager.com/gtag/js?id={{ $globalData['settings']['google_analytics_id'] }}"></script>
            <script>
                window.dataLayer = window.dataLayer || [];
                function gtag(){dataLayer.push(arguments);}
                gtag('js', new Date());
                gtag('config', '{{ $globalData['settings']['google_analytics_id'] }}');
            </script>
        @endif
    @endif

    @if(!empty($globalData['settings']['facebook_pixel_id']))
        <!-- Meta Pixel Code -->
        <script>
        !function(f,b,e,v,n,t,s)
        {if(f.fbq)return;n=f.fbq=function(){n.callMethod?
        n.callMethod.apply(n,arguments):n.queue.push(arguments)};
        if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
        n.queue=[];t=b.createElement(e);t.async=!0;
        t.src=v;s=b.getElementsByTagName(e)[0];
        s.parentNode.insertBefore(t,s)}(window, document,'script',
        'https://connect.facebook.net/en_US/fbevents.js');
        fbq('init', '{{ $globalData['settings']['facebook_pixel_id'] }}');
        fbq('track', 'PageView');
        </script>
        <noscript><img height="1" width="1" style="display:none"
        src="https://www.facebook.com/tr?id={{ $globalData['settings']['facebook_pixel_id'] }}&ev=PageView&noscript=1"
        /></noscript>
        <!-- End Meta Pixel Code -->
    @endif

    @if(!empty($globalData['settings']['custom_header_script']))
        {!! $globalData['settings']['custom_header_script'] !!}
    @endif
    {!! NoCaptcha::renderJs() !!}
</head>

<body x-data="appManager()" x-init="alertHeight = $refs.alertBanner ? $refs.alertBanner.offsetHeight : 0"
    @resize.window="alertHeight = $refs.alertBanner ? $refs.alertBanner.offsetHeight : 0"
    class="font-sans antialiased text-gray-900 bg-white overflow-x-hidden">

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

    @include('layouts.partials.alerts.verify-alert')

    <header :style="`top: ${alertHeight}px`"
        class="sticky left-0 right-0 z-[50] bg-white/95 backdrop-blur-md shadow-sm border-b border-gray-100 transition-[top] duration-300">

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">

                <div class="flex-shrink-0 flex items-center gap-2">
                    <div
                        class="w-10 h-10 bg-blue-600 rounded-xl flex items-center justify-center text-white text-xl shadow-lg">
                        <i class="fa-solid fa-graduation-cap"></i>
                    </div>
                    <a href="{{ route('home') }}" class="text-2xl font-extrabold text-blue-600 tracking-tighter">
                        One2<span class="text-gray-900">Eng</span>
                    </a>
                </div>

                {{-- Menu chính --}}
                @include('layouts.partials.menu.main-menu')

                {{-- Cart & Notifications --}}
                <div class="flex items-center gap-2 ml-auto mr-4">

                    {{-- 1. Giỏ hàng - CHỈ HIỆN CHO HỌC VIÊN --}}
                    @if (Auth::guard('web')->check())
                        @php
                            $cartCount = Auth::guard('web')->user()->cartItems()->count();
                        @endphp
                        <button type="button" @click.prevent="cartOpen = true"
                            class="relative p-2 text-gray-500 hover:text-blue-600 transition group">
                            <i class="fa-solid fa-cart-shopping text-xl"></i>
                            @if ($cartCount > 0)
                                <span
                                    class="absolute top-0 right-0 w-4 h-4 bg-red-500 text-white text-[10px] font-bold rounded-full flex items-center justify-center border-2 border-white shadow-sm group-hover:scale-110 transition">
                                    {{ $cartCount }}
                                </span>
                            @endif
                        </button>
                    @endif

                    {{-- <div class="relative" x-data="{ open: false }">
                        <button @click="open = !open" @click.outside="open = false"
                            class="flex items-center gap-2 px-3 py-2 rounded-xl hover:bg-gray-100 transition">

                            @if (App::getLocale() == 'vi')
                                <img src="https://flagcdn.com/w40/vn.png" class="w-6 rounded-sm shadow-sm">
                            @else
                                <img src="https://flagcdn.com/w40/gb.png" class="w-6 rounded-sm shadow-sm">
                            @endif

                            <i class="fa-solid fa-chevron-down text-xs text-gray-400"></i>
                        </button>

                        <div x-show="open" x-transition.origin.top.right
                            class="absolute right-0 mt-2 w-40 bg-white rounded-xl shadow-xl border border-gray-100 py-2 z-50"
                            style="display: none;">

                            <a href="{{ route('change-language', 'vi') }}"
                                class="flex items-center gap-3 px-4 py-3 hover:bg-blue-50 transition {{ App::getLocale() == 'vi' ? 'bg-blue-50 text-blue-600' : 'text-gray-700' }}">
                                <img src="https://flagcdn.com/w40/vn.png" class="w-5 rounded-sm">
                                <span class="text-sm font-bold">Tiếng Việt</span>
                            </a>

                            <a href="{{ route('change-language', 'en') }}"
                                class="flex items-center gap-3 px-4 py-3 hover:bg-blue-50 transition {{ App::getLocale() == 'en' ? 'bg-blue-50 text-blue-600' : 'text-gray-700' }}">
                                <img src="https://flagcdn.com/w40/gb.png" class="w-5 rounded-sm">
                                <span class="text-sm font-bold">English</span>
                            </a>
                        </div>
                    </div> --}}


                    {{-- 2. Thông báo - HIỆN CHO CẢ GV & HV --}}
                    @if (Auth::guard('web')->check() || Auth::guard('teacher')->check())
                        @php
                            $user = Auth::guard('teacher')->user() ?? Auth::guard('web')->user();
                            $unreadCount = $user ? $user->unread_count : 0;
                        @endphp
                        <button type="button" @click.prevent="notifyOpen = true"
                            class="relative p-2 text-gray-500 hover:text-blue-600 transition">
                            <i class="fa-solid fa-bell text-xl"></i>
                            @if ($unreadCount > 0)
                                <span
                                    class="absolute -top-0.5 -right-0.5 min-w-[18px] h-[18px] px-1 bg-red-500 rounded-full border border-white flex items-center justify-center text-white text-[10px] font-bold">
                                    {{ $unreadCount > 99 ? '99+' : $unreadCount }}
                                </span>
                            @endif
                        </button>
                    @endif
                </div>
                @php
                    // Xác định User hiện tại (Teacher hoặc Student)
                    $user = Auth::guard('teacher')->user() ?? Auth::guard('web')->user();

                    // Xác định Dashboard Route dựa trên vai trò
                    $dashboardRoute = '#';
                    if (Auth::guard('teacher')->check()) {
                        $dashboardRoute = route('teacher.index');
                    } elseif (Auth::guard('web')->check()) {
                        $dashboardRoute = route('student.index');
                    }
                @endphp
                {{-- Phần Auth User (Học viên/Giáo viên) --}}
                @include('layouts.partials.auth.header-auth', [
                    'user' => $user,
                    'dashboardRoute' => $dashboardRoute,
                ])
            </div>
        </div>

        @include('layouts.partials.auth.header-mobile-auth', [
            'user' => $user,
            'dashboardRoute' => $dashboardRoute,
        ])
    </header>

    @yield('content')

    @include('layouts.partials.footer.index')


    @guest
        @include('layouts.partials.auth.modals.login-modal')
        @include('layouts.partials.auth.modals.register-modal')
    @endguest

    @if (Auth::guard('web')->check())
        @include('vendor.cart.index')
    @endif

    {{-- NOTIFICATION SIDEBAR --}}
    @include('layouts.partials.notifications.sidebar')

    @if (request()->get('verified') == 1)
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)"
            class="fixed bottom-5 right-5 bg-green-600 text-white px-6 py-4 rounded-2xl shadow-lg z-[100]">
            <i class="fa-solid fa-check-circle mr-2"></i> Kích hoạt tài khoản thành công!
        </div>
    @endif
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script> {{-- Nếu web chưa có jQuery thì thêm dòng này --}}
    <!-- AOS Script -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({
            once: true, // Chỉ chạy animation 1 lần khi cuộn xuống
            offset: 100, // Kích hoạt sớm hơn 1 chút
            duration: 800, // Thời gian chạy hiệu ứng
            easing: 'ease-out-cubic',
        });
    </script>

    <script>
        function appManager() {
            return {
                mobileMenuOpen: false,
                showLogin: @json(session('openLogin', false)),
                showRegister: @json(session('openRegister', false)),
                cartOpen: @json(session('openCart'), false),
                notifyOpen: false,
                faqOpen: null,
                alertHeight: 0
            }
        }
    </script>

    <!-- Page Loader Logic -->
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const loader = document.getElementById('page-loader');

            // Ẩn loader khi trang đã tải xong
            if (loader) {
                loader.classList.add('loader-hidden');
                // Xóa hẳn khỏi DOM sau khi ẩn xong (optional, để tránh che click)
                setTimeout(() => {
                    loader.style.display = 'none';
                }, 500); // 500ms khớp với transition css
            }

            // Hiển thị loader khi click vào link nội bộ
            const links = document.querySelectorAll('a[href^="/"], a[href^="' + window.location.origin + '"]');
            links.forEach(link => {
                link.addEventListener('click', function(e) {
                    // Không hiện loader nếu mở tab mới hoặc là anchor link (#)
                    if (this.target === '_blank' || this.getAttribute('href').startsWith('#'))
                        return;

                    // Nếu link hợp lệ, hiện loader
                    if (loader) {
                        loader.style.display = 'flex';
                        // Một chút delay nhỏ để browser kịp render lại display flex trước khi xóa class hidden
                        setTimeout(() => {
                            loader.classList.remove('loader-hidden');
                        }, 10);
                    }
                });
            });
        });

        // Xử lý nút Back của trình duyệt (BfCache)
        window.addEventListener('pageshow', function(event) {
            const loader = document.getElementById('page-loader');
            if (event.persisted && loader) {
                loader.classList.add('loader-hidden');
            }
        });
    </script>

    @yield('scripts')
</body>

</html>
