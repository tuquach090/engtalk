@extends('layouts.app')

@section('title', $course->meta_title ?? $course->title)
@section('meta_desc',
    $course->meta_desc ??
    'Nền tảng học tiếng Anh giao tiếp, luyện thi TOEIC/IELTS tốt nhất hiện
    nay.')

@section('styles')
    <style>
        .hide-scrollbar::-webkit-scrollbar {
            display: none;
        }

        .hide-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }

        /* Animation Pulse cho nút mua hàng mobile (nếu cần) */
    </style>
@endsection

@section('content')
    <main x-data="{ showCartModal: false }">

        {{-- 1. HERO SECTION --}}
        <section class="pt-8 pb-8 md:pt-12 md:pb-12 bg-gradient-to-b from-blue-50/50 to-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex items-center gap-2 text-xs md:text-sm font-bold text-gray-400 mb-4 md:mb-6 uppercase tracking-wider overflow-x-auto hide-scrollbar whitespace-nowrap"
                    data-aos="fade-down">
                    <a href="{{ route('courses') }}" class="hover:text-blue-600 transition">Khóa học</a>
                    <i class="fa-solid fa-chevron-right text-[10px]"></i>
                    <a href="{{ route('courses', ['category' => $course->categories->first()->slug]) }}"
                        class="hover:text-blue-600 transition">{{ $course->categories->first()->name }}</a>
                    <i class="fa-solid fa-chevron-right text-[10px]"></i>
                    <span class="text-blue-600 truncate max-w-[150px] md:max-w-none">{{ $course->name }}</span>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-12 items-center">
                    <div data-aos="fade-right">
                        @if ($course->featured_level != $levels['LEVEL_NORMAL'])
                            <div class="flex gap-3 mb-4 md:mb-6">
                                @if ($course->featured_level == $levels['LEVEL_HOT'])
                                    <span
                                        class="bg-red-500 text-white px-3 py-1 rounded-lg text-[10px] font-black uppercase badge-glow">Hot</span>
                                @elseif($course->featured_level == $levels['LEVEL_NEW'])
                                    <span
                                        class="bg-blue-600 text-white px-3 py-1 rounded-lg text-[10px] font-black uppercase">New</span>
                                @endif
                            </div>
                        @endif

                        <h1 class="text-3xl md:text-4xl lg:text-5xl font-black text-gray-900 mb-4 md:mb-6 leading-tight">
                            @php $parts = explode('|', $course->name); @endphp
                            {{ $parts[0] }}
                            @if (isset($parts[1]))
                                <br class="hidden md:block">
                                <span class="text-blue-600 block md:inline">{{ $parts[1] }}</span>
                            @endif
                        </h1>

                        <p
                            class="text-gray-500 text-base md:text-lg mb-6 md:mb-8 font-medium leading-relaxed line-clamp-3 md:line-clamp-none">
                            {{ $course->desc }}
                        </p>

                        <div
                            class="flex flex-wrap md:flex-nowrap items-center gap-6 md:gap-8 border-t border-gray-100 pt-6 md:pt-8">
                            <div class="flex-1 md:flex-none">
                                <div class="flex items-center gap-1 mb-1">
                                    <i class="fa-solid fa-star text-yellow-400 text-sm"></i>
                                    <span class="font-black text-gray-900 text-lg md:text-xl">4.9</span>
                                </div>
                                <p class="text-[10px] md:text-xs text-gray-400 font-bold uppercase whitespace-nowrap">(2.5k
                                    đánh
                                    giá)</p>
                            </div>

                            {{-- Divider ẩn trên mobile nhỏ --}}
                            <div class="hidden md:block w-px h-10 bg-gray-200"></div>

                            <div class="flex-1 md:flex-none">
                                <div class="flex items-center gap-1 mb-1">
                                    <i class="fa-solid fa-user-check text-blue-600 text-sm"></i>
                                    <span class="font-black text-gray-900 text-lg md:text-xl">1-on-1</span>
                                </div>
                                <p class="text-[10px] md:text-xs text-gray-400 font-bold uppercase">Hình thức</p>
                            </div>

                            <div class="hidden md:block w-px h-10 bg-gray-200"></div>

                            <div class="flex-1 md:flex-none">
                                <div class="flex items-center gap-1 mb-1">
                                    <i class="fa-solid fa-globe text-green-500 text-sm"></i>
                                    <span class="font-black text-gray-900 text-lg md:text-xl">Tiếng Anh</span>
                                </div>
                                <p class="text-[10px] md:text-xs text-gray-400 font-bold uppercase">Ngôn ngữ</p>
                            </div>
                        </div>
                    </div>

                    <div class="relative rounded-[2rem] md:rounded-[2.5rem] overflow-hidden shadow-2xl shadow-blue-100 group order-first lg:order-last"
                        data-aos="fade-up">
                        <img src="{{ $course->thumb }}"
                            class="w-full h-64 md:h-[400px] object-cover group-hover:scale-105 transition duration-700">

                    </div>
                </div>
            </div>
        </section>

        {{-- 2. MAIN CONTENT --}}
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-12 md:pb-20">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12">

                <div class="lg:col-span-8 space-y-8 md:space-y-12 order-2 lg:order-1">

                    {{-- Mục tiêu khóa học --}}
                    <div data-aos="fade-up">
                        <h3 class="text-xl md:text-2xl font-black text-gray-900 mb-4 md:mb-6 uppercase">Mục tiêu khóa học
                        </h3>
                        <div
                            class="bg-blue-50/50 rounded-2xl md:rounded-[2rem] p-6 md:p-8 border border-blue-100 grid gap-4 md:gap-6 md:grid-cols-2">
                            @foreach ($course->benefits as $benefit)
                                <div class="flex items-start gap-3">
                                    <div
                                        class="w-5 h-5 md:w-6 md:h-6 rounded-full bg-green-500 flex items-center justify-center flex-shrink-0 mt-0.5">
                                        <i class="fa-solid fa-check text-white text-[10px] md:text-xs"></i>
                                    </div>
                                    <span class="text-gray-700 text-sm md:text-base font-medium">{{ $benefit }}</span>
                                </div>
                            @endforeach
                        </div>
                        <div class="mt-4 md:mt-6 text-gray-600 text-sm md:text-base leading-relaxed">
                            <p>Khóa học này được thiết kế theo lộ trình cá nhân hóa. Sau khi đăng ký, bạn sẽ được chọn giảng
                                viên phù hợp với lịch trình của mình để bắt đầu hành trình chinh phục ngôn ngữ.</p>
                        </div>
                    </div>

                    {{-- Lộ trình --}}
                    <div data-aos="fade-up">
                        <h3 class="text-xl md:text-2xl font-black text-gray-900 mb-6 md:mb-8 uppercase">Lộ trình chi tiết
                        </h3>
                        <div class="space-y-4 md:space-y-6 relative">
                            <div class="absolute left-6 md:left-8 top-8 bottom-8 w-0.5 bg-gray-100 hidden md:block"></div>

                            @foreach ($course->stages as $index => $stage)
                                <div
                                    class="relative bg-white border border-gray-100 rounded-2xl md:rounded-[2rem] p-5 md:p-8 hover:border-blue-200 hover:shadow-xl transition group z-10">
                                    <div class="flex flex-col md:flex-row gap-4 md:gap-6">
                                        <div class="flex items-center gap-3 md:block flex-shrink-0">
                                            <div
                                                class="w-12 h-12 md:w-16 md:h-16 rounded-xl md:rounded-2xl bg-blue-50 text-blue-600 flex flex-col items-center justify-center font-black shadow-sm group-hover:bg-blue-600 group-hover:text-white transition duration-500">
                                                <span
                                                    class="text-[8px] md:text-[10px] uppercase tracking-wider opacity-70 hidden md:block">Chặng</span>
                                                <span class="text-lg md:text-2xl">0{{ $index + 1 }}</span>
                                            </div>
                                            <h4 class="text-lg font-bold text-gray-900 md:hidden">{{ $stage->name }}</h4>
                                        </div>

                                        <div class="flex-1">
                                            {{-- Desktop Title --}}
                                            <div class="hidden md:flex flex-wrap items-center justify-between gap-2 mb-2">
                                                <h4
                                                    class="text-xl font-bold text-gray-900 group-hover:text-blue-600 transition">
                                                    {{ $stage->name }}</h4>
                                                <span
                                                    class="bg-green-50 text-green-600 text-xs font-bold px-3 py-1 rounded-full border border-green-100">
                                                    <i class="fa-solid fa-chalkboard-user mr-1"></i> {{ $stage->sessions }}
                                                    Buổi
                                                </span>
                                            </div>

                                            {{-- Mobile Session Badge --}}
                                            <div class="md:hidden mb-3">
                                                <span
                                                    class="bg-green-50 text-green-600 text-[10px] font-bold px-2 py-1 rounded-md border border-green-100">
                                                    <i class="fa-solid fa-chalkboard-user mr-1"></i> {{ $stage->sessions }}
                                                    Buổi
                                                </span>
                                            </div>

                                            <p class="text-gray-500 mb-4 text-sm leading-relaxed">{{ $stage->description }}
                                            </p>

                                            <div
                                                class="bg-gray-50 rounded-xl p-3 md:p-4 grid grid-cols-1 sm:grid-cols-2 gap-2 md:gap-3 text-sm">
                                                @foreach (explode(PHP_EOL, $stage->checklist) as $line)
                                                    @if (trim($line))
                                                        <div class="flex items-start gap-2 text-gray-700">
                                                            <i class="fa-solid fa-check text-blue-500 text-[10px] mt-1"></i>
                                                            <span class="text-xs md:text-sm">{{ trim($line) }}</span>
                                                        </div>
                                                    @endif
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>


                <div class="lg:col-span-4 order-1 lg:order-2">
                    <div class="sticky top-24 space-y-6 md:space-y-8">

                        {{-- Pricing Card --}}
                        <div class="bg-white rounded-2xl md:rounded-[2.5rem] p-6 md:p-8 border border-gray-100 shadow-xl md:shadow-2xl shadow-blue-100 relative overflow-hidden"
                            data-aos="zoom-in-up">

                            {{-- Decor --}}
                            <div
                                class="absolute top-0 right-0 w-24 h-24 md:w-32 md:h-32 bg-blue-600/5 rounded-full blur-3xl translate-x-10 -translate-y-10">
                            </div>

                            <div class="mb-6 relative z-10">
                                @if ($course->discount_badge)
                                    <span
                                        class="inline-block bg-red-100 text-red-600 px-3 py-1 rounded-lg text-[10px] md:text-xs font-black uppercase mb-3">
                                        {{ $course->discount_badge }} Ưu đãi
                                    </span>
                                @endif

                                <div class="flex items-end gap-3 flex-wrap">
                                    <h2
                                        class="text-3xl md:text-4xl font-black {{ $course->is_free ? 'text-green-600' : 'text-gray-900' }}">
                                        {{ $course->is_free ? 'Miễn phí' : number_format($course->sale_price, 0, ',', '.') . 'đ' }}
                                    </h2>
                                    @if ($course->is_discounted)
                                        <span
                                            class="text-base md:text-lg text-gray-400 line-through font-bold decoration-2 mb-1.5">
                                            {{ number_format($course->price, 0, ',', '.') }}đ
                                        </span>
                                    @endif
                                </div>

                                <p class="text-xs text-gray-500 font-bold mt-2 flex items-center gap-2">
                                    <span class="bg-blue-50 text-blue-700 px-2 py-1 rounded-md whitespace-nowrap">
                                        <i class="fa-regular fa-calendar-days mr-1"></i> Gói {{ $course->duration_month }}
                                        tháng
                                    </span>
                                    <span class="text-gray-300">|</span>
                                    <span class="whitespace-nowrap">
                                        <i class="fa-solid fa-book-open mr-1"></i> {{ $course->total_sessions }} Buổi
                                    </span>
                                </p>
                            </div>

                            <div class="space-y-3 mb-6 md:mb-8 relative z-10">

                                {{-- TRƯỜNG HỢP 1: CHƯA ĐĂNG NHẬP (GUEST) --}}
                                @guest
                                    {{-- Nút Đăng ký ngay: Mở Popup --}}
                                    <button type="button" @click="showRegister = true"
                                        class="w-full py-3 md:py-4 bg-blue-600 text-white rounded-xl md:rounded-2xl font-black text-base md:text-lg hover:bg-gray-900 transition-all shadow-xl shadow-blue-200 active:scale-95 flex items-center justify-center gap-2 group">
                                        <i class="fa-solid fa-cart-shopping group-hover:animate-bounce"></i>
                                        Đăng ký ngay
                                    </button>
                                @endguest


                                {{-- TRƯỜNG HỢP 2: ĐÃ ĐĂNG NHẬP (AUTH) --}}
                                @auth
                                    @include('client.courses.partials.button-cart', ['course' => $course])
                                @endauth

                            </div>

                            {{-- Features List --}}
                            <div class="space-y-3 md:space-y-4 pt-4 border-t border-gray-50">
                                <h5
                                    class="font-bold text-gray-900 uppercase text-[10px] md:text-xs tracking-widest mb-2 md:mb-4">
                                    Quyền lợi gói học:
                                </h5>

                                <div class="space-y-3">
                                    {{-- 1. Số buổi --}}
                                    <div class="flex items-center gap-3 text-gray-600 text-xs md:text-sm font-medium">
                                        <i class="fa-solid fa-chalkboard-user w-5 text-blue-600 flex-shrink-0"></i>
                                        <span>{{ $course->total_sessions }} Buổi học 1-1 Online</span>
                                    </div>

                                    {{-- 2. Tự chọn giảng viên --}}
                                    <div class="flex items-center gap-3 text-gray-600 text-xs md:text-sm font-medium">
                                        <i class="fa-solid fa-calendar-check w-5 text-blue-600 flex-shrink-0"></i>
                                        <span>Tự chọn giảng viên & Lịch học</span>
                                    </div>

                                    {{-- 3. Video Call --}}
                                    <div class="flex items-center gap-3 text-gray-600 text-xs md:text-sm font-medium">
                                        <i class="fa-solid fa-video w-5 text-blue-600 flex-shrink-0"></i>
                                        <span>Hệ thống Video Call độc quyền</span>
                                    </div>

                                    {{-- 4. Tài liệu --}}
                                    <div class="flex items-center gap-3 text-gray-600 text-xs md:text-sm font-medium">
                                        <i class="fa-solid fa-folder-open w-5 text-blue-600 flex-shrink-0"></i>
                                        <span>Kho tài liệu không giới hạn</span>
                                    </div>

                                    {{-- 5. Gia hạn --}}
                                    <div class="flex items-center gap-3 text-gray-600 text-xs md:text-sm font-medium">
                                        <i class="fa-solid fa-rotate w-5 text-blue-600 flex-shrink-0"></i>
                                        <span>Gia hạn ưu đãi khi hết hạn</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Support Card --}}
                        <div class="bg-gray-50 rounded-[2rem] p-6 text-center border border-gray-100 hidden lg:block">
                            <div
                                class="w-12 h-12 bg-white rounded-full flex items-center justify-center mx-auto mb-3 shadow-sm text-blue-600">
                                <i class="fa-solid fa-phone-volume"></i>
                            </div>
                            <h4 class="font-bold text-gray-900">Cần tư vấn lộ trình?</h4>
                            <a href="tel:19001000" class="text-blue-600 font-black text-lg hover:underline">1900 1000</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- 3. RELATED COURSES --}}
        @if ($relatedCourse->count() > 0)
            <section class="py-12 md:py-16 bg-gray-50 border-t border-gray-200">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="flex items-center justify-between mb-8 md:mb-10" data-aos="fade-up">
                        <div>
                            <h2 class="text-2xl md:text-3xl font-black text-gray-900 mb-1 md:mb-2">Khóa học liên quan</h2>
                            <p class="text-sm md:text-base text-gray-500">Lộ trình học phù hợp khác</p>
                        </div>
                        <a href="{{ route('courses', ['category' => $course->categories->first()->slug]) }}"
                            class="flex items-center gap-2 font-bold text-blue-600 hover:text-gray-900 transition">
                            Xem tất cả <i class="fa-solid fa-arrow-right-long"></i>
                        </a>
                    </div>

                    <div
                        class="flex md:grid md:grid-cols-2 lg:grid-cols-3 gap-6 overflow-x-auto hide-scrollbar snap-x snap-mandatory pb-4 md:pb-0">
                        @foreach ($relatedCourse as $key => $related)
                            <div class="min-w-[280px] md:min-w-0 snap-center course-card bg-white rounded-2xl md:rounded-[2.5rem] p-4 md:p-5 border border-gray-100 group shadow-sm h-full flex flex-col"
                                data-aos="fade-up" data-aos-delay="{{ $key * 100 }}">

                                {{-- Image --}}
                                <div
                                    class="relative h-40 md:h-48 rounded-xl md:rounded-[2rem] overflow-hidden mb-4 md:mb-6 flex-shrink-0">
                                    <img src="{{ $related->thumb }}"
                                        class="w-full h-full object-cover group-hover:scale-110 group-hover:rotate-1 transition duration-700">
                                    <div class="absolute top-3 left-3 md:top-4 md:left-4">
                                        <span
                                            class="bg-blue-600 text-white px-2 py-1 md:px-3 rounded-lg text-[8px] md:text-[10px] font-black uppercase">1
                                            On 1</span>
                                    </div>
                                </div>

                                <div class="px-1 flex-1 flex flex-col">
                                    <div class="flex items-center gap-2 mb-2 md:mb-3 text-blue-600">
                                        <i class="fa-solid fa-layer-group text-xs"></i>
                                        <a
                                            href="{{ route('courses', ['category' => $related->categories->first()->slug]) }}"><span
                                                class="text-[10px] font-black uppercase tracking-widest">{{ $related->categories->first()->name }}</span></a>
                                    </div>
                                    <a href="{{ route('courses.detail', $related->slug) }}">
                                        <h3
                                            class="text-base md:text-lg font-black text-gray-900 mb-3 group-hover:text-blue-600 transition-colors line-clamp-2">
                                            {{ $related->name }}
                                        </h3>
                                    </a>
                                    <div class="flex-1"></div>

                                    <div
                                        class="flex items-center justify-between pt-3 md:pt-4 mt-2 md:mt-4 border-t border-gray-100">
                                        <div>
                                            @if ($related->sale_price < $related->price && $related->sale_price > 0)
                                                <div class="flex items-center gap-2 mb-0.5">
                                                    <span
                                                        class="text-xs text-gray-400 line-through decoration-gray-300">{{ number_format($related->price) }}đ</span>
                                                    <span
                                                        class="text-[10px] font-bold text-red-500 bg-red-50 px-1.5 py-0.5 rounded">
                                                        -{{ round((($related->price - $related->sale_price) / $related->price) * 100) }}%
                                                    </span>
                                                </div>
                                                <p class="text-lg font-black text-gray-800">
                                                    {{ number_format($related->sale_price) }}<span
                                                        class="text-xs font-bold align-top">đ</span></p>
                                            @else
                                                <p class="text-xs text-gray-400 mb-0.5">Học phí</p>
                                                <p class="text-lg font-black text-gray-800">
                                                    {{ number_format($related->price) }}<span
                                                        class="text-xs font-bold align-top">đ</span></p>
                                            @endif
                                        </div>
                                        <a href="{{ route('courses.detail', $related->slug) }}"
                                            class="w-8 h-8 md:w-10 md:h-10 bg-gray-900 rounded-lg md:rounded-xl flex items-center justify-center text-white hover:bg-blue-600 transition-all">
                                            <i class="fa-solid fa-arrow-right text-xs md:text-sm"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>
        @endif

        @guest
            {{-- 4. FOOTER CTA --}}
            <section class="py-12 md:py-16 overflow-hidden border-t border-gray-100">
                <div class="max-w-7xl mx-auto px-4">
                    <div class="bg-blue-600 rounded-[2rem] md:rounded-[3.5rem] p-8 md:p-16 relative shadow-2xl shadow-blue-200 overflow-hidden"
                        data-aos="zoom-in">
                        <div
                            class="absolute top-0 right-0 w-40 h-40 md:w-80 md:h-80 bg-white/10 rounded-full blur-3xl -translate-y-1/2 translate-x-1/2">
                        </div>
                        <div class="text-center relative z-10">
                            <h2 class="text-2xl md:text-4xl font-black text-white mb-4 md:mb-6">Bạn vẫn còn phân vân?</h2>
                            <p class="text-blue-100 text-sm md:text-base mb-6 md:mb-8 max-w-2xl mx-auto">Đừng lo, hãy tham gia
                                học
                                thử miễn phí 2 buổi đầu tiên...</p>
                            <button @click="showRegister = true"
                                class="w-full md:w-auto bg-white text-blue-600 px-6 py-3 md:px-8 md:py-4 rounded-xl md:rounded-2xl font-black uppercase tracking-widest hover:bg-gray-900 hover:text-white transition shadow-lg text-xs md:text-sm">
                                Đăng ký học thử
                            </button>
                        </div>
                    </div>
                </div>
            </section>
        @endguest


        {{-- Add cart thành công --}}
        @include('vendor.cart.cart-add-success-modal')
    </main>


@endsection

@section('scripts')
    <script>
        function addToCart(courseId) {

            // Cập nhật số lượng ảo
            const cartCount = document.getElementById('cart-count');
            if (cartCount) cartCount.innerText = parseInt(cartCount.innerText) + 1;

        }
    </script>
@endsection
