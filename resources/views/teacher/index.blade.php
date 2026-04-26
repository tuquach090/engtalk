@extends('layouts.app')
@section('styles')
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css">
    <link rel="stylesheet" href="{{ asset('css/index/custom-toastify.css') }}">
    <style>
        /* Tùy chỉnh thanh cuộn cho bảng nếu cần */
        .overflow-x-auto::-webkit-scrollbar {
            height: 6px;
        }

        .overflow-x-auto::-webkit-scrollbar-thumb {
            background-color: #cbd5e1;
            border-radius: 10px;
        }
    </style>
@endsection
@section('content')
    <div class="min-h-screen bg-[#F5F7FA] pt-8 pb-20" x-data="teacherDashboard()">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- 1. HEADER: Greeting & Actions --}}
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
                <div>
                    <h1 class="text-3xl font-black text-gray-900">
                        {{ __('teacher.dashboard.greeting', ['name' => Auth::user()->name]) }}
                    </h1>
                    <p class="text-gray-500 mt-1 font-medium">{{ __('teacher.dashboard.greeting_sub') }}</p>
                </div>

                <div class="flex gap-3">
                    {{-- Nút Mở lịch dạy (Action chính) --}}
                    <a href="{{ route('teacher.calendar') }}"
                        class="px-6 py-3 bg-blue-600 text-white font-bold rounded-2xl shadow-lg shadow-blue-200 hover:bg-blue-700 hover:-translate-y-0.5 transition active:scale-95 flex items-center gap-2">
                        <i class="fa-solid fa-calendar-plus text-lg"></i> {{ __('teacher.dashboard.open_calendar') }}
                    </a>
                </div>
            </div>



            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">

                {{-- ==========================================
                 LEFT COLUMN (Main Content)
               ========================================== --}}
                <div class="lg:col-span-8 space-y-8">

                    {{-- 3. HERO SECTION: Lớp cần dạy ngay --}}
                    @include('teacher.index.hero')

                    {{-- 4. TEACHING SCHEDULE: Lịch dạy sắp tới --}}
                    <div class="space-y-10">

                        {{-- ==========================================
                            PHẦN A: LỊCH DẠY SẮP TỚI
                        ========================================== --}}
                        @include('teacher.index.upcoming')

                        {{-- ==========================================
                            PHẦN B: LỚP ĐÃ DẠY (CÓ SEARCH NGÀY)
                        ========================================== --}}
                        @include('teacher.index.history')

                        {{-- ==========================================
                            PHẦN C: DANH SÁCH LỚP ĐÃ HỦY
                        ========================================== --}}
                        @include('teacher.index.cancelled')
                    </div>

                </div>

                {{-- ==========================================
                 RIGHT COLUMN (Sidebar)
               ========================================== --}}
                @include('teacher.index.sidebar')
            </div>
        </div>


        @include('teacher.index.modals.class_detail')
        @include('teacher.index.modals.cancel')
        @include('teacher.index.modals.evaluate-student')



    </div>
@endsection


@section('scripts')
    {{-- TinyMce  --}}
    <script src="https://cdn.tiny.cloud/1/zqy3vy9dp8wtaawm5dr5whqjbdq7iiq4o5z6p6u6hoi6517d/tinymce/8/tinymce.min.js"
        referrerpolicy="origin" crossorigin="anonymous"></script>
    <script src="{{ asset('js/index/configTeacherEvaluate.js') }}"></script>

    <script>
        $(document).ready(function() {
            tinymce.init(configTeacherEvaluate('#evaluate-editor', 500));
        });
    </script>



    <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/toastify-js"></script>
    <script src="{{ asset('js/index/toastify.js') }}"></script>
    <script src="{{ asset('js/index/heroCountdown.js') }}"></script>
    @include('vendor.partials.toastify')
    <script>
        function teacherDashboard() {
            return {
                // --- States ---
                showClassModal: false,
                showCancelModal: false,


                showEvaluateModal: {{ session('open_evaluate_modal') ? 'true' : 'false' }},
                showConfirmClose: false,

                // --- Data cho Hủy lớp ---
                cancelBookingId: '{{ old('booking_id') }}',
                cancelReason: '{{ old('cancel_reason') }}',

                // --- Data cho Đánh giá ---
                evalBookingId: '{{ old('booking_id') }}',
                evalStudentName: '{{ session('eval_student_name', old('student_name_hidden')) }}',
                evalCourseName: '{{ session('eval_course_name', old('course_name_hidden')) }}',
                initialEvalState: '',

                // --- Data cho Chi tiết lớp (Class Detail) ---
                classDetail: {
                    time: '',
                    date: '',
                    studentName: '',
                    studentAvatar: '',
                    courseName: '',
                    note: '',
                    adminNote: ''
                },

                // --- Khởi tạo (Chạy khi trang load xong) ---
                init() {
                    // 1. Tự động mở Modal Đánh giá nếu có lỗi Validation hoặc được yêu cầu từ Session
                    @if (session('open_evaluate_modal') || ($errors->any() && (old('score_speaking') || old('feedback'))))
                        this.showEvaluateModal = true;
                        this.initTinyMCEAfterDelay();
                    @endif

                    // 2. Tự động mở Modal Hủy nếu có lỗi liên quan
                    @if ($errors->has('cancel_reason'))
                        this.showCancelModal = true;
                    @endif
                },

                // --- Hàm bổ trợ TinyMCE ---
                initTinyMCEAfterDelay() {
                    setTimeout(() => {
                        if (typeof tinymce !== 'undefined' && tinymce.get('evaluate-editor')) {
                            // Đổ lại nội dung cũ từ Laravel old() vào Editor
                            const oldContent = `{!! old('feedback') !!}`;
                            if (oldContent) {
                                tinymce.get('evaluate-editor').setContent(oldContent);
                            }
                        }
                    }, 500); // Đợi 500ms để Editor kịp render
                },

                // --- Actions: Class Detail ---
                openClassDetail(data) {
                    this.classDetail = data;
                    this.showClassModal = true;
                },
                closeClassDetail() {
                    this.showClassModal = false;
                },



                // --- Actions: Hủy lớp ---
                openCancelModal(id) {
                    this.cancelBookingId = id;
                    this.cancelReason = '';
                    this.showCancelModal = true;
                },
                closeCancelModal() {
                    this.showCancelModal = false;
                    this.cancelBookingId = null;
                },

                // --- Actions: Đánh giá Học viên ---
                openEvaluateModal(id, studentName, courseName, existingData = null) {
                    this.evalBookingId = id;
                    this.evalStudentName = studentName;
                    this.evalCourseName = courseName;
                    this.showEvaluateModal = true;

                    setTimeout(() => {
                        if (existingData) {
                            $('input[name="score_speaking"]').val(existingData.score_speaking);
                            $('input[name="score_listening"]').val(existingData.score_listening);
                            $('input[name="score_reading"]').val(existingData.score_reading);
                            $('input[name="score_writing"]').val(existingData.score_writing);

                            if (typeof tinymce !== 'undefined' && tinymce.get('evaluate-editor')) {
                                tinymce.get('evaluate-editor').setContent(existingData.feedback || '');
                            }
                        } else {
                            const form = $('form[action*="evaluate"]');
                            if (form.length > 0) form[0].reset();

                            if (typeof tinymce !== 'undefined' && tinymce.get('evaluate-editor')) {
                                tinymce.get('evaluate-editor').setContent('');
                            }
                        }

                        // --- ĐOẠN MỚI THÊM: CHỤP SNAPSHOT LÚC VỪA MỞ FORM LÊN ---
                        this.initialEvalState = JSON.stringify({
                            s: $('input[name="score_speaking"]').val(),
                            l: $('input[name="score_listening"]').val(),
                            r: $('input[name="score_reading"]').val(),
                            w: $('input[name="score_writing"]').val(),
                            f: tinymce.get('evaluate-editor') ? tinymce.get('evaluate-editor')
                                .getContent() : $('#evaluate-editor').val()
                        });

                    }, 150);
                },

                confirmCloseEvaluate() {
                    // 1. Đẩy data từ TinyMCE về textarea để lấy nội dung mới nhất
                    if (typeof tinymce !== 'undefined' && tinymce.get('evaluate-editor')) {
                        tinymce.get('evaluate-editor').save();
                    }

                    // 2. Chụp lại Snapshot hiện tại
                    const currentState = JSON.stringify({
                        s: $('input[name="score_speaking"]').val(),
                        l: $('input[name="score_listening"]').val(),
                        r: $('input[name="score_reading"]').val(),
                        w: $('input[name="score_writing"]').val(),
                        f: tinymce.get('evaluate-editor') ? tinymce.get('evaluate-editor').getContent() : $(
                            '#evaluate-editor').val()
                    });

                    // 3. So sánh! 
                    // Nếu có sự thay đổi (giáo viên gõ thêm chữ, hoặc điền điểm mới) => Hiện cảnh báo
                    if (currentState !== this.initialEvalState) {
                        this.showConfirmClose = true;
                    } else {
                        // Nếu y nguyên như lúc mở => Đóng ngay và luôn
                        this.closeEvaluateModal();
                    }
                },

                forceCloseAll() {
                    this.showConfirmClose = false;
                    this.closeEvaluateModal();
                },

                closeEvaluateModal() {
                    this.showEvaluateModal = false;
                    // Đợi hiệu ứng tắt modal xong mới xóa trắng form
                    setTimeout(() => {
                        const form = $('form[action*="evaluate"]');
                        if (form.length > 0) form[0].reset();

                        if (typeof tinymce !== 'undefined' && tinymce.get('evaluate-editor')) {
                            tinymce.get('evaluate-editor').setContent('');
                        }
                        this.evalBookingId = '';
                        this.evalStudentName = '';
                        this.evalCourseName = '';
                    }, 300);
                }
            }
        }
    </script>
@endsection
