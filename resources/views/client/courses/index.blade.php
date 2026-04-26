@extends('layouts.app')

@section('title', 'Hệ Thống Khóa Học | One2Eng Education')

@section('styles')
    <style>
        /* Hiệu ứng Hover đặc biệt cho Course Card */
        .course-card {
            transition: all 0.5s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .course-card:hover {
            transform: translateY(-12px);
            box-shadow: 0 30px 60px -15px rgba(37, 99, 235, 0.15);
        }

        /* Ẩn thanh cuộn cho Filter */
        .hide-scrollbar::-webkit-scrollbar {
            display: none;
        }

        .hide-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }

        /* Animation cho badge Hot */
        .badge-glow {
            animation: badge-pulse 2s infinite;
        }

        @keyframes badge-pulse {
            0% {
                box-shadow: 0 0 0 0 rgba(239, 68, 68, 0.4);
            }

            70% {
                box-shadow: 0 0 0 10px rgba(239, 68, 68, 0);
            }

            100% {
                box-shadow: 0 0 0 0 rgba(239, 68, 68, 0);
            }
        }
    </style>
@endsection

@section('content')

    <section class="pt-32 pb-12 bg-gradient-to-b from-blue-50/50 to-white overflow-hidden">
        <div class="max-w-7xl mx-auto px-4">
            <div class="text-center max-w-3xl mx-auto mb-12">
                <h1 class="text-4xl md:text-5xl font-black text-gray-900 mb-6 leading-tight" data-aos="fade-down">
                    Hệ thống khóa học <br>
                    <span class="text-blue-600">chuẩn quốc tế</span>
                </h1>
                <p class="text-gray-500 text-lg" data-aos="fade-up" data-aos-delay="100">
                    Lộ trình học tập được cá nhân hóa giúp bạn bứt phá ngôn ngữ chỉ sau 3 tháng học tập tại One2Eng.
                </p>
            </div>

            <div class="max-w-2xl mx-auto mb-16" data-aos="zoom-in" data-aos-delay="200">
                <form action="{{ route('courses') }}" method="GET" class="relative group">
                    @if (request('category'))
                        <input type="hidden" name="category" value="{{ request('category') }}">
                    @endif

                    <div class="absolute inset-y-0 left-0 pl-6 flex items-center pointer-events-none">
                        <i
                            class="fa-solid fa-magnifying-glass text-gray-400 group-focus-within:text-blue-600 transition-colors"></i>
                    </div>
                    <input type="text" name="search" value="{{ request('search') }}"
                        class="block w-full pl-14 pr-36 py-5 rounded-2xl bg-white border-2 border-transparent shadow-2xl shadow-blue-100 focus:border-blue-500 transition-all text-lg outline-none"
                        placeholder="Tìm khóa học bạn quan tâm...">
                    <button type="submit"
                        class="absolute right-2 top-2 bottom-2 bg-blue-600 text-white px-8 rounded-xl font-bold hover:bg-gray-900 transition-all shadow-lg active:scale-95">
                        Tìm kiếm
                    </button>
                </form>
            </div>

            <div class="flex flex-wrap overflow-x-auto hide-scrollbar justify-start md:justify-center gap-3 pb-4"
                data-aos="fade-up" data-aos-delay="300">
                @php
                    $currentFilter = request('category', 'all');
                @endphp
                <a href="{{ route('courses', ['search' => request('search')]) }}"
                    class="px-6 py-3 rounded-xl font-bold transition-all text-sm whitespace-nowrap border-2 
                    {{ $currentFilter == 'all'
                        ? 'bg-blue-600 border-blue-600 text-white shadow-lg shadow-blue-200'
                        : 'bg-white border-gray-100 text-gray-500 hover:border-blue-400 hover:text-blue-600' }}">
                    Tất cả
                </a>

                @foreach ($categories as $category)
                    <a href="{{ route('courses', array_merge(request()->only('search'), ['category' => $category->slug])) }}"
                        class="px-6 py-3 rounded-xl font-bold transition-all text-sm whitespace-nowrap border-2 
                        {{ $currentFilter == $category->slug
                            ? 'bg-blue-600 border-blue-600 text-white shadow-lg shadow-blue-200'
                            : 'bg-white border-gray-100 text-gray-500 hover:border-blue-400 hover:text-blue-600' }}">
                        {{ Str::upper($category->name) }}
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 mb-20">
            @foreach ($courses as $key => $course)
                <div class="course-card bg-white rounded-[2.5rem] p-5 border border-gray-100 group shadow-sm"
                    data-aos="fade-up" data-aos-delay="{{ ($key % 3) * 100 }}">

                    <div class="relative h-56 rounded-[2rem] overflow-hidden mb-6">
                        <img src="{{ $course->thumb }}"
                            class="w-full h-full object-cover group-hover:scale-110 group-hover:rotate-1 transition duration-700">

                        <div class="absolute top-4 left-4 flex gap-2">
                            @if ($course->featured_level == $levels['LEVEL_HOT'])
                                <span
                                    class="bg-red-500 text-white px-3 py-1 rounded-lg text-[10px] font-black uppercase badge-glow">Hot</span>
                            @elseif($course->featured_level == $levels['LEVEL_NEW'])
                                <span
                                    class="bg-blue-600 text-white px-3 py-1 rounded-lg text-[10px] font-black uppercase">New</span>
                            @endif
                        </div>
                    </div>

                    <div class="px-2">
                        <div class="flex items-center gap-2 mb-3 text-blue-600">
                            <i class="fa-solid fa-layer-group text-xs"></i>
                            <span
                                class="text-[10px] font-black uppercase tracking-widest">{{ $course->categories ? ($course->categories->first() ? $course->categories->first()->name : '') : '' }}</span>
                        </div>

                        <h3 class="text-xl font-black text-gray-900 mb-3 group-hover:text-blue-600 transition-colors">
                            {{ $course->name }}</h3>

                        <p class="text-gray-500 text-sm mb-6 line-clamp-2">{{ $course->desc }}</p>

                        <div class="flex items-center justify-between mb-6 bg-gray-50 p-4 rounded-2xl">
                            <div class="text-center">
                                <p class="text-[10px] font-bold text-gray-400 uppercase mb-1">Thời lượng</p>
                                <p class="text-sm font-black text-gray-700">{{ $course->total_sessions }} Buổi</p>
                            </div>
                            <div class="w-px h-8 bg-gray-200"></div>
                            <div class="text-center">
                                <p class="text-[10px] font-bold text-gray-400 uppercase mb-1">Đánh giá</p>
                                <p class="text-sm font-black text-gray-700"><i
                                        class="fa-solid fa-star text-yellow-400 mr-1"></i>4.9</p>
                            </div>
                        </div>

                        <div class="flex items-center justify-between pt-2">
                            <div>
                                @if ($course->discount_type)
                                    <p class="text-[10px] text-gray-400 line-through font-bold mb-0.5">
                                        {{ number_format($course->price, 0, ',', '.') }}đ
                                    </p>
                                @endif
                                <p class="text-2xl font-black text-gray-900">
                                    {{ number_format($course->discount_type ? $course->sale_price : $course->price, 0, ',', '.') }}đ
                                </p>

                            </div>
                            <a href="{{ route('courses.detail', $course->slug) }}"
                                class="w-14 h-14 bg-gray-900 rounded-2xl flex items-center justify-center text-white hover:bg-blue-600 transition-all duration-300 shadow-xl group-hover:shadow-blue-200 group-hover:rotate-12">
                                <i class="fa-solid fa-arrow-right-long text-xl"></i>
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="flex justify-center items-center gap-2" data-aos="fade-up">
            {{ $courses->links() }}
        </div>
    </main>

    @guest
        <section class="py-24 overflow-hidden">
            <div class="max-w-7xl mx-auto px-4">
                <div class="bg-blue-600 rounded-[3.5rem] p-10 md:p-20 relative shadow-2xl shadow-blue-200"
                    data-aos="zoom-in-up">

                    {{-- Background Effects --}}
                    <div
                        class="absolute top-0 right-0 w-80 h-80 bg-white/10 rounded-full blur-3xl -translate-y-1/2 translate-x-1/2">
                    </div>
                    <div
                        class="absolute bottom-0 left-0 w-80 h-80 bg-black/10 rounded-full blur-3xl translate-y-1/2 -translate-x-1/2">
                    </div>

                    <div class="relative z-10 flex flex-col lg:flex-row items-center justify-between gap-12">
                        {{-- Text Content --}}
                        <div class="text-white text-center lg:text-left max-w-xl">
                            <h2 class="text-4xl md:text-6xl font-black mb-6 italic leading-tight" data-aos="fade-right"
                                data-aos-delay="200">Bắt đầu ngay <br> hôm nay!</h2>
                            <p class="text-blue-100 text-lg opacity-90" data-aos="fade-right" data-aos-delay="300">
                                Nhận bài kiểm tra trình độ và tư vấn lộ trình học tập miễn phí trị giá 500k.
                            </p>
                        </div>

                        {{-- Button CTA --}}
                        <div class="w-full max-w-md flex justify-center lg:justify-end" data-aos="fade-left"
                            data-aos-delay="400">
                            <button type="button" @click="showRegister = true"
                                class="group bg-white text-blue-600 font-black text-lg px-10 py-5 rounded-2xl shadow-2xl hover:bg-gray-900 hover:text-white transition-all transform hover:scale-105 active:scale-95 flex items-center gap-3">
                                <span class="tracking-wider uppercase">Đăng ký tư vấn</span>
                                <i class="fa-solid fa-arrow-right group-hover:translate-x-1 transition-transform"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @endguest

@endsection
