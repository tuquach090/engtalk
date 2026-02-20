@extends('layouts.admin')

@section('title', "Hồ sơ Học viên {$student->name}")

@section('content')
    <form action="{{ route('admin.students.update', $student->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
            <div class="flex items-center gap-4">
                <a href="{{ route('admin.students') }}"
                    class="w-10 h-10 flex items-center justify-center bg-white rounded-xl border border-gray-100 text-gray-500 hover:text-blue-600 transition shadow-sm">
                    <i class="fa-solid fa-arrow-left"></i>
                </a>
                <div>
                    <h2 class="text-2xl font-black text-gray-800">Hồ sơ Học viên</h2>
                    <p class="text-gray-500 text-sm mt-1">ID: <span
                            class="font-mono text-blue-600 font-bold">#HV-{{ $student->id }}</span></p>
                </div>
            </div>
            <div class="flex gap-3">
                <button type="submit"
                    class="px-6 py-3 bg-blue-600 text-white font-bold rounded-xl shadow-lg hover:bg-blue-700 transition active:scale-95 flex items-center gap-2">
                    <i class="fa-solid fa-floppy-disk"></i> Lưu thay đổi
                </button>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

            <div class="lg:col-span-2 space-y-6">

                <div class="bg-white p-6 rounded-[2rem] shadow-sm border border-gray-100">
                    <h3 class="font-bold text-gray-900 mb-6 flex items-center gap-2 border-b border-gray-50 pb-3">
                        <i class="fa-solid fa-id-card text-blue-500"></i> Thông tin cá nhân
                    </h3>

                    <div class="flex flex-col md:flex-row gap-8">
                        <div class="flex-shrink-0 flex flex-col items-center gap-3">
                            <div class="relative group">
                                <img src="{{ $student->avatar_url }}" alt="Avatar"
                                    class="w-32 h-32 rounded-[2rem] object-cover border-4 border-gray-50 shadow-md transition group-hover:border-blue-100">
                            </div>
                            <p class="text-[10px] text-gray-400 font-bold uppercase tracking-wider">Ảnh đại diện</p>
                        </div>

                        <div class="flex-1 space-y-5">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                <div>
                                    <label class="block text-xs font-bold text-gray-500 mb-1.5 uppercase tracking-wide">Họ
                                        và tên <span class="text-red-500">*</span></label>
                                    <input type="text" name="name" value="{{ old('name', $student->name) }}"
                                        class="w-full px-4 py-3 bg-gray-50 border border-transparent focus:bg-white focus:border-blue-200 rounded-xl text-sm font-bold text-gray-800 focus:ring-4 focus:ring-blue-50 transition outline-none">

                                    @error('name')
                                        <div class="text-red-500 text-xs mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div>
                                    <label
                                        class="block text-xs font-bold text-gray-500 mb-1.5 uppercase tracking-wide">Email
                                        (Login) <i class="fa-solid fa-lock text-[10px] ml-1"></i></label>
                                    <input type="email" value="{{ $student->email }}" disabled readonly
                                        class="w-full px-4 py-3 bg-gray-100 border border-gray-200 rounded-xl text-sm font-bold text-gray-500 cursor-not-allowed select-none">

                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                                <div>
                                    <label class="block text-xs font-bold text-gray-500 mb-1.5 uppercase tracking-wide">Số
                                        điện thoại</label>
                                    <input type="text" name="phone"
                                        value="{{ old('phone', $student->profile->phone ?? '') }}"
                                        class="w-full px-4 py-3 bg-gray-50 border border-transparent focus:bg-white focus:border-blue-200 rounded-xl text-sm font-medium text-gray-800 focus:ring-4 focus:ring-blue-50 transition outline-none">

                                    @error('phone')
                                        <div class="text-red-500 text-xs mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-gray-500 mb-1.5 uppercase tracking-wide">Ngày
                                        sinh</label>
                                    <input type="date" name="date_of_birth"
                                        value="{{ old('date_of_birth', $student->profile->date_of_birth ?? '') }}"
                                        class="w-full px-4 py-3 bg-gray-50 border border-transparent focus:bg-white focus:border-blue-200 rounded-xl text-sm font-medium text-gray-600 focus:ring-4 focus:ring-blue-50 transition outline-none">


                                    @error('date_of_birth')
                                        <div class="text-red-500 text-xs mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-gray-500 mb-1.5 uppercase tracking-wide">Giới
                                        tính</label>
                                    <select name="gender"
                                        class="w-full px-4 py-3 bg-gray-50 border border-transparent focus:bg-white focus:border-blue-200 rounded-xl text-sm font-medium text-gray-600 focus:ring-4 focus:ring-blue-50 transition outline-none cursor-pointer">
                                        <option value="">-- Chọn --</option>
                                        <option value="male"
                                            {{ old('gender', $student->profile->gender ?? '') == 'male' ? 'selected' : '' }}>
                                            Nam</option>
                                        <option value="female"
                                            {{ old('gender', $student->profile->gender ?? '') == 'female' ? 'selected' : '' }}>
                                            Nữ</option>
                                        <option value="other"
                                            {{ old('gender', $student->profile->gender ?? '') == 'other' ? 'selected' : '' }}>
                                            Khác</option>
                                    </select>

                                    @error('gender')
                                        <div class="text-red-500 text-xs mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-500 mb-1.5 uppercase tracking-wide">Địa
                                    chỉ</label>
                                <input type="text" name="address"
                                    value="{{ old('address', $student->profile->address ?? '') }}"
                                    class="w-full px-4 py-3 bg-gray-50 border border-transparent focus:bg-white focus:border-blue-200 rounded-xl text-sm font-medium text-gray-800 focus:ring-4 focus:ring-blue-50 transition outline-none"
                                    placeholder="Nhập địa chỉ...">

                                @error('address')
                                    <div class="text-red-500 text-xs mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>



                <div class="bg-white p-6 rounded-[2rem] shadow-sm border border-gray-100">
                    <h3 class="font-bold text-gray-900 mb-4 flex items-center gap-2">
                        <i class="fa-regular fa-calendar-check text-orange-500"></i> Lịch học đã đặt
                        <span class="ml-auto text-xs font-normal text-gray-400 bg-gray-50 px-2 py-1 rounded-lg">Demo
                            Data</span>
                    </h3>

                    <div class="space-y-3">
                        @php
                            $dummySchedules = [
                                [
                                    'id' => 1,
                                    'date' => '25/01/2026',
                                    'time' => '19:00 - 20:30',
                                    'teacher' => 'Ms. Sarah Nguyen',
                                    'status' => 'upcoming',
                                    'class' => 'Giao tiếp 1-1',
                                    'video' => null, // Chưa có video
                                ],
                                [
                                    'id' => 3,
                                    'date' => '22/01/2026',
                                    'time' => '18:00 - 19:30',
                                    'teacher' => 'Ms. Sarah Nguyen',
                                    'status' => 'completed', // Đã học xong -> Có video
                                    'class' => 'Giao tiếp 1-1',
                                    'video' => 'https://www.youtube.com/embed/dQw4w9WgXcQ', // Link embed video demo
                                ],
                                [
                                    'id' => 2,
                                    'date' => '20/01/2026',
                                    'time' => '19:00 - 20:30',
                                    'teacher' => 'Mr. David Smith',
                                    'status' => 'completed',
                                    'class' => 'Luyện Speaking IELTS',
                                    'video' => 'https://www.youtube.com/embed/tgbNymZ7vqY',
                                ],
                            ];
                        @endphp

                        @foreach ($dummySchedules as $schedule)
                            <div
                                class="flex items-center gap-4 p-4 rounded-2xl border {{ $schedule['status'] == 'upcoming' ? 'bg-white border-orange-100 shadow-sm' : 'bg-gray-50 border-gray-100' }}">

                                <div
                                    class="flex-shrink-0 w-14 h-14 rounded-xl {{ $schedule['status'] == 'upcoming' ? 'bg-orange-50 text-orange-600' : 'bg-gray-200 text-gray-500' }} flex flex-col items-center justify-center font-bold">
                                    <span
                                        class="text-xs uppercase">{{ \Carbon\Carbon::createFromFormat('d/m/Y', $schedule['date'])->format('M') }}</span>
                                    <span
                                        class="text-xl leading-none">{{ \Carbon\Carbon::createFromFormat('d/m/Y', $schedule['date'])->format('d') }}</span>
                                </div>

                                <div class="flex-1 min-w-0">
                                    <h4 class="font-bold text-gray-900 text-sm truncate">{{ $schedule['class'] }}</h4>
                                    <div
                                        class="flex flex-col sm:flex-row sm:items-center gap-1 sm:gap-3 text-xs text-gray-500 mt-1">
                                        <span class="flex items-center gap-1"><i class="fa-regular fa-clock"></i>
                                            {{ $schedule['time'] }}</span>
                                        <span class="flex items-center gap-1 truncate"><i
                                                class="fa-solid fa-chalkboard-user"></i> {{ $schedule['teacher'] }}</span>
                                    </div>
                                </div>

                                <div class="flex items-center gap-2">
                                    @if ($schedule['status'] == 'upcoming')
                                        {{-- Nút Hủy Lớp --}}
                                        <button type="button"
                                            onclick="openCancelModal('{{ $schedule['class'] }}', '{{ $schedule['date'] }}')"
                                            class="w-8 h-8 rounded-lg bg-red-50 text-red-500 flex items-center justify-center hover:bg-red-500 hover:text-white transition"
                                            title="Hủy lớp này">
                                            <i class="fa-solid fa-ban"></i>
                                        </button>
                                    @elseif ($schedule['status'] == 'completed')
                                        {{-- Nút Xem Lại Video (Thay cho nút Vào lớp/Đã xong) --}}
                                        <button type="button"
                                            onclick="openVideoModal('{{ $schedule['video'] }}', '{{ $schedule['class'] }}')"
                                            class="flex items-center gap-2 px-3 py-1.5 rounded-lg bg-blue-100 text-blue-600 hover:bg-blue-600 hover:text-white transition group/btn"
                                            title="Xem lại buổi học">
                                            <i
                                                class="fa-solid fa-circle-play text-lg group-hover/btn:scale-110 transition-transform"></i>
                                            <span class="text-xs font-bold hidden sm:inline">Xem lại</span>
                                        </button>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>



            </div>

            <div class="space-y-6">
                <div class="bg-white p-6 rounded-[2rem] shadow-sm border border-gray-100">
                    <h3 class="font-bold text-gray-900 mb-4 flex items-center gap-2">
                        <i class="fa-solid fa-user-gear text-orange-500"></i> Cài đặt tài khoản
                    </h3>
                    <div class="space-y-5">
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-xl border border-gray-100">
                            <span class="text-sm font-bold text-gray-700">Trạng thái hoạt động</span>
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input type="checkbox" name="status" value="active" class="sr-only peer"
                                    {{ $student->is_active ? 'checked' : '' }}>
                                <div
                                    class="w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-green-500">
                                </div>
                            </label>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-500 mb-1.5 uppercase tracking-wide">Mật khẩu
                                mới</label>
                            <div class="relative">
                                <i class="fa-solid fa-lock absolute left-4 top-3 text-gray-400"></i>
                                <input type="password" name="password"
                                    class="w-full pl-10 pr-4 py-2.5 bg-gray-50 border-none rounded-xl text-sm focus:ring-2 focus:ring-blue-100 placeholder-gray-400"
                                    placeholder="Để trống nếu không đổi">
                            </div>


                            @error('password')
                                <div class="text-red-500 text-xs mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>


                <div class="bg-white p-6 rounded-[2rem] shadow-sm border border-gray-100">
                    <h3 class="font-bold text-gray-900 mb-4 flex items-center gap-2">
                        <i class="fa-solid fa-layer-group text-purple-500"></i> Khóa học đã mua
                        <span class="ml-auto text-xs font-normal text-gray-400 bg-gray-50 px-2 py-1 rounded-lg">Demo
                            Data</span>
                    </h3>

                    <div class="grid grid-cols-1 gap-4">
                        @php
                            $dummyCourses = [
                                [
                                    'name' => 'IELTS Intensive 7.0+',
                                    'progress' => 75,
                                    'status' => 'active',
                                    'image' => 'https://placehold.co/100x100/3b82f6/white?text=IELTS',
                                ],
                                [
                                    'name' => 'Tiếng Anh Giao Tiếp Business',
                                    'progress' => 30,
                                    'status' => 'active',
                                    'image' => 'https://placehold.co/100x100/8b5cf6/white?text=BIZ',
                                ],
                                [
                                    'name' => 'Ngữ pháp căn bản (Basic)',
                                    'progress' => 100,
                                    'status' => 'completed',
                                    'image' => 'https://placehold.co/100x100/10b981/white?text=GRAM',
                                ],
                            ];
                        @endphp

                        @foreach ($dummyCourses as $course)
                            <div
                                class="p-3 bg-gray-50 rounded-2xl border border-gray-100 flex gap-3 hover:border-blue-200 transition group">
                                <img src="{{ $course['image'] }}" class="w-16 h-16 rounded-xl object-cover shadow-sm">
                                <div class="flex-1 min-w-0 flex flex-col justify-center">
                                    <h4 class="font-bold text-gray-800 text-sm truncate" title="{{ $course['name'] }}">
                                        {{ $course['name'] }}</h4>
                                    <div class="w-full h-1.5 bg-gray-200 rounded-full mt-2 overflow-hidden">
                                        <div class="h-full {{ $course['status'] == 'completed' ? 'bg-green-500' : 'bg-blue-500' }} rounded-full"
                                            style="width: {{ $course['progress'] }}%"></div>
                                    </div>
                                    <div class="flex justify-between items-center mt-1">
                                        <span class="text-[10px] font-bold text-gray-500">{{ $course['progress'] }}% hoàn
                                            thành</span>
                                        @if ($course['status'] == 'completed')
                                            <span
                                                class="text-[10px] font-bold text-green-600 bg-green-100 px-1.5 py-0.5 rounded">Đã
                                                xong</span>
                                        @else
                                            <span
                                                class="text-[10px] font-bold text-blue-600 bg-blue-50 px-1.5 py-0.5 rounded">Đang
                                                học</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

            </div>
        </div>

        <div id="cancelClassModal" class="fixed inset-0 z-50 hidden" role="dialog" aria-modal="true">
            <div class="fixed inset-0 bg-gray-900/50 backdrop-blur-sm transition-opacity" onclick="closeCancelModal()">
            </div>

            <div class="flex min-h-full items-center justify-center p-4">
                <div
                    class="relative w-full max-w-md transform overflow-hidden rounded-[2rem] bg-white p-6 text-left shadow-xl transition-all">

                    <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-red-100 mb-4">
                        <i class="fa-solid fa-ban text-red-600 text-xl"></i>
                    </div>

                    <div class="text-center">
                        <h3 class="text-lg font-bold leading-6 text-gray-900" id="modal-title">Xác nhận hủy lớp</h3>
                        <div class="mt-2">
                            <p class="text-sm text-gray-500">
                                Bạn đang hủy lớp <span id="cancelClassName" class="font-bold text-gray-800"></span>
                                vào ngày <span id="cancelClassDate" class="font-bold text-gray-800"></span>.
                                <br>Vui lòng cho biết lý do hủy bỏ:
                            </p>
                        </div>
                    </div>

                    <div class="mt-4">
                        <textarea id="cancelReason" rows="3"
                            class="w-full rounded-xl border-gray-300 shadow-sm focus:border-red-500 focus:ring-red-500 sm:text-sm bg-gray-50 p-3 outline-none border resize-none"
                            placeholder="VD: Học viên bận việc đột xuất..."></textarea>
                        <p id="reasonError" class="text-red-500 text-xs mt-1 hidden">Vui lòng nhập lý do.</p>
                    </div>

                    <div class="mt-6 flex gap-3">
                        <button type="button" onclick="closeCancelModal()"
                            class="flex-1 rounded-xl bg-gray-100 px-4 py-2.5 text-sm font-bold text-gray-700 hover:bg-gray-200 focus:outline-none transition">
                            Quay lại
                        </button>
                        <button type="button" onclick="submitCancelClass()"
                            class="flex-1 rounded-xl bg-red-600 px-4 py-2.5 text-sm font-bold text-white shadow-sm hover:bg-red-700 focus:outline-none transition">
                            Xác nhận Hủy
                        </button>
                    </div>
                </div>
            </div>
        </div>

    </form>



    <div id="videoModal" class="fixed inset-0 z-[60] hidden" role="dialog" aria-modal="true">
        <div class="fixed inset-0 bg-black/80 backdrop-blur-sm transition-opacity" onclick="closeVideoModal()"></div>

        <div class="flex min-h-full items-center justify-center p-4">
            <div
                class="relative w-full max-w-4xl transform overflow-hidden rounded-2xl bg-black text-left shadow-2xl transition-all">

                <div class="flex justify-between items-center p-4 bg-gray-900 text-white border-b border-gray-800">
                    <h3 class="font-bold text-sm" id="videoTitle">Xem lại buổi học</h3>
                    <button type="button" onclick="closeVideoModal()" class="text-gray-400 hover:text-white transition">
                        <i class="fa-solid fa-xmark text-xl"></i>
                    </button>
                </div>

                <div class="relative w-full pt-[56.25%] bg-black">
                    <iframe id="videoFrame" class="absolute top-0 left-0 w-full h-full" src=""
                        title="Video player" frameborder="0"
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                        allowfullscreen>
                    </iframe>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        function openVideoModal(videoUrl, title) {
            if (!videoUrl) {
                alert("Video chưa sẵn sàng hoặc đã bị xóa.");
                return;
            }
            const modal = document.getElementById('videoModal');
            const frame = document.getElementById('videoFrame');
            const titleEl = document.getElementById('videoTitle');

            // Set source cho iframe và tiêu đề
            frame.src = videoUrl + "?autoplay=1"; // Autoplay cho tiện
            titleEl.innerText = "Xem lại: " + title;

            // Hiện modal
            modal.classList.remove('hidden');
        }

        function closeVideoModal() {
            const modal = document.getElementById('videoModal');
            const frame = document.getElementById('videoFrame');

            // Ẩn modal
            modal.classList.add('hidden');

            // Reset src để dừng video đang phát
            frame.src = "";
        }

        function openCancelModal(className, classDate) {
            document.getElementById('cancelClassName').innerText = className;
            document.getElementById('cancelClassDate').innerText = classDate;
            document.getElementById('cancelClassModal').classList.remove('hidden');
            document.getElementById('cancelReason').value = ''; // Reset lý do
            document.getElementById('reasonError').classList.add('hidden');
        }

        function closeCancelModal() {
            document.getElementById('cancelClassModal').classList.add('hidden');
        }

        function submitCancelClass() {
            const reason = document.getElementById('cancelReason').value;
            if (!reason.trim()) {
                document.getElementById('reasonError').classList.remove('hidden');
                return;
            }

            // Xử lý Logic Submit ở đây (VD: Gọi Ajax/Fetch API)
            console.log("Hủy lớp với lý do:", reason);

            // Demo: Đóng modal và alert
            closeCancelModal();
            alert("Đã gửi yêu cầu hủy lớp thành công!");
        }
    </script>
@endpush
