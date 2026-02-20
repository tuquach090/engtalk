<div class="flex items-center gap-2">
    <button @click="openLinksModal('{{ $menu->name }}', {{ Js::from($menu->items->pluck('name')->toArray()) }})"
        class="w-8 h-8 rounded-lg bg-purple-50 text-purple-600 flex items-center justify-center hover:bg-purple-600 hover:text-white transition"
        title="Xem toàn bộ cấu trúc">
        <i class="fa-solid fa-sitemap text-xs"></i>
    </button>

    {{-- Nút Sửa --}}
    @can('menus.edit')
        <a href="{{ route('admin.menus.edit', $menu->id) }}"
            class="w-8 h-8 flex items-center justify-center rounded-lg text-gray-400 hover:text-blue-600 hover:bg-blue-50 transition border border-transparent hover:border-blue-100"
            title="Chỉnh sửa">
            <i class="fa-solid fa-pen text-xs"></i>
        </a>
    @endcan

    {{-- Nút Xóa tạm thời (Soft Delete) --}}
    @can('menus.destroy')
        <button
            @click="openConfirm({
                    action: '{{ route('admin.menus.destroy', $menu->id) }}',
                    method: 'DELETE',
                    type: 'danger',
                    title: 'Xóa menu này?',
                    message: `Bạn muốn xóa menu <b>{{ $menu->name }}</b>?`,
                    buttonText: 'Xóa ngay'
                })"
            class="w-8 h-8 flex items-center justify-center rounded-lg text-gray-400 hover:text-red-600 hover:bg-red-50 transition border border-transparent hover:border-red-100"
            title="Xóa tạm thời">
            <i class="fa-solid fa-trash text-xs"></i>
        </button>
    @endcan
</div>
