@extends('layouts.admin')

@section('title', 'Chi tiết giao dịch: ' . $transaction->transaction_code)

@section('content')
    <div class="w-full mx-auto">

        {{-- HEADER --}}
        <div class="flex items-center justify-between mb-6">
            <div>
                <h2 class="text-2xl font-black text-gray-800">Chi tiết giao dịch</h2>
                <div class="flex items-center gap-2 mt-1">
                    <p class="text-sm text-gray-500">Mã hệ thống:</p>
                    <span class="font-mono font-bold text-blue-600 bg-blue-50 px-2 py-0.5 rounded border border-blue-100">
                        {{ $transaction->transaction_code }}
                    </span>
                </div>
            </div>
            <a href="{{ url()->previous() }}"
                class="px-4 py-2 bg-white border border-gray-200 text-gray-600 rounded-xl hover:bg-gray-50 text-sm font-bold transition flex items-center gap-2">
                <i class="fa-solid fa-arrow-left"></i> Quay lại
            </a>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            {{-- CỘT TRÁI: THÔNG TIN CHÍNH --}}
            <div class="lg:col-span-2 space-y-6">

                {{-- Card 1: Thông tin giao dịch --}}
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                    <div class="flex items-center justify-between border-b border-gray-100 pb-4 mb-5">
                        <h3 class="font-bold text-gray-800 text-lg">Thông tin dòng tiền</h3>

                        {{-- Nhãn Loại Giao Dịch --}}
                        @if ($transaction->type === 'refund' || $transaction->type === \App\Models\Transaction::TYPE_REFUND)
                            <span
                                class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-red-50 text-red-600 text-xs font-bold border border-red-100">
                                <i class="fa-solid fa-arrow-right-from-bracket"></i> Giao dịch Hoàn tiền (OUT)
                            </span>
                        @else
                            <span
                                class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-green-50 text-green-600 text-xs font-bold border border-green-100">
                                <i class="fa-solid fa-arrow-right-to-bracket"></i> Giao dịch Thu tiền (IN)
                            </span>
                        @endif
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        {{-- Số tiền --}}
                        <div>
                            <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Số tiền giao dịch</label>
                            @if ($transaction->type === 'refund' || $transaction->type === \App\Models\Transaction::TYPE_REFUND)
                                <div class="text-3xl font-black text-red-600">
                                    - {{ number_format($transaction->amount) }} <span
                                        class="text-base text-red-400 font-medium">VNĐ</span>
                                </div>
                            @else
                                <div class="text-3xl font-black text-green-600">
                                    + {{ number_format($transaction->amount) }} <span
                                        class="text-base text-green-400 font-medium">VNĐ</span>
                                </div>
                            @endif
                        </div>

                        {{-- Phương thức --}}
                        <div>
                            <label class="block text-xs font-bold text-gray-400 uppercase mb-2">Phương thức thanh
                                toán</label>
                            <div class="flex items-center gap-2">
                                <span
                                    class="flex items-center px-3 py-1.5 bg-gray-50 text-gray-700 rounded-lg text-sm font-bold border border-gray-200">
                                    @php
                                        $method = $PaymentClass::getMethodById(
                                            Str::lower($transaction->payment_method),
                                        );
                                    @endphp
                                    @if ($method->icon_type == 'svg')
                                        <img src="{{ $method->icon }}" class="w-6 h-6 me-2 object-contain" alt="">
                                    @else
                                        <i class="{{ $method->icon }} text-{{ $method->color }}-600 text-lg me-2"></i>
                                    @endif
                                    <span>{{ Str::upper($method->name) }}</span>
                                </span>
                            </div>
                        </div>

                        {{-- Thời gian tạo --}}
                        <div>
                            <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Thời gian khởi tạo</label>
                            <p class="text-sm font-bold text-gray-700">
                                <i class="fa-regular fa-clock mr-1 text-gray-400"></i>
                                {{ $transaction->created_at->format('H:i:s - d/m/Y') }}
                            </p>
                        </div>

                        {{-- Người xử lý (Nếu có) --}}
                        @if ($transaction->processed_by)
                            <div>
                                <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Người xử lý (Thủ
                                    công)</label>
                                <p class="text-sm font-bold text-orange-600 flex items-center gap-1.5">
                                    <i class="fa-solid fa-user-shield"></i>
                                    {{ $transaction->admin->name ?? 'Admin #' . $transaction->processed_by }}
                                </p>
                            </div>
                        @else
                            <div>
                                <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Hệ thống xử lý</label>
                                <p class="text-sm font-bold text-gray-500 flex items-center gap-1.5">
                                    <i class="fa-solid fa-robot"></i> Tự động (API)
                                </p>
                            </div>
                        @endif
                    </div>
                </div>

                {{-- Card 2: Chứng từ đính kèm (Chỉ hiện khi có ảnh) --}}
                @if ($transaction->proof_image)
                    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                        <div class="flex items-center gap-2 mb-4">
                            <i class="fa-solid fa-paperclip text-blue-500 text-lg"></i>
                            <h3 class="font-bold text-gray-800">Chứng từ đối soát / Ủy nhiệm chi</h3>
                        </div>

                        <div class="border border-dashed border-gray-300 rounded-xl p-2 bg-gray-50 flex justify-center">
                            <a href="{{ asset('storage/' . $transaction->proof_image) }}" target="_blank"
                                class="block relative group overflow-hidden rounded-lg">
                                <img src="{{ asset('storage/' . $transaction->proof_image) }}" alt="Chứng từ"
                                    class="max-h-[400px] w-auto object-contain transition-transform duration-300 group-hover:scale-105">
                                <div
                                    class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                                    <span class="text-white font-bold text-sm flex items-center gap-2"><i
                                            class="fa-solid fa-magnifying-glass-plus"></i> Xem ảnh gốc</span>
                                </div>
                            </a>
                        </div>
                    </div>
                @endif
            </div>

            {{-- CỘT PHẢI: TRẠNG THÁI & LIÊN KẾT --}}
            <div class="space-y-6">

                {{-- Card 4: Chi tiết kỹ thuật & Lỗi --}}
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                    <h3 class="font-bold text-gray-800 mb-4 border-b border-gray-100 pb-2">Chi tiết đối soát</h3>

                    <div class="space-y-5">
                        {{-- Trạng thái --}}
                        <div>
                            <label class="block text-xs font-bold text-gray-400 uppercase mb-1.5">Kết quả giao dịch</label>
                            @if ($transaction->status === 'SUCCESS' || $transaction->status === \App\Models\Transaction::STATUS_SUCCESS)
                                <div
                                    class="inline-flex items-center gap-2 font-mono text-sm font-bold text-green-700 bg-green-50 px-3 py-2 rounded-lg border border-green-200 w-full">
                                    <i class="fa-solid fa-circle-check"></i> THÀNH CÔNG (SUCCESS)
                                </div>
                            @else
                                <div
                                    class="inline-flex items-center gap-2 font-mono text-sm font-bold text-red-700 bg-red-50 px-3 py-2 rounded-lg border border-red-200 w-full">
                                    <i class="fa-solid fa-circle-xmark"></i> {{ $transaction->status }}
                                </div>
                            @endif
                        </div>

                        {{-- Gateway Code --}}
                        <div>
                            <label class="block text-xs font-bold text-gray-400 uppercase mb-1.5">Mã đối soát (Gateway
                                Code)</label>
                            @if ($transaction->payment_gateway_code)
                                <div
                                    class="font-mono text-sm font-bold text-slate-700 break-all bg-slate-100 p-2.5 rounded-lg border border-slate-200 select-all">
                                    {{ $transaction->payment_gateway_code }}
                                </div>
                            @else
                                <span class="text-sm text-gray-400 italic">Không có mã đối soát</span>
                            @endif
                        </div>

                        {{-- Ghi chú / Description --}}
                        @if ($transaction->description)
                            <div>
                                <label class="block text-xs font-bold text-gray-400 uppercase mb-1.5">Ghi chú / Lý
                                    do</label>
                                <div
                                    class="text-sm text-gray-700 bg-yellow-50 p-3 rounded-lg border border-yellow-100 italic">
                                    {{ $transaction->description }}
                                </div>
                            </div>
                        @endif

                        {{-- Message (Lỗi) --}}
                        @if ($transaction->message && $transaction->status !== 'SUCCESS')
                            <div class="bg-red-50 border border-red-200 p-3 rounded-lg mt-4">
                                <label class="block text-xs font-bold text-red-500 uppercase mb-1">
                                    <i class="fa-solid fa-bug mr-1"></i> Thông báo từ cổng thanh toán
                                </label>
                                <p class="text-sm text-red-700 font-bold break-words">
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
                        <div class="flex items-center gap-3 mb-4">
                            <div
                                class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center text-xl shadow-sm">
                                <i class="fa-solid fa-cart-shopping"></i>
                            </div>
                            <div>
                                <p class="text-[10px] text-gray-400 font-bold uppercase tracking-wider">Mã đơn hàng</p>
                                <span
                                    @can('orders.detail')
                                    onclick="window.location='{{ route('admin.orders.detail', $transaction->order_id) }}'"
                                    @endcan
                                    class="text-blue-600 font-black text-lg hover:underline cursor-pointer transition">
                                    {{ $transaction->order->order_code ?? '#' . $transaction->order_id }}
                                </span>
                            </div>
                        </div>

                        {{-- Hiển thị nhanh thông tin đơn hàng --}}
                        <div class="space-y-3 pt-3 border-t border-gray-100">
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-500">Khách hàng:</span>
                                <span class="font-bold text-gray-800">{{ $transaction->order->user_name ?? 'N/A' }}</span>
                            </div>
                            <div class="flex justify-between text-sm items-center">
                                <span class="text-gray-500">Tổng giá trị đơn:</span>
                                <span
                                    class="font-black text-blue-600 bg-blue-50 px-2 py-1 rounded">{{ number_format($transaction->order->total_amount ?? 0) }}đ</span>
                            </div>
                            <div class="flex justify-between text-sm items-center">
                                <span class="text-gray-500">Trạng thái hiện tại:</span>
                                <span
                                    class="font-bold uppercase text-[10px] tracking-wider px-2 py-1 rounded bg-gray-100 text-gray-700 border border-gray-200">
                                    {{ $transaction->order->status ?? 'N/A' }}
                                </span>
                            </div>
                        </div>
                    @else
                        <div class="text-center py-6 bg-gray-50 rounded-xl border border-dashed border-gray-200">
                            <div
                                class="w-10 h-10 bg-white rounded-full flex items-center justify-center mx-auto mb-2 text-gray-300 shadow-sm">
                                <i class="fa-solid fa-link-slash"></i>
                            </div>
                            <p class="text-gray-500 text-sm font-bold">Không tìm thấy đơn hàng</p>
                            <p class="text-[10px] text-gray-400 mt-1">(Đơn hàng có thể đã bị xóa vĩnh viễn khỏi hệ thống)
                            </p>
                        </div>
                    @endif
                </div>

            </div>
        </div>
    </div>
@endsection
