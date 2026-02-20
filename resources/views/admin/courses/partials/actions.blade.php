<div class="flex items-center justify-end gap-2">

    @if ($course->trashed())
        {{-- Nút Khôi phục (Sử dụng quyền edit) --}}
        @can('courses.restore')
            <button type="button"
                @click="openConfirm({
                    action: '{{ route('admin.courses.restore', $course->id) }}',
                    method: 'POST',
                    type: 'success',
                    title: 'Khôi phục khóa học?',
                    message: 'Khóa học <b>{{ $course->name }}</b> sẽ được khôi phục.',
                    buttonText: 'Khôi phục ngay'
                })"
                class="w-8 h-8 rounded-full flex items-center justify-center bg-emerald-50 text-emerald-600 border border-emerald-100 hover:bg-emerald-100 transition shadow-sm"
                title="Khôi phục">
                <i class="fa-solid fa-rotate-left"></i>
            </button>
        @endcan

        {{-- Nút Xóa vĩnh viễn --}}
        @can('courses.force-delete')
            <button type="button"
                @click="openConfirm({
                    action: '{{ route('admin.courses.force-delete', $course->id) }}', 
                    method: 'DELETE',
                    type: 'danger',
                    title: 'Xóa vĩnh viễn?',
                    message: 'CẢNH BÁO: Khóa học <b>{{ $course->name }}</b> sẽ bị xóa hoàn toàn.<br>Không thể hoàn tác!',
                    buttonText: 'Xóa vĩnh viễn'
                })"
                class="w-8 h-8 rounded-full flex items-center justify-center bg-red-50 text-red-500 border border-red-100 hover:bg-red-100 transition shadow-sm"
                title="Xóa vĩnh viễn">
                <i class="fa-solid fa-eraser"></i>
            </button>
        @endcan
    @else
        <a href="{{ route('courses.detail', $course->slug) }}" target="_blank"
            class="w-8 h-8 flex items-center justify-center rounded-lg text-gray-400 hover:text-blue-600 hover:bg-blue-50 transition border border-transparent hover:border-blue-100"
            title="Xem">
            <i class="fa-solid fa-eye text-xs"></i>
        </a>
        {{-- Nút Sửa --}}
        @can('courses.edit')
            <a href="{{ route('admin.courses.edit', $course->id) }}"
                class="w-8 h-8 flex items-center justify-center rounded-lg text-gray-400 hover:text-blue-600 hover:bg-blue-50 transition border border-transparent hover:border-blue-100"
                title="Chỉnh sửa">
                <i class="fa-solid fa-pen text-xs"></i>
            </a>
        @endcan

        {{-- Nút Xóa tạm thời (Soft Delete) --}}
        @can('courses.destroy')
            <button
                @click="openConfirm({
                    action: '{{ route('admin.courses.destroy', $course->id) }}',
                    method: 'DELETE',
                    type: 'danger',
                    title: 'Xóa khóa học này?',
                    message: `Bạn muốn xóa khóa học <b>{{ $course->name }}</b>?`,
                    buttonText: 'Xóa ngay'
                })"
                class="w-8 h-8 flex items-center justify-center rounded-lg text-gray-400 hover:text-red-600 hover:bg-red-50 transition border border-transparent hover:border-red-100"
                title="Xóa tạm thời">
                <i class="fa-solid fa-trash text-xs"></i>
            </button>
        @endcan
    @endif
</div>
