<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    {{-- Favicon từ .env --}}
    <link rel="icon" href="{{ asset(env('APP_FAVICON', 'one2eng-favicon.ico')) }}" type="image/x-icon">
    <link rel="shortcut icon" href="{{ asset(env('APP_FAVICON', 'one2eng-favicon.ico')) }}" type="image/x-icon">
    <title>{{ $title ?? 'One2Eng Chat' }}</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    @livewireStyles
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100 h-screen overflow-hidden">

    {{ $slot }}

    @livewireScripts
</body>

</html>
