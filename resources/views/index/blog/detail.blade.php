@extends('layouts.app')

@section('title', 'Chi tiết bài viết: Tiêu đề bài viết Demo')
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
        }
    </style>
@endsection

@section('content')
    <main class="pt-10 pb-20">

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mb-8">
            <nav class="flex text-sm font-medium text-gray-500">
                <a href="/" class="hover:text-blue-600">Trang chủ</a>
                <span class="mx-2">/</span>
                <a href="/blog" class="hover:text-blue-600">Tin tức</a>
                <span class="mx-2">/</span>
                <span class="text-gray-900 truncate">Khai trương không gian xanh EngTalk</span>
            </nav>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12">

                <article class="lg:col-span-8">

                    <header class="mb-8">
                        <span
                            class="text-blue-600 font-bold text-sm uppercase tracking-wider bg-blue-50 px-3 py-1 rounded-full">Sự
                            kiện EngTalk</span>
                        <h1 class="text-3xl md:text-5xl font-extrabold text-gray-900 mt-4 mb-6 leading-tight">
                            EngTalk chính thức khai trương "Campus Xanh" - Đột phá mới trong không gian giáo dục 4.0
                        </h1>

                        <div class="flex items-center gap-4 border-b border-gray-100 pb-8">
                            <img src="https://i.pravatar.cc/150?u=admin"
                                class="w-12 h-12 rounded-full border-2 border-white shadow-sm">
                            <div>
                                <p class="text-sm font-bold text-gray-900">Tuấn Quách <span
                                        class="text-gray-400 font-normal mx-1">|</span> Biên tập viên</p>
                                <p class="text-sm text-gray-500">24 Tháng 12, 2025 • 6 phút đọc</p>
                            </div>
                            <div class="ml-auto flex gap-2">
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
                            </div>
                        </div>
                    </header>

                    <div class="mb-10 rounded-2xl overflow-hidden shadow-lg">
                        <img src="https://images.unsplash.com/photo-1523240795612-9a054b0db644?w=1200"
                            class="w-full h-auto object-cover" alt="Featured Image">
                        <p class="text-center text-sm text-gray-500 mt-2 italic">Không gian học tập mở tại cơ sở mới của
                            EngTalk</p>
                    </div>

                    <div class="prose prose-lg max-w-none text-gray-700 leading-relaxed">
                        <p class="text-xl font-medium text-gray-900 mb-6">
                            <span class="text-6xl float-left mr-3 mt-[-10px] font-black text-blue-600">T</span>
                            ráii ngược với áp lực của cuộc sống đô thị ồn ào, khuôn viên mới của EngTalk được thiết kế như
                            một "khu rừng thu nhỏ" giữa lòng thành phố, mang lại trải nghiệm học tập hoàn toàn khác biệt.
                        </p>

                        <p class="mb-6">
                            Theo nghiên cứu từ Đại học Harvard, không gian xanh có khả năng tăng cường sự tập trung lên đến
                            30% và giảm mức độ cortisol (hormone gây căng thẳng) đáng kể. Hiểu được điều này, EngTalk đã đầu
                            tư hơn 5 tỷ đồng để cải tạo hệ thống cơ sở vật chất, đưa thiên nhiên vào từng lớp học.
                        </p>

                        <h2 class="text-2xl font-bold text-gray-900 mt-10 mb-4 flex items-center gap-2">
                            <span class="w-1 h-8 bg-blue-600 block"></span>
                            1. Tại sao lại là "Campus Xanh"?
                        </h2>
                        <p class="mb-4">Không chỉ là những chậu cây cảnh trang trí thông thường, Campus mới sở hữu hệ
                            thống lọc không khí tự nhiên với hơn 200 loại thực vật. Điều này tạo ra một bầu không khí trong
                            lành, giúp não bộ của học viên luôn ở trạng thái minh mẫn nhất để tiếp thu ngôn ngữ.</p>

                        <blockquote
                            class="border-l-4 border-blue-600 bg-blue-50 p-6 my-8 italic text-gray-800 rounded-r-lg">
                            "Mục tiêu của chúng tôi không chỉ là dạy tiếng Anh, mà là tạo ra một môi trường nơi học viên cảm
                            thấy hạnh phúc khi đến lớp. Khi tâm trí thư thái, ngôn ngữ sẽ đi vào tiềm thức một cách tự
                            nhiên."
                            <footer class="mt-2 text-sm font-bold not-italic text-blue-600">— Ông Nguyễn Văn A, CEO EngTalk
                            </footer>
                        </blockquote>

                        <h2 class="text-2xl font-bold text-gray-900 mt-10 mb-4 flex items-center gap-2">
                            <span class="w-1 h-8 bg-blue-600 block"></span>
                            2. Công nghệ hỗ trợ học tập 4.0
                        </h2>
                        <p class="mb-4">Bên cạnh mảng xanh, các phòng học 1:1 đều được trang bị:</p>
                        <ul class="list-disc list-inside space-y-2 mb-6 ml-4">
                            <li>Màn hình tương tác thông minh 4K.</li>
                            <li>Hệ thống cách âm tiêu chuẩn studio để luyện phát âm chuẩn xác.</li>
                            <li>Phần mềm AI phân tích lỗi sai ngay lập tức.</li>
                        </ul>

                        <img src="https://images.unsplash.com/photo-1531482615713-2afd69097998?w=1000"
                            class="rounded-xl my-8 w-full shadow-md" alt="Lớp học thông minh">

                        <h2 class="text-2xl font-bold text-gray-900 mt-10 mb-4 flex items-center gap-2">
                            <span class="w-1 h-8 bg-blue-600 block"></span>
                            3. Ưu đãi dịp khai trương
                        </h2>
                        <p class="mb-6">Nhân dịp đặc biệt này, EngTalk dành tặng 100 suất học bổng trải nghiệm Campus Xanh
                            trị giá 2.000.000đ cho những học viên đăng ký sớm nhất trong tháng này.</p>
                    </div>

                    <div class="flex flex-wrap gap-2 mt-12 pt-8 border-t border-gray-100">
                        <span class="text-sm font-bold text-gray-500 mr-2">Tags:</span>
                        <a href="#"
                            class="px-3 py-1 bg-gray-100 text-gray-600 rounded-full text-sm hover:bg-blue-600 hover:text-white transition">EngTalk
                            Event</a>
                        <a href="#"
                            class="px-3 py-1 bg-gray-100 text-gray-600 rounded-full text-sm hover:bg-blue-600 hover:text-white transition">Học
                            tiếng Anh</a>
                        <a href="#"
                            class="px-3 py-1 bg-gray-100 text-gray-600 rounded-full text-sm hover:bg-blue-600 hover:text-white transition">Không
                            gian xanh</a>
                    </div>

                    <div class="bg-gray-50 p-6 rounded-xl mt-10 flex items-start gap-4">
                        <img src="https://i.pravatar.cc/150?u=admin" class="w-16 h-16 rounded-full border-2 border-white">
                        <div>
                            <h4 class="font-bold text-gray-900 text-lg">Tuấn Quách</h4>
                            <p class="text-sm text-blue-600 mb-2">Senior Content Creator</p>
                            <p class="text-sm text-gray-600">Với 5 năm kinh nghiệm trong lĩnh vực giáo dục, tôi mong muốn
                                mang đến những góc nhìn mới mẻ và phương pháp học tập hiệu quả nhất cho cộng đồng người học
                                tiếng Anh.</p>
                        </div>
                    </div>

                </article>


                <aside class="lg:col-span-4 space-y-8">

                    <div class="relative">
                        <input type="text" placeholder="Tìm kiếm bài viết..."
                            class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-lg focus:outline-none focus:border-blue-600 transition">
                        <button class="absolute right-3 top-3 text-gray-400 hover:text-blue-600">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                        </button>
                    </div>

                    <div class="bg-white border border-gray-100 rounded-xl p-6 shadow-sm lg:sticky top-24">
                        <h3 class="font-bold text-lg text-gray-900 mb-4 flex items-center gap-2">
                            <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4 6h16M4 12h16M4 18h7"></path>
                            </svg>
                            Mục lục bài viết
                        </h3>
                        <ul class="space-y-3 text-sm text-gray-600 custom-scrollbar max-h-[60vh] overflow-y-auto">
                            <li>
                                <a href="#" class="hover:text-blue-600 flex gap-2">
                                    <span class="text-blue-600 font-bold">1.</span> Tại sao lại là "Campus Xanh"?
                                </a>
                            </li>
                            <li>
                                <a href="#" class="hover:text-blue-600 flex gap-2">
                                    <span class="text-blue-600 font-bold">2.</span> Công nghệ hỗ trợ học tập 4.0
                                </a>
                            </li>
                            <li>
                                <a href="#" class="hover:text-blue-600 flex gap-2">
                                    <span class="text-blue-600 font-bold">3.</span> Ưu đãi dịp khai trương
                                </a>
                            </li>
                        </ul>
                    </div>

                    <div class="bg-blue-600 rounded-xl p-6 text-white text-center">
                        <h3 class="font-bold text-xl mb-2">Đăng ký nhận tin</h3>
                        <p class="text-blue-100 text-sm mb-4">Nhận các mẹo học tiếng Anh và tài liệu IELTS miễn phí hàng
                            tuần.</p>
                        <input type="email" placeholder="Email của bạn"
                            class="w-full px-4 py-2 rounded-lg text-gray-900 mb-3 outline-none">
                        <button class="w-full py-2 bg-gray-900 rounded-lg font-bold hover:bg-gray-800 transition">Đăng ký
                            ngay</button>
                    </div>

                    <div>
                        <div class="flex items-center gap-2 mb-4">
                            <div class="w-1 h-6 bg-red-600"></div>
                            <h3 class="font-bold text-lg uppercase">Bài viết nổi bật</h3>
                        </div>
                        <div class="space-y-4">
                            <a href="#" class="flex gap-4 group">
                                <div class="w-24 h-24 flex-shrink-0 overflow-hidden rounded-lg">
                                    <img src="https://images.unsplash.com/photo-1543269865-cbf427effbad?w=200"
                                        class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                                </div>
                                <div>
                                    <h4
                                        class="font-bold text-sm text-gray-900 group-hover:text-blue-600 line-clamp-2 mb-1">
                                        Phương pháp Shadowing giúp bạn nói như người bản xứ</h4>
                                    <span class="text-xs text-gray-400">12/12/2025</span>
                                </div>
                            </a>
                            <a href="#" class="flex gap-4 group">
                                <div class="w-24 h-24 flex-shrink-0 overflow-hidden rounded-lg">
                                    <img src="https://images.unsplash.com/photo-1516321318423-f06f85e504b3?w=200"
                                        class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                                </div>
                                <div>
                                    <h4
                                        class="font-bold text-sm text-gray-900 group-hover:text-blue-600 line-clamp-2 mb-1">
                                        Lộ trình tự học IELTS 6.5 cho người bận rộn</h4>
                                    <span class="text-xs text-gray-400">10/12/2025</span>
                                </div>
                            </a>
                            <a href="#" class="flex gap-4 group">
                                <div class="w-24 h-24 flex-shrink-0 overflow-hidden rounded-lg">
                                    <img src="https://images.unsplash.com/photo-1551076805-e1869033e561?w=200"
                                        class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                                </div>
                                <div>
                                    <h4
                                        class="font-bold text-sm text-gray-900 group-hover:text-blue-600 line-clamp-2 mb-1">
                                        5 lỗi sai kinh điển khi phát âm ending sounds</h4>
                                    <span class="text-xs text-gray-400">08/12/2025</span>
                                </div>
                            </a>
                        </div>
                    </div>

                </aside>
            </div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-20 pt-10 border-t border-gray-200">
            <div class="flex items-center gap-3 mb-8">
                <div class="w-1.5 h-8 bg-blue-600"></div>
                <h2 class="text-2xl font-black text-gray-900 uppercase">Có thể bạn quan tâm</h2>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="group cursor-pointer">
                    <div class="overflow-hidden rounded-lg mb-3 h-40 shadow-sm">
                        <img src="https://images.unsplash.com/photo-1576091160550-2173dba999ef?w=400"
                            class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                    </div>
                    <h4
                        class="font-bold text-base leading-snug text-gray-900 group-hover:text-blue-600 transition line-clamp-2">
                        Bí quyết ghi nhớ 50 từ vựng mỗi ngày không bao giờ quên
                    </h4>
                </div>
                <div class="group cursor-pointer">
                    <div class="overflow-hidden rounded-lg mb-3 h-40 shadow-sm">
                        <img src="https://images.unsplash.com/photo-1584036561566-baf8f5f1b144?w=400"
                            class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                    </div>
                    <h4
                        class="font-bold text-base leading-snug text-gray-900 group-hover:text-blue-600 transition line-clamp-2">
                        Học tiếng Anh qua bài hát: Vừa chơi vừa học hiệu quả
                    </h4>
                </div>
                <div class="group cursor-pointer">
                    <div class="overflow-hidden rounded-lg mb-3 h-40 shadow-sm">
                        <img src="https://images.unsplash.com/photo-1505252585461-04db1eb84625?w=400"
                            class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                    </div>
                    <h4
                        class="font-bold text-base leading-snug text-gray-900 group-hover:text-blue-600 transition line-clamp-2">
                        Chiến thuật làm bài Reading IELTS đạt điểm tối đa
                    </h4>
                </div>
                <div class="group cursor-pointer">
                    <div class="overflow-hidden rounded-lg mb-3 h-40 shadow-sm">
                        <img src="https://images.unsplash.com/photo-1559757175-5700dde675bc?w=400"
                            class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                    </div>
                    <h4
                        class="font-bold text-base leading-snug text-gray-900 group-hover:text-blue-600 transition line-clamp-2">
                        Làm sao để duy trì động lực học tiếng Anh mỗi ngày?
                    </h4>
                </div>
            </div>
        </div>

    </main>
@endsection
