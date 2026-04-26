@extends('layouts.admin')

@section('title', 'Tổng quan Dashboard')

@section('content')
    <div x-data="adminDashboardManager()">
        <!-- Welcome Banner -->
        <div class="mb-8 flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <h2 class="text-2xl font-black text-gray-800">Xin chào,
                    {{ auth()->guard('admin')->user()->name ?? 'Admin' }}! 👋</h2>
                <p class="text-gray-500 text-sm mt-1">Dưới đây là báo cáo hoạt động trong ngày hôm nay.</p>
            </div>

        </div>

        <!-- ========================================== -->
        <!-- PHẦN 1: TỔNG QUAN (KHÔNG ẢNH HƯỞNG BỞI BỘ LỌC) -->
        <!-- ========================================== -->
        <div class="mb-12">
            <h2 class="text-xl font-bold text-gray-800 mb-6 flex items-center gap-2">
                <i class="fa-solid fa-globe text-gray-400"></i> Tổng quan hệ thống
            </h2>

            <!-- STATS CARDS -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 mb-8">
                <!-- Card 3: Lớp học -->
                <div
                    class="bg-white p-6 rounded-[2rem] shadow-sm border border-gray-100 hover:shadow-md transition-shadow group relative overflow-hidden">
                    <div class="absolute right-0 top-0 p-4 opacity-5 group-hover:opacity-10 transition-opacity">
                        <i class="fa-solid fa-chalkboard-user text-6xl text-orange-600"></i>
                    </div>
                    <div class="flex justify-between items-start mb-4 relative z-10">
                        <div
                            class="w-12 h-12 rounded-2xl bg-orange-50 text-orange-600 flex items-center justify-center text-xl">
                            <i class="fa-solid fa-chalkboard-user"></i>
                        </div>
                        @if ($classGrowth > 0)
                            <span
                                class="text-xs font-bold text-green-600 bg-green-50 px-2 py-1 rounded-lg flex items-center gap-1">
                                <i class="fa-solid fa-arrow-trend-up"></i> +{{ $classGrowth }}%
                            </span>
                        @elseif($classGrowth < 0)
                            <span
                                class="text-xs font-bold text-red-600 bg-red-50 px-2 py-1 rounded-lg flex items-center gap-1">
                                <i class="fa-solid fa-arrow-trend-down"></i> {{ $classGrowth }}%
                            </span>
                        @else
                            <span
                                class="text-xs font-bold text-gray-600 bg-gray-50 px-2 py-1 rounded-lg flex items-center gap-1">
                                <i class="fa-solid fa-minus"></i> 0%
                            </span>
                        @endif
                    </div>
                    <h3 class="text-3xl font-black text-gray-900 relative z-10">{{ number_format($activeClasses) }}</h3>
                    <p
                        class="text-gray-500 text-xs font-bold mt-1 uppercase tracking-wider relative z-10 flex items-center gap-2">
                        Lớp đang học
                        <span class="text-[9px] bg-gray-100 text-gray-500 px-1.5 py-0.5 rounded-md lowercase">Hiện
                            tại</span>
                    </p>
                </div>

                <!-- Card 4: Giáo viên -->
                <div
                    class="bg-white p-6 rounded-[2rem] shadow-sm border border-gray-100 hover:shadow-md transition-shadow group relative overflow-hidden">
                    <div class="absolute right-0 top-0 p-4 opacity-5 group-hover:opacity-10 transition-opacity">
                        <i class="fa-solid fa-users-gear text-6xl text-emerald-600"></i>
                    </div>
                    <div class="flex justify-between items-start mb-4 relative z-10">
                        <div
                            class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-xl">
                            <i class="fa-solid fa-users-gear"></i>
                        </div>
                        <span
                            class="text-xs font-bold text-gray-500 bg-gray-100 px-2 py-1 rounded-lg flex items-center gap-1">
                            <i class="fa-solid fa-minus"></i> 0%
                        </span>
                    </div>
                    <h3 class="text-3xl font-black text-gray-900 relative z-10">{{ number_format($totalTeachers) }}</h3>
                    <p
                        class="text-gray-500 text-xs font-bold mt-1 uppercase tracking-wider relative z-10 flex items-center gap-2">
                        Tổng giáo viên
                        <span class="text-[9px] bg-gray-100 text-gray-500 px-1.5 py-0.5 rounded-md lowercase">Tất cả</span>
                    </p>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- ACTION CENTER (Col-span-2) -->
                <div class="lg:col-span-2 grid grid-cols-1 md:grid-cols-2 gap-8">
                    <!-- Pending Orders -->
                    <div class="bg-white p-6 rounded-[2.5rem] shadow-sm border border-gray-100 flex flex-col">
                        <div class="flex justify-between items-center mb-6">
                            <h3 class="font-bold text-gray-900 text-lg flex items-center gap-2">
                                <i class="fa-solid fa-file-invoice-dollar text-orange-500"></i> Đơn hàng cần xử lý
                                <span
                                    class="text-[10px] font-bold bg-red-50 text-red-500 px-2 py-0.5 rounded-full border border-red-100">Cập
                                    nhật lúc này</span>
                            </h3>
                            @php $totalPending = $pendingOrders->count(); @endphp
                            @if ($totalPending > 0)
                                <span
                                    class="bg-red-100 text-red-600 text-xs font-bold px-2 py-1 rounded-full shrink-0">{{ $totalPending }}
                                    mới</span>
                            @endif
                        </div>
                        <div class="space-y-4 flex-1">
                            @forelse($pendingOrders as $order)
                                <!-- Order Task -->
                                <div
                                    class="flex items-center gap-4 p-4 bg-gray-50 rounded-2xl border border-gray-100 hover:bg-white hover:shadow-sm transition">
                                    <div
                                        class="w-10 h-10 rounded-full {{ $order->status == 'processing' ? 'bg-orange-100 text-orange-600' : 'bg-blue-100 text-blue-600' }} flex items-center justify-center shrink-0">
                                        <i class="fa-solid fa-money-bill-transfer"></i>
                                    </div>
                                    <div class="flex-1">
                                        <h4 class="font-bold text-gray-800 text-sm">
                                            {{ $order->status == 'processing' ? 'Chờ xác nhận thanh toán' : 'Chờ khách thanh toán' }}
                                        </h4>
                                        <p class="text-xs text-gray-500">HV {{ $order->user_name ?? 'N/A' }} -
                                            {{ number_format($order->total_amount) }}đ</p>
                                    </div>
                                    <a href="{{ route('admin.orders.detail', $order->id) }}"
                                        class="px-3 py-1.5 bg-white border border-gray-200 text-gray-600 text-xs font-bold rounded-lg hover:bg-gray-100 transition shadow-sm">Xử
                                        lý</a>
                                </div>
                            @empty
                                <div
                                    class="text-center py-6 text-gray-500 text-sm bg-gray-50 rounded-2xl border border-dashed border-gray-200 h-full flex flex-col items-center justify-center">
                                    <i class="fa-regular fa-face-smile text-3xl mb-2 text-green-400"></i>
                                    <p>Tuyệt vời! Không có đơn hàng nào tồn đọng.</p>
                                </div>
                            @endforelse
                        </div>
                    </div>

                    <!-- Completed Bookings -->
                    <div class="bg-white p-6 rounded-[2.5rem] shadow-sm border border-gray-100 flex flex-col">
                        <div class="flex justify-between items-center mb-6">
                            <h3 class="font-bold text-gray-900 text-lg flex items-center gap-2">
                                <i class="fa-solid fa-calendar-check text-teal-500"></i> Lớp học đã kết thúc
                                <span
                                    class="text-[10px] font-bold bg-gray-50 text-gray-500 px-2 py-0.5 rounded-full border border-gray-200">Mới
                                    nhất</span>
                            </h3>
                        </div>
                        <div class="space-y-4 flex-1">
                            @forelse($completedBookings as $booking)
                                <div class="p-4 border border-gray-100 bg-gray-50 hover:bg-white rounded-2xl transition group hover:shadow-sm cursor-pointer"
                                    @click="openReviewModal({{ $booking->id }}, {{ json_encode($booking->review) }}, {{ json_encode($booking->evaluation) }})">
                                    <div class="flex justify-between items-start mb-2">
                                        <div class="flex items-center gap-2">
                                            <img src="{{ $booking->enrollment->user->avatar_url ?? 'https://ui-avatars.com/api/?name=' . urlencode($booking->enrollment->user->name ?? 'User') . '&background=random' }}"
                                                class="w-6 h-6 rounded-full shadow-sm">
                                            <span
                                                class="text-xs font-bold text-gray-800">{{ $booking->enrollment->user->name ?? 'N/A' }}</span>
                                            <span class="text-gray-400 text-xs"><i
                                                    class="fa-solid fa-arrow-right-arrow-left"></i></span>
                                            <img src="{{ $booking->teacher->avatar_url ?? 'https://ui-avatars.com/api/?name=' . urlencode($booking->teacher->name ?? 'Teacher') . '&background=random' }}"
                                                class="w-6 h-6 rounded-full shadow-sm">
                                            <span
                                                class="text-xs font-bold text-gray-800">{{ $booking->teacher->name ?? 'N/A' }}</span>
                                        </div>
                                    </div>
                                    <div class="flex justify-between items-center mt-3 pt-3 border-t border-gray-200">
                                        <span class="text-[10px] text-gray-500"><i class="fa-regular fa-clock"></i>
                                            {{ \Carbon\Carbon::parse($booking->start_time)->format('d/m/Y H:i') }}</span>
                                        <div class="flex items-center gap-2">
                                            @if ($booking->review)
                                                <span
                                                    class="text-[10px] text-yellow-600 bg-yellow-50 px-2 py-0.5 rounded-lg border border-yellow-100 font-bold"><i
                                                        class="fa-solid fa-star"></i> Đã review</span>
                                            @else
                                                <span
                                                    class="text-[10px] text-gray-500 bg-white px-2 py-0.5 rounded-lg border border-gray-200">Chưa
                                                    review</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div
                                    class="text-center py-6 text-gray-500 text-sm bg-gray-50 rounded-2xl border border-dashed border-gray-200 h-full flex items-center justify-center">
                                    Chưa có lớp học nào hoàn thành gần đây.
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>

                <!-- Pie Chart: Phân bố khóa học (Col-span-1) -->
                <div class="bg-white p-6 rounded-[2.5rem] shadow-sm border border-gray-100 flex flex-col">
                    <h3 class="font-bold text-gray-900 text-lg mb-6 flex items-center gap-2">
                        <i class="fa-solid fa-chart-pie text-purple-600"></i> Tỷ lệ khóa học
                        <span
                            class="text-[10px] font-bold bg-gray-50 text-gray-500 px-2 py-0.5 rounded-full border border-gray-200">Toàn
                            thời gian</span>
                    </h3>
                    <div class="relative h-48 w-full mb-6 flex-1 flex items-center justify-center">
                        <canvas id="courseDistributionChart"></canvas>
                    </div>
                    <div class="flex-1 overflow-y-auto max-h-[200px] custom-scrollbar pr-2 space-y-3">
                        @php $totalPie = array_sum($pieData); @endphp
                        @forelse($publishedCourses as $index => $course)
                            <div
                                class="flex justify-between items-center text-sm p-2 hover:bg-gray-50 rounded-xl transition">
                                <span class="flex items-center gap-2 text-gray-600 font-medium">
                                    <span class="w-3 h-3 rounded-full shrink-0"
                                        style="background-color: {{ $pieColors[$index % count($pieColors)] }}"></span>
                                    <span class="line-clamp-1">{{ $course->name }}</span>
                                </span>
                                <span
                                    class="font-bold text-gray-900 shrink-0 ml-4">{{ $totalPie > 0 ? round(($course->enrollments_count / $totalPie) * 100) : 0 }}%</span>
                            </div>
                        @empty
                            <div
                                class="text-center py-8 text-gray-500 text-sm italic bg-gray-50 rounded-2xl border border-dashed border-gray-200">
                                Chưa có dữ liệu.
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>


        <!-- ========================================== -->
        <!-- PHẦN 2: BÁO CÁO HOẠT ĐỘNG (CÓ BỘ LỌC THÁNG) -->
        <!-- ========================================== -->
        <div class="pt-8 border-t-2 border-gray-200 border-dashed">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6">
                <h2 class="text-xl font-bold text-gray-800 flex items-center gap-2">
                    <i class="fa-solid fa-calendar-days text-blue-500"></i> Báo cáo hoạt động
                </h2>
                <form action="{{ route('admin.index') }}" method="GET" class="flex gap-2" id="filterForm">
                    <select name="month"
                        class="px-4 py-2 bg-blue-600 text-white border-none rounded-xl text-sm font-bold outline-none cursor-pointer shadow-lg shadow-blue-200 hover:bg-blue-700 transition"
                        onchange="document.getElementById('filterForm').submit()">
                        @for ($i = 1; $i <= 12; $i++)
                            <option value="{{ str_pad($i, 2, '0', STR_PAD_LEFT) }}"
                                {{ $month == str_pad($i, 2, '0', STR_PAD_LEFT) ? 'selected' : '' }}>
                                Tháng {{ $i }}
                            </option>
                        @endfor
                    </select>
                    <select name="year"
                        class="px-4 py-2 bg-blue-600 text-white border-none rounded-xl text-sm font-bold outline-none cursor-pointer shadow-lg shadow-blue-200 hover:bg-blue-700 transition"
                        onchange="document.getElementById('filterForm').submit()">
                        @for ($i = date('Y') - 2; $i <= date('Y') + 1; $i++)
                            <option value="{{ $i }}" {{ $year == $i ? 'selected' : '' }}>
                                Năm {{ $i }}
                            </option>
                        @endfor
                    </select>
                </form>
            </div>

            <!-- STATS CARDS (Filtered) -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 mb-8">
                <!-- Card 1: Doanh thu -->
                <div
                    class="bg-white p-6 rounded-[2rem] shadow-sm border border-gray-100 hover:shadow-md transition-shadow group relative overflow-hidden">
                    <div class="absolute right-0 top-0 p-4 opacity-5 group-hover:opacity-10 transition-opacity">
                        <i class="fa-solid fa-sack-dollar text-6xl text-blue-600"></i>
                    </div>
                    <div class="flex justify-between items-start mb-4 relative z-10">
                        <div
                            class="w-12 h-12 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center text-xl">
                            <i class="fa-solid fa-sack-dollar"></i>
                        </div>
                        @if ($revenueGrowth > 0)
                            <span
                                class="text-xs font-bold text-green-600 bg-green-50 px-2 py-1 rounded-lg flex items-center gap-1">
                                <i class="fa-solid fa-arrow-trend-up"></i> +{{ $revenueGrowth }}%
                            </span>
                        @elseif($revenueGrowth < 0)
                            <span
                                class="text-xs font-bold text-red-600 bg-red-50 px-2 py-1 rounded-lg flex items-center gap-1">
                                <i class="fa-solid fa-arrow-trend-down"></i> {{ $revenueGrowth }}%
                            </span>
                        @else
                            <span
                                class="text-xs font-bold text-gray-600 bg-gray-50 px-2 py-1 rounded-lg flex items-center gap-1">
                                <i class="fa-solid fa-minus"></i> 0%
                            </span>
                        @endif
                    </div>
                    <h3 class="text-3xl font-black text-gray-900 relative z-10">
                        {{ number_format($totalRevenue / 1000000, 1) }}tr</h3>
                    <p
                        class="text-gray-500 text-xs font-bold mt-1 uppercase tracking-wider relative z-10 flex items-center gap-2">
                        Doanh thu tháng
                        <span
                            class="text-[9px] bg-blue-100 text-blue-600 px-1.5 py-0.5 rounded-md lowercase">T{{ $month }}/{{ $year }}</span>
                    </p>
                </div>

                <!-- Card 2: Học viên -->
                <div
                    class="bg-white p-6 rounded-[2rem] shadow-sm border border-gray-100 hover:shadow-md transition-shadow group relative overflow-hidden">
                    <div class="absolute right-0 top-0 p-4 opacity-5 group-hover:opacity-10 transition-opacity">
                        <i class="fa-solid fa-user-graduate text-6xl text-purple-600"></i>
                    </div>
                    <div class="flex justify-between items-start mb-4 relative z-10">
                        <div
                            class="w-12 h-12 rounded-2xl bg-purple-50 text-purple-600 flex items-center justify-center text-xl">
                            <i class="fa-solid fa-user-graduate"></i>
                        </div>
                        @if ($studentGrowth > 0)
                            <span
                                class="text-xs font-bold text-green-600 bg-green-50 px-2 py-1 rounded-lg flex items-center gap-1">
                                <i class="fa-solid fa-arrow-trend-up"></i> +{{ $studentGrowth }}%
                            </span>
                        @elseif($studentGrowth < 0)
                            <span
                                class="text-xs font-bold text-red-600 bg-red-50 px-2 py-1 rounded-lg flex items-center gap-1">
                                <i class="fa-solid fa-arrow-trend-down"></i> {{ $studentGrowth }}%
                            </span>
                        @else
                            <span
                                class="text-xs font-bold text-gray-600 bg-gray-50 px-2 py-1 rounded-lg flex items-center gap-1">
                                <i class="fa-solid fa-minus"></i> 0%
                            </span>
                        @endif
                    </div>
                    <h3 class="text-3xl font-black text-gray-900 relative z-10">{{ number_format($totalStudents) }}</h3>
                    <p
                        class="text-gray-500 text-xs font-bold mt-1 uppercase tracking-wider relative z-10 flex items-center gap-2">
                        Tổng học viên
                        <span
                            class="text-[9px] bg-blue-100 text-blue-600 px-1.5 py-0.5 rounded-md lowercase">T{{ $month }}/{{ $year }}</span>
                    </p>
                </div>
            </div>

            <!-- Main Chart: Doanh thu -->
            <div class="bg-white p-6 rounded-[2.5rem] shadow-sm border border-gray-100 mb-8">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="font-bold text-gray-900 text-lg flex items-center gap-2">
                        <i class="fa-solid fa-chart-line text-blue-600"></i> Biểu đồ tăng trưởng
                        <span
                            class="text-[10px] font-bold bg-blue-50 text-blue-600 px-2 py-0.5 rounded-full border border-blue-100">Tháng
                            {{ $month }}/{{ $year }}</span>
                    </h3>
                </div>
                <div class="relative h-80 w-full">
                    <canvas id="revenueChart"></canvas>
                </div>
            </div>

            <!-- Recent Students -->
            <div class="bg-white p-6 rounded-[2.5rem] shadow-sm border border-gray-100 overflow-hidden">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="font-bold text-gray-900 text-lg flex items-center gap-2">
                        <i class="fa-solid fa-user-plus text-green-600"></i> Học viên mới của tháng
                        <span
                            class="text-[10px] font-bold bg-blue-50 text-blue-600 px-2 py-0.5 rounded-full border border-blue-100">Tháng
                            {{ $month }}/{{ $year }}</span>
                    </h3>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse min-w-[600px]">
                        <thead>
                            <tr class="text-gray-400 text-xs uppercase tracking-wider border-b border-gray-100">
                                <th class="pb-4 pl-4 font-bold">Học viên</th>
                                <th class="pb-4 font-bold">Email</th>
                                <th class="pb-4 font-bold">Số điện thoại</th>
                                <th class="pb-4 font-bold text-right pr-4">Ngày ĐK</th>
                            </tr>
                        </thead>
                        <tbody class="text-sm font-medium text-gray-700">
                            @forelse($recentStudents as $student)
                                <tr class="hover:bg-gray-50 transition-colors group border-b border-gray-50 last:border-0">
                                    <td class="py-3 pl-4">
                                        <div class="flex items-center gap-3">
                                            <img src="{{ $student->avatar_url ?? 'https://ui-avatars.com/api/?name=' . urlencode($student->name ?? 'User') . '&background=random' }}"
                                                class="w-8 h-8 rounded-full shadow-sm">
                                            <span class="truncate max-w-[150px] font-bold text-gray-800"
                                                title="{{ $student->name ?? 'N/A' }}">{{ $student->name ?? 'N/A' }}</span>
                                        </div>
                                    </td>
                                    <td class="py-3 text-gray-500">{{ $student->email ?? 'N/A' }}</td>
                                    <td class="py-3 text-gray-500">{{ $student->profile->phone ?? 'N/A' }}</td>
                                    <td class="py-3 text-right pr-4 text-gray-500 text-xs">
                                        {{ $student->created_at->format('d/m/Y') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="py-8 text-center text-gray-500 bg-gray-50/50 italic">Chưa có
                                        học viên nào đăng ký trong tháng này.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- MODAL XEM ĐÁNH GIÁ --}}
        @include('admin.students.partials.modal-review-booking')

    </div>
@endsection

@push('scripts')
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <!-- AlpineJS Logic cho Modal -->
    <script>
        function adminDashboardManager() {
            return {
                isReviewModalOpen: false,
                currentReviewData: {
                    bookingId: null,
                    studentReview: null,
                    teacherEvaluation: null
                },

                openReviewModal(bookingId, studentReview, teacherEvaluation) {
                    this.currentReviewData = {
                        bookingId,
                        studentReview,
                        teacherEvaluation
                    };
                    this.isReviewModalOpen = true;
                },

                closeReviewModal() {
                    this.isReviewModalOpen = false;
                }
            }
        }
    </script>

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
                    labels: {!! json_encode($revenueChartLabels) !!}.reverse(),
                    datasets: [{
                        label: 'Doanh thu (VNĐ)',
                        data: {!! json_encode($revenueChartData) !!}.reverse(),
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
                            suggestedMax: 1000000, // Đảm bảo cột Y luôn hiển thị mức tối thiểu là 1 triệu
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
                                    if (value === 0) return '0';
                                    return (value / 1000000).toFixed(1).replace(/\.0$/, '') + 'M';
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
                    labels: {!! json_encode($pieLabels) !!},
                    datasets: [{
                        data: {!! json_encode($pieData) !!},
                        backgroundColor: {!! json_encode($pieColors) !!},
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

        });
    </script>
@endpush
