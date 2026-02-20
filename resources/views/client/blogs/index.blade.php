@extends('layouts.app')

{{-- 1. Sửa Title động trên tab trình duyệt --}}
@section('title', isset($currentCategory) ? $currentCategory->name . ' | EngTalk' : 'Blog & News | EngTalk')

@section('content')
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-10 pb-20">

        {{-- 2. HEADER: Đổi tiêu đề dựa theo trang đang xem --}}
        <div class="flex items-center gap-3 mb-8 border-b border-gray-200 pb-4">
            <div class="w-1.5 h-8 bg-red-600"></div>
            <h1 class="text-3xl font-extrabold text-gray-900 uppercase tracking-tight">
                @if (isset($currentCategory))
                    Danh mục: <span class="text-blue-600">{{ $currentCategory->name }}</span>
                @else
                    Tin Mới Nhất
                @endif
            </h1>
        </div>

        {{-- 3. LOGIC HIỂN THỊ: Chỉ hiện Hot & Highlight ở trang chủ (Index), ẩn đi ở trang Category --}}
        @if (!isset($currentCategory))
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-12">
                @php $subHotItem = ''; @endphp
                @forelse ($hotBlogs as $key => $hot)
                    @if ($key == 0)
                        <div class="lg:col-span-2 group cursor-pointer">
                            <div class="overflow-hidden rounded-lg mb-4 shadow-sm relative">
                                <a href="{{ route('blog.detail', $hot->slug) }}">
                                    <img src="{{ $hot->thumb }}"
                                        class="w-full h-[300px] md:h-[450px] object-cover group-hover:scale-105 transition duration-700 ease-in-out"
                                        alt="Main News">
                                </a>
                                <span
                                    class="absolute top-4 left-4 bg-red-600 text-white text-xs font-bold px-3 py-1 rounded shadow-sm uppercase">Nổi
                                    bật</span>
                            </div>
                            <div class="flex items-center gap-3 mb-3 text-sm text-gray-500 font-medium">
                                {{-- Link Category --}}
                                <a href="{{ route('blog.category', $hot->categories->first()->slug) }}"
                                    class="text-blue-600 font-bold uppercase hover:underline">
                                    {{ $hot->categories->take(1)->first()->name }}
                                </a>
                                <span>•</span>
                                <span>{{ $hot->created_at->format('d/m/Y') }}</span>
                            </div>
                            <h2
                                class="text-2xl md:text-4xl font-extrabold text-gray-900 leading-tight mb-4 group-hover:text-blue-600 transition">
                                <a href="{{ route('blog.detail', $hot->slug) }}">{{ $hot->name }}</a>
                            </h2>
                            <p class="text-gray-600 text-base md:text-lg leading-relaxed line-clamp-3">
                                {{ $hot->desc }}
                            </p>
                        </div>
                    @else
                        @php
                            $detailUrl = route('blog.detail', $hot->slug);
                            $subHotItem .= "
                        <a href=\"{$detailUrl}\">
                            <div class=\"group cursor-pointer flex-1 flex flex-col\">
                                <div class=\"overflow-hidden rounded-lg mb-3 shadow-sm h-48 md:h-auto flex-shrink-0 relative\">
                                <img src=\"{$hot->thumb}\"
                                    class=\"w-full h-full object-cover group-hover:scale-105 transition duration-500\">
                                </div>
                                <h3 class=\"font-bold text-xl leading-snug text-gray-900 group-hover:text-blue-600 transition\">
                                {$hot->name}
                                </h3>
                            </div>
                        </a>";
                        @endphp
                    @endif
                @empty
                @endforelse
                <div class="flex flex-col gap-8 h-full">
                    {!! $subHotItem !!}
                </div>
            </div>

            <div class="border-t-2 border-gray-100 pt-10 mb-16">
                <div class="flex items-center justify-between mb-8">
                    <h2 class="text-2xl font-black text-gray-900 uppercase italic">Top Bài Viết</h2>
                    <div class="h-px bg-gray-200 flex-1 mx-6 hidden md:block"></div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    @foreach ($highlightBlogs as $highlight)
                        <div class="group cursor-pointer">
                            <a href="{{ route('blog.detail', $highlight->slug) }}">
                                <div class="overflow-hidden rounded-lg mb-3 h-40 shadow-sm">
                                    <img src="{{ $highlight->thumb }}"
                                        class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                                </div>
                                <div class="text-xs text-blue-600 font-bold mb-1 uppercase">
                                    {{ $highlight->categories->take(1)->first()->name }}
                                </div>
                                <h4
                                    class="font-bold text-base leading-snug text-gray-900 group-hover:text-blue-600 transition line-clamp-2">
                                    {{ $highlight->name }}
                                </h4>
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
        {{-- END LOGIC ẨN HOT/HIGHLIGHT --}}


        {{-- 4. PHẦN DANH SÁCH CHÍNH (Hiện ở cả 2 trang) --}}
        <div class="grid grid-cols-1 lg:grid-cols-4 gap-12 border-t border-gray-200 pt-16">

            <div class="lg:col-span-3 space-y-12">
                <h2 class="text-xl font-black text-gray-900 uppercase tracking-widest mb-8">
                    @if (isset($currentCategory))
                        Bài viết thuộc: {{ $currentCategory->name }}
                    @else
                        Tất cả bài viết
                    @endif
                </h2>

                @forelse ($blogs as $blog)
                    <article class="flex flex-col md:flex-row gap-6 group cursor-pointer border-b border-gray-100 pb-12">
                        <div class="md:w-1/3 h-52 overflow-hidden rounded-lg flex-shrink-0 shadow-sm">
                            <a href="{{ route('blog.detail', $blog->slug) }}">
                                <img src="{{ $blog->thumb }}"
                                    class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                            </a>
                        </div>
                        <div class="flex-1">
                            <div class="flex items-center gap-2 text-xs font-bold text-blue-600 mb-2 uppercase">
                                {{-- Gắn link vào badge category --}}
                                @if ($blog->categories->isNotEmpty())
                                    <a href="{{ route('blog.category', $blog->categories->first()->slug) }}"
                                        class="hover:underline">
                                        {{ $blog->categories->first()->name }}
                                    </a>
                                @endif

                                <span class="text-gray-300">•</span>
                                <span class="text-gray-400">{{ $blog->updated_at->diffForHumans() }}</span>
                            </div>

                            <h3
                                class="text-xl md:text-2xl font-bold text-gray-900 mb-3 group-hover:text-blue-600 transition">
                                <a href="{{ route('blog.detail', $blog->slug) }}"> {{ $blog->name }} </a>
                            </h3>
                            <p class="text-gray-500 text-sm md:text-base line-clamp-3 mb-4 leading-relaxed">
                                {{ $blog->desc }}
                            </p>
                            <div class="text-xs text-gray-400 font-bold uppercase tracking-wider">
                                Bởi {{ $blog->author->name ?? 'Admin' }} — {{ $blog->created_at->format('d/m/Y') }}
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="text-center py-10 text-gray-500">
                        Chưa có bài viết nào trong danh mục này.
                    </div>
                @endforelse

                {{-- Pagination (Giữ nguyên custom view) --}}
                <div class="mt-10">
                    {{ $blogs->links('vendor.pagination.client') }}
                </div>
            </div>

            {{-- SIDEBAR --}}
            <aside class="lg:col-span-1 space-y-10">
                {{-- Top Views --}}
                <div class="bg-gray-50 p-6 rounded-lg">
                    <h3 class="text-sm font-black uppercase tracking-widest text-gray-900 mb-6 flex items-center gap-2">
                        <span class="w-1 h-4 bg-red-600"></span> Đọc nhiều nhất
                    </h3>
                    <div class="space-y-6">
                        @foreach ($topViewedBlogs as $key => $topView)
                            <div class="flex gap-4 group cursor-pointer">
                                <span
                                    class="text-2xl font-black text-gray-200 group-hover:text-blue-600 transition">0{{ $key + 1 }}</span>
                                <h4
                                    class="text-sm font-bold text-gray-800 leading-snug group-hover:text-blue-600 transition line-clamp-2">
                                    <a href="{{ route('blog.detail', $topView->slug) }}"> {{ $topView->name }} </a>
                                </h4>
                            </div>
                        @endforeach
                    </div>
                </div>

                @guest
                    <div class="bg-blue-600 rounded-lg p-6 text-white text-center">
                        <h3 class="font-bold text-lg mb-2">Học Thử Miễn Phí!</h3>
                        <p class="text-sm text-blue-100 mb-4">Nhận bài test trình độ và tư vấn lộ trình 1:1 cùng chuyên gia.
                        </p>
                        <button @Click="showRegister=true"
                            class="w-full py-3 bg-white text-blue-600 font-bold rounded hover:bg-blue-50 transition uppercase text-xs">Đăng
                            ký ngay</button>
                    </div>
                @endguest

                {{-- 5. DANH MỤC: Đã sửa lại Route chuẩn --}}
                <div>
                    <h3 class="text-sm font-black uppercase tracking-widest text-gray-900 mb-4">Danh mục</h3>
                    <ul class="space-y-2">
                        @foreach ($categories as $cat)
                            <li>
                                {{-- QUAN TRỌNG: Sửa route detail -> category --}}
                                <a href="{{ route('blog.category', $cat->slug) }}"
                                    class="text-gray-600 hover:text-blue-600 text-sm flex justify-between {{ isset($currentCategory) && $currentCategory->id == $cat->id ? 'text-blue-600 font-bold' : '' }}">
                                    <span>{{ $cat->name }}</span>
                                    <span class="text-gray-300">({{ $cat->blogs_count }})</span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </aside>
        </div>

    </main>
@endsection
