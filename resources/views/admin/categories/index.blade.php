@extends('layouts.admin')

@section('title', 'Quản lý danh mục')

@section('content')
    <div x-data="categoryManager()" x-init="@include('layouts.partials.alpine.form-init', [
        'storeRoute' => 'admin.categories.store',
        'updateRoute' => 'admin.categories.update',
        'fields' => ['id', 'name', 'type', 'slug'],
    ])">


        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
            <div>
                <h2 class="text-2xl font-black text-gray-800">Danh mục hệ thống</h2>
                <p class="text-gray-500 text-sm mt-1">Phân loại và tổ chức nội dung (Bài viết, Khóa học) để tối ưu trải
                    nghiệm tìm kiếm.</p>
            </div>

            @can('categories.create')
                <button @click="openModal('create', '{{ route('admin.categories.store') }}')"
                    class="px-5 py-2.5 bg-blue-600 text-white font-bold rounded-xl shadow-lg shadow-blue-200 hover:bg-blue-700 transition active:scale-95 flex items-center gap-2">
                    <i class="fa-solid fa-plus"></i> Thêm danh mục
                </button>
            @endcan
        </div>
        <div class="bg-white p-4 rounded-[1.5rem] shadow-sm border border-gray-100 mb-6">
            <form action="{{ route('admin.categories') }}" method="GET">

                <div class="grid grid-cols-1 xl:grid-cols-12 gap-3">

                    <div class="xl:col-span-3">
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-400">
                                <i class="fa-solid fa-magnifying-glass"></i>
                            </span>
                            <input type="text" name="keyword" value="{{ request('keyword') }}"
                                class="w-full pl-10 pr-4 py-2.5 bg-gray-50 border-none rounded-xl text-sm font-medium focus:ring-2 focus:ring-blue-100 outline-none"
                                placeholder="Tên danh mục...">
                        </div>
                    </div>
                    <div class="xl:col-span-2">
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-400">
                                <i class="fa-solid fa-filter text-xs"></i>
                            </span>
                            <select name="type" onchange="this.form.submit()"
                                class="w-full pl-9 pr-4 py-2.5 bg-gray-50 border-none rounded-xl text-sm font-bold text-gray-700 focus:ring-2 focus:ring-blue-100 outline-none cursor-pointer appearance-none">
                                <option value="">Tất cả loại</option>
                                @foreach ($catType as $type)
                                    <option value="{{ $type }}" {{ request('type') == $type ? 'selected' : '' }}>
                                        {{ Str::upper($type) }}
                                    </option>
                                @endforeach
                                <option value="deleted" {{ request('type') == 'deleted' ? 'selected' : '' }}>Đã xóa</option>
                            </select>
                            <span
                                class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none text-gray-400">
                                <i class="fa-solid fa-chevron-down text-xs"></i>
                            </span>
                        </div>
                    </div>
                    <div class="xl:col-span-2">
                        <select name="date_type"
                            class="w-full px-4 py-2.5 bg-gray-50 border-none rounded-xl text-sm font-medium text-gray-700 focus:ring-2 focus:ring-blue-100 outline-none cursor-pointer">
                            <option value="created_at" {{ request('date_type') == 'created_at' ? 'selected' : '' }}>Ngày tạo
                            </option>
                            <option value="updated_at" {{ request('date_type') == 'updated_at' ? 'selected' : '' }}>Ngày cập
                                nhật</option>
                        </select>
                    </div>

                    <div class="xl:col-span-2">
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-400 text-xs">Từ</span>
                            <input type="date" name="date_from" value="{{ request('date_from') }}"
                                class="w-full pl-8 pr-2 py-2.5 bg-gray-50 border-none rounded-xl text-sm font-medium text-gray-600 focus:ring-2 focus:ring-blue-100 outline-none">
                        </div>
                    </div>

                    <div class="xl:col-span-2">
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-400 text-xs">Đến</span>
                            <input type="date" name="date_to" value="{{ request('date_to') }}"
                                class="w-full pl-9 pr-2 py-2.5 bg-gray-50 border-none rounded-xl text-sm font-medium text-gray-600 focus:ring-2 focus:ring-blue-100 outline-none">
                        </div>
                    </div>

                    <div class="xl:col-span-1">
                        <button type="submit"
                            class="w-full h-full px-4 py-2.5 bg-gray-800 text-white font-bold rounded-xl hover:bg-gray-900 transition flex items-center justify-center">
                            <i class="fa-solid fa-filter md:hidden mr-2"></i> Lọc
                        </button>
                    </div>
                </div>
            </form>
        </div>

        <div class="bg-white rounded-[2rem] shadow-sm border border-gray-100 overflow-hidden">

            <div class="hidden xl:block overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr
                            class="bg-gray-50/50 border-b border-gray-100 text-xs uppercase text-gray-400 font-bold tracking-wider">
                            <th class="px-6 py-4 w-16">ID</th>
                            <th class="px-6 py-4">Tên danh mục</th>
                            <th class="px-6 py-4">Đường dẫn (Slug)</th>
                            <th class="px-6 py-4 text-center">Loại</th>
                            <th class="px-6 py-4 text-center">Số lượng</th>
                            <th class="px-6 py-4 text-right">Hành động</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @forelse($categories as $cat)
                            <tr class="hover:bg-gray-50/80 transition group">
                                <td class="px-6 py-4 text-sm font-bold text-gray-400">#{{ $cat->id }}</td>
                                <td class="px-6 py-4">
                                    <span class="block text-sm font-bold text-gray-800">{{ $cat->name }}</span>
                                    <span class="text-xs text-gray-400">Ngày tạo:
                                        {{ $cat->created_at->format('d/m/Y') }}</span>
                                    @if ($cat->updated_at->gt($cat->created_at))
                                        <span class="block text-[10px] text-blue-400 mt-1 italic">
                                            <i class="fa-solid fa-pen-to-square mr-0.5"></i>
                                            Cập nhật: {{ $cat->updated_at->diffForHumans() }}
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4">
                                    <span
                                        class="text-xs font-mono text-gray-500 bg-gray-100 px-2 py-1 rounded select-all">{{ Str::limit($cat->slug, 20) }}</span>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <span
                                        class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-orange-50 text-orange-600 border-orange-100' }}">
                                        <i class="fa-solid fa-tag"></i>
                                        {{ Str::upper($cat->type) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-center text-sm font-medium text-gray-600">
                                    {{ $cat->total_items }} Mục
                                </td>
                                <td class="px-6 py-4 text-right">
                                    @include('admin.categories.partials.actions', ['cat' => $cat])
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-12 text-center text-gray-500">
                                    Chưa có dữ liệu.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="xl:hidden grid grid-cols-1 gap-4 p-4">
                @forelse($categories as $cat)
                    <div class="bg-white border border-gray-100 rounded-2xl p-4 shadow-sm relative">
                        <div class="absolute top-4 right-4">
                            <span
                                class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-[10px] font-bold uppercase tracking-wide bg-orange-50 text-orange-600 border border-orange-100' }}">
                                <i class="fa-solid fa-tag"></i>
                                {{ $cat->type }}
                            </span>
                        </div>

                        <div class="pr-20 mb-3">
                            <span class="text-xs font-bold text-gray-400 block mb-0.5">#{{ $cat->id }}</span>
                            <h3 class="text-base font-bold text-gray-900 line-clamp-1">{{ $cat->name }}</h3>
                            <p class="text-xs text-gray-400 mt-1">
                                <i class="fa-regular fa-clock mr-1"></i> {{ $cat->created_at->format('d/m/Y') }}
                            </p>
                            @if ($cat->updated_at->gt($cat->created_at))
                                <p class="text-[10px] text-blue-500 mt-1 italic">
                                    <i class="fa-solid fa-pen-to-square mr-1"></i>
                                    Cập nhật: {{ $cat->updated_at->diffForHumans() }}
                                </p>
                            @endif
                        </div>

                        <div class="flex items-center justify-between text-xs text-gray-500 bg-gray-50 rounded-xl p-3 mb-4">
                            <div class="truncate max-w-[60%] font-mono select-all">
                                {{ $cat->slug }}
                            </div>
                            <div class="font-bold whitespace-nowrap">
                                {{ ($cat->type == 'blog' ? $cat->blogs_count : $cat->courses_count) ?? 0 }} mục
                            </div>
                        </div>

                        @include('admin.categories.partials.actions', ['cat' => $cat])
                    </div>
                @empty
                    <div class="text-center py-10">
                        <div class="w-12 h-12 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-3">
                            <i class="fa-solid fa-magnifying-glass text-gray-300"></i>
                        </div>
                        <p class="text-sm text-gray-500">Không tìm thấy dữ liệu</p>
                    </div>
                @endforelse
            </div>

            {!! $categories !!}
        </div>

        <div x-show="isModalOpen" class="fixed inset-0 z-50" x-cloak>
            {{-- Backdrop --}}
            <div class="absolute inset-0 bg-gray-900/60 backdrop-blur-sm transition-opacity" @click="closeModal()"
                x-show="isModalOpen" x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100"
                x-transition:leave-end="opacity-0">
            </div>

            {{-- Dialog --}}
            <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 bg-white w-full max-w-md rounded-[2rem] p-8 shadow-2xl transform transition-all"
                x-show="isModalOpen" x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0 scale-95 md:translate-y-10"
                x-transition:enter-end="opacity-100 scale-100 md:translate-y-0"
                x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 scale-100"
                x-transition:leave-end="opacity-0 scale-95 md:translate-y-10">

                <div class="flex justify-between items-center mb-6">
                    <h3 x-text="modalMode === 'create' ? 'Thêm danh mục mới' : 'Cập nhật danh mục'"
                        class="font-black text-gray-900 text-xl"></h3>
                    <button @click="closeModal()"
                        class="w-8 h-8 rounded-full bg-gray-50 text-gray-400 hover:bg-gray-100 hover:text-gray-600 flex items-center justify-center transition">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </div>

                {{-- Form bind action động --}}
                <form :action="formAction" method="POST">
                    @csrf
                    {{-- Method Spoofing cho Edit --}}
                    <template x-if="modalMode === 'edit'">
                        <input type="hidden" name="_method" value="PUT">
                    </template>

                    <input type="hidden" name="id" x-model="formData.id">

                    <div class="space-y-5">
                        {{-- Tên danh mục --}}
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Tên danh mục <span
                                    class="text-red-500">*</span></label>
                            {{-- Thêm @input để khi gõ tên -> tự động cập nhật slug --}}
                            <input type="text" name="name" x-model="formData.name"
                                @input="formData.slug = generateSlug($el.value)"
                                class="w-full px-5 py-3 bg-gray-50 border border-gray-100 rounded-xl focus:ring-2 focus:ring-blue-100 outline-none font-bold text-gray-800 placeholder-gray-400 @error('name') border-red-500 bg-red-50 @enderror"
                                placeholder="Nhập tên danh mục...">
                            @error('name')
                                <p class="text-red-500 text-xs mt-1 italic message-error">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Slug & Preview (MỚI THÊM) --}}
                        <div class="mt-5">
                            <label class="block text-sm font-bold text-gray-700 mb-2">Đường dẫn (Slug) <span
                                    class="text-red-500">*</span></label>

                            {{-- Input Slug --}}
                            <input type="text" name="slug" x-model="formData.slug"
                                class="w-full px-5 py-3 bg-gray-50 border border-gray-100 rounded-xl focus:ring-2 focus:ring-blue-100 outline-none font-medium text-gray-600 placeholder-gray-400 @error('slug') border-red-500 bg-red-50 @enderror"
                                placeholder="ten-danh-muc">

                            @error('slug')
                                <p class="text-red-500 text-xs mt-1 italic message-error">{{ $message }}</p>
                            @enderror
                        </div>


                        {{-- Loại danh mục --}}
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Loại danh mục</label>
                            <div class="grid grid-cols-2 gap-3">
                                {{-- Radio Blog --}}
                                @foreach ($catType as $type)
                                    <label class="cursor-pointer">
                                        <input type="radio" name="type" x-model="formData.type"
                                            value="{{ $type }}" class="peer sr-only">
                                        <div
                                            class="p-3 rounded-xl border border-gray-200 text-center peer-checked:border-purple-500 peer-checked:bg-purple-50 peer-checked:text-purple-700 transition hover:bg-gray-50">
                                            <span class="text-sm font-bold">
                                                {{ Str::upper($type) }}</span>
                                        </div>
                                    </label>
                                @endforeach

                            </div>

                            @error('type')
                                <p class="text-red-500 text-xs mt-1 italic message-error">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="mt-8">
                        <button type="submit"
                            class="w-full py-3.5 bg-blue-600 text-white font-bold rounded-xl shadow-lg shadow-blue-200 hover:bg-blue-700 transition active:scale-95">
                            <span x-text="modalMode === 'create' ? 'Lưu danh mục' : 'Cập nhật'"></span>
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </div>
@endsection

@push('scripts')
    <script refer src="{{ asset('js/admin/common.js') }}"></script>
    <script>
        function categoryManager() {
            let dataInputForm = {
                id: "",
                name: "",
                slug: "",
                type: '',
            }

            const instance = commonManager(dataInputForm);
            instance.generateSlug = function(str) {
                if (!str) return '';
                return str.toLowerCase()
                    .normalize('NFD')
                    .replace(/[\u0300-\u036f]/g, '') // Xóa các dấu
                    .replace(/[đĐ]/g, 'd') // Xử lý chữ đ/Đ
                    .replace(/([^0-9a-z-\s])/g, '') // Xóa ký tự đặc biệt
                    .replace(/(\s+)/g, '-') // Thay khoảng trắng bằng dấu gạch ngang
                    .replace(/^-+|-+$/g, ''); // Xóa gạch ngang ở đầu và cuối
            }

            return instance;
        }
    </script>
@endpush
