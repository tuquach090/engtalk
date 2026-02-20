@extends('layouts.admin')

@section('title', 'Chỉnh sửa bài viết')

@section('styles')
    <link href="{{ asset('css/admin/category-manager.css') }}" rel="stylesheet">
    <link href="{{ asset('css/admin/blog.css') }}" rel="stylesheet">
@endsection

@section('content')

    <form id="blog-form" action="{{ route('admin.blogs.update', $blog->id) }}" method="POST" enctype="multipart/form-data"
        class="relative">
        @csrf
        @method('PUT')

        {{-- HEADER: Sticky trên mobile --}}
        <div
            class="py-4 border-b border-gray-200/50 md:border-none md:static md:bg-transparent md:py-0 mb-6 md:mb-8 transition-all">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div class="flex items-center gap-4">
                    <a href="{{ route('admin.blogs') }}"
                        class="w-10 h-10 flex-shrink-0 flex items-center justify-center bg-white rounded-xl border border-gray-100 text-gray-500 hover:text-blue-600 hover:border-blue-100 transition shadow-sm">
                        <i class="fa-solid fa-arrow-left"></i>
                    </a>
                    <div>
                        <h2 class="text-xl md:text-2xl font-black text-gray-800 line-clamp-1">Chỉnh sửa bài viết</h2>
                        <p class="hidden md:block text-gray-500 text-sm mt-1">Đang cập nhật: <span
                                class="font-bold text-gray-700">{{ $blog->name }}</span></p>
                    </div>
                </div>
                <div class="flex gap-3">
                    <button type="submit"
                        class="w-full md:w-auto px-6 py-2.5 md:py-3 bg-blue-600 text-white font-bold rounded-xl shadow-lg shadow-blue-200 hover:bg-blue-700 transition active:scale-95 flex items-center justify-center gap-2">
                        <i class="fa-solid fa-floppy-disk"></i>
                        <span>Lưu thay đổi</span>
                    </button>
                </div>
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

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 md:gap-8">
            {{-- MAIN CONTENT (Left Side) --}}
            <div class="lg:col-span-2 space-y-6">
                {{-- Card: Thông tin cơ bản --}}
                <div class="bg-white p-4 md:p-6 rounded-2xl md:rounded-[2rem] shadow-sm border border-gray-100">
                    <div class="space-y-5">
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Tiêu đề bài viết <span
                                    class="text-red-500">*</span></label>
                            <input type="text" name="name" id="title" value="{{ old('name', $blog->name) }}"
                                class="w-full px-5 py-3 bg-gray-50 border border-gray-100 rounded-xl focus:ring-2 focus:ring-blue-100 outline-none font-bold text-gray-800 placeholder-gray-400 @error('name') border-red-500 bg-red-50 text-red-900 placeholder-red-300 @enderror"
                                placeholder="Nhập tiêu đề bài viết...">
                            @error('name')
                                <p class="text-red-500 text-xs mt-1 font-medium flex items-center gap-1"><i
                                        class="fa-solid fa-circle-exclamation"></i> {{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">Đường dẫn
                                (Slug)</label>
                            <div
                                class="flex items-center bg-gray-50 rounded-xl px-4 py-3 border border-gray-100 @error('slug') border-red-500 bg-red-50 @enderror">
                                <span
                                    class="text-gray-400 text-sm mr-1 hidden md:inline whitespace-nowrap">engtalk.edu/tin-tuc/</span>
                                <span class="text-gray-400 text-sm mr-1 md:hidden">.../</span>
                                <input type="text" name="slug" id="slug" value="{{ old('slug', $blog->slug) }}"
                                    class="bg-transparent border-none outline-none text-sm w-full text-blue-600 font-medium @error('slug') text-red-600 placeholder-red-300 @enderror"
                                    placeholder="tu-dong-tao-tu-tieu-de">
                            </div>
                            @error('slug')
                                <p class="text-red-500 text-xs mt-1 font-medium flex items-center gap-1"><i
                                        class="fa-solid fa-circle-exclamation"></i> {{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Mô tả ngắn <span
                                    class="text-gray-400 font-normal text-xs">(Hiện ở danh sách)</span></label>
                            <textarea name="desc" id="description" rows="3"
                                class="w-full px-5 py-3 bg-gray-50 border border-gray-100 rounded-xl focus:ring-2 focus:ring-blue-100 outline-none text-gray-700 placeholder-gray-400 resize-none @error('desc') border-red-500 bg-red-50 @enderror"
                                placeholder="Nhập tóm tắt nội dung bài viết (khoảng 2-3 câu)...">{{ old('desc', $blog->desc) }}</textarea>
                            @error('desc')
                                <p class="text-red-500 text-xs mt-1 font-medium flex items-center gap-1"><i
                                        class="fa-solid fa-circle-exclamation"></i> {{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                {{-- Card: Editor --}}
                <div
                    class="bg-white p-4 md:p-6 rounded-2xl md:rounded-[2rem] shadow-sm border border-gray-100 @error('content') border-red-500 ring-1 ring-red-500 @enderror">
                    <label class="block text-sm font-bold text-gray-700 mb-4">Nội dung bài viết <span
                            class="text-red-500">*</span></label>
                    <div class="min-h-[300px]">
                        <textarea id="editor-container" name="content">{!! old('content', $blog->content) !!}</textarea>
                    </div>
                    @error('content')
                        <p class="text-red-500 text-xs mt-2 font-medium flex items-center gap-1"><i
                                class="fa-solid fa-circle-exclamation"></i> {{ $message }}</p>
                    @enderror
                </div>

                {{-- Card: SEO --}}
                @include('vendor.partials.seo', [
                    'title' => 'Bài viết',
                    'slug' => 'tin-tuc',
                    'meta_title' => old('meta_title', $blog->meta_title),
                    'meta_desc' => old('meta_desc', $blog->meta_desc),
                ])
            </div>

            {{-- SIDEBAR (Right Side) --}}
            <div class="space-y-6">

                {{-- 1. Card Trạng thái --}}
                <div class="bg-white p-4 md:p-6 rounded-2xl md:rounded-[2rem] shadow-sm border border-gray-100 @error('status') border-red-500 ring-1 ring-red-500 @enderror"
                    x-data="{ status: {{ old('status', $blog->status) }} }">
                    <h3 class="font-bold text-gray-900 mb-4">Trạng thái</h3>
                    <div class="space-y-3">
                        <label
                            class="flex items-center gap-3 p-3 border rounded-xl cursor-pointer transition-all select-none group"
                            :class="status == 1 ? 'bg-blue-50 border-blue-600 ring-1 ring-blue-600' :
                                'bg-white border-gray-200 hover:border-blue-400'">
                            <input type="radio" name="status" value="1" x-model="status" class="hidden">
                            <div class="w-5 h-5 rounded-full border-2 flex items-center justify-center transition-colors"
                                :class="status == 1 ? 'border-blue-600 bg-blue-600' :
                                    'border-gray-300 group-hover:border-blue-400'">
                                <i class="fa-solid fa-check text-white text-[10px]" x-show="status == 1"></i>
                            </div>
                            <div class="flex flex-col">
                                <span class="text-sm font-bold text-gray-900">Công khai</span>
                                <span class="text-xs text-gray-500">Hiển thị trên web</span>
                            </div>
                            <i class="fa-solid fa-globe ml-auto transition-colors"
                                :class="status == 1 ? 'text-blue-600' : 'text-gray-400'"></i>
                        </label>

                        <label
                            class="flex items-center gap-3 p-3 border rounded-xl cursor-pointer transition-all select-none group"
                            :class="status == 0 ? 'bg-gray-100 border-gray-400 ring-1 ring-gray-400' :
                                'bg-white border-gray-200 hover:border-gray-400'">
                            <input type="radio" name="status" value="0" x-model="status" class="hidden">
                            <div class="w-5 h-5 rounded-full border-2 flex items-center justify-center transition-colors"
                                :class="status == 0 ? 'border-gray-500 bg-gray-500' :
                                    'border-gray-300 group-hover:border-gray-400'">
                                <i class="fa-solid fa-check text-white text-[10px]" x-show="status == 0"></i>
                            </div>
                            <div class="flex flex-col">
                                <span class="text-sm font-bold text-gray-900">Bản nháp</span>
                                <span class="text-xs text-gray-500">Ẩn khỏi website</span>
                            </div>
                            <i class="fa-solid fa-file-pen ml-auto transition-colors"
                                :class="status == 0 ? 'text-gray-600' : 'text-gray-400'"></i>
                        </label>
                    </div>
                </div>

                {{-- 2. Card Độ nổi bật (FEATURED LEVEL) --}}
                <div class="bg-white p-4 md:p-6 rounded-2xl md:rounded-[2rem] shadow-sm border border-gray-100"
                    x-data="{ level: {{ old('featured_level', $blog->featured_level ?? $levels['LEVEL_NORMAL']) }} }">
                    <h3 class="font-bold text-gray-900 mb-4 flex items-center justify-between">
                        <span>Độ nổi bật</span>
                        <i class="fa-solid fa-star text-yellow-400"></i>
                    </h3>

                    <div class="space-y-2">

                        {{-- Level 2: HOT --}}
                        <label
                            class="flex items-center gap-3 p-2.5 rounded-xl cursor-pointer transition-all border select-none"
                            :class="level == {{ $levels['LEVEL_HOT'] }} ? 'bg-red-50 border-red-500 ring-1 ring-red-500' :
                                'bg-white border-transparent hover:bg-red-50 hover:border-red-200'">
                            <input type="radio" name="featured_level" value=" {{ $levels['LEVEL_HOT'] }}"
                                x-model="level" class="hidden">
                            <span
                                class="w-6 h-6 flex items-center justify-center rounded-lg bg-red-100 text-red-600 font-bold text-xs">
                                <i class="fa-solid fa-fire"></i>
                            </span>
                            <span class="text-sm font-bold"
                                :class="level == {{ $levels['LEVEL_HOT'] }} ? 'text-red-700' : 'text-gray-600'">HOT /
                                Nổi bật</span>
                            <i class="fa-solid fa-circle-check ml-auto text-red-600"
                                x-show="level == {{ $levels['LEVEL_HOT'] }}"></i>
                        </label>

                        {{-- Level 1: Highlight --}}
                        <label
                            class="flex items-center gap-3 p-2.5 rounded-xl cursor-pointer transition-all border select-none"
                            :class="level == {{ $levels['LEVEL_HIGHLIGHT'] }} ?
                                'bg-blue-50 border-blue-500 ring-1 ring-blue-500' :
                                'bg-white border-transparent hover:bg-blue-50 hover:border-blue-200'">
                            <input type="radio" name="featured_level" value="{{ $levels['LEVEL_HIGHLIGHT'] }}"
                                x-model="level" class="hidden">
                            <span
                                class="w-6 h-6 flex items-center justify-center rounded-lg bg-blue-100 text-blue-600 font-bold text-xs">
                                <i class="fa-solid fa-thumbs-up"></i>
                            </span>
                            <span class="text-sm font-bold"
                                :class="level == {{ $levels['LEVEL_HIGHLIGHT'] }} ? 'text-blue-700' : 'text-gray-600'">Tiêu
                                điểm</span>
                            <i class="fa-solid fa-circle-check ml-auto text-blue-600"
                                x-show="level == {{ $levels['LEVEL_HIGHLIGHT'] }}"></i>
                        </label>

                        {{-- Level 0: Normal --}}
                        <label
                            class="flex items-center gap-3 p-2.5 rounded-xl cursor-pointer transition-all border select-none"
                            :class="level == {{ $levels['LEVEL_NORMAL'] }} ?
                                'bg-gray-100 border-gray-400 ring-1 ring-gray-400' :
                                'bg-white border-transparent hover:bg-gray-50 hover:border-gray-200'">
                            <input type="radio" name="featured_level" value="{{ $levels['LEVEL_NORMAL'] }}"
                                x-model="level" class="hidden">
                            <span
                                class="w-6 h-6 flex items-center justify-center rounded-lg bg-gray-200 text-gray-500 font-bold text-xs">
                                <i class="fa-solid fa-minus"></i>
                            </span>
                            <span class="text-sm font-bold"
                                :class="level == {{ $levels['LEVEL_NORMAL'] }} ? 'text-gray-800' : 'text-gray-600'">Bình
                                thường</span>
                            <i class="fa-solid fa-circle-check ml-auto text-gray-600"
                                x-show="level == {{ $levels['LEVEL_NORMAL'] }}"></i>
                        </label>
                    </div>
                </div>

                {{-- 3. Card Danh mục --}}
                <div class="bg-white p-4 md:p-6 rounded-2xl md:rounded-[2rem] shadow-sm border border-gray-100 @error('category_ids') border-red-500 ring-1 ring-red-500 @enderror"
                    x-data="{ search: '' }">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="font-bold text-gray-900">Danh mục</h3>
                    </div>

                    <div class="relative mb-3">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-400">
                            <i class="fa-solid fa-magnifying-glass text-xs"></i>
                        </span>
                        <input type="text" id="category-search" x-model="search"
                            class="w-full pl-9 pr-4 py-2.5 bg-gray-50 border-none rounded-xl text-sm font-medium focus:ring-2 focus:ring-blue-100 outline-none transition placeholder-gray-400"
                            placeholder="Tìm kiếm danh mục...">
                    </div>

                    <div
                        class="border border-gray-100 rounded-xl p-2 max-h-60 overflow-y-auto custom-scrollbar bg-white flex flex-col gap-1">
                        @if (!empty($categories) && count($categories) > 0)
                            @foreach ($categories as $cat)
                                <label
                                    x-show="search === '' || '{{ strtolower($cat->name) }}'.includes(search.toLowerCase())"
                                    class="flex items-center gap-3 p-2.5 rounded-lg hover:bg-gray-50 cursor-pointer transition select-none group">
                                    <div class="relative flex items-center">
                                        <input type="checkbox" name="category_ids[]" value="{{ $cat->id }}"
                                            {{ in_array($cat->id, old('category_ids', $blog->categories->pluck('id')->toArray())) ? 'checked' : '' }}
                                            class="peer w-5 h-5 border-2 border-gray-300 rounded focus:ring-0 checked:bg-blue-600 checked:border-blue-600 transition cursor-pointer">
                                        <i
                                            class="fa-solid fa-check text-white text-[10px] absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2 opacity-0 peer-checked:opacity-100 pointer-events-none"></i>
                                    </div>
                                    <span
                                        class="text-sm font-medium text-gray-700 group-hover:text-blue-700 transition cat-name">{{ $cat->name }}</span>
                                </label>
                            @endforeach
                        @else
                            <p id="no-result-msg" class="text-center text-xs text-gray-400 py-4">Chưa có danh mục.</p>
                        @endif
                    </div>
                    @error('category_ids')
                        <p class="text-red-500 text-xs mt-2 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                {{-- 4. Card Ảnh đại diện --}}
                <div
                    class="bg-white p-4 md:p-6 rounded-2xl md:rounded-[2rem] shadow-sm border border-gray-100 @error('thumb') border-red-500 ring-1 ring-red-500 @enderror">
                    <h3 class="font-bold text-gray-900 mb-4">Ảnh đại diện</h3>
                    <div
                        class="relative rounded-2xl overflow-hidden mb-4 group aspect-video bg-gray-50 border border-gray-200 flex items-center justify-center">
                        <img id="holder"
                            src="{{ old('thumb', $blog->thumb) ? old('thumb', $blog->thumb) : 'https://placehold.co/600x400?text=No+Image' }}"
                            class="w-full h-full object-cover">
                    </div>
                    <div class="flex items-center gap-2">
                        <input id="thumbnail"
                            class="w-full px-4 py-2.5 bg-gray-50 border-none rounded-xl text-xs font-medium text-gray-600 focus:ring-2 focus:ring-blue-100 outline-none"
                            type="text" name="thumb" value="{{ old('thumb', $blog->thumb) }}" readonly
                            placeholder="Đường dẫn ảnh...">
                        <a id="lfm" data-input="thumbnail" data-preview="holder"
                            class="cursor-pointer px-4 py-2.5 bg-gray-100 text-gray-700 hover:bg-blue-600 hover:text-white text-xs font-bold rounded-xl transition whitespace-nowrap flex items-center gap-2">
                            <i class="fa-regular fa-image"></i> Chọn
                        </a>
                    </div>
                    @error('thumb')
                        <p class="text-red-500 text-xs mt-2 font-medium">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>
    </form>
@endsection

@push('scripts')
    <script src="https://cdn.tiny.cloud/1/zqy3vy9dp8wtaawm5dr5whqjbdq7iiq4o5z6p6u6hoi6517d/tinymce/8/tinymce.min.js"
        referrerpolicy="origin" crossorigin="anonymous"></script>


    <script src="{{ asset('js/admin/editor-config.js') }}"></script>
    <script src="{{ asset('js/admin/seo-config.js') }}"></script>
    <script src="{{ asset('js/admin/helper.js') }}"></script>

    <script>
        $(document).ready(function() {
            // Khởi tạo Editor & LFM
            tinymce.init(configTinymce('#editor-container', 600));
            initLfmButton('lfm', 'image');
            // Khởi tạo SEO
            initSeoPreview();
        });
    </script>
@endpush
