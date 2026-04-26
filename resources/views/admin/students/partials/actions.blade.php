<div class="flex items-center justify-end gap-2">

    @if ($student->trashed())
        {{-- Nút Khôi phục --}}
        @can('students.restore')
            <button type="button"
                @click="openConfirm({
                    action: '{{ route('admin.students.restore', $student->id) }}',
                    method: 'POST',
                    type: 'success',
                    title: 'Khôi phục học sinh?',
                    message: 'Học sinh <b>{{ $student->name }}</b> sẽ được khôi phục.',
                    buttonText: 'Khôi phục ngay'
                })"
                class="w-8 h-8 rounded-full flex items-center justify-center bg-emerald-50 text-emerald-600 border border-emerald-100 hover:bg-emerald-100 transition shadow-sm"
                title="Khôi phục">
                <i class="fa-solid fa-rotate-left"></i>
            </button>
        @endcan
    @else
        @can('students.submit')
            @if ($student->managers->isEmpty())
                <button
                    @click="openConfirm({
                    action: '{{ route('admin.students.submit', $student->id) }}',
                    method: 'PATCH',
                    type: 'info',
                    title: 'Phụ trách học viên này?',
                    message: `Bạn muốn phụ trách học viên <b>{{ $student->name }}</b> ?`,
                    buttonText: 'Xác nhận'
                })"
                    class="w-8 h-8 flex items-center justify-center rounded-lg text-gray-400 hover:text-blue-600 hover:bg-blue-50 transition border border-transparent hover:border-blue-100"
                    title="Nhận phụ trách học viên này">
                    <i class="fa-solid fa-user-check text-xs"></i>
                </button>
            @endif
        @endcan

        {{-- Nút Xem chi tiết --}}
        @can('students.detail')
            <a href="{{ route('admin.students.detail', $student->id) }}"
                class="w-8 h-8 flex items-center justify-center rounded-lg text-gray-400 hover:text-green-600 hover:bg-green-50 transition border border-transparent hover:border-green-100"
                title="Xem chi tiết học viên">
                <i class="fa-solid fa-eye text-xs"></i>
            </a>
        @endcan

        {{-- Nút Sửa --}}
        @can('students.edit')
            <a href="{{ route('admin.students.edit', $student->id) }}"
                class="w-8 h-8 flex items-center justify-center rounded-lg text-gray-400 hover:text-blue-600 hover:bg-blue-50 transition border border-transparent hover:border-blue-100"
                title="Chỉnh sửa hồ sơ">
                <i class="fa-solid fa-pen text-xs"></i>
            </a>
        @endcan

        {{-- Nút Xóa tạm thời (Soft Delete) --}}
        @can('students.destroy')
            <button
                @click="openConfirm({
                    action: '{{ route('admin.students.destroy', $student->id) }}',
                    method: 'DELETE',
                    type: 'danger',
                    title: 'Xóa học sinh này?',
                    message: `Bạn muốn chuyển học sinh <b>{{ $student->name }}</b> vào thùng rác?`,
                    buttonText: 'Xóa ngay'
                })"
                class="w-8 h-8 flex items-center justify-center rounded-lg text-gray-400 hover:text-red-600 hover:bg-red-50 transition border border-transparent hover:border-red-100"
                title="Xóa tạm thời">
                <i class="fa-solid fa-trash text-xs"></i>
            </button>
        @endcan
    @endif
</div>
