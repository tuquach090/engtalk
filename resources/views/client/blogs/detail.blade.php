@extends('layouts.app')

@section('title', $blog->meta_title ?? $blog->title)
@section('meta_desc',
    $blog->meta_desc ??
    'Nền tảng học tiếng Anh giao tiếp, luyện thi TOEIC/IELTS tốt nhất hiện
    nay.')
@section('styles')
    <style type="text/tailwindcss">
        @layer components {

            /* Style cho tiêu đề H2 - Có gạch xanh */
            .article-content h2 {
                @apply text-2xl font-bold text-gray-800 mt-8 mb-4 pl-4 border-l-4 border-blue-600;
            }

            /* Style cho tiêu đề H3 */
            .article-content h3 {
                @apply text-xl font-bold text-gray-800 mt-6 mb-3 pl-3 border-l-4 border-blue-400;
            }

            /* Style cho đoạn văn */
            .article-content p {
                @apply text-gray-600 leading-relaxed mb-4 text-justify text-base;
            }

            /* Chữ cái đầu tiên to (Dropcap) */
            .article-content>p:first-of-type::first-letter {
                @apply text-blue-600 font-bold float-left mr-2 leading-none;
                font-size: 3.5rem;
                margin-top: -8px;
            }

            /* Style cho trích dẫn (Blockquote) */
            .article-content blockquote {
                @apply bg-blue-50 border-l-0 p-6 rounded-xl text-blue-800 italic relative my-6 text-center border border-blue-100;
            }

            /* Dấu ngoặc kép trang trí */
            .article-content blockquote::before {
                content: '"';
                @apply text-4xl text-blue-200 absolute top-2 left-4 font-serif;
            }

            /* Style cho ảnh */
            .article-content img {
                @apply w-full h-auto rounded-xl shadow-sm my-6 object-cover;
            }

            /* Style cho danh sách */
            .article-content ul {
                @apply list-disc list-inside ml-4 mb-4 space-y-2 text-gray-700;
            }

            .toc-link.active {
                @apply text-blue-700 font-bold bg-blue-50;
            }
        }
    </style>
@endsection

@section('content')
    <main class="pt-6 md:pt-10 pb-20" x-data="{ showMobileToc: false }">

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mb-6 md:mb-8">
            <nav class="flex text-sm font-medium text-gray-500 overflow-hidden whitespace-nowrap text-ellipsis">
                <a href="{{ route('home') }}" class="hover:text-blue-600">Trang chủ</a>
                <span class="mx-2">/</span>
                <a href="{{ route('blog') }}" class="hover:text-blue-600">Tin tức</a>
                <span class="mx-2">/</span>
                <span class="text-gray-900 truncate">{{ $blog->name }}</span>
            </nav>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8"">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12">

                <article class="lg:col-span-8">

                    <header class="mb-8">
                        <span
                            class="text-blue-600 font-bold text-xs md:text-sm uppercase tracking-wider bg-blue-50 px-3 py-1 rounded-full">
                            {{ $blog->categories->take(1)->first()->name ?? 'Tin tức' }}
                        </span>
                        <h1 class="text-2xl md:text-4xl lg:text-5xl font-extrabold text-gray-900 mt-4 mb-6 leading-tight">
                            {{ $blog->name }}
                        </h1>

                        <div class="flex items-center gap-4 mb-6">
                            <img src="{{ $blog->author->avatar_url }}" alt="{{ $blog->author->name }}"
                                class="w-12 h-12 rounded-full object-cover shadow-sm border border-gray-100">

                            <div class="flex flex-col">
                                {{-- Tên + Role --}}
                                <div class="flex items-center gap-2">
                                    <h4 class="font-bold text-gray-900 text-base">{{ $blog->author->name }}</h4>

                                    {{-- Badge Role --}}
                                    @if ($role = $blog->author->roles->first())
                                        <span
                                            class="px-2 py-0.5 rounded-md bg-blue-50 text-blue-600 text-[10px] font-bold uppercase tracking-wide">
                                            {{ $role->name }}
                                        </span>
                                    @endif
                                </div>

                                {{-- Meta Dates (Dùng Flex để xếp hàng ngang) --}}
                                <div class="flex items-center gap-3 text-sm text-gray-500 mt-0.5">
                                    <span class="flex items-center gap-1.5" title="Ngày đăng">
                                        <i class="fa-regular fa-calendar text-gray-400 text-xs"></i>
                                        {{ $blog->created_at->format('d/m/Y') }}
                                    </span>

                                    {{-- Chỉ hiện cập nhật nếu ngày update > ngày create --}}
                                    @if ($blog->updated_at->gt($blog->created_at))
                                        <span class="w-1 h-1 rounded-full bg-gray-300"></span> {{-- Dấu chấm ngăn cách --}}
                                        <span class="flex items-center gap-1.5 text-blue-500 italic"
                                            title="Cập nhật lần cuối">
                                            <i class="fa-solid fa-rotate-right text-xs"></i>
                                            {{ $blog->updated_at->diffForHumans() }}
                                        </span>
                                    @endif
                                </div>


                            </div>
                            {{-- <div class="ml-auto flex gap-2">
                                <a href="#" target="_blank"
                                    class="w-8 h-8 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center hover:bg-blue-600 hover:text-white transition shadow-sm">
                                    <i class="fa-brands fa-facebook-f"></i>
                                </a>

                                <a href="#" target="_blank"
                                    class="w-8 h-8 rounded-full bg-blue-100 flex items-center justify-center hover:bg-blue-600 transition shadow-sm group">
                                    <img src="https://upload.wikimedia.org/wikipedia/commons/9/91/Icon_of_Zalo.svg"
                                        class="w-4 h-4 group-hover:brightness-0 group-hover:invert transition"
                                        alt="Zalo">
                                </a>
                            </div> --}}
                        </div>
                    </header>

                    <div class="article-content prose max-w-none article-content" id="article-content">
                        {!! $blog->getParsedContentAttribute() !!}
                    </div>
                    <div class="flex flex-wrap gap-2 mt-12 pt-8 border-t border-gray-100">
                    </div>
                    <div class="bg-gray-50 p-6 rounded-xl mt-10 flex items-start gap-4">
                        <img src="{{ $blog->author->avatar_url }}" class="w-16 h-16 rounded-full border-2 border-white"
                            alt="{{ $blog->author->name }}">
                        <div>
                            <h4 class="font-bold text-gray-900 text-lg">{{ $blog->author->name }}</h4>
                            <p class="text-sm text-blue-600 mb-2">{{ $blog->author->roles->take(1)->first()->name }}</p>
                            <p class="text-sm text-gray-600">
                                {{ $blog->author->profile->about }}</p>
                        </div>
                    </div>
                </article>


                <aside class="lg:col-span-4 space-y-8">
                    <div
                        class="hidden lg:block bg-white border border-gray-100 rounded-xl p-6 shadow-sm sticky top-24 z-10">
                        <h3 class="font-bold text-lg text-gray-900 mb-4 flex items-center gap-2">
                            <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4 6h16M4 12h16M4 18h7"></path>
                            </svg>
                            Mục lục
                        </h3>
                        <ul id="toc-list"
                            class="space-y-1 text-sm text-gray-600 custom-scrollbar max-h-[60vh] overflow-y-auto pr-2">
                        </ul>
                    </div>

                    @guest
                        <div class="bg-blue-600 rounded-xl p-6 text-white text-center shadow-lg shadow-blue-200">
                            <div class="mb-4 flex justify-center">
                                <div
                                    class="w-12 h-12 bg-white/20 rounded-full flex items-center justify-center backdrop-blur-sm">
                                    <i class="fa-solid fa-graduation-cap text-2xl text-white"></i>
                                </div>
                            </div>
                            <h3 class="font-bold text-xl mb-2">Chinh phục IELTS?</h3>
                            <p class="text-blue-100 text-sm mb-6">Đăng ký ngay để nhận lộ trình học tập cá nhân hóa.</p>
                            <button @click="showRegister = true"
                                class="block w-full py-3 bg-white text-blue-600 rounded-xl font-bold hover:bg-blue-50 transition active:scale-95 flex items-center justify-center gap-2">
                                <i class="fa-solid fa-pen-to-square"></i> Đăng ký tư vấn
                            </button>
                        </div>
                    @endguest


                    <div>
                        <div class="flex items-center gap-2 mb-4">
                            <div class="w-1 h-6 bg-red-600"></div>
                            <h3 class="font-bold text-lg uppercase">Bài viết nổi bật</h3>
                        </div>
                        <div class="space-y-4">
                            @foreach ($hotBlogs as $hot)
                                <a href="{{ route('blog.detail', $hot->slug) }}" class="flex gap-4 group">
                                    <div class="w-24 h-24 flex-shrink-0 overflow-hidden rounded-lg">
                                        <img src="{{ $hot->thumb }}"
                                            class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                                    </div>
                                    <div>
                                        <h4
                                            class="font-bold text-sm text-gray-900 group-hover:text-blue-600 line-clamp-2 mb-1">
                                            {{ $hot->name }}</h4>
                                        <span class="text-xs text-gray-400">{{ $hot->created_at->diffForHumans() }}</span>
                                    </div>
                                </a>
                            @endforeach

                        </div>
                    </div>

                </aside>
            </div>
        </div>

        @if ($relatedBlogs->isNotEmpty())
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-20 pt-10 border-t border-gray-200">
                <div class="flex items-center gap-3 mb-8">
                    <div class="w-1.5 h-8 bg-blue-600"></div>
                    <h2 class="text-2xl font-black text-gray-900 uppercase">Có thể bạn quan tâm</h2>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    @foreach ($relatedBlogs as $related)
                        <div class="group cursor-pointer">
                            <a href="{{ route('blog.detail', $related->slug) }}">
                                <div class="overflow-hidden rounded-lg mb-3 h-40 shadow-sm">
                                    <img src="{{ $related->thumb }}"
                                        class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                                </div>

                                <h4
                                    class="font-bold text-base leading-snug text-gray-900 group-hover:text-blue-600 transition line-clamp-2">
                                    {{ $related->name }}
                                </h4>
                            </a>
                        </div>
                    @endforeach


                </div>
            </div>
        @endif

        {{-- ========================================== --}}
        {{-- MOBILE FLOATING TOC (Chỉ hiện trên Mobile) --}}
        {{-- ========================================== --}}

        {{-- 1. Nút kích hoạt nổi ở góc --}}
        <button @click="showMobileToc = true"
            class="lg:hidden fixed bottom-6 right-6 w-14 h-14 bg-blue-600 text-white rounded-full shadow-xl flex items-center justify-center z-40 hover:bg-blue-700 active:scale-95 transition">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7"></path>
            </svg>
        </button>

        {{-- 2. Drawer / Off-canvas Menu --}}
        <div x-show="showMobileToc" style="display: none;" class="fixed inset-0 z-50 lg:hidden"
            x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0">

            {{-- Backdrop tối màu --}}
            <div class="absolute inset-0 bg-black/50 backdrop-blur-sm" @click="showMobileToc = false"></div>

            {{-- Panel nội dung trượt từ dưới lên --}}
            <div class="absolute bottom-0 left-0 right-0 bg-white rounded-t-2xl max-h-[70vh] flex flex-col shadow-2xl"
                x-transition:enter="transition ease-out duration-300 transform"
                x-transition:enter-start="translate-y-full" x-transition:enter-end="translate-y-0"
                x-transition:leave="transition ease-in duration-200 transform" x-transition:leave-start="translate-y-0"
                x-transition:leave-end="translate-y-full">

                <div class="p-4 border-b border-gray-100 flex items-center justify-between">
                    <h3 class="font-bold text-lg text-gray-900">Mục lục bài viết</h3>
                    <button @click="showMobileToc = false" class="text-gray-400 hover:text-gray-600">
                        <i class="fa-solid fa-xmark text-xl"></i>
                    </button>
                </div>

                <div class="p-4 overflow-y-auto custom-scrollbar">
                    {{-- Container này sẽ được JS copy nội dung từ #toc-list vào --}}
                    <ul id="mobile-toc-list" class="space-y-3 text-sm text-gray-600"></ul>
                </div>
            </div>
        </div>

    </main>
@endsection

@section('scripts')

    <script>
        $(document).ready(function() {
            let $content = $('#article-content');
            let $tocList = $('#toc-list');
            let $container = $('#toc-container');
            let $headers = $content.find('h2');

            // --- 1. LOGIC TẠO MỤC LỤC ---
            if ($headers.length === 0) {
                // Ẩn sidebar box desktop
                $container?.hide();
                // Ẩn nút mobile
                $('.fixed.bottom-6.right-6').hide();
                return;
            }

            $headers.each(function(index) {
                let $h2 = $(this);
                let text = $h2.text();
                let id = $h2.attr('id') || 'section-' + index;
                $h2.attr('id', id);
                let html = `
            <li>
                <a href="#${id}" class="hover:text-blue-600 flex gap-2 toc-link" data-target="${id}">
                    <span class="toc-text">${text}</span>
                </a>
            </li>
        `;
                $tocList.append(html);
            });
            // --- 2. COPY SANG MOBILE DRAWER ---
            $('#mobile-toc-list').html($tocList.html());


            // --- 3. SỰ KIỆN CLICK (Xử lý chung cho cả Desktop và Mobile) ---
            $(document).on('click', '.toc-link', function(e) {
                e.preventDefault();
                let targetId = $(this).data('target');
                let $target = $('#' + targetId);

                let backdrop = document.querySelector('[x-show="showMobileToc"] .absolute.inset-0');
                if (backdrop && window.getComputedStyle(backdrop).display !== 'none') {
                    backdrop.click();
                }

                if ($target.length) {
                    $('html, body').animate({
                        scrollTop: $target.offset().top - 100
                    }, 500);
                    history.pushState(null, null, '#' + targetId);

                    // Active state
                    $('.toc-link').removeClass('active');
                    $('.toc-link[data-target="' + targetId + '"]').addClass('active');
                }
            });

            // 4. Scroll Spy (Tự động highlight khi cuộn)
            $(window).on('scroll', function() {
                let scrollPos = $(window).scrollTop() + 100;
                $headers.each(function() {
                    let id = $(this).attr('id');
                    let refElement = $(this);
                    if (refElement.position().top <= scrollPos && refElement.position().top +
                        refElement.height() > scrollPos) {
                        $('.toc-link').removeClass('active');
                        $('.toc-link[data-target="' + id + '"]').addClass('active');
                    }
                });
            });
        });
    </script>
@endsection
