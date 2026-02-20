<div class="flex items-center justify-end gap-2">
    @php
        $data = ['id' => $cat->id, 'name' => $cat->name, 'slug' => $cat->slug, 'type' => $cat->type];
        $json_data = json_encode($data);
    @endphp

    @if ($cat->trashed())
        {{-- Nút Khôi phục (Sử dụng quyền edit) --}}
        @can('categories.restore')
            <button type="button"
                @click="openConfirm({
                    action: '{{ route('admin.categories.restore', $cat->id) }}',
                    method: 'POST',
                    type: 'success',
                    title: 'Khôi phục danh mục?',
                    message: 'Danh mục <b>{{ $cat->name }}</b> sẽ được khôi phục.',
                    buttonText: 'Khôi phục ngay'
                })"
                class="w-8 h-8 rounded-full flex items-center justify-center bg-emerald-50 text-emerald-600 border border-emerald-100 hover:bg-emerald-100 transition shadow-sm"
                title="Khôi phục">
                <i class="fa-solid fa-rotate-left"></i>
            </button>
        @endcan

        {{-- Nút Xóa vĩnh viễn --}}
        @can('categories.force-delete')
            <button type="button"
                @click="openConfirm({
                    action: '{{ route('admin.categories.force-delete', $cat->id) }}', 
                    method: 'DELETE',
                    type: 'danger',
                    title: 'Xóa vĩnh viễn?',
                    message: 'CẢNH BÁO: Danh mục <b>{{ $cat->name }}</b> sẽ bị xóa hoàn toàn.<br>Không thể hoàn tác!',
                    buttonText: 'Xóa vĩnh viễn'
                })"
                class="w-8 h-8 rounded-full flex items-center justify-center bg-red-50 text-red-500 border border-red-100 hover:bg-red-100 transition shadow-sm"
                title="Xóa vĩnh viễn">
                <i class="fa-solid fa-eraser"></i>
            </button>
        @endcan
    @else
        {{-- Nút Sửa --}}
        @can('categories.edit')
            <button @click="openModal('edit', '{{ route('admin.categories.update', $cat->id) }}', {{ $json_data }})"
                class="w-8 h-8 flex items-center justify-center rounded-lg text-gray-400 hover:text-blue-600 hover:bg-blue-50 transition border border-transparent hover:border-blue-100"
                title="Chỉnh sửa">
                <i class="fa-solid fa-pen text-xs"></i>
            </button>
        @endcan

        {{-- Nút Xóa tạm thời (Soft Delete) --}}
        @can('categories.destroy')
            <button
                @click="openConfirm({
                    action: '{{ route('admin.categories.destroy', $cat->id) }}',
                    method: 'DELETE',
                    type: 'danger',
                    title: 'Xóa danh mục này?',
                    message: `Bạn muốn xóa danh mục <b>{{ $cat->name }}</b>?`,
                    buttonText: 'Xóa ngay'
                })"
                class="w-8 h-8 flex items-center justify-center rounded-lg text-gray-400 hover:text-red-600 hover:bg-red-50 transition border border-transparent hover:border-red-100"
                title="Xóa tạm thời">
                <i class="fa-solid fa-trash text-xs"></i>
            </button>
        @endcan
    @endif
</div>
