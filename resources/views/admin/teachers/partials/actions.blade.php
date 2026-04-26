<div class="flex items-center justify-end gap-2">

    @if ($teacher->trashed())
        {{-- Nút Khôi phục --}}
        @can('teachers.restore')
            <button type="button"
                @click="openConfirm({
                    action: '{{ route('admin.teachers.restore', $teacher->id) }}',
                    method: 'POST',
                    type: 'success',
                    title: 'Khôi phục giáo viên?',
                    message: 'Giáo viên <b>{{ $teacher->name }}</b> sẽ được khôi phục.',
                    buttonText: 'Khôi phục ngay'
                })"
                class="w-8 h-8 rounded-full flex items-center justify-center bg-emerald-50 text-emerald-600 border border-emerald-100 hover:bg-emerald-100 transition shadow-sm"
                title="Khôi phục">
                <i class="fa-solid fa-rotate-left"></i>
            </button>
        @endcan

        {{-- Nút Xóa vĩnh viễn --}}
        @can('teachers.force-delete')
            <button type="button"
                @click="openConfirm({
                    action: '{{ route('admin.teachers.force-delete', $teacher->id) }}', 
                    method: 'DELETE',
                    type: 'danger',
                    title: 'Xóa vĩnh viễn?',
                    message: 'CẢNH BÁO: Giáo viên <b>{{ $teacher->name }}</b> sẽ bị xóa hoàn toàn.<br>Không thể hoàn tác!',
                    buttonText: 'Xóa vĩnh viễn'
                })"
                class="w-8 h-8 rounded-full flex items-center justify-center bg-red-50 text-red-500 border border-red-100 hover:bg-red-100 transition shadow-sm"
                title="Xóa vĩnh viễn">
                <i class="fa-solid fa-eraser"></i>
            </button>
        @endcan
    @else
        {{-- Nút Xem Lịch (Calendar) --}}
        @can('teachers.calendar')
            <a href="{{ route('admin.teachers.calendar', $teacher->id) }}"
                class="group flex items-center justify-center w-8 h-8 bg-orange-50 hover:bg-orange-500 text-orange-600 hover:text-white rounded-lg transition-all duration-300"
                title="Lịch dạy">
                <i class="fa-regular fa-calendar-days text-sm transform group-hover:scale-110 transition-transform"></i>
            </a>
        @endcan

        {{-- Nút Sửa --}}
        @can('teachers.edit')
            <a href="{{ route('admin.teachers.edit', $teacher->id) }}"
                class="w-8 h-8 flex items-center justify-center rounded-lg text-gray-400 hover:text-blue-600 hover:bg-blue-50 transition border border-transparent hover:border-blue-100"
                title="Chỉnh sửa hồ sơ">
                <i class="fa-solid fa-pen text-xs"></i>
            </a>
        @endcan

        {{-- Nút Xóa tạm thời (Soft Delete) --}}
        @can('teachers.destroy')
            <button
                @click="openConfirm({
                    action: '{{ route('admin.teachers.destroy', $teacher->id) }}',
                    method: 'DELETE',
                    type: 'danger',
                    title: 'Xóa giáo viên này?',
                    message: `Bạn muốn chuyển giáo viên <b>{{ $teacher->name }}</b> vào thùng rác?`,
                    buttonText: 'Xóa ngay'
                })"
                class="w-8 h-8 flex items-center justify-center rounded-lg text-gray-400 hover:text-red-600 hover:bg-red-50 transition border border-transparent hover:border-red-100"
                title="Xóa tạm thời">
                <i class="fa-solid fa-trash text-xs"></i>
            </button>
        @endcan
    @endif
</div>
