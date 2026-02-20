@extends('layouts.admin')

@section('title', 'Quản lý Học viên')

@section('styles')
    <style>
        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }

        .no-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }

        /* Tùy chỉnh Pagination mặc định của Laravel cho đẹp hơn nếu cần */
        .pagination {
            display: flex;
            gap: 0.5rem;
            justify-content: center;
        }
    </style>
@endsection

@section('content')
    <div x-data="studentManager()">

        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
            <div>
                <h2 class="text-2xl font-black text-gray-800">Hồ sơ Học viên</h2>
                <p class="text-gray-500 text-sm mt-1">Quản lý {{ $students->total() }} học viên trên hệ thống.</p>
            </div>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 md:gap-6 mb-8">

            <div
                class="bg-white p-5 rounded-[1.5rem] shadow-sm border border-gray-100 flex items-center justify-between group hover:border-blue-200 hover:shadow-md transition-all duration-300">
                <div>
                    <span class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">Tổng học viên</span>
                    <div class="flex items-baseline gap-2 mt-1">
                        <p class="text-2xl font-black text-gray-900 group-hover:text-blue-600 transition">
                            {{ $totalStudents ?? 0 }}
                        </p>
                    </div>
                </div>
                <div
                    class="w-12 h-12 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center text-xl group-hover:scale-110 group-hover:rotate-3 transition-transform duration-300">
                    <i class="fa-solid fa-users"></i>
                </div>
            </div>

            <div
                class="bg-white p-5 rounded-[1.5rem] shadow-sm border border-gray-100 flex items-center justify-between group hover:border-green-200 hover:shadow-md transition-all duration-300">
                <div>
                    <span class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">Đang học</span>
                    <div class="flex items-baseline gap-2 mt-1">
                        <p class="text-2xl font-black text-gray-900 group-hover:text-green-600 transition">
                            {{ $activeCount ?? 0 }}
                        </p>
                        <span class="text-xs font-bold text-gray-400">
                            / {{ $totalStudents ?? 0 }}
                        </span>
                    </div>
                </div>
                <div
                    class="w-12 h-12 rounded-2xl bg-green-50 text-green-600 flex items-center justify-center text-xl group-hover:scale-110 group-hover:rotate-3 transition-transform duration-300">
                    <i class="fa-solid fa-user-check"></i>
                </div>
            </div>

            <div
                class="bg-white p-5 rounded-[1.5rem] shadow-sm border border-gray-100 flex items-center justify-between group hover:border-purple-200 hover:shadow-md transition-all duration-300">
                <div>
                    <span class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">Mới tháng này</span>
                    <div class="flex items-baseline gap-2 mt-1">
                        <p class="text-2xl font-black text-gray-900 group-hover:text-purple-600 transition">
                            +{{ $newThisMonth ?? 0 }}
                        </p>
                        <span class="text-xs font-bold text-purple-200 bg-purple-600 px-1.5 rounded">NEW</span>
                    </div>
                </div>
                <div
                    class="w-12 h-12 rounded-2xl bg-purple-50 text-purple-600 flex items-center justify-center text-xl group-hover:scale-110 group-hover:rotate-3 transition-transform duration-300">
                    <i class="fa-solid fa-user-plus"></i>
                </div>
            </div>

            <div
                class="bg-white p-5 rounded-[1.5rem] shadow-sm border border-gray-100 flex items-center justify-between group hover:border-red-200 hover:shadow-md transition-all duration-300">
                <div>
                    <span class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">Đã nghỉ / Hết hạn</span>
                    <div class="flex items-baseline gap-2 mt-1">
                        <p class="text-2xl font-black text-gray-900 group-hover:text-red-500 transition">
                            {{ $inactiveCount ?? 0 }}
                        </p>
                        <span class="text-xs font-bold text-red-400 flex items-center">
                            <i class="fa-solid fa-circle-exclamation mr-1"></i> Chú ý
                        </span>
                    </div>
                </div>
                <div
                    class="w-12 h-12 rounded-2xl bg-red-50 text-red-500 flex items-center justify-center text-xl group-hover:scale-110 group-hover:rotate-3 transition-transform duration-300">
                    <i class="fa-solid fa-user-large-slash"></i>
                </div>
            </div>
        </div>
        <form action="{{ route('admin.students') }}" method="GET">
            <div
                class="bg-white rounded-2xl p-4 mb-6 shadow-sm border border-gray-100 flex flex-col lg:flex-row gap-4 justify-between items-start lg:items-center sticky top-20 z-30">

                <div class="relative w-full lg:w-96">
                    <i class="fa-solid fa-magnifying-glass absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                    <input type="text" name="keyword" value="{{ request('keyword') }}" placeholder="Tìm tên, email..."
                        class="w-full pl-10 pr-4 py-2.5 bg-gray-50 border-none rounded-xl text-sm focus:ring-2 focus:ring-blue-100 outline-none transition font-medium placeholder-gray-400">
                </div>



                <div class="flex items-center gap-2 w-full lg:w-auto overflow-x-auto no-scrollbar">
                    <select name="admin_id" onchange="this.form.submit()"
                        class="px-4 py-2.5 bg-gray-50 border-none rounded-xl text-sm font-bold text-gray-600 outline-none focus:ring-2 focus:ring-blue-100 cursor-pointer min-w-[140px]">
                        <option value="" @selected(request('admin_id') == '')>Tất cả người phụ trách</option>
                        <option value="unsubmit" @selected(request('admin_id') == 'unsubmit')>Chưa có người phụ trách</option>
                        @foreach ($admins as $admin)
                            <option value="{{ $admin->id }}" @selected(request('admin_id') == $admin->id)>{{ $admin->name }}</option>
                        @endforeach
                    </select>

                    <select name="status" onchange="this.form.submit()"
                        class="px-4 py-2.5 bg-gray-50 border-none rounded-xl text-sm font-bold text-gray-600 outline-none focus:ring-2 focus:ring-blue-100 cursor-pointer min-w-[140px]">
                        <option value="" @selected(request('status') == '')>Trạng thái</option>
                        <option value="active" @selected(request('status') == 'active')>Đang hoạt động</option>
                        <option value="inactive" @selected(request('status') == 'inactive')>Ngừng hoạt động</option>
                        <option value="deleted" @selected(request('status') == 'deleted')>Đã xóa</option>
                    </select>
                    <button class="px-4 py-2.5 bg-blue-50 text-blue-600 rounded-xl hover:bg-blue-100 transition">
                        <i class="fa-solid fa-filter"></i>
                    </button>
                </div>


            </div>
        </form>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6 mb-8">

            @forelse ($students as $student)
                <div
                    class="bg-white rounded-[1.5rem] p-6 border border-gray-100 shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300 group relative overflow-hidden">

                    <div
                        class="absolute top-0 left-0 w-full h-24 bg-gradient-to-b from-blue-50/50 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                    </div>

                    <div class="absolute top-4 right-4 z-10">
                        @if ($student->is_active)
                            <span
                                class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-green-50 text-green-600 text-[10px] font-bold border border-green-100 shadow-sm">
                                <i class="fa-solid fa-circle-check"></i> Active
                            </span>
                        @else
                            <span
                                class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-gray-50 text-gray-500 text-[10px] font-bold border border-gray-200 shadow-sm">
                                <i class="fa-solid fa-ban"></i> Inactive
                            </span>
                        @endif
                    </div>

                    <div class="relative flex items-start gap-4 mb-5">
                        <div class="relative flex-shrink-0">
                            <img src="{{ $student->avatar_url }}" alt="{{ $student->name }}"
                                class="w-16 h-16 rounded-2xl object-cover shadow-sm border-2 border-white group-hover:border-blue-100 transition-colors">
                        </div>

                        <div class="flex-1 min-w-0 pt-1">
                            <h4 class="font-black text-lg text-gray-900 truncate group-hover:text-blue-600 transition"
                                title="{{ $student->name }}">
                                {{ $student->name }}
                            </h4>
                            <p class="text-xs text-gray-500 font-mono truncate mb-2" title="{{ $student->email }}">
                                {{ $student->email }}
                            </p>

                            <div class="flex items-center gap-2">
                                <span class="text-[10px] font-bold text-gray-400 flex items-center gap-1">
                                    <i class="fa-solid fa-phone"></i> {{ $student->phone ?? 'N/A' }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="mb-5 space-y-3">

                        <div class="grid grid-cols-2 gap-3">

                            <div class="bg-gray-50 rounded-xl p-2.5 border border-gray-100">
                                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-1">
                                    <i class="fa-solid fa-right-to-bracket mr-0.5"></i> Đăng ký qua
                                </p>
                                <div class="flex items-center gap-1.5 font-bold text-sm text-gray-800">
                                    @if ($student->register_type == 'GOOGLE')
                                        <i class="fa-brands fa-google text-red-500"></i> Google
                                    @else
                                        <i class="fa-solid fa-envelope text-gray-500"></i> Email
                                    @endif
                                </div>
                            </div>

                            <div class="bg-gray-50 rounded-xl p-2.5 border border-gray-100">
                                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-1">
                                    <i class="fa-solid fa-layer-group mr-0.5"></i> Khóa học
                                </p>
                                <p class="font-black text-blue-600 text-sm">
                                    {{ $student->courses_count ?? 0 }} <span
                                        class="text-[10px] font-medium text-gray-500">khóa</span>
                                </p>
                            </div>

                            <div class="bg-gray-50 rounded-xl p-2.5 border border-gray-100">
                                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-1">
                                    <i class="fa-solid fa-clock-rotate-left mr-0.5"></i> Truy cập
                                </p>
                                <p class="font-bold text-gray-700 text-xs truncate">
                                    {{ $student->last_login_at ? \Carbon\Carbon::parse($student->last_login_at)->diffForHumans() : 'Chưa login' }}
                                </p>
                            </div>

                            <div class="bg-gray-50 rounded-xl p-2.5 border border-gray-100">
                                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-1">
                                    <i class="fa-regular fa-calendar-check mr-0.5"></i> Lịch học tới
                                </p>
                                <p class="font-bold text-gray-400 text-xs italic">--</p>
                            </div>
                        </div>

                        <div class="bg-gray-50 rounded-xl p-3 border border-gray-100">
                            <div class="flex justify-between items-center mb-2">
                                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">
                                    <i class="fa-solid fa-user-tie mr-0.5"></i> Phụ trách
                                </p>
                            </div>

                            <div class="flex flex-wrap gap-2">
                                @forelse($student->managers as $admin)
                                    <div
                                        class="flex items-center gap-2 bg-white pl-1 pr-3 py-1.5 rounded-lg border border-gray-200 shadow-sm hover:border-blue-300 transition group/admin cursor-default">
                                        <img src="{{ $admin->avatar_url }}" alt="{{ $admin->name }}"
                                            class="w-6 h-6 rounded-full object-cover border border-gray-100">
                                        <div class="flex flex-col">
                                            <span
                                                class="text-[11px] font-bold text-gray-800 leading-tight group-hover/admin:text-blue-600 truncate max-w-[90px]">
                                                {{ $admin->name }}
                                            </span>
                                            <span
                                                class="text-[9px] text-gray-400 font-mono leading-none">{{ $admin->roles->pluck('name')->join(', ') }}</span>
                                        </div>
                                    </div>
                                @empty
                                    <div
                                        class="w-full text-center py-1 border border-dashed border-gray-300 rounded-lg text-gray-400 text-[10px] italic">
                                        Chưa phân công
                                    </div>
                                @endforelse
                            </div>
                        </div>
                    </div>

                    <div class="pt-4 border-t border-gray-50 flex items-center justify-between">
                        <div class="flex flex-col">
                            <span class="text-[10px] text-gray-400 font-bold uppercase">Tham gia</span>
                            <span class="text-xs font-bold text-gray-600">
                                {{ $student->created_at->format('d/m/Y') }}
                            </span>
                        </div>

                        @include('admin.students.partials.actions', ['student' => $student])


                    </div>
                </div>
            @empty
                <div
                    class="col-span-full py-12 flex flex-col items-center justify-center text-gray-400 bg-white rounded-3xl border border-dashed border-gray-200">
                    <div class="w-16 h-16 bg-gray-50 rounded-full flex items-center justify-center mb-3">
                        <i class="fa-solid fa-user-slash text-2xl text-gray-300"></i>
                    </div>
                    <p class="font-bold">Không tìm thấy học viên nào.</p>
                </div>
            @endforelse

        </div>

        <div class="mt-8">
            {{ $students->links() }}
        </div>

        <div x-show="isDeleteModalOpen" class="fixed inset-0 z-50 flex items-center justify-center px-4" x-cloak>
            <div class="absolute inset-0 bg-gray-900/60 backdrop-blur-sm" @click="isDeleteModalOpen = false"
                x-transition.opacity></div>

            <div class="bg-white w-full max-w-md rounded-[2rem] p-6 shadow-2xl relative z-10 text-center"
                x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0 scale-95 translate-y-4"
                x-transition:enter-end="opacity-100 scale-100 translate-y-0">

                <div
                    class="w-16 h-16 rounded-full bg-red-50 text-red-500 flex items-center justify-center mx-auto mb-4 text-3xl shadow-sm border border-red-100">
                    <i class="fa-solid fa-user-xmark"></i>
                </div>

                <h3 class="text-xl font-black text-gray-900 mb-2">Xóa học viên?</h3>
                <p class="text-sm text-gray-500 mb-6">Bạn có chắc chắn muốn xóa học viên <span
                        class="font-bold text-gray-800" x-text="studentName"></span>? <br>Dữ liệu sẽ bị xóa vĩnh viễn.</p>

                <div class="flex gap-3 justify-center">
                    <button @click="isDeleteModalOpen = false"
                        class="px-6 py-3 bg-gray-100 text-gray-600 font-bold rounded-xl hover:bg-gray-200 transition">Hủy
                        bỏ</button>

                    <form :action="deleteAction" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                            class="px-6 py-3 bg-red-600 text-white font-bold rounded-xl shadow-lg shadow-red-200 hover:bg-red-700 transition active:scale-95">Xóa
                            ngay</button>
                    </form>
                </div>
            </div>
        </div>

    </div>

    <script>
        function studentManager() {
            return {
                isDeleteModalOpen: false,
                deleteId: null,
                studentName: '',

                get deleteAction() {
                    return '/admin/students/' + this.deleteId;
                },

                openDeleteModal(id, name) {
                    this.deleteId = id;
                    this.studentName = name;
                    this.isDeleteModalOpen = true;
                },

                toggleStatus(id) {
                    // Logic gọi API/Ajax để đổi status ở đây
                    if (confirm('Đổi trạng thái hoạt động cho học viên #' + id + '?')) {
                        // window.location.href = ...
                        alert('Giả lập: Đã đổi trạng thái!');
                    }
                }
            }
        }
    </script>
@endsection
