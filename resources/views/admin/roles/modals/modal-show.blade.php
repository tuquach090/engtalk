<div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between bg-gray-50">
    <div>
        <h3 class="text-lg font-bold text-gray-800">Chi tiết vai trò</h3>
        <p class="text-sm text-gray-500">Thông tin của <span class="font-bold text-blue-600">{{ $role->name }}</span>
        </p>
    </div>
    <button @click="closeShowModal()"
        class="w-8 h-8 rounded-full flex items-center justify-center hover:bg-gray-200 transition text-gray-500">
        <i class="fa-solid fa-xmark"></i>
    </button>
</div>

<div class="p-6 overflow-y-auto max-h-[70vh]">
    <div class="mb-6">
        <h4 class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">Mô tả</h4>
        <p class="text-gray-700 bg-gray-50 p-3 rounded-lg border border-gray-100">
            {{ $role->desc ?? 'Không có mô tả' }}
        </p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">

        <div class="flex flex-col h-full">

            <div
                class="flex flex-col sm:flex-row sm:items-center justify-between mb-3 pb-2 border-b border-gray-100 shrink-0 gap-3 sm:gap-0">

                <h4 class="flex items-center gap-2 text-sm font-bold text-gray-800">
                    <i class="fa-solid fa-users text-indigo-500"></i>
                    Người dùng ({{ $role->users->count() }})
                </h4>

                @canany(['roles.users.create', 'roles.users.revoke'])
                    <div class="flex items-center justify-end gap-2 w-full sm:w-auto">

                        @if ($role->users->count() > 0)
                            @can('roles.users.create')
                                <button type="button"
                                    @click="openAddUserModal('{{ route('admin.roles.users.create', $role->id) }}')"
                                    class="flex-1 sm:flex-none justify-center sm:justify-start flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-bold bg-indigo-50 text-indigo-600 hover:bg-indigo-100 border border-indigo-100 transition shadow-sm whitespace-nowrap"
                                    title="Thêm người dùng mới vào vai trò này">
                                    <i class="fa-solid fa-user-plus"></i>
                                    <span>Thêm user</span>
                                </button>
                            @endcan

                            <div class="w-px h-4 bg-gray-200 mx-1 shrink-0"></div>
                            @can('roles.users.revoke')
                                <button type="button"
                                    @click="openConfirm({
                                        action: '{{ route('admin.roles.users.revoke', $role->id) }}',
                                        method: 'DELETE',
                                        type: 'danger',
                                        title: 'Gỡ tất cả người dùng?',
                                        message: 'Cảnh báo: Tất cả người dùng (trừ bạn)</b> sẽ mất vai trò này!',
                                        buttonText: 'Gỡ tất cả'
                                    })"
                                    class="flex-1 sm:flex-none justify-center sm:justify-start flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-bold text-red-500 hover:bg-red-50 hover:text-red-700 transition whitespace-nowrap"
                                    title="Xóa tất cả người dùng khỏi vai trò này">
                                    <i class="fa-regular fa-trash-can"></i>
                                    <span>Gỡ tất cả</span>
                                </button>
                            @endcan
                        @endif

                    </div>
                @endcanany

            </div>

            <div class="bg-gray-50 rounded-xl border border-gray-200 p-1 max-h-60 overflow-y-auto custom-scrollbar">
                @if ($role->users->count() > 0)
                    <ul class="divide-y divide-gray-200">
                        @foreach ($role->users as $user)
                            <li
                                class="group p-3 flex items-center justify-between hover:bg-white rounded-lg transition relative">
                                <div class="flex items-center gap-3">
                                    <div
                                        class="w-8 h-8 rounded-full bg-indigo-100 text-indigo-600 flex items-center justify-center text-xs font-bold shadow-sm">
                                        {{ substr($user->name, 0, 1) }}
                                    </div>
                                    <div>
                                        <p class="text-sm font-medium text-gray-900 leading-tight">{{ $user->name }}
                                        </p>
                                        <p class="text-[10px] text-gray-500">{{ $user->email }}</p>
                                    </div>
                                </div>

                                {{-- 2. NÚT GỠ TỪNG NGƯỜI --}}
                                @can('roles.users.revoke')
                                    <div class="opacity-0 group-hover:opacity-100 transition-opacity">
                                        <button type="button"
                                            @click="openConfirm({
                                            action: `{{ route('admin.roles.users.revoke', ['role' => $role->id, 'user' => $user->id]) }}`,
                                            method: 'DELETE',
                                            type: 'warning',
                                            title: 'Gỡ người dùng?',
                                            message: `Bạn muốn gỡ <b>{{ $user->name }}</b> khỏi vai trò <b>{{ $role->name }}</b> này?`,
                                            buttonText: 'Gỡ bỏ',
                                        })"
                                            title="Gỡ người dùng này"
                                            class="w-7 h-7 flex items-center justify-center rounded-full text-gray-400 hover:text-orange-500 hover:bg-orange-50 transition">
                                            <i class="fa-solid fa-circle-minus text-lg"></i>
                                        </button>
                                    </div>
                                @endcan
                            </li>
                        @endforeach
                    </ul>
                @else
                    <div class="p-8 text-center flex flex-col items-center justify-center">
                        <div class="text-gray-400 opacity-60 mb-4 flex flex-col items-center">
                            <i class="fa-solid fa-user-slash text-3xl mb-2"></i>
                            <span class="text-sm italic">Chưa có người dùng nào thuộc vai trò này.</span>
                        </div>

                        @can('roles.users.create')
                            <button type="button"
                                @click="openAddUserModal('{{ route('admin.roles.users.create', $role->id) }}')"
                                class="group flex items-center gap-2 px-4 py-2 bg-indigo-50 hover:bg-indigo-100 text-indigo-600 rounded-lg text-sm font-bold transition border border-indigo-100 hover:border-indigo-200">

                                <div
                                    class="w-6 h-6 rounded-full bg-white text-indigo-500 flex items-center justify-center shadow-sm group-hover:scale-110 transition-transform">
                                    <i class="fa-solid fa-plus text-xs"></i>
                                </div>
                                <span>Thêm người dùng ngay</span>
                            </button>
                        @endcan
                    </div>
                @endif
            </div>
        </div>

        <div class="flex flex-col h-full">
            <h4 class="flex items-center gap-2 text-sm font-bold text-gray-800 mb-3 pb-2 border-b shrink-0">
                <i class="fa-solid fa-shield-halved text-green-500"></i>
                Quyền hạn ({{ $role->permissions->count() }})
            </h4>

            <div class="bg-white rounded-xl border border-gray-200 p-4 max-h-60 overflow-y-auto custom-scrollbar">
                @if ($groupedPermissions->count() > 0)

                    <div class="space-y-5">
                        {{-- VÒNG LẶP NHÓM --}}
                        @foreach ($groupedPermissions as $groupName => $permissions)
                            <div class="relative">
                                <h5
                                    class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-2 top-0 bg-white z-10 py-1">
                                    {{ $groupName ?: 'Khác (Chưa phân nhóm)' }}
                                </h5>

                                <div class="flex flex-wrap gap-2">
                                    @foreach ($permissions as $perm)
                                        <span
                                            class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-medium bg-green-50 text-green-700 border border-green-100 hover:bg-green-100 transition cursor-default">
                                            {{ $perm->name }}
                                            {{-- Gắn thuộc tính title tại đây để bổ sung mô tả thao tác --}}
                                            {{-- title="{{ $perm->desc }}" --}}
                                        </span>
                                    @endforeach
                                </div>
                            </div>

                            @if (!$loop->last)
                                <div class="border-b border-gray-100 border-dashed pt-4"></div>
                            @endif
                        @endforeach
                    </div>
                @else
                    <div class="h-full flex flex-col items-center justify-center text-gray-400 italic">
                        <i class="fa-regular fa-folder-open text-2xl mb-2 opacity-50"></i>
                        <span>Vai trò này chưa được cấp quyền nào.</span>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<div class="bg-gray-50 px-6 py-4 flex justify-end border-t border-gray-100">
    <button @click="closeShowModal()"
        class="px-5 py-2 bg-white border border-gray-300 text-gray-700 font-medium rounded-lg hover:bg-gray-100 transition shadow-sm">
        Đóng
    </button>
</div>
