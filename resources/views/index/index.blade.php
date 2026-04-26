@extends('layouts.app')

@section('title', 'One2Eng - Phá bỏ rào cản ngôn ngữ, kết nối toàn cầu')
@section('styles')
    <style>
        /* Custom Animation: Floating (Lơ lửng) */
        @keyframes float {
            0% {
                transform: translateY(0px);
            }

            50% {
                transform: translateY(-20px);
            }

            100% {
                transform: translateY(0px);
            }
        }

        .animate-float {
            animation: float 6s ease-in-out infinite;
        }

        /* Custom Animation: Pulse Slow */
        @keyframes pulse-slow {

            0%,
            100% {
                opacity: 1;
                transform: scale(1);
            }

            50% {
                opacity: .8;
                transform: scale(1.05);
            }
        }

        .animate-pulse-slow {
            animation: pulse-slow 3s cubic-bezier(0.4, 0, 0.6, 1) infinite;
        }

        @keyframes infinite-scroll {
            from {
                transform: translateX(0);
            }

            to {
                transform: translateX(-100%);
            }
        }

        .animate-infinite-scroll {
            animation: infinite-scroll 25s linear infinite;
        }
    </style>
@endsection
@section('content')
    <main>

        {{-- Hero --}}
        <section class="relative h-[700px] flex items-center justify-center overflow-hidden mt-0">

            <div class="absolute inset-0 z-0">
                <img src="https://images.unsplash.com/photo-1543269865-cbf427effbad?q=80&w=1920&auto=format&fit=crop"
                    class="w-full h-full object-cover filter blur-[2px] brightness-[0.5] scale-105" alt="One2Eng Hero">
            </div>

            <div class="relative z-10 text-center px-4 max-w-5xl mx-auto">

                <div class="inline-block mb-6" data-aos="fade-down">
                    <span
                        class="bg-blue-600/20 backdrop-blur-md border border-blue-400/30 text-blue-100 font-bold px-4 py-1.5 rounded-full text-sm uppercase tracking-wider">
                        <i class="fa-solid fa-star text-yellow-400 mr-1"></i> Nền tảng học tiếng Anh 1 kèm 1
                    </span>
                </div>

                <h1 class="text-4xl md:text-7xl font-black text-white mb-6 leading-tight drop-shadow-2xl" data-aos="fade-up"
                    data-aos-delay="100">
                    Xóa Bỏ Rào Cản Ngôn Ngữ <br>
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-400 to-cyan-300">Chinh Phục Thế
                        Giới</span>
                </h1>

                <p class="text-lg md:text-2xl text-gray-200 mb-10 font-light max-w-3xl mx-auto drop-shadow-md"
                    data-aos="fade-up" data-aos-delay="200">
                    Kết nối trực tiếp với giáo viên bản xứ, lộ trình cá nhân hóa 1:1.
                    Giúp bạn tự tin giao tiếp tiếng Anh trôi chảy chỉ sau 3 tháng.
                </p>

                <div class="flex flex-col sm:flex-row justify-center gap-4" data-aos="fade-up" data-aos-delay="300">
                    <a href="/courses"
                        class="px-8 py-4 bg-blue-600 text-white font-bold rounded-full hover:bg-blue-700 hover:scale-105 transition transform shadow-xl flex items-center justify-center gap-2">
                        <i class="fa-solid fa-rocket"></i> Học thử miễn phí
                    </a>
                    <a href="#video-demo"
                        class="px-8 py-4 bg-white/10 backdrop-blur-md border border-white/50 text-white font-bold rounded-full hover:bg-white/20 transition flex items-center justify-center gap-2">
                        <i class="fa-solid fa-circle-play"></i> Xem lớp học mẫu
                    </a>
                </div>

                <div class="mt-12 flex justify-center gap-8 text-white/60 text-sm font-semibold uppercase tracking-widest"
                    data-aos="fade-in" data-aos-delay="500">
                    <span class="flex items-center gap-2"><i class="fa-solid fa-check-circle text-green-400"></i> Cam kết
                        đầu
                        ra</span>
                    <span class="flex items-center gap-2"><i class="fa-solid fa-check-circle text-green-400"></i> Giáo viên
                        bản
                        ngữ</span>
                </div>
            </div>
        </section>

        {{-- Statistics --}}
        <section class="bg-blue-600 py-12 text-white relative z-20 -mt-2 rounded-t-3xl shadow-negative">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center divide-x divide-blue-500/50">
                    <div data-aos="fade-up" data-aos-delay="0">
                        <div class="text-4xl font-black mb-2 flex justify-center gap-1">10K<span
                                class="text-blue-300">+</span>
                        </div>
                        <div class="text-blue-100 text-sm font-medium uppercase tracking-wide">Học viên tin dùng</div>
                    </div>
                    <div data-aos="fade-up" data-aos-delay="100">
                        <div class="text-4xl font-black mb-2 flex justify-center gap-1">{{ $totalTeachers }}<span
                                class="text-blue-300">+</span>
                        </div>
                        <div class="text-blue-100 text-sm font-medium uppercase tracking-wide">Giáo viên chất lượng</div>
                    </div>
                    <div data-aos="fade-up" data-aos-delay="200">
                        <div class="text-4xl font-black mb-2 flex justify-center gap-1">{{ $totalCourses }}<span
                                class="text-blue-300">+</span>
                        </div>
                        <div class="text-blue-100 text-sm font-medium uppercase tracking-wide">Khóa học chuyên sâu</div>
                    </div>
                    <div data-aos="fade-up" data-aos-delay="300">
                        <div class="text-4xl font-black mb-2 flex justify-center gap-1">4.9<span
                                class="text-yellow-400 text-2xl mt-1 ml-1"><i class="fa-solid fa-star"></i></span></div>
                        <div class="text-blue-100 text-sm font-medium uppercase tracking-wide">Đánh giá trung bình</div>
                    </div>
                </div>
            </div>
        </section>

        {{-- Process --}}
        <section class="py-20 bg-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-16" data-aos="fade-up">
                    <span class="text-blue-600 font-bold uppercase tracking-widest text-sm">Quy trình</span>
                    <h2 class="text-3xl md:text-4xl font-black text-gray-900 mt-2">Bắt đầu dễ dàng với 4 bước</h2>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-4 gap-8 relative">
                    <div class="hidden md:block absolute top-12 left-0 right-0 h-1 bg-gray-100 -z-10 mx-16"></div>

                    <div class="text-center group" data-aos="fade-up" data-aos-delay="0">
                        <div
                            class="w-24 h-24 mx-auto bg-white border-4 border-blue-50 rounded-full flex items-center justify-center text-3xl text-blue-600 shadow-sm group-hover:scale-110 group-hover:border-blue-200 transition duration-300">
                            <i class="fa-solid fa-user-plus"></i>
                        </div>
                        <h3 class="font-bold text-xl mt-6 mb-2">Đăng ký tài khoản</h3>
                        <p class="text-gray-500 text-sm px-4">Tạo tài khoản miễn phí chỉ trong 30 giây.</p>
                    </div>
                    <div class="text-center group" data-aos="fade-up" data-aos-delay="100">
                        <div
                            class="w-24 h-24 mx-auto bg-white border-4 border-blue-50 rounded-full flex items-center justify-center text-3xl text-purple-600 shadow-sm group-hover:scale-110 group-hover:border-purple-200 transition duration-300">
                            <i class="fa-solid fa-clipboard-check"></i>
                        </div>
                        <h3 class="font-bold text-xl mt-6 mb-2">Test trình độ</h3>
                        <p class="text-gray-500 text-sm px-4">Làm bài kiểm tra đầu vào để xác định lộ trình.</p>
                    </div>
                    <div class="text-center group" data-aos="fade-up" data-aos-delay="200">
                        <div
                            class="w-24 h-24 mx-auto bg-white border-4 border-blue-50 rounded-full flex items-center justify-center text-3xl text-green-600 shadow-sm group-hover:scale-110 group-hover:border-green-200 transition duration-300">
                            <i class="fa-solid fa-chalkboard-user"></i>
                        </div>
                        <h3 class="font-bold text-xl mt-6 mb-2">Chọn giáo viên</h3>
                        <p class="text-gray-500 text-sm px-4">Xem hồ sơ và chọn giáo viên bạn yêu thích.</p>
                    </div>
                    <div class="text-center group" data-aos="fade-up" data-aos-delay="300">
                        <div
                            class="w-24 h-24 mx-auto bg-white border-4 border-blue-50 rounded-full flex items-center justify-center text-3xl text-orange-600 shadow-sm group-hover:scale-110 group-hover:border-orange-200 transition duration-300">
                            <i class="fa-solid fa-video"></i>
                        </div>
                        <h3 class="font-bold text-xl mt-6 mb-2">Vào lớp học</h3>
                        <p class="text-gray-500 text-sm px-4">Kết nối trực tuyến và bắt đầu hành trình.</p>
                    </div>
                </div>
            </div>
        </section>

        {{-- Explore --}}
        @if ($courses->count() > 0)
            <section class="py-20 bg-gray-50">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="flex justify-between items-end mb-12">
                        <div data-aos="fade-right">
                            <span class="text-blue-600 font-bold uppercase tracking-widest text-sm">Khám phá</span>
                            <h2 class="text-3xl md:text-4xl font-black text-gray-900 mt-2">Khóa học nổi bật</h2>
                        </div>
                        <a href="{{ route('courses') }}"
                            class="hidden md:inline-flex items-center gap-2 text-blue-600 font-bold hover:underline"
                            data-aos="fade-left">
                            Xem tất cả <i class="fa-solid fa-arrow-right"></i>
                        </a>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                        @foreach ($courses as $key => $course)
                            <div class="bg-white rounded-2xl shadow-sm hover:shadow-xl transition-all duration-300 flex flex-col h-full border border-gray-100 group overflow-hidden"
                                data-aos="fade-up" data-aos-delay="{{ $key * 150 }}">

                                {{-- 1. HEADER: HÌNH ẢNH & BADGE --}}
                                <div class="relative h-48 overflow-hidden shrink-0">
                                    <a href="{{ route('courses.detail', $course->slug) }}" class="block w-full h-full">
                                        <img src="{{ $course->thumb ?? 'https://images.unsplash.com/photo-1516321318423-f06f85e504b3?w=800' }}"
                                            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700"
                                            alt="{{ $course->name }}">
                                    </a>

                                    {{-- Badge Danh mục --}}
                                    <span
                                        class="absolute top-3 left-3 bg-white/90 backdrop-blur-md text-blue-600 text-[10px] font-extrabold px-3 py-1 rounded-lg shadow-sm uppercase tracking-wider">
                                        {{ $course->categories->first()->name ?? 'General' }}
                                    </span>

                                    {{-- Badge Sale --}}
                                    @if ($course->discountBadge)
                                        <span
                                            class="absolute top-3 right-3 bg-red-500 text-white text-[10px] font-bold px-2 py-1 rounded-lg shadow-sm animate-pulse">
                                            {{ $course->discountBadge }}
                                        </span>
                                    @endif
                                </div>

                                {{-- 2. BODY: NỘI DUNG --}}
                                <div class="p-5 flex flex-col flex-grow">
                                    {{-- Tiêu đề --}}
                                    <h3
                                        class="text-lg font-bold text-gray-900 mb-2 line-clamp-2 group-hover:text-blue-600 transition-colors">
                                        <a href="{{ route('courses.detail', $course->slug) }}">
                                            {{ $course->name }}
                                        </a>
                                    </h3>

                                    {{-- Mô tả ngắn --}}
                                    <p class="text-sm text-gray-500 mb-5 line-clamp-2">
                                        {{ $course->description ?? 'Khóa học giúp bạn làm chủ tiếng Anh với lộ trình bài bản.' }}
                                    </p>

                                    <div class="flex items-center justify-between mb-6 bg-gray-50 p-4 rounded-2xl">
                                        <div class="text-center">
                                            <p class="text-[10px] font-bold text-gray-400 uppercase mb-1">Thời lượng</p>
                                            <p class="text-sm font-black text-gray-700">{{ $course->total_sessions }} Buổi
                                            </p>
                                        </div>
                                        <div class="w-px h-8 bg-gray-200"></div>
                                        <div class="text-center">
                                            <p class="text-[10px] font-bold text-gray-400 uppercase mb-1">Đánh giá</p>
                                            <p class="text-sm font-black text-gray-700"><i
                                                    class="fa-solid fa-star text-yellow-400 mr-1"></i>4.9</p>
                                        </div>
                                    </div>
                                </div>

                                {{-- 3. FOOTER: GIÁ & BUTTON --}}
                                <div class="px-5 py-4 border-t border-gray-50 flex items-center justify-between bg-white">
                                    <div class="flex flex-col">
                                        @if ($course->is_free)
                                            <span class="text-lg font-bold text-green-600">Miễn phí</span>
                                        @elseif($course->is_discounted)
                                            <span class="text-xs text-gray-400 line-through font-medium">
                                                {{ number_format($course->price, 0, ',', '.') }}đ
                                            </span>
                                            <span class="text-xl font-black text-blue-600">
                                                {{ number_format($course->sale_price, 0, ',', '.') }}đ
                                            </span>
                                        @else
                                            <span class="text-xl font-black text-blue-600">
                                                {{ number_format($course->price, 0, ',', '.') }}đ
                                            </span>
                                        @endif
                                    </div>

                                    <a href="{{ route('courses.detail', $course->slug) }}"
                                        class="w-10 h-10 rounded-full bg-blue-50 text-blue-600 flex items-center justify-center hover:bg-blue-600 hover:text-white transition-all duration-300 shadow-sm hover:shadow-blue-200">
                                        <i class="fa-solid fa-arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>
        @endif

        {{-- Core Values --}}
        <section class="py-20 bg-white overflow-hidden">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">

                    <div data-aos="fade-right">
                        <span class="text-blue-600 font-bold uppercase tracking-widest text-sm">Giá trị cốt lõi</span>
                        <h2 class="text-3xl md:text-5xl font-black text-gray-900 mt-4 mb-6 leading-tight">
                            Không chỉ là học, <br>đó là sự <span class="text-blue-600">trải nghiệm</span>.
                        </h2>
                        <p class="text-lg text-gray-600 mb-8 leading-relaxed">
                            Chúng tôi loại bỏ cách học thụ động truyền thống. Tại One2Eng, bạn là trung tâm của lớp học,
                            giáo
                            viên là người dẫn đường, và công nghệ là công cụ hỗ trợ đắc lực.
                        </p>
                        <ul class="space-y-4 mb-8">
                            <li class="flex items-center gap-3">
                                <i class="fa-solid fa-circle-check text-green-500 text-xl"></i>
                                <span class="font-bold text-gray-700">Cam kết hoàn tiền nếu không tiến bộ</span>
                            </li>
                            <li class="flex items-center gap-3">
                                <i class="fa-solid fa-circle-check text-green-500 text-xl"></i>
                                <span class="font-bold text-gray-700">Đổi giáo viên miễn phí</span>
                            </li>
                            <li class="flex items-center gap-3">
                                <i class="fa-solid fa-circle-check text-green-500 text-xl"></i>
                                <span class="font-bold text-gray-700">Bảo lưu khóa học trọn đời</span>
                            </li>
                        </ul>
                        {{-- <button
                            class="px-8 py-3 bg-gray-900 text-white rounded-full font-bold hover:bg-blue-600 transition shadow-lg">
                            Tìm hiểu thêm
                        </button> --}}
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        <div class="bg-blue-50 p-8 rounded-3xl hover:-translate-y-2 transition duration-300"
                            data-aos="fade-up" data-aos-delay="0">
                            <div
                                class="w-14 h-14 bg-white rounded-2xl flex items-center justify-center text-blue-600 text-2xl shadow-sm mb-4">
                                <i class="fa-solid fa-video"></i>
                            </div>
                            <h3 class="text-xl font-bold mb-2">Record Lớp Học</h3>
                            <p class="text-gray-600 text-sm">Xem lại video buổi học bất cứ lúc nào để ôn tập kiến thức và
                                sửa
                                lỗi phát âm.</p>
                        </div>
                        <div class="bg-purple-50 p-8 rounded-3xl hover:-translate-y-2 transition duration-300"
                            data-aos="fade-up" data-aos-delay="100">
                            <div
                                class="w-14 h-14 bg-white rounded-2xl flex items-center justify-center text-purple-600 text-2xl shadow-sm mb-4">
                                <i class="fa-solid fa-wand-magic-sparkles"></i>
                            </div>
                            <h3 class="text-xl font-bold mb-2">AI Phân Tích</h3>
                            <p class="text-gray-600 text-sm">Công nghệ AI tự động chấm điểm phát âm và gợi ý từ vựng sau
                                mỗi
                                buổi học.</p>
                        </div>
                        <div class="bg-green-50 p-8 rounded-3xl hover:-translate-y-2 transition duration-300"
                            data-aos="fade-up" data-aos-delay="200">
                            <div
                                class="w-14 h-14 bg-white rounded-2xl flex items-center justify-center text-green-600 text-2xl shadow-sm mb-4">
                                <i class="fa-regular fa-calendar-check"></i>
                            </div>
                            <h3 class="text-xl font-bold mb-2">Lịch Linh Hoạt</h3>
                            <p class="text-gray-600 text-sm">Hủy lớp trước 2 tiếng không mất phí. Đặt lịch học chỉ với 1 cú
                                click chuột.</p>
                        </div>
                        <div class="bg-orange-50 p-8 rounded-3xl hover:-translate-y-2 transition duration-300"
                            data-aos="fade-up" data-aos-delay="300">
                            <div
                                class="w-14 h-14 bg-white rounded-2xl flex items-center justify-center text-orange-600 text-2xl shadow-sm mb-4">
                                <i class="fa-solid fa-globe"></i>
                            </div>
                            <h3 class="text-xl font-bold mb-2">Giáo Trình Chuẩn</h3>
                            <p class="text-gray-600 text-sm">Sử dụng giáo trình Oxford, Cambridge và Macmillan được biên
                                soạn
                                lại.</p>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        {{-- Teacher --}}
        <section class="py-20 bg-gray-50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-12" data-aos="fade-up">
                    <h2 class="text-3xl md:text-4xl font-black text-gray-900">Giáo viên hàng đầu</h2>
                    <p class="text-gray-500 mt-2 max-w-2xl mx-auto">100% giáo viên có chứng chỉ giảng dạy quốc tế
                        (TESOL/CELTA)
                        và kinh nghiệm thực chiến.</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                    @foreach ($teachers as $teacher)
                        <div class="group bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300"
                            data-aos="fade-up" data-aos-delay="0">
                            <div class="relative h-72 overflow-hidden">
                                <img src="{{ $teacher->avatar_url }}"
                                    class="w-full h-full object-cover group-hover:scale-110 transition duration-700">
                                <div
                                    class="absolute top-3 right-3 bg-white/90 backdrop-blur px-2 py-1 rounded-lg text-xs font-bold shadow-sm flex items-center gap-1">
                                    <img src="https://flagcdn.com/w20/{{ Str::lower($teacher->profile->country) }}.png"
                                        class="w-5 rounded-sm"> {{ $teacher->profile->country }}
                                </div>
                                <div
                                    class="absolute inset-0 bg-blue-900/60 flex items-center justify-center opacity-0 group-hover:opacity-100 transition duration-300">
                                    <a href="{{ route('teachers.detail', ['slug' => $teacher->profile->slug]) }}"
                                        class="bg-white text-blue-900 px-6 py-2 rounded-full font-bold transform translate-y-4 group-hover:translate-y-0 transition duration-300">Xem
                                        hồ sơ</a>
                                </div>
                            </div>
                            <div class="p-5 text-center">
                                <h3 class="text-lg font-bold text-gray-900">{{ $teacher->name }}</h3>
                                <p class="text-blue-600 text-sm font-medium mb-3">{{ $teacher->profile->desc }}</p>
                                <div class="flex justify-center gap-1 text-yellow-400 text-xs mb-4">
                                    <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                                        class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                                        class="fa-solid fa-star"></i>
                                    <span class="text-gray-400 ml-1">(120 reviews)</span>
                                </div>
                            </div>
                        </div>
                    @endforeach



                </div>

                <div class="text-center mt-12">
                    <a href="{{ route('teachers') }}"
                        class="inline-flex items-center gap-2 font-bold text-blue-600 hover:underline">
                        Xem toàn bộ 500+ giáo viên <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        </section>

        {{-- Partner --}}
        <section class="py-12 bg-white border-y border-gray-100">
            <div class="max-w-7xl mx-auto px-4 mb-8 text-center">
                <p class="text-gray-400 font-bold uppercase tracking-widest text-xs">
                    Được tin tưởng bởi các tập đoàn hàng đầu
                </p>
            </div>

            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

                <div
                    class="w-full inline-flex flex-nowrap overflow-hidden [mask-image:_linear-gradient(to_right,transparent_0,_black_128px,_black_calc(100%-128px),transparent_100%)]">

                    <ul
                        class="flex items-center justify-center md:justify-start [&_li]:mx-8 [&_i]:max-w-none animate-infinite-scroll">
                        <li><i
                                class="fa-brands fa-google text-4xl text-gray-300 hover:text-blue-500 transition cursor-pointer"></i>
                        </li>
                        <li><i
                                class="fa-brands fa-microsoft text-4xl text-gray-300 hover:text-blue-500 transition cursor-pointer"></i>
                        </li>
                        <li><i
                                class="fa-brands fa-amazon text-4xl text-gray-300 hover:text-blue-500 transition cursor-pointer"></i>
                        </li>
                        <li><i
                                class="fa-brands fa-spotify text-4xl text-gray-300 hover:text-green-500 transition cursor-pointer"></i>
                        </li>
                        <li><i
                                class="fa-brands fa-apple text-4xl text-gray-300 hover:text-black transition cursor-pointer"></i>
                        </li>
                        <li><i
                                class="fa-brands fa-airbnb text-4xl text-gray-300 hover:text-red-500 transition cursor-pointer"></i>
                        </li>
                        <li><i
                                class="fa-brands fa-stripe text-4xl text-gray-300 hover:text-indigo-500 transition cursor-pointer"></i>
                        </li>
                        <li><i
                                class="fa-brands fa-aws text-4xl text-gray-300 hover:text-orange-500 transition cursor-pointer"></i>
                        </li>
                    </ul>

                    <ul class="flex items-center justify-center md:justify-start [&_li]:mx-8 [&_i]:max-w-none animate-infinite-scroll"
                        aria-hidden="true">
                        <li><i
                                class="fa-brands fa-google text-4xl text-gray-300 hover:text-blue-500 transition cursor-pointer"></i>
                        </li>
                        <li><i
                                class="fa-brands fa-microsoft text-4xl text-gray-300 hover:text-blue-500 transition cursor-pointer"></i>
                        </li>
                        <li><i
                                class="fa-brands fa-amazon text-4xl text-gray-300 hover:text-blue-500 transition cursor-pointer"></i>
                        </li>
                        <li><i
                                class="fa-brands fa-spotify text-4xl text-gray-300 hover:text-green-500 transition cursor-pointer"></i>
                        </li>
                        <li><i
                                class="fa-brands fa-apple text-4xl text-gray-300 hover:text-black transition cursor-pointer"></i>
                        </li>
                        <li><i
                                class="fa-brands fa-airbnb text-4xl text-gray-300 hover:text-red-500 transition cursor-pointer"></i>
                        </li>
                        <li><i
                                class="fa-brands fa-stripe text-4xl text-gray-300 hover:text-indigo-500 transition cursor-pointer"></i>
                        </li>
                        <li><i
                                class="fa-brands fa-aws text-4xl text-gray-300 hover:text-orange-500 transition cursor-pointer"></i>
                        </li>
                    </ul>

                </div>
            </div>
        </section>

        {{-- Question --}}
        <section class="py-20 bg-gray-50">
            <div class="max-w-3xl mx-auto px-4">
                <div class="text-center mb-12" data-aos="fade-up">
                    <h2 class="text-3xl font-black text-gray-900">Câu hỏi thường gặp</h2>
                </div>
                <div class="space-y-4" data-aos="fade-up" data-aos-delay="100">
                    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                        <button @click="faqOpen === 1 ? faqOpen = null : faqOpen = 1"
                            class="w-full px-6 py-4 text-left flex justify-between items-center font-bold text-gray-800 hover:bg-gray-50 transition">
                            Tôi có được học thử không?
                            <i :class="faqOpen === 1 ? 'fa-minus' : 'fa-plus'" class="fa-solid text-blue-600 text-sm"></i>
                        </button>
                        <div x-show="faqOpen === 1" class="px-6 py-4 text-gray-600 border-t border-gray-100 bg-gray-50">
                            Có. One2Eng cung cấp 01 buổi học thử miễn phí (30 phút).
                        </div>
                    </div>
                    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                        <button @click="faqOpen === 2 ? faqOpen = null : faqOpen = 2"
                            class="w-full px-6 py-4 text-left flex justify-between items-center font-bold text-gray-800 hover:bg-gray-50 transition">
                            Lịch học có linh hoạt không?
                            <i :class="faqOpen === 2 ? 'fa-minus' : 'fa-plus'" class="fa-solid text-blue-600 text-sm"></i>
                        </button>
                        <div x-show="faqOpen === 2" class="px-6 py-4 text-gray-600 border-t border-gray-100 bg-gray-50">
                            Hoàn toàn linh hoạt. Từ 8h sáng đến 23h đêm.
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- Comment --}}
        <section class="py-20 bg-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-16">
                    <i class="fa-solid fa-quote-left text-4xl text-blue-200 mb-4"></i>
                    <h2 class="text-3xl md:text-4xl font-black text-gray-900">Người học nói gì về One2Eng?</h2>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <div class="bg-gray-50 p-8 rounded-3xl relative" data-aos="fade-up" data-aos-delay="0">
                        <div class="flex items-center gap-1 text-yellow-400 text-xs mb-4">
                            <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                                class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                                class="fa-solid fa-star"></i>
                        </div>
                        <p class="text-gray-600 italic mb-6 leading-relaxed">"Mình từng rất sợ nói tiếng Anh vì sợ sai ngữ
                            pháp. Nhưng sau 2 tháng học với cô Sarah, mình đã tự tin phỏng vấn xin việc và đậu vào công ty
                            đa
                            quốc gia. Cảm ơn One2Eng!"</p>
                        <div class="flex items-center gap-4">
                            <img src="https://i.pravatar.cc/100?img=12"
                                class="w-12 h-12 rounded-full border-2 border-white">
                            <div>
                                <h4 class="font-bold text-gray-900">Minh Tú</h4>
                                <p class="text-xs text-gray-500">Marketing Manager</p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-gray-50 p-8 rounded-3xl relative" data-aos="fade-up" data-aos-delay="100">
                        <div class="flex items-center gap-1 text-yellow-400 text-xs mb-4">
                            <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                                class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                                class="fa-solid fa-star"></i>
                        </div>
                        <p class="text-gray-600 italic mb-6 leading-relaxed">"Lịch học cực kỳ linh hoạt, rất phù hợp với
                            người
                            đi làm bận rộn như mình. Thích nhất là tính năng xem lại video buổi học, giúp mình ôn bài rất
                            hiệu
                            quả."</p>
                        <div class="flex items-center gap-4">
                            <img src="https://i.pravatar.cc/100?img=33"
                                class="w-12 h-12 rounded-full border-2 border-white">
                            <div>
                                <h4 class="font-bold text-gray-900">Hoàng Nam</h4>
                                <p class="text-xs text-gray-500">Software Engineer</p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-gray-50 p-8 rounded-3xl relative" data-aos="fade-up" data-aos-delay="200">
                        <div class="flex items-center gap-1 text-yellow-400 text-xs mb-4">
                            <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                                class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                                class="fa-solid fa-star-half-stroke"></i>
                        </div>
                        <p class="text-gray-600 italic mb-6 leading-relaxed">"Ban đầu mình định cho con học trung tâm,
                            nhưng
                            học online 1:1 ở One2Eng hiệu quả hơn hẳn. Bé nhà mình 8 tuổi giờ phát âm chuẩn hơn cả mẹ, rất
                            tự
                            tin giao tiếp."</p>
                        <div class="flex items-center gap-4">
                            <img src="https://i.pravatar.cc/100?img=5"
                                class="w-12 h-12 rounded-full border-2 border-white">
                            <div>
                                <h4 class="font-bold text-gray-900">Chị Lan</h4>
                                <p class="text-xs text-gray-500">Phụ huynh bé Kem</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- Button Register --}}
        <section class="py-20 bg-blue-900 relative overflow-hidden">
            <div
                class="absolute top-0 right-0 w-96 h-96 bg-blue-500 rounded-full mix-blend-multiply filter blur-3xl opacity-20 -translate-y-1/2 translate-x-1/2">
            </div>
            <div class="max-w-4xl mx-auto px-4 text-center relative z-10 text-white" data-aos="zoom-in">
                <h2 class="text-4xl md:text-5xl font-black mb-6">Sẵn sàng chinh phục tiếng Anh?</h2>
                <div class="flex flex-col sm:flex-row justify-center gap-4">
                    @guest
                        <button @click="showRegister = true"
                            class="px-10 py-4 bg-white text-blue-900 rounded-full font-bold shadow-xl hover:bg-gray-100 transition transform hover:-translate-y-1">
                            Đăng ký tư vấn ngay
                        </button>
                    @endguest
                    @auth
                        <a href="{{ route('booking') }}"
                            class="px-10 py-4 bg-white text-blue-900 rounded-full font-bold shadow-xl hover:bg-gray-100 transition transform hover:-translate-y-1">
                            Đặt lịch học ngay
                        </a>
                    @endauth
                </div>
            </div>
        </section>

    </main>
@endsection
