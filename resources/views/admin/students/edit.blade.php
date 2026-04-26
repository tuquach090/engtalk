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

        <div class="space-y-6 max-w-6xl mx-auto">

            {{-- CARD 1: THÔNG TIN & CÀI ĐẶT TÀI KHOẢN --}}
            <div class="bg-white p-6 md:p-8 rounded-[2rem] shadow-sm border border-gray-100">
                <h3 class="font-bold text-gray-900 mb-6 flex items-center gap-2 border-b border-gray-50 pb-4 text-lg">
                    <i class="fa-solid fa-address-card text-blue-500"></i> Hồ sơ học viên & Cài đặt
                </h3>

                <div class="flex flex-col md:flex-row gap-8 md:gap-12">
                    {{-- Cột Trái: Avatar & Trạng thái --}}
                    <div class="flex-shrink-0 flex flex-col items-center gap-5 md:w-40">
                        <div class="relative group cursor-pointer">
                            <img src="{{ $student->avatar_url }}" alt="Avatar"
                                class="w-32 h-32 rounded-[2rem] object-cover border-4 border-gray-50 shadow-md transition-all duration-300 group-hover:border-blue-100 group-hover:shadow-lg">
                            <div
                                class="absolute inset-0 bg-black/40 hidden group-hover:flex items-center justify-center rounded-[2rem] transition-all">
                                <i class="fa-solid fa-camera text-white text-xl"></i>
                            </div>
                        </div>

                        <div class="w-full h-px bg-gray-100 my-1"></div>

                        {{-- Nút Trạng thái hoạt động --}}
                        <div
                            class="flex flex-col items-center gap-2 w-full bg-gray-50 p-3 rounded-2xl border border-gray-100">
                            <span class="text-xs font-bold text-gray-500 uppercase tracking-wide">Trạng thái</span>
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input type="checkbox" name="status" value="active" class="sr-only peer"
                                    {{ $student->is_active ? 'checked' : '' }}>
                                <div
                                    class="w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-green-500">
                                </div>
                            </label>
                            <span
                                class="text-[10px] font-bold {{ $student->is_active ? 'text-green-600' : 'text-gray-400' }}">
                                {{ $student->is_active ? 'Đang hoạt động' : 'Đã khóa' }}
                            </span>
                        </div>
                    </div>

                    {{-- Cột Phải: Form nhập liệu --}}
                    <div class="flex-1 space-y-6">
                        {{-- Dòng 1: Tên & Email --}}
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <div>
                                <label class="block text-xs font-bold text-gray-500 mb-1.5 uppercase tracking-wide">
                                    Họ và tên <span class="text-red-500">*</span>
                                </label>
                                <input type="text" name="name" value="{{ old('name', $student->name) }}"
                                    class="w-full px-4 py-3 bg-gray-50 border border-transparent focus:bg-white focus:border-blue-200 rounded-xl text-sm font-bold text-gray-800 focus:ring-4 focus:ring-blue-50 transition outline-none">
                                @error('name')
                                    <div class="text-red-500 text-xs mt-1.5 font-medium"><i
                                            class="fa-solid fa-circle-exclamation mr-1"></i>{{ $message }}</div>
                                @enderror
                            </div>
                            <div>
                                <label
                                    class="block text-xs font-bold text-gray-500 mb-1.5 uppercase tracking-wide flex items-center gap-1.5">
                                    Email (Login) <i class="fa-solid fa-lock text-[10px] text-gray-400"></i>
                                </label>
                                <input type="email" value="{{ $student->email }}" disabled readonly
                                    class="w-full px-4 py-3 bg-gray-100 border border-gray-200 rounded-xl text-sm font-bold text-gray-500 cursor-not-allowed select-none">
                            </div>
                        </div>

                        {{-- Dòng 2: SĐT, Ngày sinh, Giới tính --}}
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                            <div>
                                <label class="block text-xs font-bold text-gray-500 mb-1.5 uppercase tracking-wide">Số điện
                                    thoại</label>
                                <input type="text" name="phone" placeholder="Số điện thoại"
                                    value="{{ old('phone', $student->profile?->phone ?? '') }}"
                                    class="w-full px-4 py-3 bg-gray-50 border border-transparent focus:bg-white focus:border-blue-200 rounded-xl text-sm font-medium text-gray-800 focus:ring-4 focus:ring-blue-50 transition outline-none">
                                @error('phone')
                                    <div class="text-red-500 text-xs mt-1.5 font-medium"><i
                                            class="fa-solid fa-circle-exclamation mr-1"></i>{{ $message }}</div>
                                @enderror
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-500 mb-1.5 uppercase tracking-wide">Ngày
                                    sinh</label>
                                <input type="date" name="date_of_birth"
                                    value="{{ old('date_of_birth', $student->profile?->date_of_birth?->format("Y-m-d") ?? '') }}"
                                    class="w-full px-4 py-3 bg-gray-50 border border-transparent focus:bg-white focus:border-blue-200 rounded-xl text-sm font-medium text-gray-600 focus:ring-4 focus:ring-blue-50 transition outline-none">
                                @error('date_of_birth')
                                    <div class="text-red-500 text-xs mt-1.5 font-medium"><i
                                            class="fa-solid fa-circle-exclamation mr-1"></i>{{ $message }}</div>
                                @enderror
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-500 mb-1.5 uppercase tracking-wide">Giới
                                    tính</label>
                                <select name="gender"
                                    class="w-full px-4 py-3 bg-gray-50 border border-transparent focus:bg-white focus:border-blue-200 rounded-xl text-sm font-medium text-gray-600 focus:ring-4 focus:ring-blue-50 transition outline-none cursor-pointer">
                                    <option value="">-- Chọn --</option>
                                    <option value="male"
                                        {{ old('gender', $student->profile?->gender ?? '') == 'male' ? 'selected' : '' }}>
                                        Nam</option>
                                    <option value="female"
                                        {{ old('gender', $student->profile?->gender ?? '') == 'female' ? 'selected' : '' }}>
                                        Nữ</option>
                                    <option value="other"
                                        {{ old('gender', $student->profile?->gender ?? '') == 'other' ? 'selected' : '' }}>
                                        Khác</option>
                                </select>
                                @error('gender')
                                    <div class="text-red-500 text-xs mt-1.5 font-medium"><i
                                            class="fa-solid fa-circle-exclamation mr-1"></i>{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        {{-- Dòng 3: Địa chỉ & Mật khẩu --}}
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5 pt-2 border-t border-gray-50">
                            <div>
                                <label class="block text-xs font-bold text-gray-500 mb-1.5 uppercase tracking-wide">Địa
                                    chỉ</label>
                                <input type="text" name="address"
                                    value="{{ old('address', $student->profile?->address ?? '') }}"
                                    class="w-full px-4 py-3 bg-gray-50 border border-transparent focus:bg-white focus:border-blue-200 rounded-xl text-sm font-medium text-gray-800 focus:ring-4 focus:ring-blue-50 transition outline-none"
                                    placeholder="Nhập địa chỉ...">
                                @error('address')
                                    <div class="text-red-500 text-xs mt-1.5 font-medium"><i
                                            class="fa-solid fa-circle-exclamation mr-1"></i>{{ $message }}</div>
                                @enderror
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-orange-500 mb-1.5 uppercase tracking-wide">Đổi
                                    mật khẩu mới</label>
                                <div class="relative">
                                    <i class="fa-solid fa-key absolute left-4 top-3.5 text-orange-300"></i>
                                    <input type="password" name="password"
                                        class="w-full pl-11 pr-4 py-3 bg-orange-50/50 border border-transparent focus:bg-white focus:border-orange-200 rounded-xl text-sm focus:ring-4 focus:ring-orange-50 transition outline-none placeholder-gray-400"
                                        placeholder="Để trống nếu không muốn đổi">
                                </div>
                                @error('password')
                                    <div class="text-red-500 text-xs mt-1.5 font-medium"><i
                                            class="fa-solid fa-circle-exclamation mr-1"></i>{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- CARD 2: GHI CHÚ NỘI BỘ (ADMIN) --}}
            <div class="bg-white p-6 md:p-8 rounded-[2rem] shadow-sm border border-gray-100">
                <h3 class="font-bold text-gray-900 mb-2 flex items-center gap-2 border-b border-gray-50 pb-3">
                    <i class="fa-solid fa-clipboard-user text-purple-500"></i> Ghi chú nội bộ (Admin)
                </h3>
                <p
                    class="text-xs text-gray-500 mb-5 flex items-center gap-1.5 bg-purple-50/50 p-2.5 rounded-xl border border-purple-100/50 w-fit">
                    <i class="fa-solid fa-circle-info text-purple-400"></i>
                    Ghi chú này sẽ hiển thị cho Giáo viên khi xem chi tiết ca học. Học viên không nhìn thấy nội dung này.
                </p>

                <div
                    class="rounded-2xl overflow-hidden border-2 transition-all @error('admin_note') border-red-400 @else border-gray-100 focus-within:border-purple-400 focus-within:ring-4 focus-within:ring-purple-50 @enderror">
                    <textarea id="admin-note-editor" name="admin_note" rows="5"
                        class="w-full border-none focus:ring-0 p-4 text-sm text-gray-700 placeholder-gray-400 outline-none"
                        placeholder="Nhập lưu ý, đánh giá hoặc tình trạng đặc biệt của học viên...">{{ old('admin_note', $student->admin_note ?? ($student->profile?->admin_note ?? '')) }}</textarea>
                </div>

                @error('admin_note')
                    <p class="text-red-500 text-xs font-bold mt-2.5 flex items-center gap-1.5">
                        <i class="fa-solid fa-circle-exclamation"></i> {{ $message }}
                    </p>
                @enderror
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
    <script src="https://cdn.tiny.cloud/1/zqy3vy9dp8wtaawm5dr5whqjbdq7iiq4o5z6p6u6hoi6517d/tinymce/8/tinymce.min.js"
        referrerpolicy="origin" crossorigin="anonymous"></script>


    <script src="{{ asset('js/index/configTeacherEvaluate.js') }}"></script>

    <script>
        $(document).ready(function() {
            tinymce.init(configTeacherEvaluate('#admin-note-editor', 500));
        });
    </script>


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
