@extends('layouts.admin')

@section('title', 'Tổng quan Dashboard')

@section('content')
    <!-- Welcome Banner -->
    <div class="mb-8 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h2 class="text-2xl font-black text-gray-800">Xin chào, Admin! 👋</h2>
            <p class="text-gray-500 text-sm mt-1">Dưới đây là báo cáo hoạt động trong ngày hôm nay.</p>
        </div>
        <div class="flex gap-2">
            <button
                class="px-4 py-2 bg-white border border-gray-200 text-gray-600 rounded-xl text-sm font-bold hover:bg-gray-50 transition shadow-sm">
                <i class="fa-solid fa-download mr-1"></i> Xuất báo cáo
            </button>
            <select
                class="px-4 py-2 bg-blue-600 text-white border-none rounded-xl text-sm font-bold outline-none cursor-pointer shadow-lg shadow-blue-200 hover:bg-blue-700 transition">
                <option value="today">Hôm nay</option>
                <option value="week">Tuần này</option>
                <option value="month" selected>Tháng này</option>
            </select>
        </div>
    </div>

    <!-- STATS CARDS (Responsive Grid) -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- Card 1: Doanh thu -->
        <div
            class="bg-white p-6 rounded-[2rem] shadow-sm border border-gray-100 hover:shadow-md transition-shadow group relative overflow-hidden">
            <div class="absolute right-0 top-0 p-4 opacity-5 group-hover:opacity-10 transition-opacity">
                <i class="fa-solid fa-sack-dollar text-6xl text-blue-600"></i>
            </div>
            <div class="flex justify-between items-start mb-4 relative z-10">
                <div class="w-12 h-12 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center text-xl">
                    <i class="fa-solid fa-sack-dollar"></i>
                </div>
                <span class="text-xs font-bold text-green-600 bg-green-50 px-2 py-1 rounded-lg flex items-center gap-1">
                    <i class="fa-solid fa-arrow-trend-up"></i> +24%
                </span>
            </div>
            <h3 class="text-3xl font-black text-gray-900 relative z-10">128.5tr</h3>
            <p class="text-gray-500 text-xs font-bold mt-1 uppercase tracking-wider relative z-10">Doanh thu tháng</p>
        </div>

        <!-- Card 2: Học viên -->
        <div
            class="bg-white p-6 rounded-[2rem] shadow-sm border border-gray-100 hover:shadow-md transition-shadow group relative overflow-hidden">
            <div class="absolute right-0 top-0 p-4 opacity-5 group-hover:opacity-10 transition-opacity">
                <i class="fa-solid fa-user-graduate text-6xl text-purple-600"></i>
            </div>
            <div class="flex justify-between items-start mb-4 relative z-10">
                <div class="w-12 h-12 rounded-2xl bg-purple-50 text-purple-600 flex items-center justify-center text-xl">
                    <i class="fa-solid fa-user-graduate"></i>
                </div>
                <span class="text-xs font-bold text-green-600 bg-green-50 px-2 py-1 rounded-lg flex items-center gap-1">
                    <i class="fa-solid fa-arrow-trend-up"></i> +12%
                </span>
            </div>
            <h3 class="text-3xl font-black text-gray-900 relative z-10">1,240</h3>
            <p class="text-gray-500 text-xs font-bold mt-1 uppercase tracking-wider relative z-10">Tổng học viên</p>
        </div>

        <!-- Card 3: Lớp học -->
        <div
            class="bg-white p-6 rounded-[2rem] shadow-sm border border-gray-100 hover:shadow-md transition-shadow group relative overflow-hidden">
            <div class="absolute right-0 top-0 p-4 opacity-5 group-hover:opacity-10 transition-opacity">
                <i class="fa-solid fa-chalkboard-user text-6xl text-orange-600"></i>
            </div>
            <div class="flex justify-between items-start mb-4 relative z-10">
                <div class="w-12 h-12 rounded-2xl bg-orange-50 text-orange-600 flex items-center justify-center text-xl">
                    <i class="fa-solid fa-chalkboard-user"></i>
                </div>
                <span class="text-xs font-bold text-red-500 bg-red-50 px-2 py-1 rounded-lg flex items-center gap-1">
                    <i class="fa-solid fa-arrow-trend-down"></i> -2%
                </span>
            </div>
            <h3 class="text-3xl font-black text-gray-900 relative z-10">42</h3>
            <p class="text-gray-500 text-xs font-bold mt-1 uppercase tracking-wider relative z-10">Lớp đang học</p>
        </div>

        <!-- Card 4: Giáo viên -->
        <div
            class="bg-white p-6 rounded-[2rem] shadow-sm border border-gray-100 hover:shadow-md transition-shadow group relative overflow-hidden">
            <div class="absolute right-0 top-0 p-4 opacity-5 group-hover:opacity-10 transition-opacity">
                <i class="fa-solid fa-users-gear text-6xl text-emerald-600"></i>
            </div>
            <div class="flex justify-between items-start mb-4 relative z-10">
                <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-xl">
                    <i class="fa-solid fa-users-gear"></i>
                </div>
                <span class="text-xs font-bold text-gray-500 bg-gray-100 px-2 py-1 rounded-lg flex items-center gap-1">
                    <i class="fa-solid fa-minus"></i> 0%
                </span>
            </div>
            <h3 class="text-3xl font-black text-gray-900 relative z-10">86</h3>
            <p class="text-gray-500 text-xs font-bold mt-1 uppercase tracking-wider relative z-10">Tổng giáo viên</p>
        </div>
    </div>

    <!-- CHARTS SECTION -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-8">
        <!-- Main Chart: Doanh thu & Lớp học -->
        <div class="lg:col-span-2 bg-white p-6 rounded-[2.5rem] shadow-sm border border-gray-100">
            <div class="flex justify-between items-center mb-6">
                <h3 class="font-bold text-gray-900 text-lg flex items-center gap-2">
                    <i class="fa-solid fa-chart-line text-blue-600"></i> Biểu đồ tăng trưởng
                </h3>
                <div class="flex gap-2">
                    <button
                        class="chart-filter-btn active text-xs font-bold bg-blue-50 text-blue-600 border border-blue-100 px-3 py-1.5 rounded-lg transition"
                        data-period="week">Tuần</button>
                    <button
                        class="chart-filter-btn text-xs font-bold text-gray-500 hover:bg-gray-50 px-3 py-1.5 rounded-lg transition"
                        data-period="month">Tháng</button>
                </div>
            </div>
            <div class="relative h-80 w-full">
                <canvas id="revenueChart"></canvas>
            </div>
        </div>

        <!-- Pie Chart: Phân bố khóa học -->
        <div class="bg-white p-6 rounded-[2.5rem] shadow-sm border border-gray-100 flex flex-col">
            <h3 class="font-bold text-gray-900 text-lg mb-6 flex items-center gap-2">
                <i class="fa-solid fa-chart-pie text-purple-600"></i> Tỷ lệ khóa học
            </h3>
            <div class="relative h-64 w-full mb-4 flex-1 flex items-center justify-center">
                <canvas id="courseDistributionChart"></canvas>
            </div>
            <div class="space-y-3">
                <div class="flex justify-between items-center text-sm">
                    <span class="flex items-center gap-2 text-gray-600"><span
                            class="w-3 h-3 rounded-full bg-blue-500"></span> IELTS</span>
                    <span class="font-bold text-gray-900">45%</span>
                </div>
                <div class="flex justify-between items-center text-sm">
                    <span class="flex items-center gap-2 text-gray-600"><span
                            class="w-3 h-3 rounded-full bg-purple-500"></span> Giao tiếp</span>
                    <span class="font-bold text-gray-900">35%</span>
                </div>
                <div class="flex justify-between items-center text-sm">
                    <span class="flex items-center gap-2 text-gray-600"><span
                            class="w-3 h-3 rounded-full bg-orange-500"></span> TOEIC</span>
                    <span class="font-bold text-gray-900">20%</span>
                </div>
            </div>
        </div>
    </div>

    <!-- ACTION CENTER -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
        <!-- Pending Requests -->
        <div class="bg-white p-6 rounded-[2.5rem] shadow-sm border border-gray-100">
            <div class="flex justify-between items-center mb-6">
                <h3 class="font-bold text-gray-900 text-lg flex items-center gap-2">
                    <i class="fa-solid fa-list-check text-orange-500"></i> Công việc cần xử lý
                </h3>
                <span class="bg-red-100 text-red-600 text-xs font-bold px-2 py-1 rounded-full">3 mới</span>
            </div>
            <div class="space-y-4">
                <!-- Task 1 -->
                <div
                    class="flex items-center gap-4 p-4 bg-gray-50 rounded-2xl border border-gray-100 hover:bg-white hover:shadow-sm transition">
                    <div class="w-10 h-10 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center shrink-0">
                        <i class="fa-solid fa-money-bill-transfer"></i>
                    </div>
                    <div class="flex-1">
                        <h4 class="font-bold text-gray-800 text-sm">Xác nhận nạp tiền</h4>
                        <p class="text-xs text-gray-500">HV Nguyễn Văn A - 2.500.000đ (VCB)</p>
                    </div>
                    <div class="flex gap-2">
                        <button
                            class="w-8 h-8 rounded-lg bg-white border border-gray-200 text-green-500 hover:bg-green-50 hover:border-green-200 transition flex items-center justify-center"><i
                                class="fa-solid fa-check"></i></button>
                        <button
                            class="w-8 h-8 rounded-lg bg-white border border-gray-200 text-red-500 hover:bg-red-50 hover:border-red-200 transition flex items-center justify-center"><i
                                class="fa-solid fa-xmark"></i></button>
                    </div>
                </div>
                <!-- Task 2 -->
                <div
                    class="flex items-center gap-4 p-4 bg-gray-50 rounded-2xl border border-gray-100 hover:bg-white hover:shadow-sm transition">
                    <div
                        class="w-10 h-10 rounded-full bg-purple-100 text-purple-600 flex items-center justify-center shrink-0">
                        <i class="fa-solid fa-user-plus"></i>
                    </div>
                    <div class="flex-1">
                        <h4 class="font-bold text-gray-800 text-sm">Duyệt hồ sơ giáo viên</h4>
                        <p class="text-xs text-gray-500">GV Sarah Wilson - IELTS Speaking</p>
                    </div>
                    <button
                        class="px-3 py-1.5 bg-white border border-gray-200 text-gray-600 text-xs font-bold rounded-lg hover:bg-gray-100 transition">Xem
                        hồ sơ</button>
                </div>
                <!-- Task 3 -->
                <div
                    class="flex items-center gap-4 p-4 bg-red-50 rounded-2xl border border-red-100 hover:bg-white hover:shadow-sm transition">
                    <div class="w-10 h-10 rounded-full bg-red-100 text-red-600 flex items-center justify-center shrink-0">
                        <i class="fa-solid fa-triangle-exclamation"></i>
                    </div>
                    <div class="flex-1">
                        <h4 class="font-bold text-gray-800 text-sm">Khiếu nại lớp học #Class-102</h4>
                        <p class="text-xs text-gray-500">HV báo GV vắng mặt không lý do</p>
                    </div>
                    <button
                        class="px-3 py-1.5 bg-white border border-red-200 text-red-500 text-xs font-bold rounded-lg hover:bg-red-50 transition">Xử
                        lý ngay</button>
                </div>
            </div>
        </div>

        <!-- Recent Feedbacks -->
        <div class="bg-white p-6 rounded-[2.5rem] shadow-sm border border-gray-100">
            <div class="flex justify-between items-center mb-6">
                <h3 class="font-bold text-gray-900 text-lg flex items-center gap-2">
                    <i class="fa-regular fa-comment-dots text-teal-500"></i> Phản hồi mới
                </h3>
                <a href="#" class="text-xs font-bold text-blue-600 hover:underline">Xem tất cả</a>
            </div>
            <div class="space-y-4">
                <!-- Feedback 1 (Positive) -->
                <div class="p-4 border border-gray-100 rounded-2xl hover:bg-gray-50 transition">
                    <div class="flex justify-between items-start mb-2">
                        <div class="flex items-center gap-2">
                            <img src="https://ui-avatars.com/api/?name=Tran+B&background=random"
                                class="w-6 h-6 rounded-full">
                            <span class="text-xs font-bold text-gray-700">Trần Thị B</span>
                        </div>
                        <div class="flex text-yellow-400 text-[10px]">
                            <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                                class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                                class="fa-solid fa-star"></i>
                        </div>
                    </div>
                    <p class="text-xs text-gray-600 italic">"Giáo viên dạy rất nhiệt tình, sửa phát âm kỹ. Sẽ đăng ký
                        tiếp!"</p>
                    <p class="text-[10px] text-gray-400 mt-2 text-right">Lớp: Giao tiếp cơ bản - 2 phút trước</p>
                </div>

                <!-- Feedback 2 (Negative - Warning) -->
                <div class="p-4 border border-red-100 bg-red-50/50 rounded-2xl hover:bg-red-50 transition">
                    <div class="flex justify-between items-start mb-2">
                        <div class="flex items-center gap-2">
                            <img src="https://ui-avatars.com/api/?name=Le+C&background=random"
                                class="w-6 h-6 rounded-full">
                            <span class="text-xs font-bold text-gray-700">Lê Văn C</span>
                        </div>
                        <div class="flex text-yellow-400 text-[10px]">
                            <i class="fa-solid fa-star"></i><i class="fa-regular fa-star"></i><i
                                class="fa-regular fa-star"></i><i class="fa-regular fa-star"></i><i
                                class="fa-regular fa-star"></i>
                        </div>
                    </div>
                    <p class="text-xs text-gray-800 font-medium">"Mạng lag quá không học được gì cả. Yêu cầu hoàn tiền buổi
                        này."</p>
                    <div class="flex justify-between items-center mt-2">
                        <span
                            class="text-[10px] text-red-500 font-bold bg-white px-2 py-0.5 rounded border border-red-100">Cần
                            xử lý</span>
                        <p class="text-[10px] text-gray-400">Lớp: IELTS Speaking - 1 giờ trước</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- LISTS & TABLES ROW -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-8">

        <!-- Top Teachers List -->
        <div class="bg-white p-6 rounded-[2.5rem] shadow-sm border border-gray-100">
            <div class="flex justify-between items-center mb-6">
                <h3 class="font-bold text-gray-900 text-lg flex items-center gap-2">
                    <i class="fa-solid fa-medal text-yellow-500"></i> Giáo viên xuất sắc
                </h3>
                <a href="#" class="text-xs font-bold text-blue-600 hover:underline">Xem tất cả</a>
            </div>
            <div class="space-y-4">
                <!-- Item -->
                <div class="flex items-center gap-4 p-3 hover:bg-gray-50 rounded-2xl transition cursor-pointer">
                    <div class="relative">
                        <img src="https://ui-avatars.com/api/?name=Sarah+J&background=random"
                            class="w-12 h-12 rounded-xl object-cover border border-gray-100">
                        <div
                            class="absolute -top-1 -right-1 w-5 h-5 bg-yellow-400 rounded-full flex items-center justify-center text-[10px] font-bold text-white border-2 border-white">
                            1</div>
                    </div>
                    <div class="flex-1 min-w-0">
                        <h4 class="font-bold text-gray-900 text-sm truncate">Sarah Jenkins</h4>
                        <p class="text-xs text-gray-500 truncate">450 giờ dạy • 4.9 <i
                                class="fa-solid fa-star text-yellow-400 text-[10px]"></i></p>
                    </div>
                    <div class="text-right">
                        <span class="block font-black text-blue-600 text-sm">25tr</span>
                    </div>
                </div>
                <!-- Item -->
                <div class="flex items-center gap-4 p-3 hover:bg-gray-50 rounded-2xl transition cursor-pointer">
                    <div class="relative">
                        <img src="https://ui-avatars.com/api/?name=Minh+T&background=random"
                            class="w-12 h-12 rounded-xl object-cover border border-gray-100">
                        <div
                            class="absolute -top-1 -right-1 w-5 h-5 bg-gray-300 rounded-full flex items-center justify-center text-[10px] font-bold text-white border-2 border-white">
                            2</div>
                    </div>
                    <div class="flex-1 min-w-0">
                        <h4 class="font-bold text-gray-900 text-sm truncate">Trần Văn Minh</h4>
                        <p class="text-xs text-gray-500 truncate">380 giờ dạy • 4.8 <i
                                class="fa-solid fa-star text-yellow-400 text-[10px]"></i></p>
                    </div>
                    <div class="text-right">
                        <span class="block font-black text-blue-600 text-sm">18tr</span>
                    </div>
                </div>
                <!-- Item -->
                <div class="flex items-center gap-4 p-3 hover:bg-gray-50 rounded-2xl transition cursor-pointer">
                    <div class="relative">
                        <img src="https://ui-avatars.com/api/?name=David+W&background=random"
                            class="w-12 h-12 rounded-xl object-cover border border-gray-100">
                        <div
                            class="absolute -top-1 -right-1 w-5 h-5 bg-orange-400 rounded-full flex items-center justify-center text-[10px] font-bold text-white border-2 border-white">
                            3</div>
                    </div>
                    <div class="flex-1 min-w-0">
                        <h4 class="font-bold text-gray-900 text-sm truncate">David Wong</h4>
                        <p class="text-xs text-gray-500 truncate">320 giờ dạy • 4.8 <i
                                class="fa-solid fa-star text-yellow-400 text-[10px]"></i></p>
                    </div>
                    <div class="text-right">
                        <span class="block font-black text-blue-600 text-sm">15tr</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Registrations (Responsive Table) -->
        <div class="lg:col-span-2 bg-white p-6 rounded-[2.5rem] shadow-sm border border-gray-100 overflow-hidden">
            <div class="flex justify-between items-center mb-6">
                <h3 class="font-bold text-gray-900 text-lg flex items-center gap-2">
                    <i class="fa-solid fa-file-invoice-dollar text-green-600"></i> Đăng ký mới nhất
                </h3>
                <button class="text-blue-600 text-sm font-bold hover:underline">Quản lý</button>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse min-w-[600px]"> {{-- min-w để tránh vỡ trên mobile --}}
                    <thead>
                        <tr class="text-gray-400 text-xs uppercase tracking-wider border-b border-gray-100">
                            <th class="pb-4 pl-4 font-bold">Học viên</th>
                            <th class="pb-4 font-bold">Khóa học</th>
                            <th class="pb-4 font-bold">Ngày ĐK</th>
                            <th class="pb-4 font-bold">Trạng thái</th>
                            <th class="pb-4 font-bold text-right pr-4">Số tiền</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm font-medium text-gray-700">
                        <tr class="hover:bg-gray-50 transition-colors group">
                            <td class="py-3 pl-4">
                                <div class="flex items-center gap-3">
                                    <div
                                        class="w-8 h-8 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center font-bold text-xs shrink-0">
                                        NL</div>
                                    <span class="truncate max-w-[120px]" title="Nguyễn Linh">Nguyễn Linh</span>
                                </div>
                            </td>
                            <td class="py-3">IELTS Intensive</td>
                            <td class="py-3 text-gray-500 text-xs">26/12/2025</td>
                            <td class="py-3"><span
                                    class="px-2 py-1 rounded-md bg-green-50 text-green-600 text-[10px] font-bold border border-green-100">Đã
                                    thanh toán</span></td>
                            <td class="py-3 text-right pr-4 font-bold text-gray-900">5.990.000đ</td>
                        </tr>
                        <tr class="hover:bg-gray-50 transition-colors group">
                            <td class="py-3 pl-4">
                                <div class="flex items-center gap-3">
                                    <div
                                        class="w-8 h-8 rounded-full bg-purple-100 text-purple-600 flex items-center justify-center font-bold text-xs shrink-0">
                                        HB</div>
                                    <span class="truncate max-w-[120px]">Hoàng Bảo</span>
                                </div>
                            </td>
                            <td class="py-3">Giao tiếp phản xạ</td>
                            <td class="py-3 text-gray-500 text-xs">25/12/2025</td>
                            <td class="py-3"><span
                                    class="px-2 py-1 rounded-md bg-orange-50 text-orange-600 text-[10px] font-bold border border-orange-100">Chờ
                                    duyệt</span></td>
                            <td class="py-3 text-right pr-4 font-bold text-gray-900">3.500.000đ</td>
                        </tr>
                        <tr class="hover:bg-gray-50 transition-colors group">
                            <td class="py-3 pl-4">
                                <div class="flex items-center gap-3">
                                    <div
                                        class="w-8 h-8 rounded-full bg-pink-100 text-pink-600 flex items-center justify-center font-bold text-xs shrink-0">
                                        TN</div>
                                    <span class="truncate max-w-[120px]">Trang Nguyễn</span>
                                </div>
                            </td>
                            <td class="py-3">Tiếng Anh trẻ em</td>
                            <td class="py-3 text-gray-500 text-xs">24/12/2025</td>
                            <td class="py-3"><span
                                    class="px-2 py-1 rounded-md bg-green-50 text-green-600 text-[10px] font-bold border border-green-100">Đã
                                    thanh toán</span></td>
                            <td class="py-3 text-right pr-4 font-bold text-gray-900">4.200.000đ</td>
                        </tr>
                        <tr class="hover:bg-gray-50 transition-colors group">
                            <td class="py-3 pl-4">
                                <div class="flex items-center gap-3">
                                    <div
                                        class="w-8 h-8 rounded-full bg-gray-100 text-gray-600 flex items-center justify-center font-bold text-xs shrink-0">
                                        MK</div>
                                    <span class="truncate max-w-[120px]">Minh Khôi</span>
                                </div>
                            </td>
                            <td class="py-3">TOEIC Basic</td>
                            <td class="py-3 text-gray-500 text-xs">23/12/2025</td>
                            <td class="py-3"><span
                                    class="px-2 py-1 rounded-md bg-red-50 text-red-600 text-[10px] font-bold border border-red-100">Hủy</span>
                            </td>
                            <td class="py-3 text-right pr-4 font-bold text-gray-400 line-through">2.000.000đ</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>


    <script>
        $(document).ready(function() {
            // --- 1. Biểu đồ Doanh thu (Line Chart) ---
            const ctxRevenue = document.getElementById('revenueChart').getContext('2d');

            // Gradient cho Line Chart
            const gradientRevenue = ctxRevenue.createLinearGradient(0, 0, 0, 300);
            gradientRevenue.addColorStop(0, 'rgba(37, 99, 235, 0.2)'); // Blue start
            gradientRevenue.addColorStop(1, 'rgba(37, 99, 235, 0)'); // Blue end

            new Chart(ctxRevenue, {
                type: 'line',
                data: {
                    labels: ['T2', 'T3', 'T4', 'T5', 'T6', 'T7', 'CN'],
                    datasets: [{
                        label: 'Doanh thu (VNĐ)',
                        data: [12500000, 19000000, 15000000, 25000000, 22000000, 30000000,
                            18000000
                        ],
                        borderColor: '#2563eb', // Blue-600
                        backgroundColor: gradientRevenue,
                        borderWidth: 3,
                        tension: 0.4, // Smooth curve
                        pointRadius: 4,
                        pointBackgroundColor: '#fff',
                        pointBorderColor: '#2563eb',
                        pointHoverRadius: 6,
                        fill: true
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        },
                        tooltip: {
                            mode: 'index',
                            intersect: false,
                            backgroundColor: 'rgba(255, 255, 255, 0.9)',
                            titleColor: '#1f2937',
                            bodyColor: '#4b5563',
                            borderColor: '#e5e7eb',
                            borderWidth: 1,
                            padding: 10,
                            displayColors: false,
                            callbacks: {
                                label: function(context) {
                                    let label = context.dataset.label || '';
                                    if (label) {
                                        label += ': ';
                                    }
                                    if (context.parsed.y !== null) {
                                        label += new Intl.NumberFormat('vi-VN', {
                                            style: 'currency',
                                            currency: 'VND'
                                        }).format(context.parsed.y);
                                    }
                                    return label;
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: {
                                borderDash: [5, 5],
                                color: '#f3f4f6'
                            },
                            ticks: {
                                font: {
                                    family: 'Inter',
                                    size: 10
                                },
                                callback: function(value) {
                                    return value / 1000000 + 'M';
                                }
                            }
                        },
                        x: {
                            grid: {
                                display: false
                            },
                            ticks: {
                                font: {
                                    family: 'Inter',
                                    size: 10
                                }
                            }
                        }
                    }
                }
            });

            // --- 2. Biểu đồ Phân bố Khóa học (Doughnut Chart) ---
            const ctxPie = document.getElementById('courseDistributionChart').getContext('2d');
            new Chart(ctxPie, {
                type: 'doughnut',
                data: {
                    labels: ['IELTS', 'Giao tiếp', 'TOEIC'],
                    datasets: [{
                        data: [45, 35, 20],
                        backgroundColor: [
                            '#3b82f6', // Blue-500
                            '#a855f7', // Purple-500
                            '#f97316' // Orange-500
                        ],
                        borderWidth: 0,
                        hoverOffset: 4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '75%', // Độ dày vòng tròn
                    plugins: {
                        legend: {
                            display: false
                        } // Đã custom legend bên ngoài
                    }
                }
            });

            // --- 3. Xử lý nút Filter (jQuery) ---
            $('.chart-filter-btn').on('click', function() {
                $('.chart-filter-btn').removeClass('active bg-blue-50 text-blue-600 border border-blue-100')
                    .addClass('text-gray-500 hover:bg-gray-50');
                $(this).addClass('active bg-blue-50 text-blue-600 border border-blue-100').removeClass(
                    'text-gray-500 hover:bg-gray-50');

                // Logic gọi AJAX để update chart dữ liệu mới ở đây
                // console.log('Filter by:', $(this).data('period'));
            });
        });
    </script>
@endpush
