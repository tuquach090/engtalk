<div class="flex items-center justify-end gap-2">

    @if ($voucher->trashed())
        {{-- CASE 1: ĐÃ XÓA MỀM (Trong thùng rác) --}}

        {{-- Nút Khôi phục --}}
        @can('vouchers.restore')
            <button type="button"
                @click="openConfirm({
                    action: '{{ route('admin.vouchers.restore', $voucher->id) }}',
                    method: 'POST',
                    type: 'success',
                    title: 'Khôi phục voucher?',
                    message: 'Voucher <b>{{ $voucher->name }}</b> sẽ được khôi phục.',
                    buttonText: 'Khôi phục ngay'
                })"
                class="w-8 h-8 rounded-full flex items-center justify-center bg-emerald-50 text-emerald-600 border border-emerald-100 hover:bg-emerald-100 transition shadow-sm"
                title="Khôi phục">
                <i class="fa-solid fa-rotate-left text-xs"></i>
            </button>
        @endcan

        {{-- Nút Xóa vĩnh viễn --}}
        @can('vouchers.destroy')
            <button type="button"
                @click="openConfirm({
                    action: '{{ route('admin.vouchers.destroy', $voucher->id) }}',
                    method: 'DELETE',
                    type: 'danger',
                    title: 'Xóa vĩnh viễn?',
                    message: 'CẢNH BÁO: Voucher <b>{{ $voucher->code }}</b> sẽ bị xóa hoàn toàn khỏi hệ thống.<br>Không thể khôi phục!',
                    buttonText: 'Xóa vĩnh viễn'
                })"
                class="w-8 h-8 flex items-center justify-center rounded-full bg-red-50 text-red-600 hover:bg-red-100 transition z-10"
                title="Xóa vĩnh viễn">
                <i class="fa-solid fa-eraser text-xs"></i>
            </button>
        @endcan
    @else
        {{-- CASE 2: ĐANG HOẠT ĐỘNG --}}

        {{-- Nút Sửa --}}
        @can('vouchers.edit')
            <a href="{{ route('admin.vouchers.edit', $voucher->id) }}"
                class="w-8 h-8 flex items-center justify-center rounded-full text-gray-400 hover:text-blue-600 hover:bg-blue-50 transition z-10">
                <i class="fa-solid fa-pen text-xs"></i>
            </a>
        @endcan

        {{-- Nút Xóa tạm (Soft Delete) --}}
        @can('vouchers.destroy')
            <button type="button"
                @click="openConfirm({
                    action: '{{ route('admin.vouchers.destroy', $voucher->id) }}',
                    method: 'DELETE',
                    type: 'danger',
                    title: 'Xóa voucher này?',
                    message: 'Voucher <b>{{ $voucher->code }}</b> sẽ được chuyển vào thùng rác.',
                    buttonText: 'Xóa tạm'
                })"
                class="w-8 h-8 flex items-center justify-center rounded-full text-gray-400 hover:text-red-600 hover:bg-red-50 transition z-10">
                <i class="fa-solid fa-trash text-xs"></i>
            </button>
        @endcan
    @endif

</div>
