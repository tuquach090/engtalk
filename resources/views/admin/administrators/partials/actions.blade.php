<div class="flex items-center justify-end gap-2">
    @php
        // Chuẩn bị JSON data cho Modal Edit
        $data = [
            'id' => $admin->id,
            'name' => $admin->name,
            'email' => $admin->email,
            'role_ids' => $admin->roles->pluck('id')->toArray(),
            'status' => !empty($admin->email_verified_at) ? 1 : 0,
        ];
        $json_data = json_encode($data);
    @endphp

    {{-- CASE 1: NẾU LÀ SUPERADMIN --}}
    {{-- Logic của bạn đang chặn thao tác trên SuperAdmin, hiển thị icon Lock --}}
    @if ($admin->hasRole('SUPERADMIN'))
        <button type="button"
            class="w-8 h-8 rounded-lg flex items-center justify-center bg-gray-100 text-gray-400 cursor-not-allowed"
            title="Tài khoản này được bảo vệ (Protected)">
            <i class="fa-solid fa-user-lock"></i>
        </button>

        {{-- CASE 2: NẾU ĐÃ BỊ XÓA MỀM (TRASHED) --}}
    @elseif ($admin->trashed())
        {{-- Quyền Khôi phục --}}
        @can('administrators.restore')
            <button type="button"
                @click="openConfirm({
                    action: '{{ route('admin.administrators.restore', $admin->id) }}',
                    method: 'POST',
                    type: 'success',
                    title: 'Khôi phục tài khoản?',
                    message: 'Tài khoản <b>{{ $admin->name }}</b> sẽ được khôi phục.',
                    buttonText: 'Khôi phục'
                })"
                class="w-8 h-8 rounded-full flex items-center justify-center bg-emerald-50 text-emerald-600 border border-emerald-100 hover:bg-emerald-100 transition shadow-sm"
                title="Khôi phục">
                <i class="fa-solid fa-rotate-left"></i>
            </button>
        @endcan

        {{-- Quyền Xóa vĩnh viễn --}}
        @can('administrators.force-delete')
            <button type="button"
                @click="openConfirm({
                    action: '{{ route('admin.administrators.force-delete', $admin->id) }}', 
                    method: 'DELETE',
                    type: 'danger',
                    title: 'Xóa vĩnh viễn?',
                    message: 'CẢNH BÁO: Tài khoản <b>{{ $admin->name }}</b> sẽ bị xóa hoàn toàn khỏi hệ thống.',
                    buttonText: 'Xóa vĩnh viễn'
                })"
                class="w-8 h-8 rounded-full flex items-center justify-center bg-red-50 text-red-500 border border-red-100 hover:bg-red-100 transition shadow-sm"
                title="Xóa vĩnh viễn">
                <i class="fa-solid fa-eraser"></i>
            </button>
        @endcan
    @else
        {{-- Quyền Update --}}
        @can('administrators.edit')
            <button type="button"
                @click="openModal('edit', '{{ route('admin.administrators.update', $admin->id) }}', {{ $json_data }})"
                class="w-8 h-8 flex items-center justify-center rounded-lg text-gray-400 hover:text-blue-600 hover:bg-blue-50 transition border border-transparent hover:border-blue-100"
                title="Chỉnh sửa">
                <i class="fa-solid fa-pen text-xs"></i>
            </button>
        @endcan

        {{-- Quyền Delete (Soft) --}}
        @can('administrators.destroy')
            <button type="button"
                @click="openConfirm({
                    action: '{{ route('admin.administrators.destroy', $admin->id) }}',
                    method: 'DELETE',
                    type: 'danger',
                    title: 'Xóa tài khoản này?',
                    message: `Bạn muốn xóa <b>{{ $admin->name }}</b>?`,
                    buttonText: 'Xóa ngay'
                })"
                class="w-8 h-8 flex items-center justify-center rounded-lg text-gray-400 hover:text-red-600 hover:bg-red-50 transition border border-transparent hover:border-red-100"
                title="Xóa tạm thời">
                <i class="fa-solid fa-trash text-xs"></i>
            </button>
        @endcan
    @endif
</div>
