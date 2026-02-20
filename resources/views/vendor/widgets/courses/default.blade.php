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
                        <p class="text-sm font-black text-gray-700">{{ $course->total_sessions }} Buổi</p>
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
