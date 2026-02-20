@extends('layouts.admin')

@section('title', 'Thư viện Media')

@section('styles')
    <style>
        /* Tùy chỉnh iframe LFM để hiển thị đẹp trong Admin Panel */
        .lfm-iframe {
            width: 100%;
            height: 80vh;
            border: none;
            border-radius: 1.5rem;
            /* rounded-3xl */
            background: #fff;
        }

        /* Video Card Hover Effect */
        .video-card:hover .play-icon {
            transform: scale(1.1);
            background-color: #2563eb;
            /* blue-600 */
            color: white;
        }
    </style>
@endsection

@section('content')
    <div x-data="{ activeTab: 'images' }">

        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6">
            <div>
                <h2 class="text-2xl font-black text-gray-800">Thư viện Media</h2>
                <p class="text-gray-500 text-sm mt-1">Quản lý tài nguyên hệ thống (Ảnh & Video bài giảng)</p>
            </div>

            <div class="bg-white p-1 rounded-xl border border-gray-200 inline-flex shadow-sm">
                <button @click="activeTab = 'images'"
                    :class="activeTab === 'images' ? 'bg-blue-50 text-blue-700 shadow-sm ring-1 ring-blue-200' :
                        'text-gray-500 hover:text-gray-700 hover:bg-gray-50'"
                    class="px-4 py-2 rounded-lg text-sm font-bold transition flex items-center gap-2">
                    <i class="fa-regular fa-images"></i> Hình ảnh
                </button>
                <button @click="activeTab = 'files'"
                    :class="activeTab === 'files' ? 'bg-blue-50 text-blue-700 shadow-sm ring-1 ring-blue-200' :
                        'text-gray-500 hover:text-gray-700 hover:bg-gray-50'"
                    class="px-4 py-2 rounded-lg text-sm font-bold transition flex items-center gap-2">
                    <i class="fa-solid fa-film"></i> Video & Tài liệu
                </button>
            </div>
        </div>

        <div x-show="activeTab === 'images'" x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 translate-y-1">
            <div class="bg-white p-2 rounded-[1.5rem] shadow-sm border border-gray-100">
                <iframe src="/laravel-filemanager?type=Images" class="lfm-iframe" loading="lazy"></iframe>
            </div>
        </div>

        <div x-show="activeTab === 'files'" x-cloak x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 translate-y-1">
            <div class="bg-white p-2 rounded-[1.5rem] shadow-sm border border-gray-100">
                <iframe src="/laravel-filemanager?type=File" class="lfm-iframe" loading="lazy"></iframe>
            </div>
        </div>

    </div>
@endsection
