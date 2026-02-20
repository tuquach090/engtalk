@extends('layouts.admin')

@section('title', 'Quản lý Tin tức')

@section('content')
    <div>

        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
            <div>
                <h2 class="text-2xl font-black text-gray-800">Tin tức & Blog</h2>
                <p class="text-gray-500 text-sm mt-1">Quản lý bài viết và nội dung website.</p>
            </div>

            @can('blogs.create')
                <div class="flex gap-3 w-full md:w-auto">
                    <a href="{{ route('admin.blogs.create') }}"
                        class="flex items-center justify-center gap-2 px-6 py-3 bg-blue-600 text-white font-bold rounded-xl shadow-xl shadow-blue-200 hover:bg-blue-700 transition active:scale-95 w-full md:w-auto">
                        <i class="fa-solid fa-pen-nib"></i>
                        <span>Viết bài mới</span>
                    </a>
                </div>
            @endcan
        </div>

        <div class="grid grid-cols-1  xl:grid-cols-4 gap-4 md:gap-6 mb-8">
            <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 flex items-center justify-between">
                <div>
                    <span class="text-xs font-bold text-gray-400 uppercase tracking-wider">Tổng bài viết</span>
                    <p class="text-2xl font-black text-gray-900 mt-1">{{ $totalBlog }}</p>
                </div>
                <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center"><i
                        class="fa-solid fa-file-lines"></i></div>
            </div>
            <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 flex items-center justify-between">
                <div>
                    <span class="text-xs font-bold text-gray-400 uppercase tracking-wider">Đang xuất bản</span>
                    <p class="text-2xl font-black text-gray-900 mt-1">{{ $totalBlogPublish }}</p>
                </div>
                <div class="w-10 h-10 rounded-xl bg-green-50 text-green-600 flex items-center justify-center"><i
                        class="fa-solid fa-check"></i></div>
            </div>
            <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 flex items-center justify-between">
                <div>
                    <span class="text-xs font-bold text-gray-400 uppercase tracking-wider">Bản nháp</span>
                    <p class="text-2xl font-black text-gray-900 mt-1">{{ $totalBlogDraft }}</p>
                </div>
                <div class="w-10 h-10 rounded-xl bg-orange-50 text-orange-600 flex items-center justify-center"><i
                        class="fa-solid fa-pen-ruler"></i></div>
            </div>
            <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 flex items-center justify-between">
                <div>
                    <span class="text-xs font-bold text-gray-400 uppercase tracking-wider">Tổng lượt xem</span>
                    <p class="text-2xl font-black text-gray-900 mt-1">{{ number_format($totalViews) }}</p>
                </div>
                <div class="w-10 h-10 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center">
                    <i class="fa-solid fa-eye"></i>
                </div>
            </div>
        </div>

        <div class="bg-white p-6 rounded-[2rem] shadow-sm border border-gray-100 mb-6">
            <form method="GET" action="{{ route('admin.blogs') }}" class="w-full">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 xl:grid-cols-9 gap-3">

                    {{-- 1. SEARCH: Chiếm 2 slot trên màn hình lớn --}}
                    <div class="sm:col-span-2 xl:col-span-2 relative">
                        <i class="fa-solid fa-magnifying-glass absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                        <input type="text" name="search" placeholder="Tìm theo tiêu đề, slug..."
                            value="{{ request('search') }}"
                            class="w-full h-11 pl-10 pr-4 bg-gray-50 border border-transparent focus:bg-white focus:border-blue-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-100 outline-none transition font-medium text-gray-700 placeholder-gray-400">
                    </div>

                    {{-- 2. CATEGORY --}}
                    <div>
                        <select name="category" onchange="this.form.submit()"
                            class="w-full h-11 px-4 bg-gray-50 border border-transparent focus:bg-white focus:border-blue-300 rounded-lg text-sm font-bold text-gray-600 outline-none focus:ring-2 focus:ring-blue-100 cursor-pointer hover:bg-gray-100 transition">
                            <option value="">Danh mục</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" @selected(request('category') == $category->id)>{{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- 3. FEATURED LEVEL --}}
                    <div>
                        <select name="featured_level" onchange="this.form.submit()"
                            class="w-full h-11 px-4 bg-gray-50 border border-transparent focus:bg-white focus:border-blue-300 rounded-lg text-sm font-bold text-gray-600 outline-none focus:ring-2 focus:ring-blue-100 cursor-pointer hover:bg-gray-100 transition">
                            <option value="">Độ nổi bật</option>
                            @foreach ($levels as $keyLevel => $level)
                                <option value="{{ $level }}" @selected(request('featured_level') == (string) $level)>
                                    {{ Str::replace('LEVEL_', '', $keyLevel) }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- 4. STATUS --}}
                    <div>
                        <select name="status" onchange="this.form.submit()"
                            class="w-full h-11 px-4 bg-gray-50 border border-transparent focus:bg-white focus:border-blue-300 rounded-lg text-sm font-bold text-gray-600 outline-none focus:ring-2 focus:ring-blue-100 cursor-pointer hover:bg-gray-100 transition">
                            <option value="">Trạng thái</option>
                            <option value="1" @selected(request('status') == '1')>Đã xuất bản</option>
                            <option value="0" @selected(request('status') === '0')>Bản nháp</option>
                            <option value="deleted" @selected(request('status') === 'deleted')>Thùng rác</option>
                        </select>
                    </div>

                    {{-- 5. DATE TYPE --}}
                    <div>
                        <select name="date_type"
                            class="w-full h-11 px-4 bg-gray-50 border border-transparent focus:bg-white focus:border-blue-300 rounded-lg text-sm font-medium text-gray-700 focus:ring-2 focus:ring-blue-100 outline-none cursor-pointer">
                            <option value="created_at" {{ request('date_type') == 'created_at' ? 'selected' : '' }}>Ngày
                                tạo
                            </option>
                            <option value="updated_at" {{ request('date_type') == 'updated_at' ? 'selected' : '' }}>Ngày
                                cập nhật</option>
                        </select>
                    </div>

                    {{-- 6. DATE FROM --}}
                    <div class="relative">
                        <span
                            class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-400 text-xs font-bold pointer-events-none">Từ</span>
                        <input type="date" name="date_from" value="{{ request('date_from') }}"
                            class="w-full h-11 pl-10 pr-2 bg-gray-50 border border-transparent focus:bg-white focus:border-blue-300 rounded-lg text-sm font-medium text-gray-600 focus:ring-2 focus:ring-blue-100 outline-none">
                    </div>

                    {{-- 7. DATE TO --}}
                    <div class="relative">
                        <span
                            class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-400 text-xs font-bold pointer-events-none">Đến</span>
                        <input type="date" name="date_to" value="{{ request('date_to') }}"
                            class="w-full h-11 pl-10 pr-2 bg-gray-50 border border-transparent focus:bg-white focus:border-blue-300 rounded-lg text-sm font-medium text-gray-600 focus:ring-2 focus:ring-blue-100 outline-none">
                    </div>

                    {{-- 8. SUBMIT BUTTON --}}
                    <div class="sm:col-span-2 lg:col-span-1 xl:col-span-1">
                        <button type="submit"
                            class="w-full h-11 bg-blue-600 text-white rounded-lg text-sm font-bold hover:bg-blue-700 transition shadow-lg shadow-blue-200 active:scale-95 flex items-center justify-center gap-2">
                            <i class="fa-solid fa-filter"></i> <span>Lọc</span>
                        </button>
                    </div>

                </div>
            </form>
        </div>

        <div class="bg-white rounded-[2rem] shadow-sm border border-gray-100 overflow-hidden">
            {{-- Desktop table --}}
            <div class="hidden xl:block overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-gray-50/50">
                        <tr class="text-gray-400 text-xs uppercase tracking-wider">
                            <th class="py-4 pl-6 font-bold w-96">Bài viết</th>
                            <th class="py-4 font-bold">Danh mục</th>
                            <th class="py-4 font-bold">Lượt xem</th>
                            <th class="py-4 font-bold">Tác giả</th>
                            <th class="py-4 font-bold">Trạng thái</th>
                            <th class="py-4 font-bold">Ngày tạo</th>
                            <th class="py-4 font-bold text-right pr-6">Hành động</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm font-medium text-gray-700 divide-y divide-gray-50">
                        @forelse ($blogs as $blog)
                            <tr class="hover:bg-gray-50 transition-colors group">
                                <td class="py-4 pl-6">
                                    <div class="flex items-center gap-4">
                                        <img src="{{ $blog->thumb ? $blog->thumb : 'https://placehold.co/150x150?text=No+Image' }}"
                                            class="w-14 h-14 rounded-xl object-cover shadow-sm">
                                        <div>
                                            <h4
                                                class="font-bold text-gray-900 line-clamp-1 group-hover:text-blue-600 transition">
                                                {{ $blog->name }}</h4>
                                            @if ($blog->featured_level == $levels['LEVEL_HOT'])
                                                <span
                                                    class="px-2 py-0.5 rounded text-[10px] font-bold bg-red-100 text-red-600 border border-red-200">HOT</span>
                                            @elseif($blog->featured_level == $levels['LEVEL_HIGHLIGHT'])
                                                <span
                                                    class="px-2 py-0.5 rounded text-[10px] font-bold bg-yellow-100 text-yellow-700 border border-yellow-200">★</span>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td class="py-4 flex flex-col gap-2">
                                    @if (!empty($blog->categories))
                                        @foreach ($blog->categories as $category)
                                            <div>
                                                <a href="{{ route('admin.categories') . "?keyword={$category->slug}" }}"
                                                    class="px-2.5 py-1 rounded-xl bg-blue-50 text-blue-600 text-xs font-bold">{{ $category->name }}</a>
                                            </div>
                                        @endforeach
                                    @endif


                                </td>
                                <td class="py-4">
                                    {{ number_format($blog->views) }}
                                </td>
                                <td class="py-4">{{ $blog->author->name }}
                                    @if (!empty($blog->editor))
                                        <p class="text-[10px] text-green-500 mt-1 italic">
                                            <i class="fa-solid fa-user-pen mr-1"></i>
                                            Updated by: {{ $blog->editor->name }}
                                        </p>
                                    @endif
                                </td>

                                <td class="py-4">
                                    <span
                                        class="px-2.5 py-1 rounded-full {{ $blog->status == 1 ? 'bg-green-50 text-green-600' : 'bg-orange-50 text-orange-600' }} text-xs font-bold flex items-center gap-1 w-fit"><span
                                            class="w-1.5 h-1.5 rounded-full {{ $blog->status == 1 ? 'bg-green-500' : 'bg-orange-500' }}"></span>
                                        {{ $blog->status == 1 ? 'Publish' : 'Draft' }}</span>
                                </td>

                                <td class="py-4 text-gray-500">{{ $blog->created_at->format('d/m/Y') }}

                                    @if ($blog->updated_at->gt($blog->created_at))
                                        <p class="text-[10px] text-blue-500 mt-1 italic">
                                            <i class="fa-solid fa-pen-to-square mr-1"></i>
                                            Updated: {{ $blog->updated_at->diffForHumans() }}
                                        </p>
                                    @endif
                                </td>
                                <td class="py-4 text-right pr-6">
                                    @include('admin.blogs.partials.actions', ['blog' => $blog])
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

            {{-- Mobile cards --}}
            <div class="xl:hidden divide-y divide-gray-100">
                @forelse ($blogs as $blog)
                    <div class="p-4 bg-white hover:bg-gray-50 transition relative group">

                        {{-- HÀNG 1: Ảnh + Tiêu đề + Slug --}}
                        <div class="flex gap-4 mb-3">
                            <img src="{{ $blog->thumb ? $blog->thumb : 'https://placehold.co/150x150?text=No+Image' }}"
                                class="w-20 h-20 rounded-xl object-cover shadow-sm flex-shrink-0 border border-gray-100">

                            <div class="flex-1 min-w-0"> {{-- min-w-0 giúp text truncate hoạt động trong flex --}}
                                <div class="flex justify-between items-start gap-2">
                                    <h4 class="font-bold text-gray-900 text-sm line-clamp-2 leading-tight">
                                        {{ $blog->name }}
                                    </h4>
                                </div>
                                @if ($blog->featured_level == 2)
                                    <span
                                        class="px-2 py-0.5 rounded text-[10px] font-bold bg-red-100 text-red-600 border border-red-200">HOT</span>
                                @elseif($blog->featured_level > 0)
                                    <span
                                        class="px-2 py-0.5 rounded text-[10px] font-bold bg-yellow-100 text-yellow-700 border border-yellow-200">★</span>
                                @endif

                                {{-- Badges: Category + Featured Level --}}
                                <div class="flex flex-wrap gap-1.5 mt-2">

                                    @if (!empty($blog->categories))
                                        @foreach ($blog->categories as $category)
                                            <span
                                                class="px-2 py-0.5 rounded text-[10px] font-bold bg-blue-50 text-blue-600 border border-blue-100">
                                                {{ $category->name }}
                                            </span>
                                        @endforeach
                                    @endif


                                </div>
                            </div>
                        </div>

                        {{-- HÀNG 2: Thông tin Meta (Tác giả, Ngày, Editor) --}}
                        <div
                            class="flex items-center justify-between text-xs text-gray-500 bg-gray-50/50 p-2 rounded-xl border border-gray-100 mb-3">
                            <div class="flex flex-col gap-0.5">
                                <span class="flex items-center gap-1.5">
                                    <i class="fa-solid fa-user text-gray-400 text-[10px]"></i>
                                    <span class="font-medium text-gray-700">{{ $blog->author->name }}</span>
                                </span>
                                <span class="text-[10px] text-gray-400">{{ $blog->created_at->format('d/m/Y') }}</span>
                            </div>

                            @if (!empty($blog->editor) && $blog->updated_at->gt($blog->created_at))
                                <div class="text-right flex flex-col gap-0.5">
                                    <span class="flex items-center justify-end gap-1.5 text-blue-600 italic">
                                        <i class="fa-solid fa-user-pen text-[10px]"></i>
                                        <span>{{ $blog->editor->name }}</span>
                                    </span>
                                    <span
                                        class="text-[10px] text-blue-400">{{ $blog->updated_at->diffForHumans() }}</span>
                                </div>
                            @endif
                        </div>

                        {{-- HÀNG 3: Trạng thái + Nút hành động --}}
                        <div class="flex items-center justify-between pt-1">
                            {{-- Status Badge --}}
                            <span
                                class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full {{ $blog->status == 1 ? 'bg-green-50 text-green-700 border-green-200' : 'bg-orange-50 text-orange-700 border-orange-200' }} text-[10px] font-bold border">
                                <span
                                    class="w-1.5 h-1.5 rounded-full {{ $blog->status == 1 ? 'bg-green-500' : 'bg-orange-500' }}"></span>
                                {{ $blog->status == 1 ? 'Published' : 'Draft' }}
                            </span>

                            {{-- Action Buttons --}}
                            @include('admin.blogs.partials.actions', ['blog' => $blog])
                        </div>
                    </div>
                @empty
                    <div class="p-8 text-center text-gray-500 flex flex-col items-center justify-center">
                        <i class="fa-regular fa-folder-open text-4xl text-gray-300 mb-3"></i>
                        <p>Chưa có dữ liệu nào.</p>
                    </div>
                @endforelse
            </div>

            {!! $pagination !!}

        </div>
    </div>
@endsection
