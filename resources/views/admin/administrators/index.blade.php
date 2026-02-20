@extends('layouts.admin')

@section('title', 'Quản lý Nhân viên')

@section('styles')
    <style>
        /* Ẩn scrollbar */
        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }

        .no-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
    </style>
@endsection

@section('content')

    <div x-data="adminManager()" x-init="@include('layouts.partials.alpine.form-init', [
        'storeRoute' => 'admin.administrators.store',
        'updateRoute' => 'admin.administrators.update',
        'fields' => ['name', 'email', 'password', 'status', 'role_ids' => []],
    ])">

        <!-- HEADER -->
        <div class="flex flex-col xl:flex-row xl:items-center justify-between gap-4 mb-8">
            <div>
                <h2 class="text-2xl font-black text-gray-800">Đội ngũ Quản trị</h2>
                <p class="text-gray-500 text-sm mt-1">Quản lý tài khoản và phân quyền truy cập hệ thống.</p>
            </div>

            @can('administrators.create')
                <button @click="openModal('create','{{ route('admin.administrators.store') }}')"
                    class="flex items-center justify-center gap-2 px-5 py-3 bg-blue-600 text-white font-bold rounded-xl shadow-lg shadow-blue-200 hover:bg-blue-700 transition active:scale-95 w-full xl:w-auto">
                    <i class="fa-solid fa-user-plus"></i>
                    <span>Thêm Admin</span>
                </button>
            @endcan
        </div>

        <!-- STATS CARDS (Responsive Grid) -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 xl:gap-6 mb-8">
            <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 flex items-center justify-between">
                <div>
                    <span class="text-xs font-bold text-gray-400 uppercase tracking-wider">Tổng số Admin</span>
                    <p class="text-2xl font-black text-gray-900 mt-1">{{ $totalAdmin }}</p>
                </div>
                <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center"><i
                        class="fa-solid fa-users-gear"></i></div>
            </div>
            <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 flex items-center justify-between">
                <div>
                    <span class="text-xs font-bold text-gray-400 uppercase tracking-wider">Đang hoạt động</span>
                    <p class="text-2xl font-black text-gray-900 mt-1">{{ $totalAdminActive }}</p>
                </div>
                <div class="w-10 h-10 rounded-xl bg-green-50 text-green-600 flex items-center justify-center"><i
                        class="fa-solid fa-user-check"></i></div>
            </div>
            <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 flex items-center justify-between">
                <div>
                    <span class="text-xs font-bold text-gray-400 uppercase tracking-wider">Super Admin</span>
                    <p class="text-2xl font-black text-gray-900 mt-1">{{ $totalSuperAdmin }}</p>
                </div>
                <div class="w-10 h-10 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center"><i
                        class="fa-solid fa-crown"></i></div>
            </div>
        </div>

        <!-- MAIN CONTENT AREA -->

        <!-- TOOLBAR (Responsive) -->
        <div class="bg-white p-6 rounded-[1.5rem] shadow-sm border border-gray-100 mb-6">
            <form action="{{ route('admin.administrators') }}" method="GET">
                <div class="flex flex-col gap-4">

                    <div class="w-full">
                        <div class="relative group">
                            <span
                                class="absolute inset-y-0 left-0 flex items-center pl-4 text-gray-400 group-focus-within:text-blue-500 transition-colors">
                                <i class="fa-solid fa-magnifying-glass text-lg"></i>
                            </span>
                            <input type="text" name="keyword" value="{{ request('keyword') }}"
                                class="w-full pl-12 pr-4 py-3 bg-gray-50 border-none rounded-xl text-base font-medium focus:ring-2 focus:ring-blue-100 outline-none transition-all placeholder:text-gray-400"
                                placeholder="Tìm kiếm theo Tên hoặc Email quản trị viên...">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 xl:grid-cols-2 xl:grid-cols-5 gap-3">

                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-400">
                                <i class="fa-solid fa-user-tag text-xs"></i>
                            </span>
                            <select name="role" onchange="this.form.submit()"
                                class="w-full pl-9 pr-8 py-2.5 bg-gray-50 border-none rounded-xl text-sm font-bold text-gray-700 focus:ring-2 focus:ring-blue-100 outline-none cursor-pointer appearance-none truncate">
                                <option value="">Tất cả vai trò</option>
                                @foreach ($roles as $role)
                                    <option value="{{ $role->id }}"
                                        {{ request('role') == $role->name ? 'selected' : '' }}>
                                        {{ $role->name }}
                                    </option>
                                @endforeach
                            </select>
                            <span
                                class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none text-gray-400">
                                <i class="fa-solid fa-chevron-down text-xs"></i>
                            </span>
                        </div>

                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-400">
                                <i class="fa-solid fa-toggle-on text-xs"></i>
                            </span>
                            <select name="status" onchange="this.form.submit()"
                                class="w-full pl-9 pr-8 py-2.5 bg-gray-50 border-none rounded-xl text-sm font-bold text-gray-700 focus:ring-2 focus:ring-blue-100 outline-none cursor-pointer appearance-none truncate">
                                <option value="">Tất cả trạng thái</option>
                                <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Đang hoạt động
                                </option>
                                <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Chưa kích
                                    hoạt</option>
                                <option value="soft_delete" {{ request('status') == 'soft_delete' ? 'selected' : '' }}>Đã
                                    xóa</option>
                            </select>
                            <span
                                class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none text-gray-400">
                                <i class="fa-solid fa-chevron-down text-xs"></i>
                            </span>
                        </div>

                        <div class="relative">
                            <span
                                class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-400 text-xs font-semibold">Từ</span>
                            <input type="date" name="date_from" value="{{ request('date_from') }}"
                                class="w-full pl-10 pr-2 py-2.5 bg-gray-50 border-none rounded-xl text-sm font-medium text-gray-600 focus:ring-2 focus:ring-blue-100 outline-none cursor-pointer"
                                title="Ngày tạo tài khoản từ">
                        </div>

                        <div class="relative">
                            <span
                                class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-400 text-xs font-semibold">Đến</span>
                            <input type="date" name="date_to" value="{{ request('date_to') }}"
                                class="w-full pl-11 pr-2 py-2.5 bg-gray-50 border-none rounded-xl text-sm font-medium text-gray-600 focus:ring-2 focus:ring-blue-100 outline-none cursor-pointer"
                                title="Ngày tạo tài khoản đến">
                        </div>

                        <div>
                            <button type="submit"
                                class="w-full h-full px-4 py-2.5 bg-gray-800 text-white font-bold rounded-xl hover:bg-gray-900 shadow-md hover:shadow-lg transition-all flex items-center justify-center gap-2">
                                <i class="fa-solid fa-filter"></i> Lọc ngay
                            </button>
                        </div>
                    </div>

                </div>
            </form>
        </div>

        <!-- GRID CARD VIEW -->
        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6 mb-6">
            @forelse ($administrators as $admin)
                <div
                    class="bg-white border border-gray-100 rounded-[2rem] p-6 shadow-sm flex flex-col h-full hover:shadow-md transition group">

                    <div class="flex items-start gap-4 mb-4">
                        <div class="shrink-0 relative">
                            <img src="{{ $admin->avatar_url }}"
                                class="w-16 h-16 rounded-2xl border-2 border-white shadow-sm object-cover">
                            <span
                                class="absolute -bottom-1 -right-1 w-4 h-4 border-2 border-white rounded-full {{ !empty($admin->email_verified_at) ? 'bg-green-500' : 'bg-gray-300' }}"></span>
                        </div>

                        <div class="flex-1 min-w-0 pt-1">
                            <div class="mb-1">
                                <h4 class="font-bold text-gray-900 text-lg truncate group-hover:text-blue-600 transition">
                                    {{ $admin->name }}</h4>
                                <p class="text-xs text-gray-500 font-mono truncate">{{ $admin->email }}</p>
                            </div>

                            <div class="flex flex-wrap gap-1.5 mt-2">
                                @foreach ($admin->roles as $role)
                                    @php $isSuper = $role->name === 'SUPERADMIN'; @endphp
                                    <span
                                        class="inline-flex items-center px-2 py-0.5 rounded-lg text-[10px] font-bold uppercase tracking-wide border {{ $isSuper ? 'bg-yellow-50 text-yellow-700 border-yellow-200' : 'bg-blue-50 text-blue-700 border-blue-100' }}">
                                        {{ $role->name }}
                                    </span>
                                @endforeach
                                @if ($admin->roles->isEmpty())
                                    <span
                                        class="text-[10px] text-gray-400 italic bg-gray-50 px-2 py-0.5 rounded-lg border border-gray-100">Chưa
                                        phân quyền</span>
                                @endif
                            </div>
                        </div>
                    </div>

                    <hr class="border-gray-50 my-4">

                    <div class="grid grid-cols-2 gap-4 mb-4 text-xs">
                        <div class="flex flex-col gap-1">
                            <span class="text-gray-400 font-bold text-[10px] uppercase tracking-wider">Trạng thái</span>
                            @if (!empty($admin->email_verified_at))
                                <span
                                    class="font-bold text-green-600 flex items-center gap-1.5 bg-green-50 px-2 py-1 rounded-lg w-fit">
                                    <span class="w-1.5 h-1.5 rounded-full bg-green-500 animate-pulse"></span> Active
                                </span>
                            @else
                                <span
                                    class="font-bold text-gray-500 flex items-center gap-1.5 bg-gray-100 px-2 py-1 rounded-lg w-fit">
                                    <i class="fa-solid fa-lock text-[10px]"></i> Inactive
                                </span>
                            @endif
                        </div>

                        <div class="flex flex-col gap-1 items-end text-right">
                            <span class="text-gray-400 font-bold text-[10px] uppercase tracking-wider">Hoạt động
                                cuối</span>
                            <span class="font-bold text-gray-700 flex items-center gap-1.5 truncate">
                                @if ($admin->last_login_at)
                                    {{ $admin->last_login_at->diffForHumans() }}
                                @else
                                    <span class="text-gray-300 italic">Chưa đăng nhập</span>
                                @endif
                            </span>
                        </div>
                    </div>

                    <div
                        class="flex items-center justify-between text-[10px] text-gray-400 font-medium mb-4 bg-gray-50 p-2 rounded-lg">
                        <span><i class="fa-regular fa-calendar-plus mr-1"></i> Tham gia:</span>
                        <span class="font-mono text-gray-600">{{ $admin->created_at->format('d/m/Y') }}</span>
                    </div>

                    <div class="mt-auto pt-4 border-t border-gray-100 flex justify-end">
                        @include('admin.administrators.partials.actions', ['admin' => $admin])
                    </div>
                </div>
            @empty
                <div class="col-span-full text-center py-16 bg-white rounded-[2rem] border border-gray-100 border-dashed">
                    <div
                        class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-gray-50 mb-4 text-gray-300">
                        <i class="fa-solid fa-user-slash text-2xl"></i>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 mb-1">Không tìm thấy quản trị viên</h3>
                    <p class="text-sm text-gray-500">Thử thay đổi bộ lọc hoặc từ khóa tìm kiếm của bạn.</p>
                </div>
            @endforelse
        </div>
        <!-- Pagination -->
        {!! $pagination !!}

        @include('admin.administrators.modals.modal', ['roles' => $roles])

    </div>


@endsection

@push('scripts')
    <script src="{{ asset('js/admin/common.js') }}"></script>

    <script>
        function adminManager() {
            let dataInputForm = {
                name: "",
                email: "",
                password: "",
                role_ids: [],
                status: 1
            }

            const instance = commonManager(dataInputForm);

            // Xử lý Bật modal Create | Edit
            const originalOpenModal = instance.openModal;
            instance.openModal = function(mode, router, data = null) {
                originalOpenModal.call(this, mode, router, data);
            }

            return instance;
        }
    </script>
@endpush
