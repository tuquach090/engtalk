<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    {{-- Favicon --}}
    <link rel="icon" href="{{ asset(env('APP_FAVICON', 'one2eng-favicon.ico')) }}" type="image/x-icon">
    <link rel="shortcut icon" href="{{ asset(env('APP_FAVICON', 'one2eng-favicon.ico')) }}" type="image/x-icon">

    <title>@yield('title')</title>
    {{-- Import Tailwind CSS (Nếu project bạn có rồi thì bỏ dòng này) --}}
    <script src="https://cdn.tailwindcss.com"></script>
    {{-- Import FontAwesome để lấy icon --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        /* Hiệu ứng Glassmorphism (Kính mờ) */
        .glass {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.15);
        }

        body {
            /* Background Gradient nhẹ nhàng */
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
        }
    </style>
</head>

<body class="h-screen w-full flex items-center justify-center overflow-hidden">

    <div class="glass rounded-2xl p-8 md:p-12 max-w-lg w-full text-center relative mx-4">

        {{-- Vòng tròn trang trí background --}}
        <div
            class="absolute top-0 left-0 -mt-10 -ml-10 w-32 h-32 bg-blue-400 rounded-full mix-blend-multiply filter blur-xl opacity-30 animate-blob">
        </div>
        <div
            class="absolute bottom-0 right-0 -mb-10 -mr-10 w-32 h-32 bg-purple-400 rounded-full mix-blend-multiply filter blur-xl opacity-30 animate-blob animation-delay-2000">
        </div>

        {{-- Icon Lỗi --}}
        <div class="mb-6">
            <span
                class="inline-flex items-center justify-center w-20 h-20 rounded-full bg-red-50 text-red-500 text-4xl shadow-sm">
                @yield('icon')
            </span>
        </div>

        {{-- Mã lỗi (403, 404...) --}}
        <h1 class="text-6xl font-extrabold text-gray-800 mb-2 tracking-tighter">
            @yield('code')
        </h1>

        {{-- Tiêu đề ngắn --}}
        <h2 class="text-2xl font-bold text-gray-700 mb-4">
            @yield('title')
        </h2>

        {{-- Nội dung chi tiết lỗi --}}
        <p class="text-gray-500 mb-8 leading-relaxed">
            @yield('message')
        </p>

        {{-- Các nút bấm --}}
        <div class="flex flex-col md:flex-row gap-3 justify-center">
            @section('buttons')
                {{-- nút mặc định cho 404, 403, 500 --}}
                <button onclick="history.back()"
                    class="px-6 py-2.5 rounded-lg border border-gray-300 text-gray-700 hover:bg-gray-50 transition font-medium">
                    <i class="fa-solid fa-arrow-left mr-2"></i> Quay lại
                </button>

                <a href="{{ url('/') }}"
                    class="px-6 py-2.5 rounded-lg bg-blue-600 text-white hover:bg-blue-700 transition font-medium shadow-lg shadow-blue-500/30">
                    <i class="fa-solid fa-house mr-2"></i> Về trang chủ
                </a>
            @show
        </div>
    </div>

</body>

</html>
