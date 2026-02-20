@extends('layouts.admin')

@section('title', 'Vai trò & Phân quyền')

@section('styles')
    <style>
        .perm-check:checked {
            background-color: #2563eb;
            border-color: #2563eb;
            background-image: url("data:image/svg+xml,%3csvg viewBox='0 0 16 16' fill='white' xmlns='http://www.w3.org/2000/svg'%3e%3cpath d='M12.207 4.793a1 1 0 010 1.414l-5 5a1 1 0 01-1.414 0l-2-2a1 1 0 011.414-1.414L6.5 9.086l4.293-4.293a1 1 0 011.414 0z'/%3e%3c/svg%3e");
        }
    </style>
@endsection

@section('content')


    <div x-data="roleManager()" x-init="@include('layouts.partials.alpine.form-init', [
        'storeRoute' => 'admin.roles.store',
        'updateRoute' => 'admin.roles.update',
        'fields' => ['name', 'desc', 'permission_ids' => []],
    ])">
        <template x-init="@if (session('reopen_role_id')) {{-- Gọi hàm mở modal --}}
            openShowModal('{{ route('admin.roles.show', session('reopen_role_id')) }}');
            {{ session()->forget('reopen_role_id') }} @endif"></template>


        <!-- HEADER -->
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
            <div>
                <h2 class="text-2xl font-black text-gray-800">Vai trò & Phân quyền</h2>
                <p class="text-gray-500 text-sm mt-1">Định nghĩa quyền hạn truy cập cho từng nhóm nhân viên trong hệ thống.
                </p>
            </div>
            @can('roles.create')
                <button @click="openModal('create', '{{ route('admin.roles.store') }}')"
                    class="flex items-center gap-2 px-5 py-3 bg-blue-600 text-white font-bold rounded-xl shadow-lg shadow-blue-200 hover:bg-blue-700 transition active:scale-95">
                    <i class="fa-solid fa-plus"></i>
                    <span>Thêm vai trò mới</span>
                </button>
            @endcan
        </div>

        {{-- FILTER --}}
        <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 mb-8">
            <form method="GET" action="{{ route('admin.roles') }}"
                class="flex flex-col md:flex-row gap-4 items-center justify-between">

                <div class="relative w-full md:w-96">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <i class="fa-solid fa-magnifying-glass text-gray-400"></i>
                    </div>
                    <input type="text" name="keyword" value="{{ request('keyword') }}" placeholder="Tìm kiếm vai trò..."
                        class="w-full pl-10 pr-4 py-2.5 bg-gray-50 border border-gray-200 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block transition">
                </div>

                <div class="flex items-center gap-3 w-full md:w-auto">
                    <div class="relative w-full md:w-48">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fa-solid fa-filter text-gray-400"></i>
                        </div>
                        <select name="status" onchange="this.form.submit()"
                            class="w-full pl-10 pr-8 py-2.5 bg-gray-50 border border-gray-200 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block appearance-none cursor-pointer">
                            <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Đang hoạt động
                            </option>
                            <option value="deleted" {{ request('status') == 'deleted' ? 'selected' : '' }}>Thùng rác (Đã
                                xóa)</option>
                        </select>
                        <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                            <i class="fa-solid fa-chevron-down text-xs text-gray-500"></i>
                        </div>
                    </div>

                    <button type="submit"
                        class="px-5 py-2.5 bg-gray-800 hover:bg-gray-900 text-white font-medium rounded-lg text-sm transition shadow-md">
                        Lọc
                    </button>

                    @if (request('keyword') || request('status') == 'deleted')
                        <a href="{{ route('admin.roles') }}"
                            class="px-4 py-2.5 bg-white border border-gray-300 text-gray-700 hover:bg-gray-50 font-medium rounded-lg text-sm transition"
                            title="Xóa bộ lọc">
                            <i class="fa-solid fa-rotate-left"></i>
                        </a>
                    @endif
                </div>
            </form>
        </div>

        <!-- ROLES GRID (Danh sách Vai trò) -->
        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
            @foreach ($roles as $role)
                @if ($role->name == 'SUPERADMIN')
                    {{-- ITEM 1: SUPER ADMIN (Khóa cứng) --}}
                    @include('admin/roles/cards/role-superadmin-card', ['role' => $role])
                @else
                    @include('admin/roles/cards/role-card', ['role' => $role])
                @endif
            @endforeach
        </div>
        {!! $pagination !!}
        @include('admin.roles.modals.modal', ['permissions' => $permissions])
    </div>


@endsection

@push('scripts')
    <script src="{{ asset('js/admin/common.js') }}"></script>
    <script>
        function roleManager() {
            let dataInputForm = {
                name: "",
                desc: "",
                permission_ids: []
            }

            const instance = commonManager(dataInputForm);

            // Xử lý Bật modal Create | Edit
            const originalOpenModal = instance.openModal;
            instance.openModal = function(mode, router, data = null) {
                originalOpenModal.call(this, mode, router, data);
                if (mode === 'create') {
                    document.querySelectorAll('.perm-checkbox').forEach(el => el.checked = false);
                } else {
                    document.querySelectorAll('.perm-checkbox').forEach(el => el.checked = true);
                }
            }

            // Xử lý checkbox của Modal Create | Edit
            instance.toggleGroup = function(groupIds, shouldSelect) {
                const ids = groupIds.map(id => parseInt(id));

                if (shouldSelect) {
                    this.formData.permission_ids = [...new Set([...this.formData.permission_ids, ...ids])];
                } else {
                    this.formData.permission_ids = this.formData.permission_ids.filter(id => !ids.includes(parseInt(
                        id)));
                }
            }
            instance.toggleAll = function(status) {
                if (status) {
                    let checkboxes = document.querySelectorAll('.perm-checkbox');
                    let allIds = Array.from(checkboxes).map(el => parseInt(el.value));
                    this.formData.permission_ids = allIds;
                } else {
                    this.formData.permission_ids = [];
                }
            }

            // Hiển thị modal show chi tiết quyền và admin đang được gán quyền
            instance.isShowModalOpen = false;
            instance.isLoadingShow = false; // Biến để hiện loading spinner
            instance.showContentHTML = ''; // Biến chứa HTML trả về từ server
            instance.openShowModal = function(url) {
                this.isShowModalOpen = true;
                this.isLoadingShow = true;
                this.showContentHTML = ''; // Reset nội dung cũ

                fetch(url)
                    .then(response => response.text()) // Nhận về HTML text
                    .then(html => {
                        this.showContentHTML = html; // Gán HTML vào biến
                    })
                    .catch(error => {
                        console.error('Lỗi tải dữ liệu:', error);
                        this.showContentHTML =
                            '<div class="p-6 text-center text-red-500">Có lỗi xảy ra khi tải dữ liệu.</div>';
                    })
                    .finally(() => {
                        this.isLoadingShow = false; // Tắt loading
                    });
            };
            instance.closeShowModal = function() {
                this.isShowModalOpen = false;
            };


            // Xử lý Modal Thêm admin vào roles
            instance.isAddUserModalOpen = false;
            instance.isLoadingAddUser = false;
            instance.addUserContentHTML = ''; // Biến chứa HTML của Form thêm user
            instance.openAddUserModal = function(url) {
                this.isAddUserModalOpen = true;
                this.isLoadingAddUser = true;
                this.addUserContentHTML = ''; // Reset nội dung cũ

                // Gọi AJAX lấy Form
                fetch(url)
                    .then(response => {
                        if (!response.ok) throw new Error('Không thể tải dữ liệu');
                        return response.text();
                    })
                    .then(html => {
                        this.addUserContentHTML = html; // Gán HTML vào biến để hiển thị
                    })
                    .catch(error => {
                        console.error(error);
                        this.addUserContentHTML =
                            '<div class="p-6 text-center text-red-500">Lỗi kết nối server!</div>';
                    })
                    .finally(() => {
                        this.isLoadingAddUser = false;
                    });
            };
            instance.closeAddUserModal = function() {
                this.isAddUserModalOpen = false;
            };

            return instance;
        }
    </script>
@endpush
