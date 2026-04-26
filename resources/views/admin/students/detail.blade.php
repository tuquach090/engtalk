@extends('layouts.admin')

@section('title', "Chi tiết Học viên {$student->name}")

@section('content')
    {{-- BAO BỌC TOÀN BỘ TRANG BẰNG 1 HÀM ALPINE DUY NHẤT --}}
    <div x-data="detailStudentManager()">

        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
            <div class="flex items-center gap-4">
                <a href="{{ route('admin.students') }}"
                    class="w-10 h-10 flex items-center justify-center bg-white rounded-xl border border-gray-200 text-gray-500 hover:text-blue-600 transition shadow-sm">
                    <i class="fa-solid fa-arrow-left"></i>
                </a>
                <div>
                    <h2 class="text-2xl font-black text-gray-800">Chi tiết Học viên</h2>
                    <p class="text-gray-500 text-sm mt-1">ID: <span
                            class="font-mono text-blue-600 font-bold">#HV-{{ $student->id }}</span> &middot; Đang xem chế độ
                        chỉ
                        đọc &amp; quản lý</p>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 xl:grid-cols-4 gap-6">

            {{-- ========================================== --}}
            {{-- SIDEBAR: HỒ SƠ & GHI CHÚ --}}
            {{-- ========================================== --}}
            <div class="xl:col-span-1 space-y-6 order-1 xl:order-2">

                {{-- Thẻ Hồ sơ học viên --}}
                <div class="bg-white rounded-[1.5rem] border border-gray-200 shadow-sm overflow-hidden flex flex-col">
                    <div class="px-6 py-4 border-b border-gray-100 bg-gray-50/50 flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <i class="fa-solid fa-address-card text-blue-500 text-sm"></i>
                            <h4 class="font-bold text-gray-800 text-sm">Hồ sơ Học viên</h4>
                        </div>
                        @can('students.edit')
                            <a href="{{ route('admin.students.edit', $student->id) }}"
                                class="w-8 h-8 bg-blue-50 text-blue-600 rounded-lg text-xs flex items-center justify-center hover:bg-blue-100 transition shadow-sm"
                                title="Chỉnh sửa Học viên">
                                <i class="fa-solid fa-pen"></i>
                            </a>
                        @endcan
                    </div>

                    <div class="p-6 space-y-5">
                        <div class="flex items-center gap-4">
                            <div class="relative flex-shrink-0">
                                <img src="{{ $student->avatar_url }}" alt="Avatar"
                                    class="w-16 h-16 rounded-[1rem] object-cover border-2 border-blue-50 shadow-sm">
                                @if ($student->is_active)
                                    <span
                                        class="absolute -bottom-1 -right-1 w-5 h-5 bg-green-400 border-2 border-white rounded-full shadow-sm"></span>
                                @else
                                    <span
                                        class="absolute -bottom-1 -right-1 w-5 h-5 bg-red-400 border-2 border-white rounded-full shadow-sm"></span>
                                @endif
                            </div>
                            <div class="flex-1 min-w-0">
                                <h2 class="text-lg font-black text-gray-900 truncate">{{ $student->name }}</h2>
                                <p class="text-xs text-blue-600 font-mono mt-0.5 truncate">{{ $student->email }}</p>
                            </div>
                        </div>

                        <div class="flex items-center gap-2 flex-wrap">
                            @if ($student->is_active)
                                <span
                                    class="inline-flex items-center gap-1.5 px-2 py-1 bg-green-50 text-green-700 text-[10px] font-bold rounded-lg border border-green-200">
                                    <span class="w-1.5 h-1.5 bg-green-500 rounded-full"></span> Hoạt động
                                </span>
                            @else
                                <span
                                    class="inline-flex items-center gap-1.5 px-2 py-1 bg-red-50 text-red-700 text-[10px] font-bold rounded-lg border border-red-200">
                                    <i class="fa-solid fa-ban text-[8px]"></i> Vô hiệu hóa
                                </span>
                            @endif
                        </div>

                        <hr class="border-gray-100">

                        <div class="space-y-3">
                            <div class="flex justify-between items-center text-sm gap-2">
                                <span class="text-gray-500 whitespace-nowrap"><i class="fa-solid fa-phone w-4"></i>
                                    ĐT:</span>
                                <span
                                    class="font-semibold text-gray-800 text-right">{{ $student->profile?->phone ?? 'N/A' }}</span>
                            </div>
                            <div class="flex justify-between items-center text-sm gap-2">
                                <span class="text-gray-500 whitespace-nowrap"><i class="fa-solid fa-cake-candles w-4"></i>
                                    Sinh:</span>
                                <span
                                    class="font-semibold text-gray-800 text-right">{{ $student->profile?->date_of_birth?->format('d/m/Y') ?? 'N/A' }}</span>
                            </div>
                            <div class="flex justify-between items-center text-sm gap-2">
                                <span class="text-gray-500 whitespace-nowrap"><i class="fa-solid fa-venus-mars w-4"></i>
                                    Giới:</span>
                                <span class="font-semibold text-gray-800 text-right">
                                    @if ($student->profile?->gender === 'male')
                                        Nam
                                    @elseif($student->profile?->gender === 'female')
                                        Nữ
                                    @else
                                        Khác
                                    @endif
                                </span>
                            </div>
                            <div class="flex justify-between items-center text-sm gap-2">
                                <span class="text-gray-500 whitespace-nowrap"><i class="fa-solid fa-calendar w-4"></i> Ngày
                                    ĐK:</span>
                                <span
                                    class="font-semibold text-gray-800 text-right">{{ $student->created_at ? $student->created_at->format('d/m/Y') : 'N/A' }}</span>
                            </div>
                            <div class="flex flex-col gap-1 text-sm mt-3 pt-3 border-t border-gray-50">
                                <span class="text-gray-500"><i class="fa-solid fa-location-dot w-4"></i> Địa chỉ:</span>
                                <span
                                    class="font-semibold text-gray-800 leading-snug">{{ $student->profile?->address ?? 'N/A' }}</span>
                            </div>
                        </div>

                        <hr class="border-gray-100">

                        <div>
                            <h5
                                class="text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-2 flex items-center gap-1.5">
                                <i class="fa-solid fa-user-shield text-gray-300"></i> Người phụ trách (Care)
                            </h5>
                            @if ($managers->count())
                                @php $manager = $managers->first(); @endphp
                                <div
                                    class="flex items-center gap-3 p-2.5 bg-blue-50/50 rounded-xl border border-blue-100/80 hover:bg-blue-50 transition">
                                    <img src="{{ $manager->avatar_url }}"
                                        class="w-8 h-8 rounded-full border border-white shadow-sm object-cover flex-shrink-0">
                                    <div class="flex-1 min-w-0">
                                        <p class="text-xs font-bold text-gray-800 truncate">{{ $manager->name }}</p>
                                        <p class="text-[10px] text-indigo-500 font-mono truncate">{{ $manager->email }}</p>
                                    </div>
                                </div>
                            @else
                                <div
                                    class="text-xs text-gray-500 italic bg-gray-50 p-2.5 rounded-xl border border-gray-100 text-center">
                                    Chưa có quản lý</div>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- Thẻ Ghi chú Nội bộ --}}
                <div
                    class="bg-white rounded-[1.5rem] border border-gray-200 shadow-sm flex flex-col min-h-[250px] overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-100 bg-gray-50/50 flex flex-col gap-1.5">
                        <h5 class="flex items-center gap-1.5 text-sm font-bold text-gray-800 shrink-0">
                            <i class="fa-solid fa-clipboard-user text-purple-500"></i> Ghi chú nội bộ
                            <span
                                class="bg-purple-100 text-purple-600 px-1.5 py-0.5 rounded ml-auto text-[10px] uppercase font-black">Admin
                                only</span>
                        </h5>
                        <p class="text-[11px] text-gray-500 flex items-center gap-1 shrink-0">
                            <i class="fa-solid fa-circle-info text-purple-400"></i> Học viên không nhìn thấy.
                        </p>
                    </div>
                    <div class="p-6">
                        <div
                            class="flex-1 text-sm text-gray-700 leading-relaxed bg-white border border-gray-100 rounded-xl p-4 h-full min-h-[150px] whitespace-pre-wrap overflow-y-auto shadow-sm custom-scrollbar">
                            {!! $adminNote ? $adminNote : '<span class="text-gray-400 italic">Chưa có ghi chú nào...</span>' !!}
                        </div>
                    </div>
                </div>

            </div>

            {{-- ========================================== --}}
            {{-- MAIN AREA: LỊCH SỬ & GÓI HỌC --}}
            {{-- ========================================== --}}
            <div class="xl:col-span-3 space-y-6 order-2 xl:order-1">

                @include('admin.students.partials.table-bookings')

                @include('admin.students.partials.table-enrollments')

            </div>

        </div>

        {{-- ============================================================== --}}
        {{-- MODAL HỦY CA HỌC --}}
        {{-- ============================================================== --}}
        @include('admin.students.partials.modal-cancel-booking')

        {{-- ============================================================== --}}
        {{-- MODAL XEM ĐÁNH GIÁ --}}
        {{-- ============================================================== --}}
        @include('admin.students.partials.modal-review-booking')

    </div>
@endsection

@push('scripts')
    <script>
        // Toàn bộ logic Alpine.js được gom sạch sẽ vào 1 object này
        function detailStudentManager() {
            return {
                // ---------------------------------
                // 1. Quản lý trạng thái Dropdown của Booking
                // ---------------------------------
                activeDropdown: null,
                toggleDropdown(id) {
                    this.activeDropdown = this.activeDropdown === id ? null : id;
                },

                // ---------------------------------
                // 2. Quản lý Modal Hủy Ca Học Riêng Biệt
                // ---------------------------------
                isCancelModalOpen: false,
                cancelForm: {
                    action: '',
                    reason: '',
                    note: ''
                },

                openCancelModal(actionUrl) {
                    this.cancelForm.action = actionUrl;
                    this.cancelForm.reason = '';
                    this.cancelForm.note = '';
                    this.isCancelModalOpen = true;
                },

                closeCancelModal() {
                    this.isCancelModalOpen = false;
                },

                // ---------------------------------
                // 4. Quản lý Modal Đánh Giá (Review/Evaluation)
                // ---------------------------------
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
                },

                submitCancel() {
                    if (!this.cancelForm.reason || this.cancelForm.note.trim() === '') {
                        // Dùng SweetAlert nếu có, không thì alert gốc
                        window.Swal ? Swal.fire('Lỗi', 'Vui lòng chọn trạng thái và nhập ghi chú hủy!', 'error') : alert(
                            'Vui lòng chọn trạng thái và nhập ghi chú hủy!');
                        return;
                    }

                    // Submit trực tiếp cái Form nằm bên trong Modal
                    this.$refs.cancelFormElement.submit();
                },

                // ---------------------------------
                // 3. Quản lý chỉnh sửa Inline Gói Học
                // ---------------------------------
                enrollmentRow(initialRemaining, initialTotal, initialExpired) {
                    return {
                        editing: false,
                        originalRemaining: initialRemaining,
                        originalExpired: initialExpired,
                        remainingSessions: initialRemaining,
                        totalSessions: initialTotal,
                        expiredAt: initialExpired,
                        cancelEdit() {
                            this.editing = false;
                            // Phục hồi lại dữ liệu cũ
                            this.remainingSessions = this.originalRemaining;
                            this.expiredAt = this.originalExpired;
                        }
                    }
                }
            }
        }
    </script>
@endpush
