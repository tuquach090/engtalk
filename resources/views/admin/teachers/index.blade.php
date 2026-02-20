@extends('layouts.admin')

@section('title', 'Quản lý Giáo viên')

@section('content')
    <div>
        <!-- Header Actions -->
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
            <div>
                <h2 class="text-2xl font-black text-gray-800">Đội ngũ Giáo viên</h2>
                <p class="text-gray-500 text-sm mt-1">Quản lý hồ sơ, lịch dạy và đánh giá hiệu suất giảng viên.</p>
            </div>

            <!-- Nút thêm giáo viên -->
            @can('teachers.create')
                <a href="{{ route('admin.teachers.create') }}"
                    class="flex items-center justify-center gap-2 px-6 py-3 bg-blue-600 text-white font-bold rounded-xl shadow-xl shadow-blue-200 hover:bg-blue-700 transition active:scale-95 w-full md:w-auto">
                    <i class="fa-solid fa-user-plus"></i>
                    <span>Thêm giáo viên</span>
                </a>
            @endcan
        </div>

        <!-- Stats Overview -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 md:gap-6 mb-8">
            <!-- Stat 1 -->
            <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 flex items-center justify-between">
                <div>
                    <span class="text-xs font-bold text-gray-400 uppercase tracking-wider">Tổng giáo viên</span>
                    <p class="text-2xl font-black text-gray-900 mt-1">{{ $totalTeachers }}</p>
                </div>
                <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center"><i
                        class="fa-solid fa-chalkboard-user"></i></div>
            </div>
            <!-- Stat 2 -->
            <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 flex items-center justify-between">
                <div>
                    <span class="text-xs font-bold text-gray-400 uppercase tracking-wider">Đang hoạt động</span>
                    <p class="text-2xl font-black text-gray-900 mt-1">{{ $activeTeachers }}</p>
                </div>
                <div class="w-10 h-10 rounded-xl bg-green-50 text-green-600 flex items-center justify-center"><i
                        class="fa-solid fa-user-check"></i></div>
            </div>
            <!-- Stat 3 (Placeholder) -->
            <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 flex items-center justify-between">
                <div>
                    <span class="text-xs font-bold text-gray-400 uppercase tracking-wider">Lớp đang dạy</span>
                    <p class="text-2xl font-black text-gray-900 mt-1">--</p>
                </div>
                <div class="w-10 h-10 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center"><i
                        class="fa-solid fa-graduation-cap"></i></div>
            </div>
            <!-- Stat 4 (Placeholder) -->
            <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 flex items-center justify-between">
                <div>
                    <span class="text-xs font-bold text-gray-400 uppercase tracking-wider">Đánh giá TB</span>
                    <p class="text-2xl font-black text-gray-900 mt-1">--<span
                            class="text-sm text-gray-400 font-normal">/5</span></p>
                </div>
                <div class="w-10 h-10 rounded-xl bg-yellow-50 text-yellow-500 flex items-center justify-center"><i
                        class="fa-solid fa-star"></i></div>
            </div>
        </div>

        <!-- Filters Toolbar -->
        <div class="bg-white p-6 rounded-[2rem] shadow-sm border border-gray-100 mb-6">
            <form method="GET" action="{{ route('admin.teachers') }}" class="w-full">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 xl:grid-cols-9 gap-3">

                    {{-- 1. SEARCH --}}
                    <div class="sm:col-span-2 xl:col-span-2 relative">
                        <i class="fa-solid fa-magnifying-glass absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                        <input type="text" name="keyword" placeholder="Tìm tên, email..."
                            value="{{ request('keyword') }}"
                            class="w-full h-11 pl-10 pr-4 bg-gray-50 border border-transparent focus:bg-white focus:border-blue-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-100 outline-none transition font-medium text-gray-700 placeholder-gray-400">
                    </div>

                    {{-- 2. CATEGORY --}}
                    <div class="xl:col-span-2">
                        <select name="category" onchange="this.form.submit()"
                            class="w-full h-11 px-4 bg-gray-50 border border-transparent focus:bg-white focus:border-blue-300 rounded-lg text-sm font-bold text-gray-600 outline-none focus:ring-2 focus:ring-blue-100 cursor-pointer hover:bg-gray-100 transition">
                            <option value="">Tất cả chuyên môn</option>
                            @foreach ($categories as $cat)
                                <option value="{{ $cat->id }}" @selected(request('category') == $cat->id)>{{ $cat->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- 3. STATUS --}}
                    <div>
                        <select name="status" onchange="this.form.submit()"
                            class="w-full h-11 px-4 bg-gray-50 border border-transparent focus:bg-white focus:border-blue-300 rounded-lg text-sm font-bold text-gray-600 outline-none focus:ring-2 focus:ring-blue-100 cursor-pointer hover:bg-gray-100 transition">
                            <option value="">Trạng thái</option>
                            <option value="active" @selected(request('status') == 'active')>Hoạt động</option>
                            <option value="inactive" @selected(request('status') == 'inactive')>Tạm nghỉ</option>
                            <option value="deleted" @selected(request('status') == 'deleted')>Đã xóa</option>
                        </select>
                    </div>

                    {{-- 4. DATE FILTER --}}
                    <div class="relative xl:col-span-2 flex gap-2">
                        <div class="relative flex-1">
                            <span
                                class="absolute inset-y-0 left-0 flex items-center pl-2 text-gray-400 text-[10px] font-bold pointer-events-none uppercase">Từ</span>
                            <input type="date" name="date_from" value="{{ request('date_from') }}"
                                class="w-full h-11 pl-8 pr-2 bg-gray-50 border border-transparent focus:bg-white focus:border-blue-300 rounded-lg text-sm font-medium text-gray-600 focus:ring-2 focus:ring-blue-100 outline-none">
                        </div>
                        <div class="relative flex-1">
                            <span
                                class="absolute inset-y-0 left-0 flex items-center pl-2 text-gray-400 text-[10px] font-bold pointer-events-none uppercase">Đến</span>
                            <input type="date" name="date_to" value="{{ request('date_to') }}"
                                class="w-full h-11 pl-8 pr-2 bg-gray-50 border border-transparent focus:bg-white focus:border-blue-300 rounded-lg text-sm font-medium text-gray-600 focus:ring-2 focus:ring-blue-100 outline-none">
                        </div>
                    </div>

                    {{-- 5. SUBMIT BUTTON --}}
                    <div class="sm:col-span-2 lg:col-span-1 xl:col-span-2">
                        <button type="submit"
                            class="w-full h-11 bg-blue-600 text-white rounded-lg text-sm font-bold hover:bg-blue-700 transition shadow-lg shadow-blue-200 active:scale-95 flex items-center justify-center gap-2">
                            <i class="fa-solid fa-filter"></i> <span>Lọc</span>
                        </button>
                    </div>

                </div>
            </form>
        </div>

        <!-- Teachers Grid (Card View) -->
        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6 mb-8">
            @forelse ($teachers as $teacher)
                <div
                    class="bg-white rounded-[2rem] p-6 shadow-sm border border-gray-100 hover:shadow-md transition group relative">

                    {{-- Header: Avatar + Info --}}
                    <div class="flex items-start justify-between mb-4">
                        <div class="flex items-center gap-4">
                            <img src="{{ $teacher->avatar_url }}"
                                class="w-16 h-16 rounded-2xl object-cover shadow-sm border border-gray-100">
                            <div>
                                <h4
                                    class="font-bold text-lg text-gray-900 line-clamp-1 group-hover:text-blue-600 transition">
                                    {{ $teacher->name }}
                                </h4>
                                <p class="text-xs text-gray-500 font-mono mb-1">{{ $teacher->email }}</p>

                                {{-- Status Badge --}}
                                @if ($teacher->is_active)
                                    <span
                                        class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-full bg-green-50 text-green-700 text-[10px] font-bold border border-green-100">
                                        <i class="fa-solid fa-circle-check"></i>Active
                                    </span>
                                @else
                                    <span
                                        class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-full bg-red-50 text-red-700 text-[10px] font-bold border border-red-100">
                                        <i class="fa-solid fa-lock"></i>Inactive
                                    </span>
                                @endif

                                @if ($teacher->profile->is_hot)
                                    <span
                                        class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-full bg-red-50 text-red-700 text-[10px] font-bold border border-red-100">
                                        <i class="fa-solid fa-fire animate-pulse"></i> HOT
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>

                    {{-- Categories / Job Titles --}}
                    <div class="mb-4 space-y-2">
                        @if ($teacher->categories->isNotEmpty())
                            <div class="flex flex-wrap gap-1">
                                @foreach ($teacher->categories as $cat)
                                    <span
                                        class="px-2 py-1 rounded-lg bg-blue-50 text-blue-600 text-xs font-bold border border-blue-100">
                                        {{ $cat->name }}
                                    </span>
                                @endforeach
                            </div>
                        @endif

                        @if (isset($teacher->profile->job_titles) && is_array($teacher->profile->job_titles))
                            <div class="flex flex-wrap gap-1">
                                @foreach ($teacher->profile->job_titles as $title)
                                    <span
                                        class="text-xs text-gray-500 bg-gray-50 px-2 py-0.5 rounded border border-gray-100">{{ $title }}</span>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    <hr class="border-gray-50 my-4">

                    {{-- Footer: Meta + Actions --}}
                    <div class="flex items-center justify-between">
                        <div class="flex flex-col gap-1 text-xs text-gray-400">
                            <span title="Ngày tham gia"><i class="fa-regular fa-calendar mr-1"></i>
                                {{ $teacher->created_at->format('d/m/Y') }}</span>
                            <span title="Quốc gia"><i class="fa-solid fa-earth-americas mr-1"></i>
                                {{ $teacher->profile->country ?? 'N/A' }}</span>
                        </div>

                        <div>
                            @include('admin.teachers.partials.actions', ['teacher' => $teacher])
                        </div>
                    </div>

                </div>
            @empty
                <div
                    class="col-span-full py-12 text-center text-gray-500 bg-white rounded-[2rem] border border-gray-100 border-dashed">
                    <div
                        class="w-16 h-16 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-4 text-2xl text-gray-300">
                        <i class="fa-solid fa-user-slash"></i>
                    </div>
                    <p class="font-medium">Không tìm thấy giáo viên nào.</p>
                    <p class="text-xs mt-1">Thử thay đổi bộ lọc hoặc thêm giáo viên mới.</p>
                </div>
            @endforelse
        </div>

        {!! $pagination !!}
    </div>
@endsection
