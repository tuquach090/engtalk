@extends('layouts.admin')

@section('title', 'Chi tiết giao dịch: ' . $transaction->transaction_code)

@section('content')
    <div class="w-full mx-auto">

        {{-- HEADER --}}
        <div class="flex items-center justify-between mb-6">
            <div>
                <h2 class="text-2xl font-black text-gray-800">Chi tiết giao dịch</h2>
                <p class="text-sm text-gray-500">Mã tham chiếu: <span
                        class="font-mono font-bold text-blue-600">{{ $transaction->transaction_code }}</span></p>
            </div>
            <a href="{{ url()->previous() }}"
                class="px-4 py-2 bg-white border border-gray-200 text-gray-600 rounded-xl hover:bg-gray-50 text-sm font-bold transition">
                <i class="fa-solid fa-arrow-left mr-1"></i> Quay lại
            </a>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            {{-- CỘT TRÁI: THÔNG TIN CHÍNH --}}
            <div class="lg:col-span-2 space-y-6">

                {{-- Card 1: Thông tin giao dịch --}}
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                    <h3 class="font-bold text-gray-800 mb-4 border-b border-gray-100 pb-2">Thông tin thanh toán</h3>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        {{-- Số tiền --}}
                        <div>
                            <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Số tiền giao dịch</label>
                            <div class="text-2xl font-black text-gray-800">
                                {{ number_format($transaction->amount) }} <span
                                    class="text-sm text-gray-500 font-medium">VNĐ</span>
                            </div>
                        </div>

                        {{-- Phương thức --}}
                        <div>
                            <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Phương thức thanh
                                toán</label>
                            <div class="flex items-center gap-2">
                                <span
                                    class="flex items-center px-3 py-1 bg-blue-50 text-blue-700 rounded-lg text-sm font-bold border border-blue-100">
                                    @php
                                        $method = $PaymentClass::getMethodById(
                                            Str::lower($transaction->payment_method),
                                        );
                                    @endphp
                                    @if ($method->icon_type == 'svg')
                                        <img src="{{ $method->icon }}" class="w-10 min-h-10 me-2" alt="">
                                    @else
                                        <i class="{{ $method->icon }}" class="w-30 h-30 me-2"></i>
                                    @endif
                                    <span>{{ Str::upper($method->name) }}</span>

                                </span>
                            </div>
                        </div>

                        {{-- Mã giao dịch --}}
                        <div class="md:col-span-2">
                            <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Transaction Code
                                (App)</label>
                            <div
                                class="font-mono text-gray-700 bg-gray-50 p-2 rounded-lg border border-gray-200 inline-block">
                                {{ $transaction->transaction_code }}
                            </div>
                        </div>

                        {{-- Thời gian --}}
                        <div>
                            <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Thời gian tạo</label>
                            <p class="text-sm font-medium text-gray-700">
                                <i class="fa-regular fa-clock mr-1"></i>
                                {{ $transaction->created_at->format('H:i:s - d/m/Y') }}
                            </p>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Cập nhật lần cuối</label>
                            <p class="text-sm font-medium text-gray-700">
                                {{ $transaction->updated_at->format('H:i:s - d/m/Y') }}
                            </p>
                        </div>
                    </div>
                </div>

                {{-- Card 2: Dữ liệu Raw (JSON) --}}
                {{-- Card 2: Dữ liệu Raw (Table View) --}}
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="p-6 border-b border-gray-100 flex justify-between items-center">
                        <h3 class="font-bold text-gray-800">Dữ liệu thô (Raw Data)</h3>
                        <span
                            class="text-[10px] bg-blue-50 text-blue-600 px-2 py-1 rounded border border-blue-100 font-bold">TABLE
                            VIEW</span>
                    </div>

                    @if (!empty($transaction->raw_data) && is_array($transaction->raw_data))
                        <div class="overflow-x-auto">
                            <table class="w-full text-sm text-left">
                                <thead class="bg-gray-50 text-xs text-gray-500 uppercase tracking-wider">
                                    <tr>
                                        <th class="px-6 py-3 border-b border-gray-200 font-bold w-1/3">Trường dữ liệu (Key)
                                        </th>
                                        <th class="px-6 py-3 border-b border-gray-200 font-bold">Giá trị (Value)</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100">
                                    @foreach ($transaction->raw_data as $key => $value)
                                        <tr class="hover:bg-gray-50 transition duration-150">
                                            {{-- Cột KEY --}}
                                            <td class="px-6 py-3 align-top">
                                                <span
                                                    class="font-mono text-xs font-bold text-blue-600 bg-blue-50 px-2 py-1 rounded border border-blue-100">
                                                    {{ $key }}
                                                </span>
                                            </td>

                                            {{-- Cột VALUE --}}
                                            <td class="px-6 py-3 align-top text-gray-700 break-all">
                                                @if (is_array($value) || is_object($value))
                                                    {{-- Nếu value là mảng con -> Hiển thị JSON format nhỏ --}}
                                                    <div class="bg-slate-50 rounded-lg border border-slate-200 p-2">
                                                        <pre class="text-[10px] font-mono text-slate-600 whitespace-pre-wrap leading-relaxed">{{ json_encode($value, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                                                    </div>
                                                @elseif(is_bool($value))
                                                    {{-- Nếu là Boolean --}}
                                                    <span
                                                        class="px-2 py-0.5 rounded text-[10px] font-bold {{ $value ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                                        {{ $value ? 'TRUE' : 'FALSE' }}
                                                    </span>
                                                @elseif(is_null($value))
                                                    {{-- Nếu là Null --}}
                                                    <span class="text-gray-400 italic text-xs">null</span>
                                                @else
                                                    {{-- String/Number bình thường --}}
                                                    <span class="font-medium">{{ $value }}</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-10">
                            <div
                                class="inline-flex items-center justify-center w-12 h-12 bg-gray-50 rounded-full mb-3 text-gray-300">
                                <i class="fa-solid fa-database text-xl"></i>
                            </div>
                            <p class="text-gray-400 italic text-sm">Không có dữ liệu thô (Raw Data)</p>
                        </div>
                    @endif
                </div>

            </div>

            {{-- CỘT PHẢI: TRẠNG THÁI & LIÊN KẾT --}}
            <div class="space-y-6">

                {{-- Card 3: Trạng thái --}}
                {{-- Card 4: Gateway & Lỗi --}}
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                    <h3 class="font-bold text-gray-800 mb-4 border-b border-gray-100 pb-2">Chi tiết kỹ thuật</h3>

                    <div class="space-y-4">
                        <div>
                            <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Trạng thái</label>
                            <div
                                class="font-mono text-sm font-bold text-slate-600 break-all bg-slate-50 p-2 rounded border border-slate-200">
                                {{ $transaction->status }}
                            </div>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Gateway Code</label>
                            @if ($transaction->payment_gateway_code)
                                <div
                                    class="font-mono text-sm font-bold text-slate-600 break-all bg-slate-50 p-2 rounded border border-slate-200">
                                    {{ $transaction->payment_gateway_code }}
                                </div>
                            @else
                                <span class="text-sm text-gray-400 italic">Trống</span>
                            @endif
                        </div>

                        @if ($transaction->message)
                            <div class="bg-red-50 border border-red-100 p-3 rounded-xl">
                                <label class="block text-xs font-bold text-red-400 uppercase mb-1">
                                    <i class="fa-solid fa-triangle-exclamation mr-1"></i> Thông báo lỗi
                                </label>
                                <p class="text-sm text-red-700 font-medium break-words">
                                    {{ $transaction->message }}
                                </p>
                            </div>
                        @endif
                    </div>
                </div>

                {{-- Card 5: Đơn hàng liên kết --}}
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                    <h3 class="font-bold text-gray-800 mb-4 border-b border-gray-100 pb-2">Đơn hàng liên kết</h3>

                    @if ($transaction->order)
                        <div class="flex items-center gap-3 mb-3">
                            <div class="w-10 h-10 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center">
                                <i class="fa-solid fa-box-open"></i>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500 font-bold uppercase">Mã đơn hàng</p>
                                <span
                                    @can('orders.detail')
                                    onclick="window.location='{{ route('admin.orders.detail', $transaction->order_id) }}'"
                                @endcan
                                    class="text-blue-600 font-bold hover:underline cursor-pointer">
                                    {{ $transaction->order->order_code ?? '#' . $transaction->order_id }}
                                </span>
                            </div>
                        </div>

                        {{-- Hiển thị nhanh thông tin đơn hàng --}}
                        <div class="space-y-2 pt-2 border-t border-gray-100">
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-500">Khách hàng:</span>
                                <span class="font-medium">{{ $transaction->order->user_name ?? 'N/A' }}</span>
                            </div>
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-500">Tổng đơn:</span>
                                <span
                                    class="font-medium">{{ number_format($transaction->order->total_amount ?? 0) }}đ</span>
                            </div>
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-500">Trạng thái đơn:</span>
                                <span class="font-bold uppercase text-xs px-2 py-0.5 rounded bg-gray-100 text-gray-600">
                                    {{ $transaction->order->status ?? 'N/A' }}
                                </span>
                            </div>
                        </div>
                    @else
                        <div class="text-center py-4 bg-gray-50 rounded-xl border border-dashed border-gray-200">
                            <p class="text-gray-400 text-sm">Không tìm thấy đơn hàng</p>
                            <p class="text-[10px] text-gray-400">(Có thể đã bị xóa vĩnh viễn)</p>
                        </div>
                    @endif
                </div>

            </div>
        </div>
    </div>
@endsection
