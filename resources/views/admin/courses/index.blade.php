@extends('layouts.admin')

@section('title', 'Quản lý Khóa học')

@section('content')
    <div class="space-y-8">

        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <h2 class="text-3xl font-black text-gray-800 tracking-tight">Danh sách Khóa học</h2>
                <p class="text-gray-500 mt-1">Quản lý toàn bộ các gói dịch vụ đào tạo 1-1.</p>
            </div>

            @can('courses.create')
                <div class="flex gap-3">
                    <a href="{{ route('admin.courses.create') }}"
                        class="flex items-center gap-2 px-6 py-3 bg-blue-600 text-white font-bold rounded-2xl shadow-lg shadow-blue-200 hover:bg-blue-700 transition transform active:scale-95">
                        <i class="fa-solid fa-plus"></i>
                        <span>Tạo khóa học</span>
                    </a>
                </div>
            @endcan
        </div>

        <div class="bg-white p-2 rounded-[1.5rem] shadow-sm border border-gray-100 ">
            <form action="" method="GET" class="flex flex-col md:flex-row gap-2">
                <div class="flex-1 relative">
                    <i class="fa-solid fa-magnifying-glass absolute left-5 top-1/2 -translate-y-1/2 text-gray-400"></i>
                    <input type="text" name="q" value="{{ request('q') }}" onchange="this.form.submit()"
                        placeholder="Tìm kiếm theo tên khóa học..."
                        class="w-full pl-12 pr-4 py-3 bg-gray-50/50 border-none rounded-2xl text-sm font-bold focus:ring-2 focus:ring-blue-100 outline-none transition placeholder-gray-400 text-gray-700">
                </div>

                <div class="flex gap-2 overflow-x-auto p-1 md:p-0">
                    <select name="category" onchange="this.form.submit()"
                        class="px-5 py-3 bg-gray-50/50 border-none rounded-2xl text-xs font-bold text-gray-600 outline-none focus:ring-2 focus:ring-blue-100 cursor-pointer min-w-[150px]">
                        <option value="">Tất cả danh mục</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->slug }}" @selected(request('category') == $category->slug)>
                                {{ Str::upper($category->name) }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="flex gap-2 overflow-x-auto p-1 md:p-0">
                    <select name="status" onchange="this.form.submit()"
                        class="px-5 py-3 bg-gray-50/50 border-none rounded-2xl text-xs font-bold text-gray-600 outline-none focus:ring-2 focus:ring-blue-100 cursor-pointer min-w-[150px]">
                        <option value="">Tất cả trạng thái</option>
                        <option value="1" @selected(request('status') == '1')>Công khai (Published)
                        </option>
                        <option value="0" @selected(request('status') == '0')>Bản nháp (Draft)
                        </option>
                        <option value="deleted" @selected(request('status') == 'deleted')>Thùng rác
                        </option>
                    </select>
                </div>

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

            </form>

        </div>

        @if ($courses->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                @foreach ($courses as $course)
                    <div
                        class="h-full rounded-[1.5rem] shadow-sm hover:shadow-xl hover:-translate-y-1 transition duration-300 group bg-white">

                        <div
                            class="rounded-[1.5rem] border border-gray-100 flex flex-col h-full overflow-hidden relative transform-gpu [mask-image:radial-gradient(white,black)]">

                            {{-- Phần hình ảnh --}}
                            <div class="relative h-48 bg-gray-100 overflow-hidden">
                                <img src="{{ $course->thumb ?? 'https://placehold.co/600x400?text=No+Image' }}"
                                    alt="{{ $course->name }}"
                                    class="w-full h-full object-cover group-hover:scale-110 transition duration-700 backface-hidden">
                                <div class="absolute top-3 left-3 flex flex-col gap-1">
                                    @switch($course->featured_level)
                                        {{-- Case HOT (2) --}}
                                        @case($levels['LEVEL_HOT'])
                                            <span
                                                class="px-2.5 py-1 rounded-lg bg-red-600/90 backdrop-blur text-[10px] font-black uppercase text-white shadow-sm border border-red-500 animate-pulse">
                                                <i class="fa-solid fa-fire mr-1"></i> HOT
                                            </span>
                                        @break

                                        {{-- Case NEW (1) --}}
                                        @case($levels['LEVEL_NEW'])
                                            <span
                                                class="px-2.5 py-1 rounded-lg bg-blue-600/90 backdrop-blur text-[10px] font-black uppercase text-white shadow-sm border border-blue-500">
                                                <i class="fa-solid fa-thumbs-up mr-1"></i> New
                                            </span>
                                        @break
                                    @endswitch
                                </div>
                                <div class="absolute top-3 right-3">
                                    @if ($course->status == 1)
                                        <span
                                            class="px-2.5 py-1 rounded-lg bg-white/90 backdrop-blur text-[10px] font-black uppercase text-green-600 shadow-sm border border-green-100">
                                            <i class="fa-solid fa-circle text-[6px] mr-1 align-middle"></i> Published
                                        </span>
                                    @else
                                        <span
                                            class="px-2.5 py-1 rounded-lg bg-gray-800/90 backdrop-blur text-[10px] font-black uppercase text-white shadow-sm border border-gray-700">
                                            <i class="fa-solid fa-pencil text-[8px] mr-1 align-middle"></i> Draft
                                        </span>
                                    @endif
                                </div>

                                @if ($course->categories->first())
                                    <div class="absolute bottom-3 left-3">
                                        <span
                                            class="px-2.5 py-1 rounded-lg bg-blue-600/90 backdrop-blur text-[10px] font-bold text-white shadow-sm">
                                            {{ Str::upper($course->categories->first()->name) }}
                                        </span>
                                    </div>
                                @endif
                            </div>

                            {{-- Phần nội dung --}}
                            <div class="p-5 flex-1 flex flex-col bg-white">
                                <h3
                                    class="font-bold text-gray-900 text-lg mb-2 line-clamp-2 leading-tight group-hover:text-blue-600 transition">
                                    <a href="{{ route('admin.courses.edit', $course->id) }}">
                                        {{ $course->name }}
                                    </a>
                                </h3>

                                <p class="text-xs text-gray-500 mb-4 line-clamp-2 leading-relaxed">
                                    {{ $course->desc ?? 'Chưa có mô tả ngắn...' }}
                                </p>

                                <div class="grid grid-cols-2 gap-2 mb-4">
                                    <div class="bg-gray-50 rounded-xl p-2 flex items-center gap-2 border border-gray-100">
                                        <div
                                            class="w-7 h-7 rounded-lg bg-blue-100 text-blue-600 flex items-center justify-center text-xs">
                                            <i class="fa-regular fa-calendar-days"></i>
                                        </div>
                                        <div class="flex flex-col">
                                            <span class="text-[10px] text-gray-400 font-bold uppercase">Thời hạn</span>
                                            <span class="text-xs font-bold text-gray-800">{{ $course->duration_days }}
                                                ngày</span>
                                        </div>
                                    </div>

                                    <div class="bg-gray-50 rounded-xl p-2 flex items-center gap-2 border border-gray-100">
                                        <div
                                            class="w-7 h-7 rounded-lg bg-orange-100 text-orange-600 flex items-center justify-center text-xs">
                                            <i class="fa-solid fa-layer-group"></i>
                                        </div>
                                        <div class="flex flex-col">
                                            <span class="text-[10px] text-gray-400 font-bold uppercase">Lộ trình</span>
                                            <span
                                                class="text-xs font-bold text-gray-800">{{ $course->total_sessions ?? 0 }}
                                                buổi</span>
                                        </div>
                                    </div>

                                    <div
                                        class="col-span-2 bg-gray-50 rounded-xl p-2 flex items-center gap-2 border border-gray-100">
                                        <div
                                            class="w-7 h-7 rounded-lg bg-purple-100 text-purple-600 flex items-center justify-center text-xs">
                                            <i class="fa-regular fa-clock"></i>
                                        </div>
                                        <div class="flex flex-col">
                                            <span class="text-[10px] text-gray-400 font-bold uppercase">Thời lượng
                                                học</span>
                                            <span class="text-xs font-bold text-gray-800">{{ $course->each_time }} phút /
                                                buổi</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="mb-4 pt-3 border-t border-gray-50 flex flex-col gap-2">

                                    {{-- Dòng 1: Ngày tạo & Người tạo --}}
                                    <div class="flex items-center justify-between group/meta">
                                        <div class="flex items-center gap-2 text-gray-500">
                                            <div
                                                class="w-5 h-5 rounded-full bg-green-50 text-green-600 flex items-center justify-center text-[10px]">
                                                <i class="fa-solid fa-plus"></i>
                                            </div>
                                            <div class="flex flex-col">

                                                <span
                                                    class="text-[10px] font-bold text-gray-600">{{ $course->created_at->format('d/m/Y') }}</span>
                                            </div>
                                        </div>

                                        <div class="flex items-center gap-1.5 pl-2 max-w-[45%]">
                                            <span class="text-[10px] font-bold text-gray-700 truncate"
                                                title="{{ $course->author->name ?? 'N/A' }}">
                                                {{ $course->author->name ?? 'Admin' }}
                                            </span>
                                            <i class="fa-regular fa-circle-user text-gray-400 text-xs"></i>
                                        </div>
                                    </div>

                                    {{-- Dòng 2: Ngày update & Người update --}}
                                    @if ($course->updated_at->ne($course->created_at))
                                        <div class="flex items-center justify-between group/meta">
                                            <div class="flex items-center gap-2 text-gray-500">
                                                <div
                                                    class="w-5 h-5 rounded-full bg-orange-50 text-orange-600 flex items-center justify-center text-[10px]">
                                                    <i class="fa-solid fa-pen-to-square"></i>
                                                </div>
                                                <div class="flex flex-col">

                                                    <span
                                                        class="text-[10px] font-bold text-gray-600">{{ $course->updated_at->diffForHumans() }}</span>
                                                </div>
                                            </div>

                                            <div class="flex items-center gap-1.5 pl-2 max-w-[45%]">
                                                <span class="text-[10px] font-bold text-gray-700 truncate"
                                                    title="{{ $course->editor->name ?? 'N/A' }}">
                                                    {{ $course->editor->name ?? 'Admin' }}
                                                </span>
                                                <i class="fa-regular fa-circle-user text-gray-400 text-xs"></i>
                                            </div>
                                        </div>
                                    @endif

                                </div>
                                <div class="mt-auto pt-4 border-t border-gray-100 flex items-end justify-between">
                                    <div>
                                        @if ($course->sale_price < $course->price && $course->sale_price > 0)
                                            <div class="flex items-center gap-2 mb-0.5">
                                                <span
                                                    class="text-xs text-gray-400 line-through decoration-gray-300">{{ number_format($course->price) }}đ</span>
                                                <span
                                                    class="text-[10px] font-bold text-red-500 bg-red-50 px-1.5 py-0.5 rounded">
                                                    -{{ round((($course->price - $course->sale_price) / $course->price) * 100) }}%
                                                </span>
                                            </div>
                                            <p class="text-lg font-black text-blue-600">
                                                {{ number_format($course->sale_price) }}<span
                                                    class="text-xs font-bold align-top">đ</span></p>
                                        @else
                                            <p class="text-xs text-gray-400 mb-0.5">Học phí</p>
                                            <p class="text-lg font-black text-gray-900">
                                                {{ number_format($course->price) }}<span
                                                    class="text-xs font-bold align-top">đ</span></p>
                                        @endif
                                    </div>

                                    @include('admin.courses.partials.actions', ['course' => $course])
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-8">
                {{ $courses->withQueryString()->links() }}
            </div>
        @else
            <div
                class="flex flex-col items-center justify-center py-20 bg-white rounded-[2rem] border-2 border-dashed border-gray-200">
                <div class="w-20 h-20 bg-gray-50 rounded-full flex items-center justify-center mb-4">
                    <i class="fa-solid fa-box-open text-3xl text-gray-300"></i>
                </div>
                <h3 class="text-lg font-bold text-gray-900">Không có khóa học nào</h3>
                <p class="text-gray-500 text-sm mt-1 mb-6">==================================</p>

            </div>
        @endif

    </div>
@endsection
