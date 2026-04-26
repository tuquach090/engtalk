@extends('layouts.app')
@section('title', 'Đội Ngũ Giáo Viên | One2Eng - Chuyên Gia Bản Ngữ & Việt Nam')
@section('styles')
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="{{ asset('css/index/custom-select2.css') }}">
@endsection
@section('content')

    <section
        class="relative bg-gradient-to-br from-blue-900 via-blue-800 to-blue-900 pt-20 pb-24 text-center text-white overflow-hidden">
        <div class="absolute top-0 left-0 w-full h-full overflow-hidden opacity-10">
            <div class="absolute -top-24 -left-24 w-96 h-96 bg-white rounded-full blur-3xl animate-pulse"></div>
            <div class="absolute bottom-0 right-0 w-96 h-96 bg-blue-400 rounded-full blur-3xl animate-pulse"></div>
        </div>

        <div class="relative z-10 max-w-4xl mx-auto px-4">
            <span class="text-blue-200 font-bold tracking-widest uppercase text-xs mb-3 block" data-aos="fade-down">Đội ngũ
                chuyên gia</span>
            <h1 class="text-3xl md:text-5xl font-black mb-8 leading-tight" data-aos="fade-up">Tìm Giáo Viên Tiếng Anh
                <br>Phù
                Hợp Nhất Với Bạn
            </h1>

            <div class="max-w-2xl mx-auto" data-aos="zoom-in" data-aos-delay="200">
                <form action="{{ route('teachers') }}"
                    class="bg-white p-1.5 sm:p-2 rounded-2xl sm:rounded-full shadow-2xl flex flex-col sm:flex-row gap-2">
                    <div class="flex-1 flex items-center px-4 relative">
                        <i class="fa-solid fa-magnifying-glass text-gray-400 absolute left-4"></i>
                        <input type="text" placeholder="Tên, IELTS, TOEIC..." name="search"
                            class="w-full pl-8 py-3 text-gray-900 outline-none border-none focus:ring-0 bg-transparent placeholder-gray-400 text-sm sm:text-base">
                    </div>
                    <button
                        class="w-full sm:w-auto px-8 py-3 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-xl sm:rounded-full transition shadow-lg active:scale-95">
                        Tìm kiếm
                    </button>
                </form>
            </div>

            <div class="mt-8 flex flex-wrap justify-center gap-4 sm:gap-6 text-xs sm:text-sm text-blue-200 font-medium"
                data-aos="fade-up" data-aos-delay="300">
                <span class="flex items-center gap-2"><i class="fa-solid fa-check-circle text-green-400"></i> 100% Chứng chỉ
                    quốc tế</span>
                <span class="flex items-center gap-2"><i class="fa-solid fa-check-circle text-green-400"></i> Hồ sơ đã xác
                    minh</span>
            </div>
        </div>
    </section>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 -mt-10 relative z-20">

        <div class="bg-white p-4 rounded-2xl shadow-xl border border-gray-100 mb-10 flex flex-col lg:flex-row justify-between items-center gap-6"
            data-aos="fade-up">
            @php
                $currentCategory = request('category');
                $currentCountry = request('country');
                $makeUrl = function ($cat = null, $ctry = null) {
                    $params = [];
                    if ($cat && $cat !== 'all') {
                        $params['category'] = $cat;
                    }
                    if ($ctry) {
                        $params['country'] = $ctry;
                    }
                    return route('teachers', $params);
                };
                $activeClass = 'bg-blue-600 text-white shadow-md border border-transparent';
                $inactiveClass =
                    'bg-gray-50 text-gray-600 border border-gray-100 hover:border-blue-500 hover:text-blue-600';
            @endphp
            <div
                class="flex flex-nowrap overflow-x-auto pb-2 lg:pb-0 gap-2 w-full lg:w-auto no-scrollbar mask-gradient-right">
                <a href="{{ $makeUrl('all', $currentCountry) }}"
                    class="flex-shrink-0 px-5 py-2.5 rounded-xl font-bold text-sm transition {{ $currentCategory == 'all' || !$currentCategory ? $activeClass : $inactiveClass }}">
                    Tất cả
                </a>

                @foreach ($categories as $cat)
                    <a href="{{ $makeUrl($cat->slug, $currentCountry) }}"
                        class="flex-shrink-0 px-5 py-2.5 rounded-xl font-bold text-sm transition {{ $currentCategory == $cat->slug ? $activeClass : $inactiveClass }}">
                        {{ $cat->name }}
                    </a>
                @endforeach
            </div>

            <div class="flex items-center gap-3 w-full lg:w-auto border-t lg:border-t-0 pt-4 lg:pt-0">
                <span class="text-sm text-gray-500 font-medium whitespace-nowrap">Quốc gia</span>
                <form action="{{ route('teachers') }}">
                    @if (request('category') && request('category') !== 'all')
                        <input type="hidden" name="category" value="{{ request('category') }}">
                    @endif
                    <select name="country" onchange="this.form.submit()"
                        class="select2 w-full lg:w-48 bg-gray-50 border border-gray-200 text-gray-700 text-sm rounded-xl p-2.5 outline-none font-bold cursor-pointer focus:ring-2 focus:ring-blue-500">
                        <option value="">Lọc theo quốc gia</option>
                        @foreach ($countries as $country)
                            <option value="{{ $country->code }}" @selected(request('country') == $country->code)>{{ $country->name }}</option>
                        @endforeach
                    </select>
                </form>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse ($teachers as $teacher)
                <div class="bg-white rounded-[2rem] overflow-hidden shadow-sm hover:shadow-2xl hover:-translate-y-2 transition-all duration-500 group border border-gray-100"
                    data-aos="fade-up" data-aos-delay="0">
                    <div class="relative h-64 overflow-hidden">
                        <img src="{{ $teacher->avatar_url }}"
                            class="w-full h-full object-cover group-hover:scale-110 transition duration-700"
                            alt="{{ $teacher->name }}">
                        <div
                            class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent opacity-60">
                        </div>

                        <div
                            class="absolute bottom-4 right-4 bg-white/90 backdrop-blur px-2 py-1 rounded-lg text-xs font-bold shadow-sm flex items-center gap-1">
                            <img src="https://flagcdn.com/w20/{{ Str::lower($teacher->profile->country) }}.png"
                                class="w-5 rounded-sm"> {{ $teacher->profile->country }}
                        </div>
                    </div>

                    <div class="p-6">
                        <div class="flex justify-between items-start mb-3">
                            <h3 class="text-xl font-black text-gray-900 group-hover:text-blue-600 transition">
                                {{ $teacher->name }}
                            </h3>
                            <div title="{{ $teacher->reviews_count }} đánh giá"
                                class="flex items-center gap-1 text-yellow-500 bg-yellow-50 px-2.5 py-1 rounded-lg text-xs font-black border border-yellow-100/50 shadow-sm cursor-help transition-transform hover:scale-105">

                                <i class="fa-solid fa-star"></i>
                                {{ number_format($teacher->reviews_avg_rating ?? 0, 1) }}

                            </div>
                        </div>
                        <p class="text-gray-500 text-sm line-clamp-2 mb-5 leading-relaxed">{{ $teacher->profile->bio }}</p>

                        <div class="flex flex-wrap gap-2 mb-6">

                            @foreach ($teacher->categories as $category)
                                <span
                                    class="bg-blue-50 text-blue-700 text-[10px] uppercase font-black px-3 py-1 rounded-lg tracking-wider">{{ $category->name }}</span>
                            @endforeach
                        </div>

                        <div
                            class="flex items-center justify-between text-[10px] font-bold text-gray-400 uppercase tracking-widest border-t border-gray-50 pt-4 mb-6">
                            <span class="flex items-center gap-1.5"><i class="fa-solid fa-book-open text-blue-400"></i>
                                1,200
                                Lớp</span>
                            <span class="flex items-center gap-1.5"><i class="fa-solid fa-user-group text-blue-400"></i>
                                500+
                                HV</span>
                        </div>

                        <div class="flex gap-3">
                            <a href="{{ route('teachers.detail', $teacher->profile->slug) }}"
                                class="flex-1 py-3 text-center border-2 border-gray-100 text-gray-700 rounded-2xl font-black hover:border-blue-600 hover:text-blue-600 transition text-xs uppercase tracking-widest">Hồ
                                sơ</a>
                            @guest
                                <button type="button" @click="showRegister = true"
                                    class="flex-1 py-3 bg-gray-900 text-white rounded-2xl font-black hover:bg-blue-600 transition text-xs uppercase tracking-widest shadow-xl shadow-gray-200 text-center">
                                    Đặt lịch
                                </button>
                            @endguest
                            @auth
                                <a href="{{ route('booking') }}"
                                    class="flex-1 py-3 bg-gray-900 text-white rounded-2xl font-black hover:bg-blue-600 transition text-xs uppercase tracking-widest shadow-xl shadow-gray-200 text-center">
                                    Đặt lịch
                                </a>
                            @endauth


                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-1 sm:col-span-2 lg:col-span-3" data-aos="fade-up">
                    <div
                        class="flex flex-col items-center justify-center text-center py-16 px-4 bg-white rounded-[2rem] border border-gray-100 border-dashed shadow-sm">

                        <div class="relative mb-6 group">
                            <div
                                class="absolute inset-0 bg-blue-100 rounded-full blur-xl opacity-50 group-hover:opacity-80 transition-opacity duration-500">
                            </div>
                            <div class="relative bg-blue-50 w-24 h-24 rounded-full flex items-center justify-center">
                                <i
                                    class="fa-solid fa-magnifying-glass text-4xl text-blue-300 group-hover:text-blue-500 transition-colors duration-300"></i>

                                <div class="absolute -bottom-2 -right-2 bg-white p-2 rounded-full shadow-md">
                                    <i class="fa-regular fa-face-frown text-xl text-yellow-500"></i>
                                </div>
                            </div>
                        </div>

                        <h3 class="text-xl font-black text-gray-900 mb-2">
                            Không tìm thấy kết quả nào!
                        </h3>

                        <p class="text-gray-500 max-w-md mx-auto mb-8 leading-relaxed">
                            Rất tiếc, chúng tôi không tìm thấy giáo viên nào phù hợp với bộ lọc
                            <span class="font-bold text-gray-700">Category</span> và
                            <span class="font-bold text-gray-700">Quốc gia</span> hiện tại của bạn.
                        </p>

                        <a href="{{ route('teachers') }}"
                            class="inline-flex items-center gap-2 px-8 py-3.5 bg-blue-600 text-white font-bold rounded-2xl shadow-lg shadow-blue-200 hover:bg-blue-700 hover:-translate-y-1 transition-all duration-300">
                            <i class="fa-solid fa-rotate-right"></i>
                            <span>Xóa bộ lọc & Xem tất cả</span>
                        </a>

                    </div>
                </div>
            @endforelse

        </div>

        {{-- PHÂN TRANG (PAGINATION) --}}

        <div class="mt-20 flex justify-center" data-aos="fade-up">
            {{ $teachers->links() }}
        </div>
    </main>
@endsection

@section('scripts')
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        $(document).ready(function() {
            $('.select2').select2();
        });
    </script>
@endsection
