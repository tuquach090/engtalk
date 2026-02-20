@extends('layouts.admin')

@section('title', 'Chỉnh sửa Giáo viên')

@section('styles')
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <style>
        /* Override Select2 to match Tailwind CSS */
        .select2-container .select2-selection--single {
            height: 46px;
            /* Match standard tailwind input height (approx py-3) */
            border-color: #f9fafb;
            /* bg-gray-50 border color equivalent or transparent */
            background-color: #f9fafb;
            /* bg-gray-50 */
            border-radius: 0.75rem;
            /* rounded-xl */
            display: flex;
            align-items: center;
            border: 1px solid transparent;
            /* Match border-transparent */
        }

        /* Focus state */
        .select2-container--default.select2-container--open .select2-selection--single,
        .select2-container--default.select2-container--focus .select2-selection--single {
            border-color: #3b82f6;
            /* border-blue-500 */
            background-color: #ffffff;
            /* bg-white */
            box-shadow: 0 0 0 0px #3b82f6;
            /* Ring effect can be added here if needed */
            outline: none;
        }

        /* Rendered Text */
        .select2-container--default .select2-selection--single .select2-selection__rendered {
            padding-left: 1rem;
            /* px-4 */
            padding-right: 2rem;
            color: #1f2937;
            /* text-gray-800 usually, using dark gray */
            font-size: 0.875rem;
            /* text-sm */
            font-weight: 500;
            /* font-medium */
            line-height: normal;
        }

        /* Arrow Icon */
        .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 44px;
            right: 10px;
        }

        /* Dropdown Options */
        .select2-dropdown {
            border-color: #e5e7eb;
            /* border-gray-200 */
            border-radius: 0.5rem;
            /* rounded-lg */
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
            /* shadow-lg */
            overflow: hidden;
            margin-top: 4px;
        }

        .select2-search--dropdown {
            padding: 8px;
        }

        .select2-search__field {
            border-radius: 0.375rem;
            /* rounded-md */
            border-color: #e5e7eb;
            /* border-gray-200 */
            padding: 0.5rem 0.75rem;
            outline: none;
        }

        .select2-search__field:focus {
            border-color: #3b82f6;
            box-shadow: 0 0 0 1px #3b82f6;
        }

        .select2-results__option {
            padding: 0.5rem 1rem;
            font-size: 0.875rem;
        }

        .select2-container--default .select2-results__option--highlighted.select2-results__option--selectable {
            background-color: #eff6ff;
            /* blue-50 */
            color: #2563eb;
            /* blue-600 */
            font-weight: bold;
        }

        .select2-container--default .select2-results__option--selected {
            background-color: #dbeafe;
            /* blue-100 */
            color: #1e40af;
            /* blue-800 */
        }
    </style>
@endsection

@section('content')
    <div x-data="teacherForm()" class="pb-12">
        <form action="{{ route('admin.teachers.update', $teacher->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div
                class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8  top-0 z-20 bg-gray-50/95 backdrop-blur py-4 border-b border-gray-200">
                <div class="flex items-center gap-4">
                    <a href="{{ route('admin.teachers') }}"
                        class="w-10 h-10 flex items-center justify-center bg-white rounded-xl border border-gray-100 text-gray-500 hover:text-blue-600 transition shadow-sm">
                        <i class="fa-solid fa-arrow-left"></i>
                    </a>
                    <div>
                        <h2 class="text-2xl font-black text-gray-800">Chỉnh sửa Giáo viên</h2>
                        <p class="text-gray-500 text-sm mt-1">Cập nhật thông tin hồ sơ giáo viên.</p>
                    </div>
                </div>
                <div class="flex gap-3">
                    <a href="{{ route('admin.teachers') }}"
                        class="px-6 py-3 bg-white border border-gray-200 text-gray-600 font-bold rounded-xl hover:bg-gray-50 transition">
                        Hủy
                    </a>
                    <button type="submit"
                        class="px-6 py-3 bg-blue-600 text-white font-bold rounded-xl shadow-lg hover:bg-blue-700 transition active:scale-95 flex items-center gap-2">
                        <i class="fa-solid fa-floppy-disk"></i> Lưu thay đổi
                    </button>
                </div>
            </div>

            <div class="grid grid-cols-1 xl:grid-cols-3 gap-8">

                <div class="xl:col-span-2 space-y-6">

                    <div
                        class="bg-white p-6 rounded-[2rem] shadow-sm border border-gray-100 flex flex-col md:flex-row gap-8">

                        <div class="flex flex-col items-center gap-3 shrink-0 " id="avatar-teacher" data-input="avatar"
                            data-preview="avatar_preview">
                            <div class="relative group w-40 h-40 cursor-pointer">
                                <img id="avatar_preview"
                                    src="{{ old('avatar', $teacher->profile->avatar ?? '') ? old('avatar', $teacher->profile->avatar ?? '') : 'https://placehold.co/200x200?text=Avatar' }}"
                                    class="w-full h-full rounded-full object-cover border-4 border-gray-50 shadow-md">

                                <div
                                    class="absolute inset-0 bg-black/40 rounded-full flex items-center justify-center opacity-0 group-hover:opacity-100 transition backdrop-blur-sm">
                                    <i class="fa-solid fa-folder-open text-white text-2xl"></i>
                                </div>
                            </div>
                            <input type="hidden" id="avatar" name="avatar"
                                value="{{ old('avatar', $teacher->profile->avatar ?? '') }}">
                            <span class="text-xs text-gray-400">Click để chọn ảnh từ thư viện</span>
                            @error('avatar')
                                <span class="text-red-500 text-xs">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="flex-1 w-full space-y-5">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                <div class="col-span-2 md:col-span-1">
                                    <label class="block text-xs font-bold text-gray-500 mb-1 uppercase">Họ và tên <span
                                            class="text-red-500">*</span></label>
                                    <input type="text" name="name" id="title"
                                        value="{{ old('name', $teacher->name) }}"
                                        class="w-full px-4 py-3 bg-gray-50 border-transparent focus:border-blue-500 rounded-xl text-sm font-bold text-gray-800 focus:ring-0 transition"
                                        placeholder="Ví dụ: Nguyễn Văn A">
                                    @error('name')
                                        <span class="text-red-500 text-xs">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="col-span-2 md:col-span-1">
                                    <label class="block text-xs font-bold text-gray-500 mb-1 uppercase">URL Profile
                                        (Slug)</label>
                                    <div
                                        class="flex items-center bg-gray-50 rounded-xl px-4 py-3 border border-transparent focus-within:border-blue-500 focus-within:bg-white transition">
                                        <span class="text-gray-400 text-sm mr-1">/giao-vien/</span>
                                        <input type="text" name="slug" id="slug"
                                            value="{{ old('slug', $teacher->profile->slug ?? '') }}"
                                            class="flex-1 bg-transparent border-none p-0 text-sm text-blue-600 font-medium focus:ring-0 placeholder-gray-300">
                                    </div>
                                    @error('slug')
                                        <span class="text-red-500 text-xs">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div class="col-span-2">
                                    <label class="block text-xs font-bold text-gray-500 mb-1 uppercase">Mô tả ngắn</label>
                                    <div
                                        class="w-full px-2 py-2 bg-gray-50 border border-transparent focus-within:border-blue-500 focus-within:bg-white rounded-xl min-h-[50px] flex flex-wrap gap-2 transition">

                                        <input type="text" name="desc"
                                            value="{{ old('desc', $teacher->profile->desc) }}"
                                            class="bg-transparent border-none focus:ring-0 text-sm flex-1 min-w-[150px]"
                                            placeholder="Chuyên gia luyện thi IELTS & Tiếng Anh Thương Mại...">
                                    </div>
                                    @error('desc')
                                        <span class="text-red-500 text-xs">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="col-span-2">
                                    <label class="block text-xs font-bold text-gray-500 mb-1 uppercase">Chức danh hiển thị
                                        (Nhập & Enter)</label>
                                    <div
                                        class="w-full px-2 py-2 bg-gray-50 border border-transparent focus-within:border-blue-500 focus-within:bg-white rounded-xl min-h-[50px] flex flex-wrap gap-2 transition">
                                        <template x-for="(tag, index) in jobTitles" :key="index">
                                            <span
                                                class="bg-blue-100 text-blue-700 px-3 py-1.5 rounded-lg text-sm font-bold flex items-center gap-2">
                                                <span x-text="tag"></span>
                                                <input type="hidden" name="job_titles[]" :value="tag"> <button
                                                    type="button" @click="removeJobTitle(index)"
                                                    class="hover:text-blue-900"><i class="fa-solid fa-xmark"></i></button>
                                            </span>
                                        </template>

                                        <input type="text" x-model="jobTitleInput" @keydown.enter.prevent="addJobTitle()"
                                            class="bg-transparent border-none focus:ring-0 text-sm flex-1 min-w-[150px]"
                                            placeholder="VD: IELTS Expert...">
                                    </div>
                                    <p class="text-[10px] text-gray-400 mt-1">Nhấn Enter để thêm thẻ chức danh.</p>
                                    @error('job_titles')
                                        <span class="text-red-500 text-xs">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white p-6 rounded-[2rem] shadow-sm border border-gray-100">
                        <h3 class="font-bold text-gray-800 text-lg mb-6 border-b pb-2">Thông tin chuyên môn</h3>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                            <div>
                                <label class="block text-xs font-bold text-gray-500 mb-1 uppercase">Số năm kinh
                                    nghiệm</label>
                                <div class="relative">
                                    <input type="number" name="experience_years"
                                        value="{{ old('experience_years', $teacher->profile->experience_years ?? 0) }}"
                                        min="0"
                                        class="w-full pl-4 pr-12 py-3 bg-gray-50 border-transparent rounded-xl text-sm font-bold focus:ring-0 focus:bg-white focus:border-blue-500 transition">
                                    <span class="absolute right-4 top-3 text-sm text-gray-400">Năm</span>
                                </div>
                                @error('experience_years')
                                    <span class="text-red-500 text-xs">{{ $message }}</span>
                                @enderror
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-gray-500 mb-1 uppercase">Quốc gia</label>
                                <select name="country" class="select2 w-full">
                                    <option value="">-- Chọn quốc gia --</option>
                                    @foreach ($countries as $country)
                                        <option value="{{ $country->code }}" @selected(old('country', $teacher->profile->country ?? 'VN') == $country->code)>
                                            {{ $country->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('country')
                                    <span class="text-red-500 text-xs">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="col-span-2">
                                <label class="block text-xs font-bold text-gray-500 mb-2 uppercase">Chuyên môn
                                    (Categories)</label>
                                <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                                    @foreach ($categories as $cat)
                                        <label class="cursor-pointer select-none">
                                            <input type="checkbox" name="category_ids[]" value="{{ $cat->id }}"
                                                {{ in_array($cat->id, old('category_ids', $teacher->categories->pluck('id')->toArray())) ? 'checked' : '' }}
                                                class="peer sr-only">
                                            <div
                                                class="px-4 py-2 rounded-lg bg-gray-50 border border-gray-200 text-gray-600 text-sm text-center transition hover:bg-gray-100 peer-checked:bg-blue-50 peer-checked:text-blue-600 peer-checked:border-blue-200 peer-checked:font-bold">
                                                {{ Str::upper($cat->name) }}
                                            </div>
                                        </label>
                                    @endforeach
                                </div>
                                @error('category_ids')
                                    <span class="text-red-500 text-xs">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="col-span-2">
                                <label class="block text-xs font-bold text-gray-500 mb-1 uppercase">Video Giới
                                    thiệu</label>
                                <div class="flex gap-2">
                                    <div class="relative flex-1">
                                        <i class="fa-solid fa-film absolute left-4 top-1.5 text-red-500 text-lg"></i>
                                        <input type="text" id="video_url" name="video_url"
                                            value="{{ old('video_url', $teacher->profile->video_url ?? '') }}"
                                            class="w-full pl-12 pr-4 py-3 bg-gray-50 border-transparent rounded-xl text-sm focus:ring-0 focus:bg-white focus:border-red-500 transition"
                                            placeholder="Dán link Youtube hoặc chọn file upload...">
                                    </div>
                                    <button type="button" id="video-teacher" data-input="video_url"
                                        class="px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-700 rounded-xl font-medium transition whitespace-nowrap">
                                        <i class="fa-solid fa-folder-open mr-1"></i> Chọn File
                                    </button>
                                </div>
                                @error('video_url')
                                    <span class="text-red-500 text-xs">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-gray-500 mb-1 uppercase">Giới thiệu chi tiết
                                (Bio)</label>
                            <textarea name="bio" rows="6"
                                class="w-full px-4 py-3 bg-gray-50 border-transparent rounded-xl text-sm text-gray-700 focus:ring-2 focus:ring-blue-100 resize-y"
                                placeholder="Hãy viết một đoạn giới thiệu thật ấn tượng...">{{ old('bio', $teacher->profile->bio ?? '') }}</textarea>
                            @error('bio')
                                <span class="text-red-500 text-xs">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>


                </div>

                <div class="space-y-6">

                    <div class="bg-white p-6 rounded-[2rem] shadow-sm border border-gray-100">
                        <h3 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
                            <i class="fa-solid fa-shield-halved text-blue-500"></i> Trạng thái & Bảo mật
                        </h3>

                        <div class="space-y-4">
                            <div
                                class="flex items-center justify-between p-3 bg-green-50 rounded-xl border border-green-100">
                                <div class="flex flex-col">
                                    <span class="text-sm font-bold text-green-800">Hoạt động</span>
                                    <span class="text-[10px] text-green-600">Hiển thị công khai</span>
                                </div>
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="hidden" name="is_active" value="0">
                                    <input type="checkbox" name="is_active" value="1" class="sr-only peer"
                                        {{ old('is_active', $teacher->is_active ?? true) ? 'checked' : '' }}>
                                    <div
                                        class="w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-green-500">
                                    </div>
                                </label>
                            </div>
                            <div class="flex items-center justify-between p-3 bg-red-50 rounded-xl border border-red-100">
                                <div class="flex flex-col">
                                    <span class="text-sm font-bold text-red-800">HOT</span>
                                    <span class="text-[10px] text-red-600">Hiển thị trang chủ</span>
                                </div>
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="hidden" name="is_hot" value="0">
                                    <input type="checkbox" name="is_hot" value="1" class="sr-only peer"
                                        {{ old('is_hot', $teacher->profile->is_hot ?? false) ? 'checked' : '' }}>
                                    <div
                                        class="w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-green-500">
                                    </div>
                                </label>
                            </div>

                            <hr class="border-gray-100 my-2">

                            <div>
                                <label class="block text-xs font-bold text-gray-500 mb-1">Email đăng nhập <span
                                        class="text-red-500">*</span></label>
                                <input type="email" name="email" value="{{ old('email', $teacher->email) }}"
                                    class="w-full px-4 py-2.5 bg-gray-50 border-none rounded-lg text-sm text-gray-800 focus:ring-2 focus:ring-blue-100">
                                @error('email')
                                    <span class="text-red-500 text-xs">{{ $message }}</span>
                                @enderror
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-500 mb-1">Mật khẩu mới (Để trống nếu không
                                    đổi)</label>
                                <input type="password" name="password" autocomplete="new-password"
                                    class="w-full px-4 py-2.5 bg-gray-50 border-none rounded-lg text-sm focus:ring-2 focus:ring-blue-100">
                                @error('password')
                                    <span class="text-red-500 text-xs">{{ $message }}</span>
                                @enderror
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-500 mb-1">Xác nhận mật khẩu</label>
                                <input type="password" name="password_confirmation"
                                    class="w-full px-4 py-2.5 bg-gray-50 border-none rounded-lg text-sm focus:ring-2 focus:ring-blue-100">
                                @error('password_confirmation')
                                    <span class="text-red-500 text-xs">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="bg-white p-6 rounded-[2rem] shadow-sm border border-gray-100">
                        <h3 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
                            <i class="fa-solid fa-address-book text-purple-500"></i> Kênh liên lạc
                        </h3>

                        <div class="flex gap-2 mb-4">
                            <select x-model="selectedSocial"
                                class="flex-1 text-sm border-gray-200 rounded-lg focus:ring-purple-500 bg-gray-50">
                                <option value="">-- Chọn kênh --</option>
                                <template x-for="opt in socialOptions" :key="opt.id">
                                    <option :value="opt.id" x-text="opt.name"></option>
                                </template>
                            </select>
                            <button type="button" @click="addSocial()" :disabled="!selectedSocial"
                                class="bg-purple-600 text-white px-3 py-2 rounded-lg hover:bg-purple-700 disabled:bg-gray-300">
                                <i class="fa-solid fa-plus"></i>
                            </button>
                        </div>

                        <div class="space-y-3">
                            <template x-for="(item, index) in socials" :key="index">
                                <div class="flex items-center gap-2 animate-fade-in-down">
                                    <div class="w-10 h-10 flex items-center justify-center rounded-lg text-white shrink-0"
                                        :style="'background-color: ' + item.color">
                                        <i :class="item.icon"></i>
                                    </div>

                                    <div class="flex-1 relative">
                                        <input type="text" :name="'socials[' + item.id + ']'" x-model="item.value"
                                            class="w-full pl-3 pr-8 py-2 bg-gray-50 border-none rounded-lg text-sm focus:ring-1 focus:ring-purple-200"
                                            :placeholder="item.placeholder">
                                    </div>

                                    <button type="button" @click="removeSocial(index)"
                                        class="text-gray-400 hover:text-red-500 w-6 h-6">
                                        <i class="fa-solid fa-trash text-xs"></i>
                                    </button>
                                </div>
                            </template>

                            <div x-show="socials.length === 0" class="text-center text-xs text-gray-400 py-4 italic">
                                Chưa thêm kênh liên lạc nào
                            </div>
                            @error('socials')
                                <div class="text-red-500 text-xs text-center">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    @include('vendor.partials.seo', [
                        'title' => 'giáo viên',
                        'slug' => 'giao-vien',
                        'meta_title' => old('meta_title', $teacher->profile->meta_title ?? ''),
                        'meta_desc' => old('meta_desc', $teacher->profile->meta_desc ?? ''),
                    ])

                </div>
            </div>
        </form>
    </div>


@endsection
@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    {{-- Script cho File Manager --}}
    <script src="{{ asset('js/admin/seo-config.js') }}"></script>
    <script src="{{ asset('js/admin/helper.js') }}"></script>
    <script>
        $(document).ready(function() {
            // Khởi tạo Editor & LFM
            $('.select2').select2();
            initLfmButton('avatar-teacher', 'image');
            initLfmButton('video-teacher', 'file');
            // Khởi tạo SEO
            initSeoPreview();
        });
    </script>

    {{-- Alpine Logic --}}
    <script>
        function teacherForm() {
            return {
                jobTitleInput: '',
                jobTitles: {!! json_encode(old('job_titles', $teacher->profile->job_titles ?? [])) !!},
                addJobTitle() {
                    if (this.jobTitleInput.trim() !== '') {
                        this.jobTitles.push(this.jobTitleInput.trim());
                        this.jobTitleInput = '';
                    }
                },
                removeJobTitle(index) {
                    this.jobTitles.splice(index, 1);
                },

                // Logic Socials (Repeater)
                selectedSocial: '',
                socials: Object.keys(@json(old('socials', $teacher->profile->socials ?? []))).map(key => {
                    const option = {!! $socials !!}.find(opt => opt.id === key);
                    if (option) {
                        return {
                            ...option,
                            value: @json(old('socials', $teacher->profile->socials ?? []))[key]
                        };
                    }
                    return null;
                }).filter(item => item !== null),
                socialOptions: {!! $socials !!},
                addSocial() {
                    if (!this.selectedSocial) return;

                    // Tìm data từ options
                    let opt = this.socialOptions.find(s => s.id === this.selectedSocial);

                    // Check xem đã có chưa (nếu muốn unique)
                    if (this.socials.find(s => s.id === opt.id)) {
                        alert('Đã thêm kênh này rồi');
                        return;
                    }

                    this.socials.push({
                        ...opt,
                        value: ''
                    });
                    this.selectedSocial = ''; // Reset select
                },
                removeSocial(index) {
                    this.socials.splice(index, 1);
                }
            }
        }
    </script>
@endpush
