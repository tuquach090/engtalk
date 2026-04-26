@extends('layouts.app')

@section('title', 'Chi tiết Đơn hàng #' . $order->order_code)

@section('content')

    <div class="max-w-7xl mx-auto py-8 px-4">

        {{-- Nút quay lại --}}
        <div class="mb-6">
            <a href="{{ route('student.index') }}"
                class="flex items-center gap-2 text-sm font-bold text-gray-500 hover:text-gray-900 transition">
                <i class="fa-solid fa-arrow-left"></i> Quay lại danh sách đơn hàng
            </a>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

            {{-- CỘT TRÁI: BIÊN LAI --}}
            <div class="lg:col-span-8 space-y-6">

                <div
                    class="bg-white rounded-[1.5rem] shadow-sm border border-gray-100 overflow-hidden relative print:shadow-none print:border-none">

                    {{-- Con dấu Status (Watermark) --}}
                    <div class="absolute top-0 right-0 p-6 md:p-10 pointer-events-none overflow-hidden z-0">
                        <div
                            class="border-4 border-{{ $order->status_color }}-500 text-{{ $order->status_color }}-500 font-black text-xl px-4 py-2 rounded uppercase tracking-widest transform rotate-[-15deg] opacity-20 whitespace-nowrap">
                            {{ Str::upper($order->status_label) }}
                        </div>
                    </div>

                    <div class="p-8 md:p-10 relative z-10">

                        {{-- Header Biên lai --}}
                        <div class="flex flex-col md:flex-row justify-between items-start mb-10">
                            <div>
                                <h1 class="text-3xl font-black text-gray-900 tracking-tight flex items-center gap-2">
                                    <i class="fa-solid fa-graduation-cap text-blue-600"></i> One2Eng
                                </h1>
                                <p class="text-xs text-gray-500 mt-2 max-w-xs leading-relaxed">
                                    Nền tảng học tiếng Anh trực tuyến<br>
                                    Hotline: {{ $globalData['settings']['hotline'] ?? '1900 1234 5678' }}<br>
                                    Email: {{ $globalData['settings']['email'] ?? 'support@one2eng.vn' }}
                                </p>
                            </div>
                            <div class="text-left md:text-right mt-6 md:mt-0">
                                <h2 class="text-lg font-bold uppercase tracking-widest text-gray-300">BIÊN LAI</h2>
                                <p class="text-base font-mono font-bold text-gray-900 mt-1">#{{ $order->order_code }}</p>
                                <p class="text-xs text-gray-500 mt-1">Ngày tạo: {{ $order->created_at->format('d/m/Y') }}
                                </p>

                                @if ($order->status == $OrderClass::STATUS_PAID && $order->paid_at)
                                    <p class="text-xs text-green-600 font-bold mt-1">
                                        <i class="fa-solid fa-check-circle"></i> Đã thanh toán:
                                        {{ $order->paid_at->format('d/m/Y') }}
                                    </p>
                                @endif
                            </div>
                        </div>

                        <div class="border-t border-gray-100 my-6"></div>

                        {{-- Thông tin khách & Thanh toán --}}
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">
                            <div>
                                <h3 class="text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-2">Thông tin
                                    khách hàng</h3>
                                <h4 class="font-bold text-gray-900 text-base">{{ $order->user_name }}</h4>
                                <p class="text-sm text-gray-600 mt-1">{{ $order->user_email }}</p>
                                <p class="text-sm text-gray-600">{{ $order->user_phone ?? '--' }}</p>
                            </div>
                            <div class="md:text-right">
                                <h3 class="text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-2">Phương thức
                                    thanh toán</h3>
                                <div
                                    class="inline-flex items-center gap-2 bg-gray-50 px-3 py-1.5 rounded-lg border border-gray-100">
                                    <div class="text-blue-600 w-4 flex justify-center">
                                        @php
                                            $icon = '<i class="fa-solid fa-building-columns"></i>';
                                            $method = $PaymentClass::getMethodById($order->payment_method);
                                            if ($method->icon_type == 'svg') {
                                                $icon = "<img src=\"{$method->icon}\" alt=\"{$method->name}\">";
                                            } else {
                                                $icon = "<i class=\"{$method->icon}\"></i>";
                                            }
                                        @endphp

                                        {!! $icon !!}
                                    </div>
                                    <span class="font-bold text-xs text-gray-700">{{ $order->payment_method_label }}</span>
                                </div>

                                @if ($order->payment_method == $PaymentClass::METHOD_BANK)
                                    <div class="mt-2 text-xs text-gray-500">
                                        <p class="font-mono">
                                            {{ $globalData['settings']['bank']['code'] . ' - ' . $globalData['settings']['bank']['account_no'] }}
                                        </p>
                                        <p> {{ $globalData['settings']['bank']['account_name'] }}
                                        </p>
                                    </div>
                                @endif

                            </div>
                        </div>

                        {{-- Bảng sản phẩm --}}
                        <div class="overflow-x-auto mb-6">
                            <table class="w-full text-left border-collapse">
                                <thead>
                                    <tr class="border-b-2 border-gray-100">
                                        <th class="py-2 font-bold text-[10px] text-gray-500 uppercase tracking-wider w-1/2">
                                            Khóa học / Dịch vụ</th>
                                        <th
                                            class="py-2 font-bold text-[10px] text-gray-500 uppercase tracking-wider text-right">
                                            Đơn giá</th>
                                        <th
                                            class="py-2 font-bold text-[10px] text-gray-500 uppercase tracking-wider text-right">
                                            Giảm giá</th>
                                        <th
                                            class="py-2 font-bold text-[10px] text-gray-500 uppercase tracking-wider text-right">
                                            Thành tiền</th>
                                    </tr>
                                </thead>
                                <tbody class="text-sm text-gray-700">
                                    @foreach ($order->items as $item)
                                        <tr class="border-b border-gray-50 last:border-none">
                                            <td class="py-3 pr-2">
                                                <p class="font-bold text-gray-900 line-clamp-2">{{ $item->course_name }}
                                                </p>
                                                <p class="text-[10px] text-gray-500 mt-0.5">Gói {{ $item->duration_month }}
                                                    tháng</p>
                                            </td>
                                            <td class="py-3 text-right text-gray-500 whitespace-nowrap">
                                                {{ number_format($item->price) }}đ
                                            </td>
                                            <td class="py-3 text-right text-red-500 whitespace-nowrap text-xs">
                                                -{{ number_format($item->discount_value) }}{{ $item->discount_type == 'percent' ? '%' : 'đ' }}
                                            </td>
                                            <td class="py-3 text-right font-bold text-gray-900 whitespace-nowrap">
                                                {{ number_format($item->sale_price) }}đ
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        {{-- Tổng tiền --}}
                        <div class="flex justify-end">
                            <div class="w-full md:w-1/2 space-y-2">
                                <div class="flex justify-between text-xs text-gray-600">
                                    <span>Tạm tính</span>
                                    <span class="font-medium">{{ $NumberHelper::formatCurrency($order->subtotal) }}</span>
                                </div>

                                @if ($order->voucher_code)
                                    <div class="flex justify-between text-xs text-red-500">
                                        <span>Mã giảm giá ({{ $order->voucher_code }})</span>
                                        <span
                                            class="font-medium">-{{ $NumberHelper::formatCurrency($order->voucher_discount_amount) }}</span>
                                    </div>
                                @endif

                                <div class="border-t border-gray-100 pt-2 flex justify-between items-end">
                                    <span class="font-bold text-gray-900 text-sm">Tổng cộng</span>
                                    <span
                                        class="text-xl font-black text-blue-600">{{ $NumberHelper::formatCurrency($order->total_amount) }}</span>
                                </div>
                            </div>
                        </div>

                        {{-- Ghi chú --}}
                        @if ($order->note)
                            <div class="space-y-3 mt-8">
                                <div
                                    class="p-3 bg-yellow-50 rounded-lg border border-yellow-100 text-xs text-yellow-800 flex gap-2">
                                    <i class="fa-regular fa-comment-dots mt-0.5"></i>
                                    <div><span class="font-bold">Ghi chú của bạn:</span> "{{ $order->note }}"</div>
                                </div>
                            </div>
                        @endif

                        <div class="mt-12 pt-6 border-t border-gray-100">
                            <div
                                class="bg-blue-50/50 rounded-xl p-4 flex flex-col md:flex-row items-start md:items-center gap-4 border border-blue-100">
                                <div
                                    class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center text-blue-600 flex-shrink-0">
                                    <i class="fa-solid fa-shield-halved text-lg"></i>
                                </div>
                                <div class="flex-1">
                                    <h4 class="text-xs font-bold text-gray-900 uppercase">Cam kết chất lượng</h4>
                                    <p class="text-[11px] text-gray-600 mt-1 leading-relaxed">
                                        Khóa học được bảo hành trọn đời. Nếu gặp vấn đề kỹ thuật, vui lòng liên hệ CSKH
                                        trong
                                        vòng 24h.
                                        Biên lai này có giá trị chứng thực thanh toán hợp lệ tại One2Eng.
                                    </p>
                                </div>
                                <div class="hidden md:block w-px h-8 bg-blue-200"></div>
                                <div class="flex-shrink-0 text-right">
                                    <a href="{{ route('pages', ['slug' => 'dieu-khoan-dich-vu']) }}"
                                        class="text-xs font-bold text-blue-600 hover:underline">Điều khoản dịch vụ
                                        <i class="fa-solid fa-arrow-right ml-1"></i></a>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

            {{-- CỘT PHẢI: TRẠNG THÁI & LỊCH SỬ --}}
            <div class="lg:col-span-4 space-y-6 lg:sticky lg:top-6">

                {{-- 1. Card Trạng Thái --}}
                <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100">
                    <h3 class="font-bold text-gray-900 mb-4 border-b border-gray-100 pb-2">Trạng thái đơn hàng</h3>

                    <div class="text-center py-4">
                        {{-- Icon trạng thái --}}
                        <div
                            class="w-16 h-16 mx-auto bg-{{ $order->status_color }}-100 rounded-full flex items-center justify-center mb-3">
                            @if ($order->status == 'paid')
                                <i class="fa-solid fa-check text-2xl text-{{ $order->status_color }}-600"></i>
                            @elseif($order->status == 'pending')
                                <i
                                    class="fa-solid fa-clock text-2xl text-{{ $order->status_color }}-600 animate-pulse"></i>
                            @elseif($order->status == 'processing')
                                <i
                                    class="fa-solid fa-spinner text-2xl text-{{ $order->status_color }}-600 animate-spin"></i>
                            @else
                                <i class="fa-solid fa-circle-info text-2xl text-{{ $order->status_color }}-600"></i>
                            @endif
                        </div>

                        <p class="text-lg font-bold text-{{ $order->status_color }}-700 uppercase">
                            {{ $order->status_label }}
                        </p>

                        {{-- Mô tả ngắn --}}
                        @if (!empty($order->cancel_reason))
                            <p class="text-xs text-gray-500 mt-2 px-2">
                                Lý do: {{ $order->cancel_reason }}
                            </p>
                        @endif

                    </div>

                    {{-- Nút hành động cho học viên --}}
                    <div class="space-y-3 mt-4">
                        {{-- Nếu đang Pending -> Hiện nút Thanh toán --}}
                        @if ($order->status == $OrderClass::STATUS_PENDING)
                            <a href="{{ route('payment.index', ['order_code' => $order->order_code]) }}"
                                class="block w-full py-2.5 bg-yellow-500 hover:bg-yellow-600 text-white text-sm font-bold rounded-xl shadow-lg shadow-yellow-200 text-center transition">
                                <i class="fa-solid fa-credit-card mr-1"></i> Thanh toán ngay
                            </a>
                        @endif

                        {{-- Nút In --}}
                        <button type="button" onclick="window.print()"
                            class="w-full py-2.5 bg-gray-50 text-gray-700 text-xs font-bold rounded-xl border border-gray-200 hover:bg-white hover:border-gray-300 hover:shadow-sm transition flex items-center justify-center gap-2">
                            <i class="fa-solid fa-print"></i> In biên lai
                        </button>

                        {{-- Nút Liên hệ --}}
                        <a href="{{ route('student.chat') }}" target="_blank"
                            class="w-full py-2.5 bg-white text-blue-600 text-xs font-bold rounded-xl border border-blue-100 hover:bg-blue-50 transition flex items-center justify-center gap-2">
                            <i class="fa-solid fa-headset"></i> Hỗ trợ
                        </a>
                    </div>
                </div>

                {{-- 1.5 Card Chứng từ giao dịch (Bank Transfer Proof) --}}
                @if ($order->transactions && $order->transactions->where('proof_image', '!=', null)->count() > 0)
                    <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 print:hidden">
                        <h3 class="font-bold text-gray-900 mb-4 border-b border-gray-100 pb-2">Chứng từ giao dịch</h3>
                        <div class="space-y-4">
                            @foreach ($order->transactions->where('proof_image', '!=', null) as $transaction)
                                <div>
                                    <div class="flex items-center justify-between mb-2">
                                        <span
                                            class="text-xs font-bold {{ $transaction->type === 'refund' ? 'text-red-600' : 'text-green-600' }} uppercase">
                                            <i
                                                class="fa-solid {{ $transaction->type === 'refund' ? 'fa-arrow-right-from-bracket' : 'fa-arrow-right-to-bracket' }} mr-1"></i>
                                            {{ $transaction->type === 'refund' ? 'Biên lai hoàn tiền' : 'Biên lai thanh toán' }}
                                        </span>
                                        <span
                                            class="text-[10px] text-gray-400">{{ $transaction->created_at->format('H:i d/m/Y') }}</span>
                                    </div>
                                    <a href="{{ asset('storage/' . $transaction->proof_image) }}" target="_blank"
                                        class="block relative group border border-gray-200 rounded-xl overflow-hidden hover:border-blue-300 hover:shadow-md transition-all">
                                        <img src="{{ asset('storage/' . $transaction->proof_image) }}"
                                            alt="Chứng từ {{ $transaction->type }}"
                                            class="w-full h-auto object-cover max-h-40">
                                        <div
                                            class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                                            <span
                                                class="text-white text-xs font-bold bg-black/50 px-3 py-1.5 rounded-lg backdrop-blur-sm">
                                                <i class="fa-solid fa-magnifying-glass-plus"></i> Xem chi tiết
                                            </span>
                                        </div>
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                {{-- 2. Card Lịch Sử --}}
                <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 print:hidden">
                    <h3 class="font-bold text-gray-900 mb-4 border-b border-gray-100 pb-2">Tiến trình xử lý</h3>

                    <div class="relative border-l-2 border-gray-200 ml-2 space-y-6 py-1">
                        @foreach ($order->histories as $history)
                            <div class="relative pl-6">
                                {{-- Dot --}}
                                <div
                                    class="absolute -left-[9px] top-0 w-4 h-4 bg-gray-100 rounded-full border-2 border-gray-400">
                                </div>

                                {{-- Time --}}
                                <p class="text-[10px] text-gray-400 font-mono mb-0.5">
                                    {{ $history->created_at->format('H:i d/m/Y') }}
                                </p>

                                {{-- Title --}}
                                <p class="text-sm font-bold text-gray-800">{{ $history->title }}</p>

                                {{-- Description --}}
                                @if ($history->description)
                                    <p class="text-xs text-gray-500 mt-0.5">{{ $history->description }}</p>
                                @endif

                                {{-- Actor (Người thực hiện) --}}
                                <div class="mt-1 flex items-center gap-1">
                                    <span
                                        class="px-1.5 py-0.5 rounded text-[9px] bg-gray-100 text-gray-500 border border-gray-200">
                                        {{ $history->actor_role_label }}
                                    </span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

            </div>

        </div>
    </div>
@endsection
