@extends('layouts.app')

@section('title', 'Về EngTalk - Hành trình kết nối tri thức')

@section('content')
    <main>
        <section class="relative h-[500px] flex items-center justify-center overflow-hidden">
            <div class="absolute inset-0 z-0">
                <img src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f?q=80&w=1920"
                    class="w-full h-full object-cover brightness-[0.4] blur-[2px]" alt="About Us">
            </div>
            <div class="relative z-10 text-center px-4 max-w-4xl mx-auto" data-aos="fade-up">
                <span class="text-blue-400 font-bold tracking-widest uppercase text-sm mb-4 block">Since 2020</span>
                <h1 class="text-4xl md:text-6xl font-extrabold text-white mb-6 leading-tight">Câu Chuyện Của Chúng Tôi</h1>
                <p class="text-lg md:text-xl text-gray-200 font-light leading-relaxed">
                    Hành trình xóa bỏ rào cản ngôn ngữ, mang cơ hội học tập chuẩn quốc tế đến với mọi gia đình Việt Nam bằng
                    công nghệ và sự tận tâm.
                </p>
            </div>
        </section>

        <section class="py-24 bg-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-16 items-center">
                    <div data-aos="fade-right">
                        <div
                            class="inline-block px-3 py-1 bg-blue-100 text-blue-600 rounded-full text-xs font-bold uppercase tracking-wider mb-4">
                            Sứ mệnh</div>
                        <h2 class="text-3xl md:text-5xl font-black text-gray-900 mb-6 leading-tight">Thay đổi tư duy <br>học
                            tiếng Anh</h2>
                        <p class="text-gray-600 leading-relaxed mb-6 text-lg">
                            EngTalk ra đời không chỉ để dạy tiếng Anh, mà để thay đổi cách người Việt tiếp cận ngôn ngữ này.
                            Chúng tôi tin rằng tiếng Anh không phải là môn học để trả bài, mà là công cụ để mở ra cánh cửa
                            thế giới.
                        </p>
                        <div class="space-y-4">
                            <div class="flex items-start gap-4">
                                <div
                                    class="w-10 h-10 bg-blue-50 rounded-full flex items-center justify-center text-blue-600 mt-1">
                                    <i class="fa-solid fa-bullseye"></i>
                                </div>
                                <div>
                                    <h4 class="font-bold text-gray-900">Cá nhân hóa tối đa</h4>
                                    <p class="text-sm text-gray-500">Mỗi học viên là một cá thể độc nhất với lộ trình riêng
                                        biệt.</p>
                                </div>
                            </div>
                            <div class="flex items-start gap-4">
                                <div
                                    class="w-10 h-10 bg-blue-50 rounded-full flex items-center justify-center text-blue-600 mt-1">
                                    <i class="fa-solid fa-certificate"></i>
                                </div>
                                <div>
                                    <h4 class="font-bold text-gray-900">Chuẩn hóa quốc tế</h4>
                                    <p class="text-sm text-gray-500">Giáo trình và phương pháp giảng dạy đạt chuẩn
                                        Cambridge.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="relative" data-aos="zoom-in">
                        <div class="absolute inset-0 bg-blue-600 rounded-3xl transform rotate-3 scale-105 opacity-10"></div>
                        <img src="https://images.unsplash.com/photo-1531482615713-2afd69097998?w=800"
                            class="rounded-3xl shadow-2xl relative z-10 w-full object-cover h-[500px]" alt="Office Life">

                        <div
                            class="absolute -bottom-10 -left-10 bg-white p-6 rounded-2xl shadow-xl z-20 hidden md:block animate-bounce-slow">
                            <p class="text-4xl font-black text-blue-600 mb-1">5+</p>
                            <p class="text-gray-500 text-xs font-bold uppercase">Năm kinh nghiệm</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="py-20 bg-gray-50 overflow-hidden">
            <div class="max-w-7xl mx-auto px-4">
                <div class="text-center max-w-3xl mx-auto mb-16" data-aos="fade-up">
                    <h2 class="text-3xl font-black text-gray-900 mb-4">Phương Pháp Đào Tạo 3C</h2>
                    <p class="text-gray-600">Công thức độc quyền giúp học viên EngTalk tiến bộ thần tốc chỉ sau 3 tháng.</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <div class="bg-white p-8 rounded-3xl shadow-sm hover:shadow-xl transition duration-300 border-t-4 border-blue-500"
                        data-aos="fade-up" data-aos-delay="0">
                        <div
                            class="w-16 h-16 bg-blue-50 rounded-2xl flex items-center justify-center text-3xl text-blue-600 mb-6">
                            <i class="fa-solid fa-comments"></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-3">Communication (Giao tiếp)</h3>
                        <p class="text-gray-500 text-sm leading-relaxed">Tập trung tối đa vào thời lượng nói. Xây dựng phản
                            xạ tự nhiên thông qua các tình huống thực tế thay vì học ngữ pháp chết.</p>
                    </div>
                    <div class="bg-white p-8 rounded-3xl shadow-sm hover:shadow-xl transition duration-300 border-t-4 border-green-500"
                        data-aos="fade-up" data-aos-delay="100">
                        <div
                            class="w-16 h-16 bg-green-50 rounded-2xl flex items-center justify-center text-3xl text-green-600 mb-6">
                            <i class="fa-solid fa-link"></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-3">Connection (Kết nối)</h3>
                        <p class="text-gray-500 text-sm leading-relaxed">Mô hình 1 kèm 1 giúp giáo viên thấu hiểu tâm lý,
                            điểm mạnh và điểm yếu của học viên để điều chỉnh tốc độ phù hợp.</p>
                    </div>
                    <div class="bg-white p-8 rounded-3xl shadow-sm hover:shadow-xl transition duration-300 border-t-4 border-purple-500"
                        data-aos="fade-up" data-aos-delay="200">
                        <div
                            class="w-16 h-16 bg-purple-50 rounded-2xl flex items-center justify-center text-3xl text-purple-600 mb-6">
                            <i class="fa-solid fa-laptop-code"></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-3">Convenience (Tiện lợi)</h3>
                        <p class="text-gray-500 text-sm leading-relaxed">Nền tảng công nghệ thông minh tích hợp AI, cho phép
                            học mọi lúc mọi nơi, xem lại bài giảng và làm bài tập ngay trên App.</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="py-20 bg-white">
            <div class="max-w-7xl mx-auto px-4 text-center">
                <h2 class="text-3xl font-black mb-16 text-gray-900">Giá Trị Cốt Lõi</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                    <div class="group p-6 rounded-2xl hover:bg-gray-50 transition duration-300" data-aos="zoom-in"
                        data-aos-delay="0">
                        <div class="text-5xl mb-6 transform group-hover:scale-110 transition duration-300">💎</div>
                        <h4 class="font-bold text-xl mb-3 text-gray-900">Chất lượng</h4>
                        <p class="text-gray-500 text-sm">Cam kết đầu ra bằng văn bản. Không tiến bộ, hoàn lại học phí.</p>
                    </div>
                    <div class="group p-6 rounded-2xl hover:bg-gray-50 transition duration-300" data-aos="zoom-in"
                        data-aos-delay="100">
                        <div class="text-5xl mb-6 transform group-hover:scale-110 transition duration-300">❤️</div>
                        <h4 class="font-bold text-xl mb-3 text-gray-900">Tận tâm</h4>
                        <p class="text-gray-500 text-sm">Đội ngũ CSKH hỗ trợ 24/7, đồng hành như một người bạn.</p>
                    </div>
                    <div class="group p-6 rounded-2xl hover:bg-gray-50 transition duration-300" data-aos="zoom-in"
                        data-aos-delay="200">
                        <div class="text-5xl mb-6 transform group-hover:scale-110 transition duration-300">🚀</div>
                        <h4 class="font-bold text-xl mb-3 text-gray-900">Đổi mới</h4>
                        <p class="text-gray-500 text-sm">Liên tục cập nhật giáo trình và công nghệ mới nhất thế giới.</p>
                    </div>
                    <div class="group p-6 rounded-2xl hover:bg-gray-50 transition duration-300" data-aos="zoom-in"
                        data-aos-delay="300">
                        <div class="text-5xl mb-6 transform group-hover:scale-110 transition duration-300">🤝</div>
                        <h4 class="font-bold text-xl mb-3 text-gray-900">Chính trực</h4>
                        <p class="text-gray-500 text-sm">Minh bạch trong học phí, lộ trình và kết quả đánh giá.</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="py-16 bg-blue-900 text-white relative overflow-hidden">
            <div
                class="absolute top-0 right-0 w-64 h-64 bg-blue-500 rounded-full mix-blend-multiply filter blur-3xl opacity-20">
            </div>
            <div class="max-w-7xl mx-auto px-4 grid grid-cols-2 md:grid-cols-4 gap-8 text-center relative z-10">
                <div>
                    <div class="text-4xl md:text-5xl font-black mb-2">10K+</div>
                    <div class="text-blue-200 text-xs md:text-sm uppercase tracking-widest font-bold">Học viên</div>
                </div>
                <div>
                    <div class="text-4xl md:text-5xl font-black mb-2">500+</div>
                    <div class="text-blue-200 text-xs md:text-sm uppercase tracking-widest font-bold">Giáo viên</div>
                </div>
                <div>
                    <div class="text-4xl md:text-5xl font-black mb-2">95%</div>
                    <div class="text-blue-200 text-xs md:text-sm uppercase tracking-widest font-bold">Hài lòng</div>
                </div>
                <div>
                    <div class="text-4xl md:text-5xl font-black mb-2">5+</div>
                    <div class="text-blue-200 text-xs md:text-sm uppercase tracking-widest font-bold">Năm phát triển</div>
                </div>
            </div>
        </section>

        <section class="py-24 bg-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-16" data-aos="fade-up">
                    <h2 class="text-3xl font-black text-gray-900">Gặp Gỡ Đội Ngũ Chuyên Gia</h2>
                    <p class="text-gray-500 mt-2">Những người đứng sau thành công của hàng nghìn học viên.</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
                    <div class="group text-center" data-aos="fade-up" data-aos-delay="0">
                        <div
                            class="relative w-48 h-48 mx-auto mb-6 rounded-full overflow-hidden border-4 border-gray-100 shadow-lg group-hover:border-blue-500 transition duration-300">
                            <img src="https://images.unsplash.com/photo-1560250097-0b93528c311a?w=500"
                                class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                        </div>
                        <h3 class="text-xl font-bold text-gray-900">Trần Minh Tuấn</h3>
                        <p class="text-blue-600 font-bold text-sm uppercase mb-3">Founder & CEO</p>
                        <p class="text-gray-500 text-sm px-4">Thạc sĩ Giáo dục Đại học Harvard. 10 năm kinh nghiệm quản lý
                            các tổ chức giáo dục quốc tế.</p>
                        <div
                            class="flex justify-center gap-3 mt-4 opacity-0 group-hover:opacity-100 transition duration-300">
                            <a href="#" class="text-gray-400 hover:text-blue-600"><i
                                    class="fa-brands fa-linkedin text-xl"></i></a>
                            <a href="#" class="text-gray-400 hover:text-blue-400"><i
                                    class="fa-brands fa-twitter text-xl"></i></a>
                        </div>
                    </div>

                    <div class="group text-center" data-aos="fade-up" data-aos-delay="100">
                        <div
                            class="relative w-48 h-48 mx-auto mb-6 rounded-full overflow-hidden border-4 border-gray-100 shadow-lg group-hover:border-blue-500 transition duration-300">
                            <img src="https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?w=500"
                                class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                        </div>
                        <h3 class="text-xl font-bold text-gray-900">Sarah Nguyen</h3>
                        <p class="text-blue-600 font-bold text-sm uppercase mb-3">Giám đốc Đào tạo</p>
                        <p class="text-gray-500 text-sm px-4">Cựu giám khảo IELTS. Chuyên gia xây dựng chương trình giảng
                            dạy chuẩn Cambridge.</p>
                        <div
                            class="flex justify-center gap-3 mt-4 opacity-0 group-hover:opacity-100 transition duration-300">
                            <a href="#" class="text-gray-400 hover:text-blue-600"><i
                                    class="fa-brands fa-linkedin text-xl"></i></a>
                        </div>
                    </div>

                    <div class="group text-center" data-aos="fade-up" data-aos-delay="200">
                        <div
                            class="relative w-48 h-48 mx-auto mb-6 rounded-full overflow-hidden border-4 border-gray-100 shadow-lg group-hover:border-blue-500 transition duration-300">
                            <img src="https://images.unsplash.com/photo-1519085360753-af0119f7cbe7?w=500"
                                class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                        </div>
                        <h3 class="text-xl font-bold text-gray-900">David Lee</h3>
                        <p class="text-blue-600 font-bold text-sm uppercase mb-3">Cố vấn Công nghệ</p>
                        <p class="text-gray-500 text-sm px-4">Kỹ sư AI tại Silicon Valley. Người đứng sau nền tảng phân
                            tích giọng nói độc quyền của EngTalk.</p>
                        <div
                            class="flex justify-center gap-3 mt-4 opacity-0 group-hover:opacity-100 transition duration-300">
                            <a href="#" class="text-gray-400 hover:text-blue-600"><i
                                    class="fa-brands fa-linkedin text-xl"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="py-20 bg-gray-50">
            <div class="max-w-4xl mx-auto px-4">
                <h2 class="text-3xl font-black text-center text-gray-900 mb-16">Chặng Đường Phát Triển</h2>
                <div
                    class="space-y-8 relative before:absolute before:inset-0 before:ml-5 before:-translate-x-px md:before:mx-auto md:before:translate-x-0 before:h-full before:w-0.5 before:bg-gradient-to-b before:from-transparent before:via-blue-300 before:to-transparent">

                    <div class="relative flex items-center justify-between md:justify-normal md:odd:flex-row-reverse group is-active"
                        data-aos="fade-up">
                        <div
                            class="flex items-center justify-center w-10 h-10 rounded-full border border-white bg-blue-600 text-white shadow shrink-0 md:order-1 md:group-odd:-translate-x-1/2 md:group-even:translate-x-1/2">
                            <i class="fa-solid fa-flag"></i>
                        </div>
                        <div
                            class="w-[calc(100%-4rem)] md:w-[calc(50%-2.5rem)] bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                            <div class="font-bold text-blue-600 mb-1">2020</div>
                            <h4 class="font-bold text-gray-900">Thành lập EngTalk</h4>
                            <p class="text-gray-500 text-sm mt-2">Bắt đầu với niềm đam mê giáo dục và 5 giáo viên đầu tiên.
                            </p>
                        </div>
                    </div>

                    <div class="relative flex items-center justify-between md:justify-normal md:odd:flex-row-reverse group is-active"
                        data-aos="fade-up">
                        <div
                            class="flex items-center justify-center w-10 h-10 rounded-full border border-white bg-blue-400 text-white shadow shrink-0 md:order-1 md:group-odd:-translate-x-1/2 md:group-even:translate-x-1/2">
                            <i class="fa-solid fa-users"></i>
                        </div>
                        <div
                            class="w-[calc(100%-4rem)] md:w-[calc(50%-2.5rem)] bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                            <div class="font-bold text-blue-600 mb-1">2022</div>
                            <h4 class="font-bold text-gray-900">Đạt mốc 1.000 Học viên</h4>
                            <p class="text-gray-500 text-sm mt-2">Mở rộng quy mô với hơn 50 giáo viên bản ngữ.</p>
                        </div>
                    </div>

                    <div class="relative flex items-center justify-between md:justify-normal md:odd:flex-row-reverse group is-active"
                        data-aos="fade-up">
                        <div
                            class="flex items-center justify-center w-10 h-10 rounded-full border border-white bg-blue-400 text-white shadow shrink-0 md:order-1 md:group-odd:-translate-x-1/2 md:group-even:translate-x-1/2">
                            <i class="fa-solid fa-rocket"></i>
                        </div>
                        <div
                            class="w-[calc(100%-4rem)] md:w-[calc(50%-2.5rem)] bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                            <div class="font-bold text-blue-600 mb-1">2024</div>
                            <h4 class="font-bold text-gray-900">Ra mắt Nền tảng 2.0</h4>
                            <p class="text-gray-500 text-sm mt-2">Tích hợp AI phân tích giọng nói và ứng dụng di động.</p>
                        </div>
                    </div>

                    <div class="relative flex items-center justify-between md:justify-normal md:odd:flex-row-reverse group is-active"
                        data-aos="fade-up">
                        <div
                            class="flex items-center justify-center w-10 h-10 rounded-full border border-white bg-purple-600 text-white shadow shrink-0 md:order-1 md:group-odd:-translate-x-1/2 md:group-even:translate-x-1/2">
                            <i class="fa-solid fa-star"></i>
                        </div>
                        <div
                            class="w-[calc(100%-4rem)] md:w-[calc(50%-2.5rem)] bg-white p-6 rounded-2xl shadow-sm border border-gray-100 border-l-4 border-l-purple-600">
                            <div class="font-bold text-purple-600 mb-1">Hiện tại</div>
                            <h4 class="font-bold text-gray-900">Top 3 EdTech Việt Nam</h4>
                            <p class="text-gray-500 text-sm mt-2">Tiếp tục sứ mệnh đưa tiếng Anh đến 1 triệu người Việt.
                            </p>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <section class="py-24 bg-white">
            <div class="max-w-5xl mx-auto px-4 text-center">
                <h2 class="text-4xl md:text-5xl font-black text-gray-900 mb-6">Bạn đã sẵn sàng thay đổi tương lai?</h2>
                <p class="text-gray-500 text-lg mb-10 max-w-2xl mx-auto">Đừng để tiếng Anh là rào cản ngăn bạn đến với
                    những cơ hội tốt hơn. Hãy để EngTalk đồng hành cùng bạn.</p>
                <div class="flex flex-col sm:flex-row justify-center gap-4">
                    <button @click="showLogin = false; showRegister = true"
                        class="px-10 py-4 bg-blue-600 text-white rounded-full font-bold shadow-xl hover:bg-blue-700 hover:-translate-y-1 transition transform flex items-center justify-center gap-2">
                        Đăng ký học thử ngay <i class="fa-solid fa-arrow-right"></i>
                    </button>
                    <a href="{{ route('courses') }}"
                        class="px-10 py-4 bg-gray-100 text-gray-900 rounded-full font-bold hover:bg-gray-200 transition">
                        Xem các khóa học
                    </a>
                </div>
            </div>
        </section>
    </main>

@endsection
