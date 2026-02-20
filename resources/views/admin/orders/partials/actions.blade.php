<div class="flex items-center justify-end gap-2">

    @can('orders.detail')
        <a href="{{ route('admin.orders.detail', $order->id) }}"
            class="w-8 h-8 rounded-lg flex items-center justify-center bg-white border border-gray-200 text-gray-500 hover:bg-blue-50 hover:text-blue-600 hover:border-blue-200 transition shadow-sm"
            title="Xem chi tiết">
            <i class="fa-solid fa-eye"></i>
        </a>
    @endcan


</div>
