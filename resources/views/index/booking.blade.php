@extends('layouts.app')

@section('title', 'Đặt Lịch Học | EngTalk Dashboard')

@section('styles')
<style>
    .no-scrollbar::-webkit-scrollbar {
        display: none;
    }

    .no-scrollbar {
        -ms-overflow-style: none;
        scrollbar-width: none;
    }

    /* Hiệu ứng trồi lên cho Card giáo viên */
    .teacher-card {
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    }

    .teacher-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 25px 50px -12px rgba(59, 130, 246, 0.15);
    }

    /* Hiệu ứng cho các slot thời gian */
    .time-slot {
        transition: all 0.2s ease;
    }

    .time-slot:hover:not(:disabled) {
        transform: scale(1.05);
    }

</style>
@endsection

@section('content')

<div class="min-h-screen bg-gray-50 pb-20 content-wrapper pt-10" x-data="bookingSystem()">

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mb-6" data-aos="fade-down">
        <div class="bg-white rounded-[2rem] p-6 md:p-10 soft-card-shadow border border-gray-100">
            <div class="flex flex-col md:flex-row justify-between items-end gap-6">
                <div class="flex-1 w-full">
                    <h1 class="text-3xl font-black text-gray-900 mb-2">Chào buổi sáng! 👋</h1>
                    <p class="text-gray-500 mb-6">Hôm nay bạn muốn học cùng giáo viên nào?</p>

                    <form method="GET" action="{{ route('booking') }}" class="grid grid-cols-1 md:grid-cols-12 gap-3">
                        <div class="md:col-span-7 relative group">
                            <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-gray-400 group-focus-within:text-blue-500 transition">
                                <i class="fa-solid fa-magnifying-glass"></i>
                            </span>
                            <input type="text" name="keyword" value="{{ request('keyword') }}"
                                placeholder="Tìm tên giáo viên hoặc kỹ năng..."
                                class="w-full pl-12 pr-4 py-4 bg-gray-50 border-2 border-gray-50 focus:bg-white focus:border-blue-500 rounded-2xl transition-all outline-none text-sm font-medium">
                        </div>

                        <div class="md:col-span-3 relative group">
                            <select name="region" onchange="this.form.submit()"
                                class="w-full pl-4 pr-10 py-4 bg-gray-50 border-2 border-gray-50 focus:bg-white focus:border-blue-500 rounded-2xl transition-all outline-none text-sm font-bold appearance-none cursor-pointer text-gray-700">
                                <option value="">🌍 Tất cả khu vực</option>
                                <option value="native" {{ request('region') == 'native' ? 'selected' : '' }}>Bản ngữ</option>
                                <option value="vietnam" {{ request('region') == 'vietnam' ? 'selected' : '' }}>Việt Nam</option>
                            </select>
                            <div class="absolute inset-y-0 right-0 flex items-center px-4 pointer-events-none text-gray-400">
                                <i class="fa-solid fa-chevron-down text-xs"></i>
                            </div>
                        </div>

                        <div class="md:col-span-2">
                            <button type="submit" class="w-full h-full py-4 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-2xl shadow-lg shadow-blue-200 transition-all active:scale-95">
                                Tìm kiếm
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mb-8" data-aos="fade-up" data-aos-delay="100">
        <div class="bg-white rounded-[2rem] p-4 md:p-6 shadow-sm border border-gray-100">

            <div class="flex items-center gap-3 mb-6 px-2">
                <div class="w-2 h-6 bg-blue-600 rounded-full"></div>
                <h2 class="text-xl font-black text-gray-900">Lịch giảng dạy trống</h2>
                <span class="text-xs font-bold text-gray-400 uppercase tracking-tighter ml-auto">7 ngày tới</span>
            </div>

            <div class="flex gap-3 overflow-x-auto no-scrollbar pb-2">
                @for($i = 0; $i < 7; $i++)
                    @php
                    $date=\Carbon\Carbon::now()->addDays($i);
                    $dateStr = $date->format('Y-m-d');
                    $isActive = request('date', now()->format('Y-m-d')) == $dateStr;
                    $dayName = $date->locale('vi')->dayName;
                    @endphp

                    <a href="?date={{ $dateStr }}&keyword={{ request('keyword') }}&region={{ request('region') }}"
                        class="flex-1 min-w-[70px] md:min-w-0 group transition-all duration-300" data-aos="fade-left" data-aos-delay="{{ 200 + ($i * 50) }}">

                        <div class="aspect-square md:aspect-auto md:h-24 rounded-2xl flex flex-col items-center justify-center border-2 transition-all duration-300 
                        {{ $isActive 
                            ? 'bg-blue-600 border-blue-600 shadow-lg shadow-blue-100' 
                            : 'bg-gray-50 border-transparent hover:bg-white hover:border-blue-200 hover:shadow-md' }}">

                            <span class="text-[10px] md:text-xs font-bold uppercase tracking-tighter mb-1
                            {{ $isActive ? 'text-blue-100' : 'text-gray-400 group-hover:text-blue-500' }}">
                                {{ $i === 0 ? 'Hôm nay' : str_replace('Thứ ', 'T', $dayName) }}
                            </span>

                            <span class="text-xl md:text-2xl font-black leading-none
                            {{ $isActive ? 'text-white' : 'text-gray-800' }}">
                                {{ $date->format('d') }}
                            </span>

                            <span class="text-[9px] md:text-[10px] font-bold mt-1.5
                            {{ $isActive ? 'text-blue-200' : 'text-gray-400' }}">
                                Tháng {{ $date->format('m') }}
                            </span>

                            @if($isActive)
                            <div class="absolute bottom-2 w-6 h-1 bg-white/40 rounded-full"></div>
                            @endif
                        </div>
                    </a>
                    @endfor
            </div>
        </div>
    </section>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-8">

        @for($t = 1; $t <= 4; $t++)
            <div class="bg-white rounded-[2rem] p-6 md:p-8 shadow-sm hover:shadow-xl transition-all duration-500 border border-gray-100 flex flex-col lg:flex-row gap-8 overflow-hidden relative group" data-aos="fade-up" data-aos-delay="{{ $t * 100 }}">

            <div class="lg:w-72 flex-shrink-0">
                <div class="relative mb-6">
                    <div class="w-24 h-24 md:w-32 md:h-32 mx-auto lg:mx-0 rounded-3xl overflow-hidden rotate-3 group-hover:rotate-0 transition-transform duration-500">
                        <img src="https://i.pravatar.cc/300?img={{ $t + 20 }}" class="w-full h-full object-cover">
                    </div>
                    <div class="absolute -bottom-2 -right-2 lg:right-auto lg:left-24 bg-white p-2 rounded-xl shadow-lg border border-gray-50 flex items-center gap-2">
                        <img src="https://flagcdn.com/w20/{{ $t % 2 == 0 ? 'us' : 'vn' }}.png" class="w-5 rounded-sm">
                        <span class="text-[10px] font-black uppercase">{{ $t % 2 == 0 ? 'US' : 'VN' }}</span>
                    </div>
                </div>

                <div class="text-center lg:text-left">
                    <h3 class="font-black text-xl text-gray-900 mb-1">Robert Alexander</h3>
                    <div class="flex items-center justify-center lg:justify-start gap-1 text-yellow-400 text-xs mb-4">
                        <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
                        <span class="text-gray-400 font-bold ml-1">(48)</span>
                    </div>

                    <div class="space-y-2">
                        <span class="block text-[10px] font-bold text-blue-600 uppercase tracking-widest bg-blue-50 py-1 px-3 rounded-full w-fit mx-auto lg:mx-0">IELTS Specialist</span>
                        <div class="text-gray-500 text-xs space-y-1 pt-2">
                            <p><i class="fa-solid fa-graduation-cap mr-2"></i> Master of Education</p>
                            <p><i class="fa-solid fa-bolt mr-2 text-orange-400"></i> Phản xạ nhanh, IELTS 8.5</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex-1 bg-gray-50/50 rounded-3xl p-6 border border-gray-50">
                <div class="flex items-center justify-between mb-6">
                    <h4 class="font-bold text-gray-900 flex items-center gap-2">
                        <i class="fa-solid fa-calendar-day text-blue-500"></i>
                        Khung giờ sẵn có
                    </h4>
                    <span class="text-[10px] font-bold text-gray-400 uppercase tracking-tighter">Múi giờ: (GMT+7)</span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                    <div class="space-y-3">
                        <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest flex items-center gap-2">
                            <i class="fa-solid fa-sun text-orange-400"></i> Sáng
                        </p>
                        <div class="flex flex-wrap gap-2">
                            <button @click="openConfirmModal('08:00', 'Robert Alexander')" class="px-4 py-2 bg-white border border-gray-200 rounded-xl text-xs font-bold text-gray-700 hover:bg-blue-600 hover:text-white hover:border-blue-600 hover:shadow-lg transition-all duration-300">08:00</button>
                            <button disabled class="px-4 py-2 bg-transparent border border-gray-100 rounded-xl text-xs font-medium text-gray-300 line-through cursor-not-allowed">09:00</button>
                        </div>
                    </div>
                    <div class="space-y-3">
                        <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest flex items-center gap-2">
                            <i class="fa-solid fa-cloud-sun text-blue-400"></i> Chiều
                        </p>
                        <div class="flex flex-wrap gap-2">
                            <button @click="openConfirmModal('14:00', 'Robert Alexander')" class="px-4 py-2 bg-white border border-gray-200 rounded-xl text-xs font-bold text-gray-700 hover:bg-blue-600 hover:text-white transition-all">14:00</button>
                        </div>
                    </div>
                    <div class="space-y-3">
                        <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest flex items-center gap-2">
                            <i class="fa-solid fa-moon text-indigo-400"></i> Tối
                        </p>
                        <div class="flex flex-wrap gap-2">
                            <button @click="openConfirmModal('19:30', 'Robert Alexander')" class="px-4 py-2 bg-white border border-gray-200 rounded-xl text-xs font-bold text-gray-700 hover:bg-blue-600 hover:text-white transition-all">19:30</button>
                            <button @click="openConfirmModal('20:30', 'Robert Alexander')" class="px-4 py-2 bg-white border border-gray-200 rounded-xl text-xs font-bold text-gray-700 hover:bg-blue-600 hover:text-white transition-all">20:30</button>
                        </div>
                    </div>
                </div>
            </div>
    </div>
    @endfor

    <div class="flex justify-center mt-12">
        <nav class="flex gap-2 p-2 bg-white rounded-2xl shadow-sm border border-gray-100">
            <button class="w-10 h-10 flex items-center justify-center rounded-xl hover:bg-gray-50 text-gray-400"><i class="fa-solid fa-chevron-left"></i></button>
            <button class="w-10 h-10 flex items-center justify-center rounded-xl bg-blue-600 text-white font-bold">1</button>
            <button class="w-10 h-10 flex items-center justify-center rounded-xl hover:bg-gray-50 text-gray-600 font-bold">2</button>
            <button class="w-10 h-10 flex items-center justify-center rounded-xl hover:bg-gray-50 text-gray-600 font-bold">3</button>
            <button class="w-10 h-10 flex items-center justify-center rounded-xl hover:bg-gray-50 text-gray-400"><i class="fa-solid fa-chevron-right"></i></button>
        </nav>
    </div>

</div>

<div x-show="isModalOpen" class="fixed inset-0 z-50 flex items-center justify-center p-4" x-cloak>
    <div class="fixed inset-0 bg-gray-900/60 backdrop-blur-sm transition-opacity" @click="closeModal()"></div>
    <div class="relative bg-white w-full max-w-md rounded-2xl p-6 shadow-2xl transform transition-all flex flex-col max-h-[90vh]"
        x-transition:enter="ease-out duration-300"
        x-transition:enter-start="opacity-0 scale-95"
        x-transition:enter-end="opacity-100 scale-100">

        <div class="text-center mb-6">
            <div class="w-14 h-14 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center text-xl mx-auto mb-3 shadow-sm">
                <i class="fa-solid fa-calendar-check"></i>
            </div>
            <h3 class="text-xl font-black text-gray-900">Xác nhận đặt lịch</h3>
            <p class="text-sm text-gray-500">
                Lớp học với <strong class="text-gray-900" x-text="modalTeacher"></strong> <br>
                lúc <span class="text-blue-600 font-bold bg-blue-50 px-2 py-0.5 rounded" x-text="modalTime"></span>
                ngày <span class="text-blue-600 font-bold bg-blue-50 px-2 py-0.5 rounded" x-text="formatDate(selectedDate)"></span>
            </p>
        </div>

        <div class="space-y-4 overflow-y-auto custom-scrollbar px-1">
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-1.5">Trừ vào gói học <span class="text-red-500">*</span></label>
                <div class="relative">
                    <select x-model="selectedPackage" class="w-full pl-4 pr-10 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-blue-500 outline-none appearance-none transition text-sm font-medium cursor-pointer">
                        <option value="" disabled selected>-- Chọn gói học đã mua --</option>
                        <option value="package_1">Gói Giao Tiếp 1:1 (Còn 12 buổi)</option>
                        <option value="package_2">Gói Luyện Thi IELTS (Còn 5 buổi)</option>
                    </select>
                    <div class="absolute inset-y-0 right-0 flex items-center px-4 pointer-events-none text-gray-500"><i class="fa-solid fa-chevron-down text-xs"></i></div>
                </div>
            </div>
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-1.5">Ghi chú cho giáo viên</label>
                <textarea x-model="studentNote" rows="3" placeholder="VD: Em muốn ôn lại bài thì quá khứ đơn..." class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-blue-500 outline-none transition text-sm resize-none"></textarea>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-3 mt-8 pt-4 border-t border-gray-100">
            <button @click="closeModal()" class="py-3 border border-gray-200 rounded-xl font-bold text-gray-600 hover:bg-gray-50 transition">Hủy bỏ</button>
            <button @click="submitBooking()" :disabled="!selectedPackage" :class="!selectedPackage ? 'bg-gray-300 cursor-not-allowed' : 'bg-blue-600 hover:bg-blue-700 shadow-lg shadow-blue-200'" class="py-3 text-white rounded-xl font-bold transition flex items-center justify-center gap-2"><span>Xác nhận</span><i class="fa-solid fa-arrow-right"></i></button>
        </div>
    </div>
</div>


@endsection

@section('scripts')
<script>
    function bookingSystem() {
        return {
            // Fix lỗi định dạng Blade: Viết trên cùng một dòng để tránh lỗi xuống dòng trong JS
            selectedDate: `{{ request('date', \Carbon\Carbon::now()->format('Y-m-d')) }}`,
            isModalOpen: false,
            modalTime: '',
            modalTeacher: '',
            selectedPackage: '',
            studentNote: '',

            /**
             * Định dạng ngày tháng hiển thị trong Modal (dd/mm/yyyy)
             */
            formatDate(dateStr) {
                if (!dateStr) return '';
                const date = new Date(dateStr);
                return date.toLocaleDateString('vi-VN', {
                    day: '2-digit',
                    month: '2-digit',
                    year: 'numeric'
                });
            },

            /**
             * Mở Modal xác nhận và gán dữ liệu giáo viên/giờ học
             */
            openConfirmModal(time, teacherName) {
                this.modalTime = time;
                this.modalTeacher = teacherName;
                this.selectedPackage = '';
                this.studentNote = '';
                this.isModalOpen = true;
            },

            /**
             * Đóng Modal
             */
            closeModal() {
                this.isModalOpen = false;
            },

            /**
             * Xử lý gửi dữ liệu đặt lịch
             */
            submitBooking() {
                if (!this.selectedPackage) {
                    alert("Vui lòng chọn gói học!");
                    return;
                }

                // Cấu trúc dữ liệu để gửi lên Server (hoặc qua API)
                const bookingData = {
                    teacher: this.modalTeacher,
                    date: this.selectedDate,
                    time: this.modalTime,
                    package_id: this.selectedPackage,
                    note: this.studentNote
                };

                console.log("Submitting Booking Data:", bookingData);

                // Demo thông báo thành công
                alert(`Đặt lịch thành công!\nGiáo viên: ${this.modalTeacher}\nGiờ: ${this.modalTime}\nNgày: ${this.formatDate(this.selectedDate)}`);

                this.isModalOpen = false;

                // Nếu muốn reload hoặc chuyển trang sau khi đặt thành công:
                // window.location.reload();
            }
        }
    }
</script>
@endsection