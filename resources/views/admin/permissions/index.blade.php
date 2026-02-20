@extends('layouts.admin')

@section('title', 'Quản lý Quyền hạn')



@section('content')

    {{-- x-data sẽ gọi hàm permissionManager() --}}
    <div x-data="permissionManager()" x-init="@include('layouts.partials.alpine.form-init', [
        'storeRoute' => 'admin.permissions.store',
        'updateRoute' => 'admin.permissions.update',
        'fields' => ['name', 'slug', 'desc', 'group_name'],
    ])">


        <!-- HEADER -->
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
            <div>
                <h2 class="text-2xl font-black text-gray-800">Danh sách Quyền hạn</h2>
                <p class="text-gray-500 text-sm mt-1">Định nghĩa các hành động cụ thể (Permissions) trong hệ thống.</p>
            </div>

            @can('permissions.create')
                <button @click="openModal('create', '{{ route('admin.permissions.store') }}')"
                    class="flex items-center justify-center gap-2 px-5 py-3 bg-blue-600 text-white font-bold rounded-xl shadow-lg shadow-blue-200 hover:bg-blue-700 transition active:scale-95 w-full md:w-auto">
                    <i class="fa-solid fa-plus"></i>
                    <span>Thêm quyền mới</span>
                </button>
            @endcan
        </div>


        <!-- MAIN TABLE CONTAINER -->
        <div class="space-y-6">

            <div class="bg-white rounded-2xl p-4 shadow-sm border border-gray-100">
                <form action="{{ route('admin.permissions') }}" method="GET"
                    class="flex flex-col md:flex-row gap-4 justify-between">

                    <div class="flex items-center gap-2">
                        <div
                            class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0">
                            <i class="fa-solid fa-shield-halved text-lg"></i>
                        </div>
                        <div>
                            <h2 class="font-bold text-gray-800 text-lg">Quản lý Quyền</h2>
                            <p class="text-xs text-gray-500">Phân quyền hệ thống</p>
                        </div>
                    </div>

                    <div class="flex flex-col md:flex-row gap-2 w-full md:w-auto">

                        <div class="relative w-full md:w-48"> <i
                                class="fa-solid fa-filter absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 text-xs"></i>
                            <select name="group_name" onchange="this.form.submit()"
                                class="w-full pl-9 pr-8 py-2.5 bg-gray-50 border border-transparent focus:bg-white focus:border-blue-500 rounded-xl text-sm focus:ring-4 focus:ring-blue-100 outline-none transition-all font-bold text-gray-600 cursor-pointer appearance-none hover:bg-gray-100">
                                <option value="">Tất cả nhóm</option>
                                @foreach ($groups as $group)
                                    <option value="{{ $group }}"
                                        {{ request('group_name') == $group ? 'selected' : '' }}>
                                        {{ Str::ucwords($group) }}
                                    </option>
                                @endforeach
                            </select>
                            <i
                                class="fa-solid fa-chevron-down absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 text-xs pointer-events-none"></i>
                        </div>

                        <div class="flex gap-2 w-full md:w-auto">
                            <div class="relative w-full md:w-64"> <i
                                    class="fa-solid fa-magnifying-glass absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                                <input type="text" name="search" placeholder="Tìm tên quyền, mã..."
                                    value="{{ $search }}"
                                    class="w-full pl-10 pr-4 py-2.5 bg-gray-50 border border-transparent focus:bg-white focus:border-blue-500 rounded-xl text-sm focus:ring-4 focus:ring-blue-100 outline-none transition-all font-medium">
                            </div>

                            <button type="submit"
                                class="bg-blue-600 hover:bg-blue-700 text-white rounded-xl px-4 py-2.5 transition-all shadow-md active:scale-95 shrink-0">
                                <i class="fa-solid fa-magnifying-glass"></i>
                            </button>

                            @if (request('search') || request('group_name'))
                                <a href="{{ route('admin.permissions') }}"
                                    class="bg-gray-100 hover:bg-gray-200 text-gray-500 hover:text-red-500 rounded-xl px-3 py-2.5 transition-all shrink-0 flex items-center justify-center"
                                    title="Xóa bộ lọc">
                                    <i class="fa-solid fa-filter-circle-xmark"></i>
                                </a>
                            @endif
                        </div>
                    </div>
                </form>
            </div>

            @php
                // Gom nhóm dữ liệu ngay tại View
                $groupedPermissions = collect($permissions)->groupBy('data.group_name');
            @endphp

            @forelse ($groupedPermissions as $groupName => $items)
                <div class="group-section">
                    <div class="flex items-center gap-3 mb-4 pl-1">
                        <span class="w-1.5 h-6 bg-blue-500 rounded-full"></span>
                        <h3 class="font-bold text-gray-800 text-lg uppercase tracking-wide">{{ $groupName }}</h3>
                        <span
                            class="px-2 py-0.5 bg-gray-100 text-gray-500 text-xs font-bold rounded-full border border-gray-200">
                            {{ count($items) }}
                        </span>
                        @can('permissions.create')
                            <button type="button" @click="isModalOpen = true; formData.group_name = '{{ $groupName }}'"
                                class="w-8 h-8 flex items-center justify-center rounded-md bg-blue-50 text-blue-600 border border-blue-100 shadow-sm 
                                hover:bg-blue-600 hover:text-white hover:border-blue-600 hover:shadow-lg hover:shadow-blue-200 hover:-translate-y-0.5
                                transition-all duration-300 ease-out active:scale-95 shrink-0 ml-auto md:ml-0"
                                title="Thêm mới vào nhóm này">

                                <i class="fa-solid fa-plus text-sm"></i>
                            </button>
                        @endcan
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
                        @foreach ($items as $permission)
                            <div
                                class="bg-white rounded-2xl p-5 border border-gray-100 shadow-sm hover:shadow-md hover:border-blue-200 transition-all duration-300 flex flex-col h-full group relative overflow-hidden">

                                <div
                                    class="absolute -right-4 -top-4 w-16 h-16 bg-gradient-to-br from-blue-50 to-transparent rounded-full opacity-50 group-hover:scale-150 transition-transform duration-500">
                                </div>

                                <div class="flex justify-between items-start mb-3 relative z-10">
                                    <div>
                                        <h4 class="font-bold text-gray-800 text-base line-clamp-1"
                                            title="{{ $permission['data']->name }}">
                                            {{ $permission['data']->name }}
                                        </h4>
                                        <span class="text-[10px] text-gray-400 font-mono">ID:
                                            #{{ $permission['data']->id }}</span>
                                    </div>

                                    <div class="flex items-center gap-1">
                                        @can('permissions.edit')
                                            <button
                                                @click="openModal('edit', '{{ $permission['edit_router'] }}', {{ $permission['json_data'] }})"
                                                class="w-7 h-7 flex items-center justify-center rounded-lg text-gray-400 hover:text-blue-600 hover:bg-blue-50 transition"
                                                title="Chỉnh sửa">
                                                <i class="fa-solid fa-pen text-xs"></i>
                                            </button>
                                        @endcan
                                        @can('permissions.destroy')
                                            <button
                                                @click="openConfirm({
                                        action: '{{ $permission['delete_router'] }}',
                                        method: 'DELETE',
                                        type: 'danger',
                                        title: 'Xóa quyền này?',
                                        message: `Bạn muốn xóa <b>{{ $permission['data']->name }}</b>?`,
                                        buttonText: 'Xóa ngay'
                                    })"
                                                class="w-7 h-7 flex items-center justify-center rounded-lg text-gray-400 hover:text-red-600 hover:bg-red-50 transition"
                                                title="Xóa">
                                                <i class="fa-solid fa-trash text-xs"></i>
                                            </button>
                                        @endcan
                                    </div>
                                </div>

                                <div class="mb-4 relative z-10">
                                    <code
                                        class="px-2.5 py-1.5 bg-gray-50 text-blue-600 rounded-lg text-xs font-mono font-bold border border-gray-100 block w-max max-w-full truncate">
                                        {{ $permission['data']->slug }}
                                    </code>
                                </div>

                                <div class="flex-1 mb-4 relative z-10">
                                    <p class="text-xs text-gray-500 leading-relaxed line-clamp-2"
                                        title="{{ $permission['data']->desc }}">
                                        {{ $permission['data']->desc ?? 'Không có mô tả' }}
                                    </p>
                                </div>

                                <div class="mb-4 relative z-10">
                                    <div class="flex items-center gap-1 mb-1.5">
                                        <i class="fa-solid fa-users-gear text-[10px] text-gray-400"></i>
                                        <span class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">Đang áp
                                            dụng
                                            cho:</span>
                                    </div>

                                    <div class="flex flex-wrap gap-1.5">
                                        {{-- Chỉ lấy 3 role đầu tiên để hiển thị --}}
                                        @forelse ($permission['data']->roles->take(3) as $role)
                                            <span
                                                class="px-2 py-0.5 rounded text-[10px] font-bold border flex items-center gap-1 {{ $role->name === 'Super Admin' ? 'bg-red-50 text-red-600 border-red-100' : 'bg-indigo-50 text-indigo-600 border-indigo-100' }}">
                                                {{ $role->name }}
                                            </span>
                                        @empty
                                            <span class="text-[10px] text-gray-400 italic pl-1">Chưa gán vai trò</span>
                                        @endforelse

                                        {{-- Nếu số lượng role > 3 thì hiện số dư --}}
                                        @if ($permission['data']->roles->count() > 3)
                                            <span
                                                class="px-1.5 py-0.5 bg-gray-100 text-gray-500 border border-gray-200 rounded text-[10px] font-bold"
                                                title="{{ $permission['data']->roles->pluck('name')->implode(', ') }}">
                                                +{{ $permission['data']->roles->count() - 3 }}
                                            </span>
                                        @endif
                                    </div>
                                </div>
                                <div
                                    class="pt-3 border-t border-gray-50 flex justify-between items-center text-[10px] text-gray-400 relative z-10">
                                    <div class="flex items-center gap-1" title="Ngày tạo">
                                        <i class="fa-regular fa-clock"></i>
                                        {{ date('d/m/Y', strtotime($permission['data']->created_at)) }}
                                    </div>

                                    @if ($permission['data']->created_at != $permission['data']->updated_at)
                                        <div class="italic text-orange-400" title="Đã chỉnh sửa">
                                            <i class="fa-solid fa-pen-to-square"></i> Updated
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @empty
                <div class="bg-white rounded-2xl p-12 text-center border border-gray-100 shadow-sm">
                    <div class="w-16 h-16 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fa-solid fa-magnifying-glass text-gray-300 text-2xl"></i>
                    </div>
                    <h3 class="text-gray-800 font-bold text-lg mb-1">Không tìm thấy dữ liệu</h3>
                    <p class="text-gray-500 text-sm">Vui lòng thử tìm kiếm với từ khóa khác.</p>
                </div>
            @endforelse



                <div class="mt-6">
                    {!! $pagination !!}
                </div>

            </div>

            @canany(['permissions.create', 'permissions.edit'])
                @include('admin.permissions.modal')
            @endcanany

        </div>

    @endsection

    @push('scripts')
        <script refer src="{{ asset('js/admin/common.js') }}"></script>
        <script>
            function permissionManager() {
                let dataInputForm = {
                    name: "",
                    desc: "",
                    group_name: "",
                    permission_ids: []
                }
                return commonManager(dataInputForm);
            }
        </script>
    @endpush
