@extends('layouts.app')

@section('title', 'Blog & News | EngTalk')


@section('content')
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-10 pb-20">

        <div class="flex items-center gap-3 mb-8 border-b border-gray-200 pb-4">
            <div class="w-1.5 h-8 bg-red-600"></div>
            <h1 class="text-3xl font-extrabold text-gray-900 uppercase tracking-tight">Tin Mới Nhất</h1>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-12">
            <div class="lg:col-span-2 group cursor-pointer">
                <div class="overflow-hidden rounded-lg mb-4 shadow-sm relative">
                    <img src="https://images.unsplash.com/photo-1523240795612-9a054b0db644?w=1000"
                        class="w-full h-[300px] md:h-[450px] object-cover group-hover:scale-105 transition duration-700 ease-in-out"
                        alt="Main News">
                    <span
                        class="absolute top-4 left-4 bg-red-600 text-white text-xs font-bold px-3 py-1 rounded shadow-sm uppercase">Nổi
                        bật</span>
                </div>
                <div class="flex items-center gap-3 mb-3 text-sm text-gray-500 font-medium">
                    <span class="text-blue-600 font-bold uppercase">Sự kiện EngTalk</span>
                    <span>•</span>
                    <span>24/12/2025</span>
                </div>
                <h2
                    class="text-2xl md:text-4xl font-extrabold text-gray-900 leading-tight mb-4 group-hover:text-blue-600 transition">
                    <a href="{{ route('blog.detail') }}">Khai trương cơ sở mới với không gian xanh giúp tăng 30% hiệu quả
                        tiếp thu ngôn ngữ</a>
                </h2>
                <p class="text-gray-600 text-base md:text-lg leading-relaxed line-clamp-3">
                    EngTalk chính thức đưa vào hoạt động "Campus Xanh" tại trung tâm thành phố. Với thiết kế mở và hơn 200
                    loại cây xanh, đây được kỳ vọng là không gian lý tưởng giúp học viên giải tỏa căng thẳng và tự tin giao
                    tiếp...
                </p>
            </div>

            <div class="flex flex-col gap-8 h-full">
                <div class="group cursor-pointer flex-1 flex flex-col">
                    <div class="overflow-hidden rounded-lg mb-3 shadow-sm h-48 md:h-auto flex-shrink-0 relative">
                        <img src="https://images.unsplash.com/photo-1543269865-cbf427effbad?w=600"
                            class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                    </div>
                    <h3 class="font-bold text-xl leading-snug text-gray-900 group-hover:text-blue-600 transition mt-auto">
                        90% người mất gốc tiếng Anh thành công nhờ phương pháp Shadowing mỗi sáng
                    </h3>
                </div>
                <div class="group cursor-pointer flex-1 flex flex-col border-t border-gray-100 pt-6">
                    <div class="overflow-hidden rounded-lg mb-3 shadow-sm h-48 md:h-auto flex-shrink-0 relative">
                        <img src="https://images.unsplash.com/photo-1516321318423-f06f85e504b3?w=600"
                            class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                    </div>
                    <h3 class="font-bold text-xl leading-snug text-gray-900 group-hover:text-blue-600 transition mt-auto">
                        Triệu chứng "ngại nói" trước đám đông và 3 bước khắc phục tại nhà
                    </h3>
                </div>
            </div>
        </div>

        <div class="border-t-2 border-gray-100 pt-10 mb-16">
            <div class="flex items-center justify-between mb-8">
                <h2 class="text-2xl font-black text-gray-900 uppercase italic">Góc Chia Sẻ</h2>
                <div class="h-px bg-gray-200 flex-1 mx-6 hidden md:block"></div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="group cursor-pointer">
                    <div class="overflow-hidden rounded-lg mb-3 h-40 shadow-sm">
                        <img src="https://images.unsplash.com/photo-1505252585461-04db1eb84625?w=400"
                            class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                    </div>
                    <div class="text-xs text-blue-600 font-bold mb-1 uppercase">Mẹo học tập</div>
                    <h4
                        class="font-bold text-base leading-snug text-gray-900 group-hover:text-blue-600 transition line-clamp-2">
                        Điều gì xảy ra với não bộ khi bạn học từ vựng vào 5 giờ sáng?
                    </h4>
                </div>
                <div class="group cursor-pointer">
                    <div class="overflow-hidden rounded-lg mb-3 h-40 shadow-sm">
                        <img src="https://images.unsplash.com/photo-1551076805-e1869033e561?w=400"
                            class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                    </div>
                    <div class="text-xs text-blue-600 font-bold mb-1 uppercase">Tin tức</div>
                    <h4
                        class="font-bold text-base leading-snug text-gray-900 group-hover:text-blue-600 transition line-clamp-2">
                        Giám đốc EngTalk được vinh danh Top 10 Lãnh đạo giáo dục tiêu biểu 2024
                    </h4>
                </div>
                <div class="group cursor-pointer">
                    <div class="overflow-hidden rounded-lg mb-3 h-40 shadow-sm">
                        <img src="https://images.unsplash.com/photo-1516549655169-df83a0774514?w=400"
                            class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                    </div>
                    <div class="text-xs text-blue-600 font-bold mb-1 uppercase">Tài liệu</div>
                    <h4
                        class="font-bold text-base leading-snug text-gray-900 group-hover:text-blue-600 transition line-clamp-2">
                        Tiếp nhận bộ giáo trình Cambridge mới: Chuyên gia chỉ ra 5 điểm cần lưu ý
                    </h4>
                </div>
                <div class="group cursor-pointer">
                    <div class="overflow-hidden rounded-lg mb-3 h-40 shadow-sm">
                        <img src="https://images.unsplash.com/photo-1584036561566-baf8f5f1b144?w=400"
                            class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                    </div>
                    <div class="text-xs text-blue-600 font-bold mb-1 uppercase">Cảnh báo</div>
                    <h4
                        class="font-bold text-base leading-snug text-gray-900 group-hover:text-blue-600 transition line-clamp-2">
                        Gánh hậu quả vì chọn sai trung tâm luyện thi IELTS cấp tốc giá rẻ
                    </h4>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-4 gap-12 border-t border-gray-200 pt-16">

            <div class="lg:col-span-3 space-y-12">
                <h2 class="text-xl font-black text-gray-900 uppercase tracking-widest mb-8">Tất cả bài viết</h2>

                @for ($i = 1; $i <= 5; $i++)
                    <article class="flex flex-col md:flex-row gap-6 group cursor-pointer border-b border-gray-100 pb-12">
                        <div class="md:w-1/3 h-52 overflow-hidden rounded-lg flex-shrink-0 shadow-sm">
                            <img src="https://images.unsplash.com/photo-1456513080510-7bf3a84b82f8?w=600"
                                class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                        </div>
                        <div class="flex-1">
                            <div class="flex items-center gap-2 text-xs font-bold text-blue-600 mb-2 uppercase">
                                <span>Hành trình học tập</span>
                                <span class="text-gray-300">•</span>
                                <span class="text-gray-400">10 phút đọc</span>
                            </div>
                            <h3
                                class="text-xl md:text-2xl font-bold text-gray-900 mb-3 group-hover:text-blue-600 transition">
                                Bí quyết chinh phục 7.5 IELTS khi chỉ có 2 tiếng học mỗi ngày cho người bận rộn
                            </h3>
                            <p class="text-gray-500 text-sm md:text-base line-clamp-3 mb-4 leading-relaxed">
                                Bạn không cần phải dành 10 tiếng mỗi ngày để học tiếng Anh. Quan trọng là sự tập trung và
                                phương pháp đúng đắn. Hãy cùng khám phá lộ trình tối ưu hóa thời gian...
                            </p>
                            <div class="text-xs text-gray-400 font-bold uppercase tracking-wider">
                                Bởi Admin EngTalk — 20/12/2025
                            </div>
                        </div>
                    </article>
                @endfor

                <div class="pt-8 flex items-center justify-center gap-2">
                    <button
                        class="w-10 h-10 rounded border border-gray-200 flex items-center justify-center text-gray-400 hover:bg-gray-50 transition"><i
                            class="fa-solid fa-chevron-left"></i></button>
                    <button class="w-10 h-10 rounded bg-blue-600 text-white font-bold shadow-md shadow-blue-200">1</button>
                    <button
                        class="w-10 h-10 rounded border border-gray-200 text-gray-600 font-bold hover:bg-gray-50 transition">2</button>
                    <button
                        class="w-10 h-10 rounded border border-gray-200 text-gray-600 font-bold hover:bg-gray-50 transition">3</button>
                    <button
                        class="w-10 h-10 rounded border border-gray-200 flex items-center justify-center text-gray-600 hover:bg-gray-50 transition"><i
                            class="fa-solid fa-chevron-right"></i></button>
                </div>
            </div>

            <aside class="lg:col-span-1 space-y-10">

                <div class="bg-gray-50 p-6 rounded-lg">
                    <h3 class="text-sm font-black uppercase tracking-widest text-gray-900 mb-6 flex items-center gap-2">
                        <span class="w-1 h-4 bg-red-600"></span> Đọc nhiều nhất
                    </h3>
                    <div class="space-y-6">
                        @for ($j = 1; $j <= 4; $j++)
                            <div class="flex gap-4 group cursor-pointer">
                                <span
                                    class="text-2xl font-black text-gray-200 group-hover:text-blue-600 transition">0{{ $j }}</span>
                                <h4
                                    class="text-sm font-bold text-gray-800 leading-snug group-hover:text-blue-600 transition line-clamp-2">
                                    Tổng hợp 50 câu giao tiếp tiếng Anh công sở giúp bạn "ghi điểm" với sếp
                                </h4>
                            </div>
                        @endfor
                    </div>
                </div>

                <div class="bg-blue-600 rounded-lg p-6 text-white text-center">
                    <h3 class="font-bold text-lg mb-2">Học Thử Miễn Phí!</h3>
                    <p class="text-sm text-blue-100 mb-4">Nhận bài test trình độ và tư vấn lộ trình 1:1 cùng chuyên gia.</p>
                    <button
                        class="w-full py-3 bg-white text-blue-600 font-bold rounded hover:bg-blue-50 transition uppercase text-xs">Đăng
                        ký ngay</button>
                </div>

                <div>
                    <h3 class="text-sm font-black uppercase tracking-widest text-gray-900 mb-4">Danh mục</h3>
                    <ul class="space-y-2">
                        <li><a href="#"
                                class="text-gray-600 hover:text-blue-600 text-sm flex justify-between"><span>Kinh nghiệm học
                                    tập</span> <span class="text-gray-300">(12)</span></a></li>
                        <li><a href="#"
                                class="text-gray-600 hover:text-blue-600 text-sm flex justify-between"><span>Tài liệu
                                    IELTS</span> <span class="text-gray-300">(08)</span></a></li>
                        <li><a href="#"
                                class="text-gray-600 hover:text-blue-600 text-sm flex justify-between"><span>Sự kiện</span>
                                <span class="text-gray-300">(05)</span></a></li>
                    </ul>
                </div>

            </aside>
        </div>

    </main>
@endsection
