@extends('layouts.admin')

@section('title', 'Chi tiết Đơn hàng #' . $order->order_code)

@section('content')
    <div class="max-w-7xl mx-auto">

        <div class="mb-6">
            <a href="{{ route('admin.orders') }}"
                class="flex items-center gap-2 text-sm font-bold text-gray-500 hover:text-gray-900 transition">
                <i class="fa-solid fa-arrow-left"></i> Quay lại danh sách
            </a>
        </div>


        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

            {{-- CỘT TRÁI: THÔNG TIN ĐƠN & GIAO DỊCH --}}
            <div class="lg:col-span-8 space-y-6">

                {{-- 1. HIỂN THỊ THẺ BIÊN LAI THANH TOÁN --}}
                <div
                    class="bg-white rounded-[1.5rem] shadow-sm border border-gray-100 overflow-hidden relative print:shadow-none print:border-none">

                    <div class="absolute top-0 right-0 p-6 md:p-10 pointer-events-none overflow-hidden z-0">
                        <div
                            class="border-4 border-{{ $order->status_color }}-500 text-{{ $order->status_color }}-500 font-black text-xl px-4 py-2 rounded uppercase tracking-widest transform rotate-[-15deg] opacity-20 whitespace-nowrap">
                            {{ Str::upper($order->status_label) }}
                        </div>
                    </div>

                    <div class="p-8 md:p-10 relative z-10">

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
                                <h2 class="text-lg font-bold uppercase tracking-widest text-gray-300">ĐƠN HÀNG</h2>
                                <p class="text-base font-mono font-bold text-gray-900 mt-1">#{{ $order->order_code }}</p>
                                <p class="text-xs text-gray-500 mt-1">Ngày tạo: {{ $order->created_at->format('d/m/Y') }}
                                </p>
                                @if ($order->status == $OrderClass::STATUS_PAID)
                                    <p class="text-xs text-green-600 font-bold mt-1">
                                        Thanh toán: {{ $order->paid_at->format('d/m/Y') }}
                                    </p>
                                @endif
                            </div>
                        </div>

                        <div class="border-t border-gray-100 my-6"></div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">
                            <div>
                                <h3 class="text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-2">Thông tin
                                    Khách hàng</h3>
                                <h4 class="font-bold text-gray-900 text-base">{{ $order->user_name }}</h4>
                                <p class="text-sm text-gray-600 mt-1">
                                    <a href="mailto:{{ $order->user_email }}"
                                        class="hover:text-blue-600">{{ $order->user_email }}</a>
                                </p>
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
                                                {{ $NumberHelper::formatCurrency($item->price) }}
                                            </td>
                                            <td class="py-3 text-right text-red-500 whitespace-nowrap text-xs">
                                                -
                                                {{ $NumberHelper::formatCurrency($item->discount_value, $item->discount_type == 'percent' ? '%' : 'đ') }}
                                            </td>
                                            <td class="py-3 text-right font-bold text-gray-900 whitespace-nowrap">
                                                {{ $NumberHelper::formatCurrency($item->sale_price) }}
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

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

                        @if ($order->note)
                            <div class="space-y-3 mt-8">
                                <div
                                    class="p-3 bg-yellow-50 rounded-lg border border-yellow-100 text-xs text-yellow-800 flex gap-2">
                                    <i class="fa-regular fa-comment-dots mt-0.5"></i>
                                    <div><span class="font-bold">Ghi chú khách hàng:</span> "{{ $order->note }}"</div>
                                </div>
                            </div>
                        @endif

                        <div
                            class="mt-12 p-4 bg-gray-50 rounded-xl border border-gray-100 text-[10px] text-gray-500 leading-relaxed text-center print:hidden">
                            <p>Đây là biên lai điện tử. Cảm ơn bạn đã tin tưởng One2Eng!</p>
                        </div>

                    </div>
                </div>

                {{-- 2. CARD LỊCH SỬ GIAO DỊCH (TRANSACTIONS) --}}
                @can('transactions.detail')
                    @if ($order->transactions && $order->transactions->count() > 0)
                        <div class="bg-white rounded-[1.5rem] shadow-sm border border-gray-100 overflow-hidden print:hidden">
                            <div class="p-6 md:p-8">
                                <h3 class="text-lg font-black text-gray-900 mb-6 flex items-center gap-2">
                                    <i class="fa-solid fa-money-bill-transfer text-blue-600"></i> Quản lý dòng tiền
                                    (Transactions)
                                </h3>
                                <div class="space-y-4">
                                    @foreach ($order->transactions as $transaction)
                                        <div
                                            class="p-4 rounded-xl border {{ $transaction->type == \App\Models\Transaction::TYPE_REFUND ? 'border-red-100 bg-red-50/30' : 'border-green-100 bg-green-50/30' }}">
                                            <div
                                                class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                                                <div>
                                                    <div class="flex items-center gap-2 mb-1">
                                                        <span
                                                            class="text-xs font-bold uppercase {{ $transaction->type == \App\Models\Transaction::TYPE_REFUND ? 'text-red-600' : 'text-green-600' }}">
                                                            <i
                                                                class="fa-solid {{ $transaction->type == \App\Models\Transaction::TYPE_REFUND ? 'fa-arrow-right-from-bracket' : 'fa-arrow-right-to-bracket' }}"></i>
                                                            {{ $transaction->type == \App\Models\Transaction::TYPE_REFUND ? 'Hoàn tiền (OUT)' : 'Thu tiền (IN)' }}
                                                        </span>
                                                        <span
                                                            class="text-[10px] text-gray-400 font-mono">{{ $transaction->transaction_code }}</span>
                                                    </div>
                                                    <p class="text-sm font-bold text-gray-800">
                                                        {{ $transaction->payment_gateway_code ?? 'Chưa có mã đối soát' }}</p>
                                                    <p class="text-xs text-gray-500 mt-1">
                                                        Cổng: <span
                                                            class="font-semibold uppercase">{{ $transaction->payment_method }}</span>
                                                        |
                                                        Lúc: {{ $transaction->created_at->format('H:i:s d/m/Y') }}
                                                    </p>
                                                </div>

                                                <div class="text-left md:text-right flex-shrink-0">
                                                    <p
                                                        class="text-lg font-black {{ $transaction->type == \App\Models\Transaction::TYPE_REFUND ? 'text-red-600' : 'text-green-600' }}">
                                                        {{ $transaction->type == \App\Models\Transaction::TYPE_REFUND ? '-' : '+' }}
                                                        {{ number_format($transaction->amount) }}đ
                                                    </p>
                                                    <p
                                                        class="text-[10px] font-bold mt-1 uppercase px-2 py-0.5 rounded-full inline-block {{ $transaction->status == \App\Models\Transaction::STATUS_SUCCESS ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                                        {{ $transaction->status }}
                                                    </p>
                                                </div>
                                            </div>

                                            {{-- Hiển thị thông tin thủ công (Nếu có) --}}
                                            @if ($transaction->description || $transaction->proof_image || $transaction->processed_by)
                                                <div
                                                    class="mt-4 pt-3 border-t {{ $transaction->type == \App\Models\Transaction::TYPE_REFUND ? 'border-red-100' : 'border-green-100' }} border-dashed grid grid-cols-1 md:grid-cols-2 gap-4">
                                                    <div>
                                                        @if ($transaction->description)
                                                            <p class="text-xs text-gray-600"><span class="font-bold">Ghi
                                                                    chú:</span> {{ $transaction->description }}</p>
                                                        @endif
                                                        @if ($transaction->processed_by)
                                                            <p class="text-[10px] text-orange-600 font-bold mt-1.5"><i
                                                                    class="fa-solid fa-user-shield"></i> Admin xử lý:
                                                                {{ $transaction->admin->name ?? '#' . $transaction->processed_by }}
                                                            </p>
                                                        @endif
                                                    </div>

                                                    @if ($transaction->proof_image)
                                                        <div class="text-left md:text-right">
                                                            <a href="{{ asset('storage/' . $transaction->proof_image) }}"
                                                                target="_blank"
                                                                class="inline-flex items-center gap-1.5 text-xs font-bold text-blue-600 hover:text-blue-800 bg-white px-3 py-1.5 rounded-lg border border-blue-100 shadow-sm transition">
                                                                <i class="fa-solid fa-image"></i> Xem Biên lai / Ủy nhiệm chi
                                                            </a>
                                                        </div>
                                                    @endif
                                                </div>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @endif
                @endcan
                {{-- 3. CARD NHẬT KÝ API THANH TOÁN (PAYMENT LOGS) --}}
                @can('payments.detail')
                    @if (method_exists($order, 'payments') && $order->payments && $order->payments->count() > 0)
                        <div class="bg-white rounded-[1.5rem] shadow-sm border border-gray-100 overflow-hidden print:hidden">
                            <div class="p-6 md:p-8">
                                <h3 class="text-lg font-black text-gray-900 mb-6 flex items-center gap-2">
                                    <i class="fa-solid fa-server text-gray-400"></i> Nhật ký Cổng API (Payment Logs)
                                </h3>
                                <div class="overflow-x-auto">
                                    <table class="w-full text-left border-collapse text-sm">
                                        <thead class="bg-gray-50 text-[10px] uppercase text-gray-500 font-bold tracking-wider">
                                            <tr>
                                                <th class="py-3 px-4 rounded-tl-lg">Thời gian</th>
                                                <th class="py-3 px-4">Sự kiện</th>
                                                <th class="py-3 px-4 text-center">Status</th>
                                                <th class="py-3 px-4 rounded-tr-lg">Nội dung / Lỗi</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-gray-100">
                                            @foreach ($order->payments as $payment)
                                                <tr class="hover:bg-gray-50 transition">
                                                    <td
                                                        class="py-3 px-4 whitespace-nowrap text-gray-500 text-xs font-mono align-top">
                                                        {{ $payment->created_at->format('H:i:s d/m') }}
                                                        <br><span class="text-[9px] text-gray-400">IP:
                                                            {{ $payment->ip_address ?? 'N/A' }}</span>
                                                    </td>
                                                    <td class="py-3 px-4 align-top">
                                                        <p class="font-bold text-gray-800 text-xs">{{ $payment->event_type }}
                                                        </p>
                                                        <span
                                                            class="inline-block mt-1 px-1.5 py-0.5 bg-gray-100 text-gray-600 text-[9px] font-bold rounded uppercase">
                                                            {{ $payment->payment_method }}
                                                        </span>
                                                    </td>
                                                    <td class="py-3 px-4 text-center align-top">
                                                        <span
                                                            class="px-2 py-1 text-[10px] font-bold rounded {{ $payment->status_code == 200 ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                                            {{ $payment->status_code }}
                                                        </span>
                                                    </td>
                                                    <td class="py-3 px-4 text-xs text-gray-600 align-top">
                                                        @if ($payment->message)
                                                            <div class="max-w-xs truncate font-medium {{ $payment->status_code != 200 ? 'text-red-600' : '' }}"
                                                                title="{{ $payment->message }}">
                                                                {{ $payment->message }}
                                                            </div>
                                                        @else
                                                            <span class="text-gray-400 italic">Thành công</span>
                                                        @endif
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    @endif
                @endcan

            </div>

            {{-- CỘT PHẢI: HÀNH ĐỘNG & LỊCH SỬ ĐƠN HÀNG --}}
            <div class="lg:col-span-4 space-y-6 lg:sticky lg:top-6">

                <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 print:hidden">
                    <h3 class="font-bold text-gray-900 mb-4 flex items-center justify-between">
                        <span>Hành động</span>
                    </h3>

                    <div class="space-y-3">
                        <div class="grid grid-cols-2 gap-3">
                            {{-- Nút In --}}
                            @can('orders.print')
                                <button onclick="window.print()"
                                    class="py-2.5 bg-gray-50 text-gray-700 text-xs font-bold rounded-xl border border-gray-200 hover:bg-white hover:border-gray-300 hover:shadow-sm transition flex items-center justify-center gap-2">
                                    <i class="fa-solid fa-print"></i> In phiếu
                                </button>
                            @endcan

                            {{-- Nút Gửi Mail --}}
                            @can('orders.resend')
                                <form action="{{ route('admin.orders.resend', $order->id) }}" method="POST">
                                    @csrf
                                    <button type="submit"
                                        class="w-full py-2.5 bg-gray-50 text-gray-700 text-xs font-bold rounded-xl border border-gray-200 hover:bg-white hover:border-gray-300 hover:shadow-sm transition flex items-center justify-center gap-2">
                                        <i class="fa-regular fa-envelope"></i> Gửi Mail
                                    </button>
                                </form>
                            @endcan
                        </div>

                        {{-- Thu gọn UI các chức năng: Xác nhận thanh toán / Hoàn tiền / Hủy đơn --}}
                        @include('admin.orders.partials.detail-actions')
                    </div>
                </div>

                <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 print:hidden">
                    <h3 class="font-bold text-gray-900 mb-4 border-b border-gray-100 pb-2">Lịch sử đơn hàng</h3>

                    <div class="relative border-l-2 border-gray-200 ml-2 space-y-6 py-1">
                        @foreach ($order->histories as $history)
                            <div class="relative pl-6">
                                <div
                                    class="absolute -left-[9px] top-0 w-4 h-4 bg-gray-100 rounded-full border-2 border-gray-400">
                                </div>
                                <p class="text-xs text-gray-500 font-mono mb-0.5">
                                    {{ $history->created_at->format('H:i d/m/Y') }}</p>
                                <p class="text-sm font-bold text-gray-800">{{ $history->title }}</p>
                                <p class="text-xs text-gray-500">{{ $history->description }}</p>
                                <div class="flex items-center mb-2 pb-2 pt-1 border-b border-gray-100 border-dashed">
                                    <div class="flex items-center gap-1.5">
                                        <i class="fa-solid fa-user text-[10px] text-gray-500"></i>
                                        <span class="text-[11px] font-bold text-gray-400">
                                            {{ $history->actor_label }}
                                        </span>
                                        <span
                                            class="px-1.5 py-0.5 rounded text-[9px] bg-gray-100 text-gray-500 border border-gray-200">
                                            {{ $history->actor_role_label }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

            </div>

        </div>
    </div>
@endsection
