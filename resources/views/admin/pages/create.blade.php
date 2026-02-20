@extends('layouts.admin')

@section('title', 'Tạo Trang Mới')
@section('styles')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.16/codemirror.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.16/theme/dracula.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.16/addon/dialog/dialog.min.css">
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.16/addon/search/matchesonscrollbar.min.css">

    <style>
        .CodeMirror {
            height: 450px;
            /* Tương đương rows="18" */
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono", "Courier New", monospace;
            font-size: 14px;
            border-bottom-left-radius: 1rem;
            /* rounded-2xl bottom */
            border-bottom-right-radius: 1rem;
            padding: 10px;
        }

        /* Chỉnh màu nền dialog search cho đẹp */
        .cm-dialog {
            background: #334155 !important;
            color: white !important;
            border: 1px solid #475569 !important;
        }

        .cm-dialog input {
            background: #1e293b;
            color: white;
            border: 1px solid #475569;
        }
    </style>
@endsection
@section('content')

    <form action="{{ route('admin.pages.store') }}" method="POST" class="w-full pb-20">
        @csrf

        {{-- HEADER: Title & Actions --}}
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
            <div class="flex items-center gap-4">
                <a href="{{ route('admin.pages') }}"
                    class="w-10 h-10 flex items-center justify-center bg-white rounded-xl border border-gray-100 text-gray-500 hover:text-blue-600 transition shadow-sm">
                    <i class="fa-solid fa-arrow-left"></i>
                </a>
                <div>
                    <h2 class="text-2xl font-black text-gray-800">Tạo Trang mới</h2>
                    <p class="text-gray-500 text-sm mt-1">
                        Tạo và quản lý nội dung trang, cấu hình hiển thị và thông tin liên quan.
                    </p>
                </div>

            </div>
            <div class="flex gap-3">
                <button type="submit"
                    class="w-full md:w-auto px-6 py-2.5 md:py-3 bg-blue-600 text-white font-bold rounded-xl shadow-lg shadow-blue-200 hover:bg-blue-700 transition active:scale-95 flex items-center justify-center gap-2">
                    <i class="fa-solid fa-floppy-disk"></i>
                    <span>Lưu Trang</span>
                </button>
            </div>
        </div>

        @if ($errors->any())
            <div class="mb-6 p-4 bg-red-50 border-l-4 border-red-500 text-red-700 rounded-r-xl shadow-sm">
                <p class="font-bold mb-1 flex items-center gap-2">
                    <i class="fa-solid fa-triangle-exclamation"></i> Có lỗi xảy ra:
                </p>
                <ul class="list-disc list-inside text-sm pl-2">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif


        {{-- MAIN GRID --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

            <div class="lg:col-span-2 space-y-8">

                {{-- 1. BASIC INFO --}}
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                    <h3 class="text-lg font-bold text-gray-800 mb-4 border-b border-gray-100 pb-3">
                        <i class="fa-regular fa-file-lines text-blue-500 mr-2"></i>Thông tin chung
                    </h3>

                    <div class="space-y-5">
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Tên trang <span
                                    class="text-red-500">*</span></label>
                            <input type="text" name="name" id="title"
                                placeholder="Ví dụ: Về chúng tôi, Landing Page Tết..."
                                onkeyup="generateSlug('name', 'slug')" value="{{ old('name') }}"
                                class="@error('name') border-red-500 ring-1 ring-red-500 @else border @enderror w-full px-4 py-3 bg-gray-50  border-gray-200 rounded-xl focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-50 transition font-bold text-gray-800 placeholder-gray-400 text-sm">

                            @error('name')
                                <p class="text-red-500 text-xs mt-2 font-medium"><i
                                        class="fa-solid fa-circle-exclamation mr-1"></i>{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Đường dẫn (Slug)</label>
                            <div
                                class="flex items-center @error('slug') rounded-xl border-red-500 ring-1 ring-red-500 @enderror">
                                <span
                                    class="px-3 py-3 bg-gray-100 border border-r-0 border-gray-200 rounded-l-xl text-gray-500 text-sm font-mono border-gray-200">
                                    {{ request()->getHost() }}/
                                </span>
                                <input type="text" name="slug" id="slug" placeholder="ve-chung-toi"
                                    value="{{ old('slug') }}"
                                    class=" w-full px-4 py-3 bg-white border border-gray-200 rounded-r-xl focus:border-blue-500 focus:ring-4 focus:ring-blue-50 transition font-mono text-sm text-blue-600 font-medium">

                            </div>
                            @error('slug')
                                <p class="text-red-500 text-xs mt-2 font-medium"><i
                                        class="fa-solid fa-circle-exclamation mr-1"></i>{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Mô tả ngắn (Description)</label>
                            <textarea name="desc" rows="3" placeholder="Mô tả ngắn gọn về nội dung trang này..."
                                class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-50 transition text-sm font-medium">{{ old('desc') }}</textarea>
                        </div>
                    </div>
                </div>

                {{-- 2. CONTENT EDITOR (CODE AREA) --}}
                <div class="flex flex-col">
                    <div
                        class="bg-white rounded-2xl shadow-sm border @error('content') border-red-500 @else border-gray-100 @enderror flex flex-col overflow-hidden transition-colors duration-200">

                        <div
                            class="bg-gray-50 border-b border-gray-200 p-3 flex flex-wrap items-center justify-between gap-2">
                            <div class="flex items-center gap-3">
                                <span class="text-xs font-bold text-gray-500 uppercase tracking-wider mr-2">
                                    <i class="fa-solid fa-code mr-1"></i> HTML Editor
                                </span>

                                <button type="button" id="btn-format-code"
                                    class="text-xs bg-blue-50 text-blue-600 hover:bg-blue-100 border border-blue-200 px-3 py-1 rounded-md transition font-semibold flex items-center gap-1">
                                    <i class="fa-solid fa-wand-magic-sparkles"></i> Format Code
                                </button>
                            </div>

                            <div class="flex items-center gap-4">
                                <div class="text-[10px] text-gray-400 font-mono hidden md:block">
                                    <span class="bg-gray-200 px-1 rounded text-gray-600 font-bold">Ctrl-F</span> to Search
                                </div>
                            </div>
                        </div>

                        <div class="relative group">
                            <textarea id="code-editor" name="content" class="w-full hidden">{{ old('content') }}</textarea>
                        </div>
                    </div>

                    @error('content')
                        <div class="flex items-center gap-1 mt-2 text-red-500 animate-pulse">
                            <i class="fa-solid fa-circle-exclamation text-xs"></i>
                            <span class="text-xs font-bold italic">{{ $message }}</span>
                        </div>
                    @enderror
                </div>



            </div>

            {{-- === RIGHT COLUMN === --}}
            <div class="lg:col-span-1 space-y-6">

                {{-- 1. Card Trạng thái --}}
                <div class="bg-white p-4 md:p-6 rounded-2xl shadow-sm border border-gray-100 @error('status') border-red-500 ring-1 ring-red-500 @enderror"
                    x-data="{ status: {{ old('status', $status['DRAFT']) }} }">
                    <h3 class="font-bold text-gray-900 mb-4">Trạng thái</h3>
                    <div class="space-y-3">
                        <label
                            class="flex items-center gap-3 p-3 border rounded-xl cursor-pointer transition-all select-none group"
                            :class="status == {{ $status['PUBLISH'] }} ? 'bg-blue-50 border-blue-600 ring-1 ring-blue-600' :
                                'bg-white border-gray-200 hover:border-blue-400'">
                            <input type="radio" name="status" value="{{ $status['PUBLISH'] }}" x-model="status"
                                class="hidden">
                            <div class="w-5 h-5 rounded-full border-2 flex items-center justify-center transition-colors"
                                :class="status == {{ $status['PUBLISH'] }} ? 'border-blue-600 bg-blue-600' :
                                    'border-gray-300 group-hover:border-blue-400'">
                                <i class="fa-solid fa-check text-white text-[10px]"
                                    x-show="status == {{ $status['PUBLISH'] }}"></i>
                            </div>
                            <div class="flex flex-col">
                                <span class="text-sm font-bold text-gray-900">Công khai</span>
                                <span class="text-xs text-gray-500">Hiển thị trên web</span>
                            </div>
                            <i class="fa-solid fa-globe ml-auto transition-colors"
                                :class="status == {{ $status['PUBLISH'] }} ? 'text-blue-600' : 'text-gray-400'"></i>
                        </label>

                        <label
                            class="flex items-center gap-3 p-3 border rounded-xl cursor-pointer transition-all select-none group"
                            :class="status == {{ $status['DRAFT'] }} ? 'bg-gray-100 border-gray-400 ring-1 ring-gray-400' :
                                'bg-white border-gray-200 hover:border-gray-400'">
                            <input type="radio" name="status" value="{{ $status['DRAFT'] }}" x-model="status"
                                class="hidden">
                            <div class="w-5 h-5 rounded-full border-2 flex items-center justify-center transition-colors"
                                :class="status == {{ $status['DRAFT'] }} ? 'border-gray-500 bg-gray-500' :
                                    'border-gray-300 group-hover:border-gray-400'">
                                <i class="fa-solid fa-check text-white text-[10px]"
                                    x-show="status == {{ $status['DRAFT'] }}"></i>
                            </div>
                            <div class="flex flex-col">
                                <span class="text-sm font-bold text-gray-900">Bản nháp</span>
                                <span class="text-xs text-gray-500">Ẩn khỏi website</span>
                            </div>
                            <i class="fa-solid fa-file-pen ml-auto transition-colors"
                                :class="status == {{ $status['DRAFT'] }} ? 'text-gray-600' : 'text-gray-400'"></i>
                        </label>
                    </div>
                    @error('status')
                        <p class="text-red-500 text-xs mt-2 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                {{-- 2. PAGE TYPE --}}
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 @error('type') border-red-500 ring-1 ring-red-500 @enderror"
                    x-data="{ type: '{{ old('type', $types['TYPE_MARKETING']) }}' }">

                    <h4 class="font-bold text-gray-800 mb-4 text-sm uppercase tracking-wide">Phân loại trang</h4>

                    <div class="space-y-3">
                        <label
                            class="flex items-center p-3 border border-gray-200 rounded-xl cursor-pointer hover:bg-gray-50 transition group has-[:checked]:border-blue-500 has-[:checked]:bg-blue-50">
                            {{-- 2. Thêm x-model="type" --}}
                            <input type="radio" x-model="type" name="type" value="{{ $types['TYPE_SYSTEM'] }}"
                                class="w-4 h-4 text-blue-600 border-gray-300 focus:ring-blue-500">
                            <div class="ml-3">
                                <span class="block text-sm font-bold text-gray-700 group-has-[:checked]:text-blue-700">
                                    System Page
                                </span>
                                <span class="block text-xs text-gray-400 group-has-[:checked]:text-blue-500">
                                    Trang cấu trúc hệ thống
                                </span>
                            </div>
                        </label>

                        <label
                            class="flex items-center p-3 border border-gray-200 rounded-xl cursor-pointer hover:bg-gray-50 transition group has-[:checked]:border-pink-500 has-[:checked]:bg-pink-50">
                            {{-- x-model sẽ tự động check dựa trên giá trị khởi tạo, không cần thuộc tính 'checked' cứng --}}
                            <input type="radio" x-model="type" name="type" value="{{ $types['TYPE_MARKETING'] }}"
                                class="w-4 h-4 text-pink-600 border-gray-300 focus:ring-pink-500">
                            <div class="ml-3">
                                <span class="block text-sm font-bold text-gray-700 group-has-[:checked]:text-pink-700">
                                    Landing / Marketing
                                </span>
                                <span class="block text-xs text-gray-400 group-has-[:checked]:text-pink-500">
                                    Chiến dịch, quảng cáo
                                </span>
                            </div>
                        </label>

                        <label
                            class="flex items-center p-3 border border-gray-200 rounded-xl cursor-pointer hover:bg-gray-50 transition group has-[:checked]:border-gray-500 has-[:checked]:bg-gray-100">
                            <input type="radio" x-model="type" name="type" value="{{ $types['TYPE_LEGAL'] }}"
                                class="w-4 h-4 text-gray-600 border-gray-300 focus:ring-gray-500">
                            <div class="ml-3">
                                <span class="block text-sm font-bold text-gray-700 group-has-[:checked]:text-gray-800">
                                    Legal / Chính sách
                                </span>
                                <span class="block text-xs text-gray-400 group-has-[:checked]:text-gray-600">
                                    Điều khoản, bảo mật
                                </span>
                            </div>
                        </label>
                    </div>

                    @error('type')
                        <p class="text-red-500 text-xs mt-2 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                {{-- 3. TEMPLATE (Optional) --}}
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
                    <h4 class="font-bold text-gray-800 mb-4 text-sm uppercase tracking-wide">Giao diện (Template)</h4>
                    <select name="template"
                        class="w-full px-3 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm text-gray-700 font-medium focus:border-blue-500 focus:bg-white outline-none">
                        @foreach ($templates as $keyTemplate => $template)
                            <option value="{{ $template }}" @selected(old('template') == $template)>
                                {{ Str::replace('TEMPLATE_', '', $keyTemplate) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- 3. SEO SECTION --}}
                @include('vendor.partials.seo', [
                    'title' => 'Trang',
                    'slug' => '',
                    'meta_title' => old('meta_title'),
                    'meta_desc' => old('meta_desc'),
                ])

            </div>

        </div>

    </form>

@endsection
@push('scripts')
    <script src="{{ asset('js/admin/seo-config.js') }}"></script>
    <script src="{{ asset('js/admin/helper.js') }}"></script>
    <script>
        $(document).ready(function() {
            initSeoPreview();
        });
    </script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.16/codemirror.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.16/mode/xml/xml.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.16/mode/javascript/javascript.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.16/mode/css/css.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.16/mode/htmlmixed/htmlmixed.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.16/addon/search/search.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.16/addon/search/searchcursor.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.16/addon/dialog/dialog.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/js-beautify/1.14.7/beautify-html.min.js"></script>

    <script>
        $(function() {
            // 1. Selector jQuery lấy phần tử textarea
            const $textarea = $('#code-editor');

            // Kiểm tra nếu trang có editor thì mới chạy
            if ($textarea.length) {

                // 2. Khởi tạo CodeMirror
                // Lưu ý: CodeMirror cần DOM Element thuần, nên dùng $textarea[0]
                const editor = CodeMirror.fromTextArea($textarea[0], {
                    mode: "htmlmixed",
                    theme: "dracula",
                    lineNumbers: true,
                    lineWrapping: true,
                    viewportMargin: Infinity, // Load toàn bộ nội dung để search chính xác
                    extraKeys: {
                        "Ctrl-Space": "autocomplete",
                        "F3": "findNext",
                        "Shift-F3": "findPrev"
                    }
                });

                // 3. Sự kiện Click nút Format Code (Dùng jQuery on click)
                $('#btn-format-code').on('click', (e) => {
                    e.preventDefault();

                    const rawCode = editor.getValue();

                    // Cấu hình Beautify
                    const beautifyOptions = {
                        "indent_size": 4,
                        "indent_char": " ",
                        "max_preserve_newlines": 1,
                        "preserve_newlines": true,
                        "keep_array_indentation": false,
                        "break_chained_methods": false,
                        "indent_scripts": "normal",
                        "brace_style": "collapse",
                        "space_before_conditional": true,
                        "unescape_strings": false,
                        "jslint_happy": false,
                        "end_with_newline": false,
                        "wrap_line_length": 0,
                        "indent_inner_html": true,
                        "comma_first": false,
                        "e4x": false,
                        "indent_empty_lines": false
                    };

                    // Format và gán lại vào editor
                    const formattedCode = html_beautify(rawCode, beautifyOptions);
                    editor.setValue(formattedCode);
                });

                // 4. Đồng bộ dữ liệu khi Submit form
                // Tìm form cha gần nhất và lắng nghe sự kiện submit
                $textarea.closest('form').on('submit', () => {
                    editor.save(); // Đẩy dữ liệu từ CodeMirror về lại textarea gốc để Laravel nhận được
                });

                // (Option) Tự động save mỗi khi code thay đổi (Realtime sync)
                editor.on('change', () => {
                    editor.save();
                });
            }
        });
    </script>
@endpush
