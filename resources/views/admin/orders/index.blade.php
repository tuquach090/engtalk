@extends('layouts.admin')

@section('title', 'Quản lý Hóa đơn')

@section('styles')
    <style>
        .status-paid {
            @apply bg-green-50 text-green-700 border-green-100;
        }

        .status-pending {
            @apply bg-orange-50 text-orange-700 border-orange-100;
        }

        .status-cancelled {
            @apply bg-red-50 text-red-700 border-red-100;
        }

        .status-refunded {
            @apply bg-purple-50 text-purple-700 border-purple-100;
        }

        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }

        .no-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
    </style>
@endsection

@section('content')
    <div x-data="{}" class="space-y-8">

        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <h2 class="text-2xl font-black text-gray-800">Quản lý Đơn hàng</h2>
                <p class="text-gray-500 text-sm mt-1">Theo dõi, xử lý và quản lý tất cả đơn hàng của học viên.</p>
            </div>

            <div class="flex gap-2">
                {{-- <button
                    class="flex items-center gap-2 px-5 py-3 bg-white border border-gray-200 text-gray-600 font-bold rounded-xl hover:bg-gray-50 transition shadow-sm">
                    <i class="fa-solid fa-file-export"></i> Xuất Excel
                </button> --}}
            </div>
        </div>

        <div class="bg-white rounded-[2rem] shadow-sm border border-gray-100 overflow-hidden">

            <form method="GET" action="{{ route('admin.orders') }}"
                class="p-4 md:p-6 border-b border-gray-50 flex flex-col lg:flex-row gap-4 justify-between items-start lg:items-center">

                {{-- Search Box --}}
                <div class="relative w-full lg:w-96">
                    <i class="fa-solid fa-magnifying-glass absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                    <input type="text" name="search" value="{{ request('search') }}" onchange="this.form.submit()"
                        placeholder="Tìm mã đơn, tên, email..."
                        class="w-full pl-10 pr-4 py-2.5 bg-gray-50 border-none rounded-xl text-sm focus:ring-2 focus:ring-blue-100 outline-none transition font-medium">
                </div>

                {{-- Filters --}}
                <div class="flex items-center gap-3 w-full lg:w-auto overflow-x-auto pb-2 lg:pb-0 no-scrollbar">

                    {{-- Date Filter --}}
                    <input type="date" name="date" value="{{ request('date') }}" onchange="this.form.submit()"
                        class="px-4 py-2.5 bg-white border border-gray-200 rounded-xl text-sm font-bold text-gray-600 outline-none focus:border-blue-500 cursor-pointer min-w-[140px]">

                    {{-- Status Filter --}}
                    <select name="status" onchange="this.form.submit()"
                        class="px-4 py-2.5 bg-white border border-gray-200 rounded-xl text-sm font-bold text-gray-600 outline-none focus:border-blue-500 cursor-pointer min-w-[140px] flex-shrink-0">
                        <option value="">Tất cả trạng thái</option>
                        @foreach ($statuses as $k => $status)
                            <option value="{{ $k }}" {{ request('status') == $k ? 'selected' : '' }}>
                                {{ $status }}</option>
                        @endforeach
                    </select>

                    {{-- Method Filter --}}
                    <select name="method" onchange="this.form.submit()"
                        class="px-4 py-2.5 bg-white border border-gray-200 rounded-xl text-sm font-bold text-gray-600 outline-none focus:border-blue-500 cursor-pointer min-w-[140px] flex-shrink-0">
                        <option value="">Phương thức</option>
                        @foreach ($methods as $method)
                            <option value="{{ $method->id }}" {{ request('method') == $method->id ? 'selected' : '' }}>
                                {{ $method->name }}</option>
                        @endforeach
                    </select>

                    <button type="submit"
                        class="px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-xl transition flex-shrink-0 shadow-lg shadow-blue-200 font-bold">
                        <i class="fa-solid fa-filter mr-1"></i> Lọc
                    </button>

                    <a href="{{ route('admin.orders') }}"
                        class="px-4 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-600 rounded-xl transition flex-shrink-0"
                        title="Reset">
                        <i class="fa-solid fa-rotate-right"></i>
                    </a>
                </div>
            </form>
        </div>

        <div class="bg-white rounded-[2rem] shadow-sm border border-gray-100 overflow-hidden">

            <div class="overflow-x-auto w-full">
                <table class="w-full text-left border-collapse min-w-[900px] md:min-w-full">
                    <thead class="bg-gray-50/50 border-b border-gray-100">
                        <tr class="text-gray-400 text-xs uppercase tracking-wider">
                            <th class="py-4 pl-6 font-bold w-48">Mã Đơn / Ngày tạo</th>
                            <th class="py-4 font-bold">Khách hàng</th>
                            <th class="py-4 font-bold hidden md:table-cell">Chi tiết Gói & Ghi chú</th>
                            <th class="py-4 font-bold text-right md:text-left">Thanh toán</th>
                            <th class="py-4 font-bold hidden lg:table-cell">Phương thức</th>
                            <th class="py-4 font-bold">Trạng thái</th>
                            <th class="py-4 font-bold text-right pr-6 w-32">Hành động</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm font-medium text-gray-700 divide-y divide-gray-50">

                        @forelse($orders as $order)
                            <tr class="hover:bg-gray-50 transition-colors group">

                                {{-- 1. Mã đơn hàng & Ngày tạo --}}
                                <td class="py-4 pl-6 align-top">
                                    <span
                                        class="font-mono font-bold text-blue-600 block text-base">#{{ $order->order_code }}</span>
                                    <div class="flex flex-col gap-0.5 mt-1">
                                        <span class="text-xs text-gray-400" title="Ngày tạo">
                                            <i
                                                class="fa-regular fa-clock mr-1"></i>{{ $order->created_at->format('d/m/Y H:i') }}
                                        </span>
                                        @if ($order->paid_at)
                                            <span class="text-xs text-green-600 font-bold" title="Ngày thanh toán">
                                                <i
                                                    class="fa-solid fa-check-double mr-1"></i>{{ \Carbon\Carbon::parse($order->paid_at)->format('d/m/Y') }}
                                            </span>
                                        @endif
                                    </div>
                                </td>

                                {{-- 2. Khách hàng (Thêm SĐT) --}}
                                <td class="py-4 align-top">
                                    <div class="flex items-start gap-3">
                                        <div>
                                            <p class="font-bold text-gray-900 line-clamp-1">{{ $order->user_name }}</p>
                                            <div class="flex flex-col text-xs text-gray-500 mt-0.5 space-y-0.5">
                                                <a href="mailto:{{ $order->user_email }}"
                                                    class="hover:text-blue-600 transition truncate max-w-[150px]">
                                                    {{ $order->user_email }}
                                                </a>
                                                @if ($order->user_phone)
                                                    <a href="tel:{{ $order->user_phone }}"
                                                        class="hover:text-blue-600 transition">
                                                        <i
                                                            class="fa-solid fa-phone text-[10px] mr-1"></i>{{ $order->user_phone }}
                                                    </a>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </td>

                                {{-- 3. Gói học & Ghi chú (Kết hợp Note và Cancel Reason) --}}
                                <td class="py-4 align-top hidden md:table-cell">
                                    <div class="max-w-[250px]">
                                        {{-- Danh sách gói học --}}
                                        <div class="mb-2">
                                            @foreach ($order->items->take(1) as $item)
                                                <p class="text-gray-900 font-semibold truncate"
                                                    title="{{ $item->course_name }}">
                                                    {{ $item->course_name }}
                                                </p>
                                            @endforeach
                                            @if ($order->items->count() > 1)
                                                <p class="text-xs text-gray-500 font-medium">
                                                    +{{ $order->items->count() - 1 }} khóa khác</p>
                                            @endif
                                        </div>

                                        {{-- Ghi chú của khách (Nếu có) --}}
                                        @if ($order->note)
                                            <div class="bg-yellow-50 text-yellow-800 text-xs px-2 py-1.5 rounded-lg border border-yellow-100 inline-block max-w-full truncate"
                                                title="Ghi chú: {{ $order->note }}">
                                                <i class="fa-regular fa-comment-dots mr-1"></i>"{{ $order->note }}"
                                            </div>
                                        @endif

                                        {{-- Lý do hủy (Nếu có) --}}
                                        @if (($order->status === 'cancelled' || $order->status == $OrderClass::STATUS_FAILED) && $order->cancel_reason)
                                            <div class="mt-1 text-xs text-red-500 italic"
                                                title="Lý do hủy: {{ $order->cancel_reason }}">
                                                <i class="fa-solid fa-circle-info mr-1"></i>Lý do:
                                                {{ Str::limit($order->cancel_reason, 30) }}
                                            </div>
                                        @endif
                                    </div>
                                </td>

                                {{-- 4. Tổng tiền & Voucher --}}
                                <td class="py-4 align-top text-right md:text-left">
                                    <div class="flex flex-col items-end md:items-start">
                                        <span
                                            class="font-black text-gray-900 text-base">{{ number_format($order->total_amount) }}đ</span>

                                        {{-- Nếu có giảm giá Voucher --}}
                                        @if ($order->voucher_discount_amount > 0)
                                            <div class="text-xs text-gray-400 line-through mt-0.5">
                                                {{ number_format($order->subtotal) }}đ
                                            </div>
                                            <span
                                                class="text-[10px] font-bold text-red-500 bg-red-50 px-1.5 py-0.5 rounded border border-red-100 mt-1 inline-block"
                                                title="Mã: {{ $order->voucher_code }}">
                                                -{{ number_format($order->voucher_discount_amount) }}đ
                                                ({{ $order->voucher_code }})
                                            </span>
                                        @endif

                                        {{-- Mobile: Hiện phương thức ở đây --}}
                                        <p
                                            class="text-xs text-gray-400 block lg:hidden mt-1 flex items-center justify-between gap-1">
                                            @php
                                                $icon = '<i class="fa-solid fa-building-columns"></i>';
                                                $method = $PaymentClass::getMethodById($order->payment_method);
                                                if ($method->icon_type == 'svg') {
                                                    $icon = "<img src=\"{$method->icon}\" alt=\"{$method->name}\" class=\"w-5\">";
                                                } else {
                                                    $icon = "<i class=\"{$method->icon} text-lg\"></i>";
                                                }
                                            @endphp
                                            {!! $icon !!} {{ $method->name }}
                                        </p>
                                    </div>
                                </td>

                                {{-- 5. Phương thức (Desktop) --}}
                                <td class="py-4 align-top hidden lg:table-cell">
                                    <div class="flex items-center gap-2">
                                        <div class="text-{{ $order->payment_color }}-600 w-5 text-center">
                                            {!! $order->payment_icon_html !!}
                                        </div>
                                        <div>
                                            <span
                                                class="text-gray-700 text-xs font-bold block flex justify-between items-center gap-1">
                                                @php
                                                    $icon = '<i class="fa-solid fa-building-columns"></i>';
                                                    $method = $PaymentClass::getMethodById($order->payment_method);
                                                    if ($method->icon_type == 'svg') {
                                                        $icon = "<img src=\"{$method->icon}\" alt=\"{$method->name}\" class=\"w-5\">";
                                                    } else {
                                                        $icon = "<i class=\"{$method->icon} text-lg\"></i>";
                                                    }
                                                @endphp
                                                {!! $icon !!} {{ $method->name }}
                                            </span>
                                        </div>
                                    </div>
                                </td>

                                {{-- 6. Trạng thái --}}
                                <td class="py-4 align-top">
                                    @php $color = $order->status_color; @endphp
                                    <span
                                        class="inline-flex items-center px-2.5 py-1 rounded-full bg-{{ $color }}-50 text-{{ $color }}-700 text-[10px] font-bold border border-{{ $color }}-100 whitespace-nowrap">
                                        {{ $order->status_label }}
                                    </span>
                                </td>

                                {{-- 7. Hành động --}}
                                <td class="py-4 align-top text-right pr-6">
                                    @include('admin.orders.partials.actions')
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="py-12 text-center text-gray-400">
                                    <div class="flex flex-col items-center justify-center">
                                        <div
                                            class="w-16 h-16 bg-gray-50 rounded-full flex items-center justify-center mb-3">
                                            <i class="fa-solid fa-box-open text-2xl text-gray-300"></i>
                                        </div>
                                        <p class="font-medium">Không tìm thấy đơn hàng nào.</p>
                                        <p class="text-xs mt-1">Thử thay đổi bộ lọc hoặc tìm kiếm từ khóa khác.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse

                    </tbody>
                </table>
            </div>

            <div class="p-4 md:p-6 border-t border-gray-50">
                {{ $orders ?? $orders->links() }} {{-- Laravel Pagination mặc định --}}
            </div>

        </div>
    </div>
@endsection
