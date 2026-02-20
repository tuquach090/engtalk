@extends('layouts.admin')

@section('title', 'Chỉnh sửa khóa học: ' . $course->name)

@section('styles')
    <style>
        #editor-container {
            height: 300px;
            font-family: 'Inter', sans-serif;
        }
    </style>
@endsection

@section('content')
    <form id="course-form" action="{{ route('admin.courses.update', $course->id) }}" method="POST"
        enctype="multipart/form-data">
        @csrf
        @method('PUT') {{-- Bắt buộc cho update --}}

        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
            <div class="flex items-center gap-4">
                <a href="{{ route('admin.courses') }}"
                    class="w-10 h-10 flex items-center justify-center bg-white rounded-xl border border-gray-100 text-gray-500 hover:text-blue-600 transition shadow-sm">
                    <i class="fa-solid fa-arrow-left"></i>
                </a>
                <div>
                    <h2 class="text-2xl font-black text-gray-800">Chỉnh sửa khóa học</h2>
                    <p class="text-gray-500 text-sm mt-1">Cập nhật thông tin và lộ trình đào tạo.</p>
                </div>
            </div>
            <div class="flex gap-3">
                <button type="submit"
                    class="px-6 py-3 bg-blue-600 text-white font-bold rounded-xl shadow-lg hover:bg-blue-700 transition active:scale-95">
                    <i class="fa-solid fa-save mr-1"></i> Lưu thay đổi
                </button>
            </div>
        </div>

        {{-- Hiển thị lỗi --}}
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

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

            {{-- CỘT TRÁI: NỘI DUNG CHÍNH --}}
            <div class="lg:col-span-2 space-y-6">

                {{-- 1. Tên & Slug --}}
                <div class="bg-white p-6 rounded-[2rem] shadow-sm border border-gray-100">
                    <div class="mb-6">
                        <label class="block text-sm font-bold text-gray-700 mb-2">Tên khóa học <span
                                class="text-red-500">*</span></label>
                        {{-- Load old hoặc data từ DB --}}
                        <input type="text" name="name" id="title" value="{{ old('name', $course->name) }}"
                            onkeyup="generateSlug('name', 'slug')"
                            class="w-full px-5 py-3 bg-gray-50 border-none rounded-xl focus:ring-2 focus:ring-blue-100 outline-none font-bold text-gray-800 placeholder-gray-400"
                            placeholder="Ví dụ: IELTS Masterclass Band 7.5+">
                        @error('name')
                            <p class="text-red-500 text-xs mt-2 font-medium"><i
                                    class="fa-solid fa-circle-exclamation mr-1"></i>{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- SLUG --}}
                    <div class="mb-6">
                        <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">Đường dẫn
                            (Slug)</label>
                        <div
                            class="flex items-center bg-gray-50 rounded-xl px-4 py-3 border border-gray-100 @error('slug') border-red-500 bg-red-50 @enderror">
                            <span
                                class="text-gray-400 text-sm mr-1 hidden md:inline whitespace-nowrap">{{ request()->getHost() }}/khoa-hoc/</span>
                            <span class="text-gray-400 text-sm mr-1 md:hidden">.../</span>
                            <input type="text" name="slug" id="slug" value="{{ old('slug', $course->slug) }}"
                                class="bg-transparent border-none outline-none text-sm w-full text-blue-600 font-medium @error('slug') text-red-600 placeholder-red-300 @enderror"
                                placeholder="tu-dong-tao-tu-tieu-de">
                        </div>
                        @error('slug')
                            <p class="text-red-500 text-xs mt-1 font-medium flex items-center gap-1"><i
                                    class="fa-solid fa-circle-exclamation"></i> {{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-6">
                        <label class="block text-sm font-bold text-gray-900 mb-2">Mô tả ngắn</label>
                        <p class="text-xs text-gray-400 mb-3">Hiển thị ở card danh sách khóa học (tối đa 2-3 dòng).</p>
                        <textarea name="desc" rows="4"
                            class="w-full px-4 py-3 bg-gray-50 border-none rounded-xl text-sm focus:ring-2 focus:ring-blue-100 outline-none resize-none placeholder-gray-400"
                            placeholder="Ví dụ: Khóa học cam kết đầu ra bằng văn bản...">{{ old('desc', $course->desc) }}</textarea>
                        @error('desc')
                            <p class="text-red-500 text-xs mt-2">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                {{-- Pricing Section (AlpineJS) --}}
                <div x-data="pricingCalculator(
                    {{ (int) old('price', $course->price ?? 0) }},
                    '{{ old('discount_type', $course->discount_type ?? '') }}',
                    {{ (int) old('discount_value', $course->discount_value ?? 0) }}
                )" class="bg-white p-6 rounded-[2rem] shadow-sm border border-gray-100">
                    <h4 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
                        <i class="fa-solid fa-tag text-blue-500"></i> Thiết lập Học phí
                    </h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Giá gốc
                                (VNĐ)</label>
                            <input type="number" x-model="price" name="price"
                                class="w-full px-4 py-2.5 bg-white border border-gray-200 rounded-xl text-sm font-bold text-gray-800 focus:ring-2 focus:ring-blue-100 outline-none">
                            @error('price')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Giảm
                                giá</label>
                            <div class="flex gap-2">
                                <select x-model="discountType" name="discount_type"
                                    class="px-4 py-2.5 bg-white border border-gray-200 rounded-xl text-sm font-bold text-gray-600 outline-none w-1/2">
                                    <option value="">-- Chọn --</option>
                                    <option value="amount">Số tiền</option>
                                    <option value="percent">Phần trăm</option>
                                </select>
                                <input type="number" x-model="discountValue" name="discount_value"
                                    class="w-1/2 px-4 py-2.5 bg-white border border-gray-200 rounded-xl text-sm font-bold text-blue-600 focus:ring-2 focus:ring-blue-100 outline-none">
                            </div>
                            @error('discount_value')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                    <div class="mt-4 pt-4 border-t border-gray-200 flex justify-between items-center">
                        <span class="text-sm font-medium text-gray-600">Giá bán hiển thị:</span>
                        <div class="flex items-center gap-2">
                            <span class="text-2xl font-black text-green-600" x-text="formatCurrency(salePrice)">0</span>
                            <span class="text-xs font-bold text-gray-400">VNĐ</span>
                        </div>
                        <input type="hidden" name="sale_price" :value="salePrice">
                    </div>
                </div>

                {{-- 2. Benefits (AlpineJS) --}}
                {{-- Logic: Ưu tiên old() -> DB -> mảng rỗng --}}
                <div class="bg-white p-6 rounded-[2rem] shadow-sm border border-gray-100" x-data="courseBenefits({{ json_encode(old('benefits', $course->benefits ?? [])) }})">
                    <div class="flex justify-between items-center mb-4">
                        <label class="block text-sm font-bold text-gray-700">Mục tiêu đạt được (Hiển thị 4-6 ý)</label>
                        <button type="button" @click="add()" class="text-xs font-bold text-blue-600 hover:underline">+ Thêm
                            dòng</button>
                    </div>

                    <div class="space-y-3">
                        <template x-for="(benefit, index) in benefits" :key="index">
                            <div class="space-y-1">
                                <div class="flex gap-2 group">
                                    <div
                                        class="w-8 h-10 flex items-center justify-center bg-green-50 text-green-600 rounded-lg">
                                        <i class="fa-solid fa-check"></i>
                                    </div>
                                    <input type="text" :name="'benefits[]'" x-model="benefits[index]"
                                        class="flex-1 px-4 py-2 bg-gray-50 border rounded-xl text-sm focus:ring-2 focus:ring-blue-100 outline-none placeholder-gray-400 transition-colors"
                                        :class="(laravelErrors && laravelErrors['benefits.' + index]) ?
                                        'border-red-500 bg-red-50' : 'border-transparent'"
                                        placeholder="VD: Tư duy phản biện Critical Thinking...">
                                    <button type="button" @click="remove(index)"
                                        class="w-10 h-10 flex items-center justify-center text-red-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition opacity-0 group-hover:opacity-100">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </div>
                                <template x-if="laravelErrors && laravelErrors['benefits.'+index]">
                                    <p class="text-red-500 text-xs ml-10" x-text="laravelErrors['benefits.'+index][0]">
                                    </p>
                                </template>
                            </div>
                        </template>
                    </div>
                    @error('benefits')
                        <p class="text-red-500 text-xs mt-2">{{ $message }}</p>
                    @enderror
                </div>

                {{-- 3. Stages (AlpineJS) --}}
                <div class="bg-white p-6 rounded-[2rem] shadow-sm border border-gray-100" x-data="courseStages({{ json_encode(old('stages', $course->stages->toArray() ?? [])) }})">
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="font-bold text-gray-900 flex items-center gap-2">
                            <i class="fa-solid fa-layer-group text-blue-600"></i> Lộ trình đào tạo (Giai đoạn)
                        </h3>
                        <button type="button" @click="add()"
                            class="text-xs font-bold text-white bg-blue-600 px-4 py-2 rounded-xl hover:bg-blue-700 transition shadow-lg shadow-blue-200">
                            <i class="fa-solid fa-plus mr-1"></i> Thêm Giai đoạn
                        </button>
                    </div>

                    <div class="space-y-6">
                        <template x-for="(stage, index) in stages" :key="index">


                            <div class="bg-gray-50 rounded-2xl p-5 border border-gray-200 relative group transition-all"
                                :class="{
                                    'border-red-300 ring-2 ring-red-100': laravelErrors && (laravelErrors['stages.' +
                                        index + '.name'] || laravelErrors['stages.' + index + '.sessions'])
                                }">

                                <input type="hidden" :name="'stages[' + index + '][id]'" :value="stage.id">


                                <button type="button" @click="askToDelete(index)"
                                    class="absolute top-4 right-4 text-gray-400 hover:text-red-500 transition w-8 h-8 flex items-center justify-center rounded-full hover:bg-red-50">
                                    <i class="fa-solid fa-xmark text-xl"></i>
                                </button>
                                <div class="grid grid-cols-1 md:grid-cols-12 gap-4">
                                    <div
                                        class="md:col-span-1 flex flex-col items-center justify-center bg-white rounded-xl border border-gray-100 h-16 w-16 md:h-auto md:w-auto">
                                        <span class="text-[10px] uppercase text-gray-400 font-bold">GĐ</span>
                                        <span class="text-2xl font-black text-blue-600" x-text="index + 1"></span>
                                    </div>

                                    <div class="md:col-span-11 space-y-4">
                                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                            {{-- TÊN GIAI ĐOẠN --}}
                                            <div class="md:col-span-2">
                                                <label class="text-xs font-bold text-gray-500 uppercase mb-1 block">Tên
                                                    giai đoạn <span class="text-red-500">*</span></label>
                                                <input type="text" :name="'stages[' + index + '][name]'"
                                                    x-model="stage.name"
                                                    class="w-full px-4 py-2 bg-white border rounded-lg text-sm font-bold focus:border-blue-500 outline-none transition-colors"
                                                    :class="(laravelErrors && laravelErrors['stages.' + index + '.name']) ?
                                                    'border-red-500 bg-red-50' : 'border-gray-200'"
                                                    placeholder="VD: Foundation & Pronunciation">
                                                <template x-if="laravelErrors && laravelErrors['stages.'+index+'.name']">
                                                    <p class="text-red-500 text-xs mt-1"
                                                        x-text="laravelErrors['stages.'+index+'.name'][0]"></p>
                                                </template>
                                            </div>

                                            {{-- THỜI LƯỢNG --}}
                                            <div>
                                                <label class="text-xs font-bold text-gray-500 uppercase mb-1 block">Thời
                                                    lượng <span class="text-red-500">*</span></label>
                                                <input type="text" :name="'stages[' + index + '][sessions]'"
                                                    x-model="stage.sessions"
                                                    class="w-full px-4 py-2 bg-white border rounded-lg text-sm font-bold focus:border-blue-500 outline-none transition-colors"
                                                    :class="(laravelErrors && laravelErrors['stages.' + index + '.sessions']) ?
                                                    'border-red-500 bg-red-50' : 'border-gray-200'"
                                                    placeholder="VD: 10 Buổi">
                                                <template
                                                    x-if="laravelErrors && laravelErrors['stages.'+index+'.sessions']">
                                                    <p class="text-red-500 text-xs mt-1"
                                                        x-text="laravelErrors['stages.'+index+'.sessions'][0]"></p>
                                                </template>
                                            </div>
                                        </div>

                                        {{-- MÔ TẢ NGẮN --}}
                                        <div>
                                            <label class="text-xs font-bold text-gray-500 uppercase mb-1 block">Mô tả
                                                ngắn</label>
                                            <textarea :name="'stages[' + index + '][description]'" x-model="stage.description" rows="2"
                                                class="w-full px-4 py-2 bg-white border rounded-lg text-sm focus:border-blue-500 outline-none resize-none transition-colors"
                                                :class="(laravelErrors && laravelErrors['stages.' + index + '.description']) ?
                                                'border-red-500 bg-red-50' : 'border-gray-200'"
                                                placeholder="Mô tả mục tiêu chính của giai đoạn này..."></textarea>
                                            <template
                                                x-if="laravelErrors && laravelErrors['stages.'+index+'.description']">
                                                <p class="text-red-500 text-xs mt-1"
                                                    x-text="laravelErrors['stages.'+index+'.description'][0]"></p>
                                            </template>
                                        </div>

                                        {{-- CHECKLIST --}}
                                        <div>
                                            <label class="text-xs font-bold text-gray-500 uppercase mb-1 block">Checklist
                                                đầu ra</label>
                                            <textarea :name="'stages[' + index + '][checklist]'" x-model="stage.checklist" rows="2"
                                                class="w-full px-4 py-2 bg-blue-50/50 border rounded-lg text-sm text-blue-800 focus:border-blue-500 outline-none resize-none placeholder-blue-300 transition-colors"
                                                :class="(laravelErrors && laravelErrors['stages.' + index + '.checklist']) ?
                                                'border-red-500 bg-red-50' : 'border-blue-100'"
                                                placeholder="VD: Tương tác 100% tiếng Anh&#10;Sửa lỗi trực tiếp"></textarea>
                                            <template x-if="laravelErrors && laravelErrors['stages.'+index+'.checklist']">
                                                <p class="text-red-500 text-xs mt-1"
                                                    x-text="laravelErrors['stages.'+index+'.checklist'][0]"></p>
                                            </template>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </template>

                        <div x-show="stages.length === 0"
                            class="text-center py-8 text-gray-400 italic bg-gray-50 rounded-xl border border-dashed border-gray-200">
                            Chưa có lộ trình. Nhấn "Thêm Giai đoạn" để bắt đầu.
                        </div>

                        @error('stages')
                            <div
                                class="p-3 bg-red-50 text-red-500 text-sm rounded-xl border border-red-100 flex items-center gap-2">
                                <i class="fa-solid fa-circle-exclamation"></i> {{ $message }}
                            </div>
                        @enderror
                    </div>

                    {{-- MODAL XÁC NHẬN XÓA --}}
                    <div x-show="isDeleteModalOpen" style="display: none"
                        class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-gray-900/50 backdrop-blur-sm"
                        x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0"
                        x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-200"
                        x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0">

                        {{-- Modal Panel --}}
                        <div class="bg-white rounded-2xl shadow-xl w-full max-w-sm p-6 transform transition-all"
                            @click.away="closeModal()" x-transition:enter="transition ease-out duration-300"
                            x-transition:enter-start="opacity-0 scale-95 translate-y-4"
                            x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                            x-transition:leave="transition ease-in duration-200"
                            x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                            x-transition:leave-end="opacity-0 scale-95 translate-y-4">

                            <div class="text-center">
                                {{-- Icon cảnh báo --}}
                                <div
                                    class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-red-100 mb-4">
                                    <i class="fa-solid fa-triangle-exclamation text-red-600 text-xl"></i>
                                </div>

                                <h3 class="text-lg font-bold text-gray-900">Xóa giai đoạn này?</h3>
                                <p class="text-sm text-gray-500 mt-2">
                                    Hành động này sẽ xóa dòng thông tin này khỏi lộ trình. Bạn có chắc chắn muốn tiếp tục
                                    không?
                                </p>
                            </div>

                            <div class="mt-6 flex gap-3">
                                <button type="button" @click="closeModal()"
                                    class="flex-1 px-4 py-2.5 bg-white border border-gray-300 rounded-xl text-gray-700 text-sm font-bold hover:bg-gray-50 transition">
                                    Hủy bỏ
                                </button>
                                <button type="button" @click="confirmDelete()"
                                    class="flex-1 px-4 py-2.5 bg-red-600 text-white rounded-xl text-sm font-bold hover:bg-red-700 shadow-lg shadow-red-200 transition">
                                    Đồng ý xóa
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- CỘT PHẢI: SIDEBAR --}}
            <div class="space-y-6">
                {{-- TRẠNG THÁI --}}
                <div class="bg-white p-6 rounded-[2rem] shadow-sm border border-gray-100 @error('status') border-red-500 ring-1 ring-red-500 @enderror"
                    x-data="{ status: {{ old('status', $course->status) }} }">

                    <h3 class="font-bold text-gray-900 mb-4">Trạng thái</h3>
                    <div class="space-y-3">
                        {{-- Option 1: Công khai --}}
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

                        {{-- Option 2: Bản nháp --}}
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
                    @error('status')
                        <p class="text-red-500 text-xs mt-2 font-medium"><i
                                class="fa-solid fa-circle-exclamation mr-1"></i>{{ $message }}</p>
                    @enderror
                </div>

                <div class="bg-white p-4 md:p-6 rounded-2xl md:rounded-[2rem] shadow-sm border border-gray-100"
                    x-data="{ level: {{ old('featured_level', $course->featured_level ?? $levels['LEVEL_NORMAL']) }} }">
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
                            <input type="radio" name="featured_level" value="{{ $levels['LEVEL_HOT'] }}"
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

                        {{-- Level 1: NEW --}}
                        <label
                            class="flex items-center gap-3 p-2.5 rounded-xl cursor-pointer transition-all border select-none"
                            :class="level == {{ $levels['LEVEL_NEW'] }} ? 'bg-blue-50 border-blue-500 ring-1 ring-blue-500' :
                                'bg-white border-transparent hover:bg-blue-50 hover:border-blue-200'">
                            <input type="radio" name="featured_level" value="{{ $levels['LEVEL_NEW'] }}"
                                x-model="level" class="hidden">
                            <span
                                class="w-6 h-6 flex items-center justify-center rounded-lg bg-blue-100 text-blue-600 font-bold text-xs">
                                <i class="fa-solid fa-thumbs-up"></i>
                            </span>
                            <span class="text-sm font-bold"
                                :class="level == {{ $levels['LEVEL_NEW'] }} ? 'text-blue-700' : 'text-gray-600'">Mới</span>
                            <i class="fa-solid fa-circle-check ml-auto text-blue-600"
                                x-show="level == {{ $levels['LEVEL_NEW'] }}"></i>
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

                {{-- CẤU HÌNH --}}
                <div class="bg-white p-6 rounded-[2rem] shadow-sm border border-gray-100">
                    <h3 class="font-bold text-gray-900 mb-4">Cấu hình</h3>
                    <div class="space-y-4">
                        {{-- Danh mục --}}
                        <div>
                            <label class="block text-xs font-bold text-gray-500 mb-1">Danh mục khóa học</label>
                            <select name="category_id"
                                class="w-full px-4 py-2.5 bg-gray-50 border-none rounded-xl text-sm font-bold text-gray-700 focus:ring-2 focus:ring-blue-100 cursor-pointer">
                                <option value="">-- Chọn danh mục --</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}"
                                        {{ old('category_id', $course->categories->first()?->id) == $category->id ? 'selected' : '' }}>
                                        {{ Str::upper($category->name) }}
                                    </option>
                                @endforeach
                            </select>
                            @error('category_id')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Tổng số buổi học --}}
                        <div>
                            <label class="block text-xs font-bold text-gray-500 mb-1">Tổng số buổi học</label>
                            <input type="number" name="total_sessions" min="0"
                                value="{{ old('total_sessions', $course->total_sessions) }}"
                                class="w-full px-4 py-2.5 bg-gray-50 border-none rounded-xl text-sm font-bold text-gray-700 focus:ring-2 focus:ring-blue-100 outline-none">
                            @error('total_sessions')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Thời hạn gói --}}
                        <div>
                            <label class="block text-xs font-bold text-gray-500 mb-1">Thời hạn gói (Ngày)</label>
                            <input type="number" name="duration_days"
                                value="{{ old('duration_days', $course->duration_days) }}"
                                class="w-full px-4 py-2.5 bg-gray-50 border-none rounded-xl text-sm font-bold text-gray-700 focus:ring-2 focus:ring-blue-100 outline-none">
                            @error('duration_days')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Thời lượng mỗi buổi --}}
                        <div>
                            <label class="block text-xs font-bold text-gray-500 mb-1">Thời lượng / buổi (Phút)</label>
                            <input type="number" name="each_time" min="0"
                                value="{{ old('each_time', $course->each_time) }}"
                                class="w-full px-4 py-2.5 bg-gray-50 border-none rounded-xl text-sm font-bold text-gray-700 focus:ring-2 focus:ring-blue-100 outline-none">
                            <p class="text-[10px] text-gray-400 mt-1">Mặc định 60 phút.</p>
                            @error('each_time')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                {{-- ẢNH BÌA --}}
                <div class="bg-white p-6 rounded-[2rem] shadow-sm border border-gray-100">
                    <h3 class="font-bold text-gray-900 mb-4">Ảnh bìa khóa học</h3>
                    <div
                        class="relative aspect-video bg-gray-100 rounded-xl overflow-hidden border-2 border-dashed border-gray-200 mb-4 group hover:border-blue-300 transition">
                        {{-- Hiển thị ảnh cũ nếu có --}}
                        <img id="holder"
                            src="{{ old('thumb', $course->thumb) ?? 'https://placehold.co/600x400?text=Upload+Image' }}"
                            class="w-full h-full object-cover">
                    </div>
                    <div class="flex gap-2">
                        <div class="relative flex-1">
                            <input id="thumbnail" name="thumb" value="{{ old('thumb', $course->thumb) }}"
                                class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-xs text-gray-500 focus:outline-none"
                                type="text" readonly placeholder="Link ảnh...">
                        </div>
                        <button type="button" id="lfm" data-input="thumbnail" data-preview="holder"
                            class="px-4 py-2 bg-blue-600 text-white rounded-xl hover:bg-blue-700 transition shadow-sm">
                            <i class="fa-regular fa-image"></i>
                        </button>
                    </div>
                    @error('thumb')
                        <p class="text-red-500 text-xs mt-2">{{ $message }}</p>
                    @enderror
                </div>

                {{-- SEO --}}
                @include('vendor.partials.seo', [
                    'title' => 'Bài viết',
                    'slug' => 'tin-tuc',
                    'meta_title' => old('meta_title', $course->meta_title),
                    'meta_desc' => old('meta_desc', $course->meta_desc),
                ])
            </div>
        </div>
    </form>



@endsection

@push('scripts')
    <script src="{{ asset('js/admin/seo-config.js') }}"></script>
    <script src="{{ asset('js/admin/helper.js') }}"></script>
    <script>
        window.laravelErrors = @json($errors->toArray());
    </script>
    <script>
        $(document).ready(function() {
            initLfmButton('lfm', 'image');
            initSeoPreview();
        });
    </script>
    {{-- Giữ nguyên script JS từ trang create --}}
    <script>
        // 1. Logic tính giá
        function pricingCalculator(initialPrice = 0, initialType = 'amount', initialDiscount = 0) {
            return {
                price: initialPrice,
                discountType: initialType,
                discountValue: initialDiscount,
                salePrice: 0,

                init() {
                    this.calculate();
                    this.$watch('price', () => this.calculate());
                    this.$watch('discountType', () => this.calculate());
                    this.$watch('discountValue', () => this.calculate());
                },

                calculate() {
                    let p = parseInt(this.price) || 0;
                    let d = parseInt(this.discountValue) || 0;

                    if (this.discountType === 'percent') {
                        if (d > 100) d = 100;
                        this.salePrice = p - (p * (d / 100));
                    } else {
                        this.salePrice = p - d;
                    }

                    if (this.salePrice < 0) this.salePrice = 0;
                },

                formatCurrency(value) {
                    return new Intl.NumberFormat('vi-VN').format(value);
                }
            }
        }

        // 2. Logic Mục tiêu khóa học (Benefits)
        function courseBenefits(oldData = []) {
            return {
                benefits: oldData.length > 0 ? oldData : [''],

                add() {
                    this.benefits.push('');
                },
                remove(index) {
                    this.benefits.splice(index, 1);
                }
            }
        }

        // 3. Logic Lộ trình đào tạo (Stages)
        function courseStages(oldData = []) {
            const defaultData = () => {
                return {
                    name: '',
                    sessions: '',
                    desc: '',
                    checklist: '',
                    description: ''
                };
            };

            return {
                stages: oldData.length > 0 ? oldData : [],
                isDeleteModalOpen: false,
                deletingIndex: null,

                add() {
                    this.stages.push(defaultData());
                },

                askToDelete(index) {
                    this.deletingIndex = index;
                    this.isDeleteModalOpen = true;
                },

                confirmDelete() {
                    if (this.deletingIndex !== null) {
                        this.stages.splice(this.deletingIndex, 1);
                    }
                    this.closeModal();
                },

                closeModal() {
                    this.isDeleteModalOpen = false;
                    this.deletingIndex = null;
                }
            }
        }
    </script>
@endpush
