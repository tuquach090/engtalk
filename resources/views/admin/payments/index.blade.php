@extends('layouts.admin')

@section('title', 'Nhật ký Cổng Thanh Toán (Payment Logs)')

@php
    $PaymentClass = \App\Models\Payment::class;
@endphp

@section('content')
    <div class="w-full mx-auto" x-data="{ activeModal: null }">

        {{-- HEADER --}}
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
            <div>
                <h2 class="text-2xl font-black text-gray-800 flex items-center gap-2">
                    <i class="fa-solid fa-network-wired text-gray-400"></i> Nhật ký API Thanh toán
                </h2>
                <p class="text-gray-500 text-sm mt-1">Quản lý request/response, truy vết lỗi giao tiếp với VNPAY, MoMo...</p>
            </div>
        </div>

        {{-- BỘ LỌC --}}
        <div class="bg-white p-6 rounded-[2rem] shadow-sm border border-gray-100 mb-6">
            <form method="GET" action="{{ route('admin.payments') ?? '#' }}" class="w-full">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3">

                    {{-- Lọc Đơn hàng / IP --}}
                    <div class="sm:col-span-2 lg:col-span-3 relative">
                        <i class="fa-solid fa-magnifying-glass absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                        <input type="text" name="keyword" placeholder="Mã đơn, IP, ID..."
                            value="{{ request('keyword') }}"
                            class="w-full h-11 pl-10 pr-4 bg-gray-50 border border-transparent focus:bg-white focus:border-blue-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-100 outline-none transition font-medium text-gray-700">
                    </div>

                    {{-- Lọc Cổng thanh toán --}}
                    <div class="lg:col-span-2">
                        <select name="payment_method" onchange="this.form.submit()"
                            class="w-full h-11 px-4 bg-gray-50 border border-transparent focus:bg-white focus:border-blue-300 rounded-lg text-sm font-bold text-gray-600 outline-none focus:ring-2 focus:ring-blue-100 cursor-pointer hover:bg-gray-100 transition">
                            <option value="">Tất cả Cổng</option>
                            @foreach ($PaymentClass::methods() as $method)
                                <option value="{{ $method->id }}" @selected(request('payment_method') == $method->id)>
                                    {{ $method->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Lọc Sự kiện --}}
                    <div class="lg:col-span-2">
                        <select name="event_type" onchange="this.form.submit()"
                            class="w-full h-11 px-4 bg-gray-50 border border-transparent focus:bg-white focus:border-blue-300 rounded-lg text-sm font-bold text-gray-600 outline-none focus:ring-2 focus:ring-blue-100 cursor-pointer hover:bg-gray-100 transition">
                            <option value="">Tất cả Event</option>
                            <option value="{{ $PaymentClass::EVENT_CREATE_REQUEST }}" @selected(request('event_type') == $PaymentClass::EVENT_CREATE_REQUEST)>Tạo
                                Request</option>
                            <option value="{{ $PaymentClass::EVENT_CALLBACK_RETURN }}" @selected(request('event_type') == $PaymentClass::EVENT_CALLBACK_RETURN)>
                                Callback/Return</option>
                            <option value="{{ $PaymentClass::EVENT_WEBHOOK_IPN }}" @selected(request('event_type') == $PaymentClass::EVENT_WEBHOOK_IPN)>Webhook/IPN
                            </option>
                            <option value="{{ $PaymentClass::EVENT_REFUND }}" @selected(request('event_type') == $PaymentClass::EVENT_REFUND)>Refund</option>
                            <option value="{{ $PaymentClass::EVENT_SYSTEM_ERROR }}" @selected(request('event_type') == $PaymentClass::EVENT_SYSTEM_ERROR)>System
                                Error</option>
                        </select>
                    </div>

                    {{-- Lọc Status Code --}}
                    <div class="lg:col-span-2">
                        <select name="status_code" onchange="this.form.submit()"
                            class="w-full h-11 px-4 bg-gray-50 border border-transparent focus:bg-white focus:border-blue-300 rounded-lg text-sm font-bold text-gray-600 outline-none focus:ring-2 focus:ring-blue-100 cursor-pointer hover:bg-gray-100 transition">
                            <option value="">Status Code</option>
                            <option value="200" @selected(request('status_code') == '200')>200 - Thành công</option>
                            <option value="400" @selected(request('status_code') == '400')>4xx - Lỗi Client</option>
                            <option value="500" @selected(request('status_code') == '500')>5xx - Lỗi Server</option>
                        </select>
                    </div>

                    <div class="sm:col-span-2 lg:col-span-3 flex gap-2">
                        <button type="submit"
                            class="flex-1 h-11 bg-blue-600 text-white rounded-lg text-sm font-bold hover:bg-blue-700 transition shadow-lg shadow-blue-200 active:scale-95 flex items-center justify-center gap-2">
                            <i class="fa-solid fa-filter"></i> Lọc
                        </button>
                        <a href="{{ route('admin.payments') ?? '#' }}"
                            class="h-11 px-4 bg-gray-100 text-gray-600 rounded-lg text-sm font-bold hover:bg-gray-200 transition flex items-center justify-center"
                            title="Xóa bộ lọc">
                            <i class="fa-solid fa-rotate-right"></i>
                        </a>
                    </div>
                </div>
            </form>
        </div>

        {{-- BẢNG DỮ LIỆU CHÍNH --}}
        <div class="bg-white rounded-[2rem] shadow-sm border border-gray-100 overflow-hidden mb-8">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead
                        class="bg-gray-50 text-[11px] uppercase text-gray-500 font-bold tracking-wider border-b border-gray-100">
                        <tr>
                            <th class="px-5 py-4 w-12 text-center">ID</th>
                            <th class="px-5 py-4">Thời gian / IP</th>
                            <th class="px-5 py-4">Đơn hàng</th>
                            <th class="px-5 py-4">Cổng & Sự kiện</th>
                            <th class="px-5 py-4 text-center">Status</th>
                            <th class="px-5 py-4">Thông điệp</th>
                            <th class="px-5 py-4 text-right">Chi tiết</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50 text-sm">
                        @forelse ($payments as $payment)
                            <tr class="hover:bg-slate-50 transition duration-150 group">
                                <td class="px-5 py-4 align-top text-center text-xs font-mono text-gray-400">
                                    #{{ $payment->id }}
                                </td>

                                <td class="px-5 py-4 align-top">
                                    <div class="font-bold text-gray-700">{{ $payment->created_at->format('H:i:s') }}</div>
                                    <div class="text-[10px] text-gray-500 mt-1">{{ $payment->created_at->format('d/m/Y') }}
                                    </div>
                                    <div class="text-[10px] text-gray-400 mt-1 flex items-center gap-1">
                                        <i class="fa-solid fa-globe"></i> {{ $payment->ip_address ?? 'N/A' }}
                                    </div>
                                </td>

                                <td class="px-5 py-4 align-top">
                                    @if ($payment->order)
                                        <a href="{{ route('admin.orders.detail', $payment->order_id) }}"
                                            class="font-mono font-bold text-blue-600 hover:underline inline-flex items-center gap-1">
                                            <i class="fa-solid fa-box-open text-[10px]"></i>
                                            {{ $payment->order->order_code }}
                                        </a>
                                    @else
                                        <span class="text-xs text-gray-400 italic">Trống</span>
                                    @endif
                                </td>

                                <td class="px-5 py-4 align-top">
                                    {{-- Lấy icon & màu sắc từ Model --}}
                                    <div class="flex items-center gap-2 mb-2">
                                        @php
                                            $methodConfig = $PaymentClass::getMethodById($payment->payment_method);
                                        @endphp
                                        @if ($methodConfig)
                                            <div
                                                class="flex items-center gap-1.5 px-2 py-0.5 rounded border border-gray-200 bg-gray-50">
                                                @if ($methodConfig->icon_type == 'svg')
                                                    <img src="{{ $methodConfig->icon }}" class="h-3 w-auto object-contain"
                                                        alt="">
                                                @else
                                                    <i
                                                        class="{{ $methodConfig->icon }} text-{{ $methodConfig->color }}-600 text-[10px]"></i>
                                                @endif
                                                <span
                                                    class="text-[10px] font-bold text-gray-700 uppercase">{{ $methodConfig->name }}</span>
                                            </div>
                                        @else
                                            <span
                                                class="text-[10px] font-bold uppercase bg-gray-100 text-gray-600 px-2 py-0.5 rounded border border-gray-200">
                                                {{ $payment->payment_method }}
                                            </span>
                                        @endif
                                    </div>

                                    {{-- Event Badge --}}
                                    <div
                                        class="font-bold text-[11px] uppercase tracking-wide
                                        @if ($payment->event_type === $PaymentClass::EVENT_WEBHOOK_IPN) text-purple-600 
                                        @elseif($payment->event_type === $PaymentClass::EVENT_CALLBACK_RETURN) text-blue-600 
                                        @elseif($payment->event_type === $PaymentClass::EVENT_SYSTEM_ERROR) text-red-600
                                        @else text-orange-600 @endif">
                                        <i class="fa-solid fa-bolt mr-1 opacity-70"></i> {{ $payment->event_type }}
                                    </div>
                                </td>

                                <td class="px-5 py-4 align-top text-center">
                                    <span
                                        class="inline-flex items-center justify-center px-2.5 py-1 rounded-lg text-xs font-bold border shadow-sm
                                        {{ $payment->status_code == 200 ? 'bg-green-50 text-green-700 border-green-200' : 'bg-red-50 text-red-700 border-red-200' }}">
                                        {{ $payment->status_code }}
                                    </span>
                                </td>

                                <td class="px-5 py-4 align-top">
                                    <div
                                        class="text-xs font-medium max-w-xs break-words {{ $payment->status_code != 200 ? 'text-red-600' : 'text-gray-600' }}">
                                        {{ $payment->message ?? 'Thành công' }}
                                    </div>
                                </td>

                                <td class="px-5 py-4 align-top text-right">
                                    @can('payments.detail')
                                        <button type="button" @click="activeModal = {{ $payment->id }}"
                                            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-white border border-gray-200 text-gray-600 text-xs font-bold hover:border-blue-300 hover:text-blue-600 transition shadow-sm">
                                            <i class="fa-solid fa-eye"></i> Xem JSON
                                        </button>
                                    @endcan
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="py-16 text-center text-gray-500">
                                    <div
                                        class="w-16 h-16 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-4 text-2xl text-gray-300">
                                        <i class="fa-solid fa-laptop-code"></i>
                                    </div>
                                    <p class="font-bold text-gray-600">Hệ thống chưa ghi nhận Log API nào.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Phân trang --}}
            <div class="p-4 border-t border-gray-100">
                {{ $payments->withQueryString()->links() }}
            </div>
        </div>

        {{-- ==================== MODAL XEM CHI TIẾT JSON (TELEPORT) ==================== --}}
        <template x-teleport="body">
            <div>
                @foreach ($payments as $payment)
                    <div x-show="activeModal === {{ $payment->id }}" style="display: none;"
                        class="fixed inset-0 z-[999] overflow-y-auto" role="dialog" aria-modal="true">

                        {{-- Backdrop --}}
                        <div x-show="activeModal === {{ $payment->id }}" x-transition:enter="ease-out duration-300"
                            x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                            x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100"
                            x-transition:leave-end="opacity-0"
                            class="fixed inset-0 bg-slate-900/80 backdrop-blur-sm transition-opacity"
                            @click="activeModal = null"></div>

                        <div class="flex min-h-full items-center justify-center p-4">
                            {{-- Modal Panel --}}
                            <div x-show="activeModal === {{ $payment->id }}" x-transition:enter="ease-out duration-300"
                                x-transition:enter-start="opacity-0 translate-y-8 scale-95"
                                x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                                x-transition:leave="ease-in duration-200"
                                x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                                x-transition:leave-end="opacity-0 translate-y-8 scale-95"
                                class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all w-full max-w-6xl flex flex-col max-h-[90vh]">

                                {{-- Header Modal --}}
                                <div
                                    class="px-6 py-4 border-b border-gray-100 flex items-center justify-between bg-gray-50 flex-shrink-0">
                                    <div>
                                        <h3 class="text-lg font-black text-gray-800 flex items-center gap-2">
                                            <i class="fa-solid fa-code text-blue-600"></i> Chi tiết Request & Response
                                            <span
                                                class="text-gray-400 font-mono text-sm font-normal">#{{ $payment->id }}</span>
                                        </h3>
                                        <p class="text-xs text-gray-500 mt-1 font-bold">
                                            Sự kiện: <span
                                                class="text-blue-600 uppercase">{{ $payment->event_type }}</span> |
                                            Cổng: <span
                                                class="uppercase text-gray-700">{{ $payment->payment_method }}</span>
                                        </p>
                                    </div>
                                    <button type="button" @click="activeModal = null"
                                        class="text-gray-400 hover:text-red-500 bg-white hover:bg-red-50 w-8 h-8 rounded-full flex items-center justify-center transition border border-gray-200 shadow-sm">
                                        <i class="fa-solid fa-xmark"></i>
                                    </button>
                                </div>

                                {{-- Body Modal (Cuộn được) --}}
                                <div class="p-6 bg-slate-800 flex-1 overflow-y-auto">
                                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 h-full">

                                        {{-- Cột Sent (Gửi đi) --}}
                                        <div class="flex flex-col h-full">
                                            <div class="flex items-center justify-between mb-3">
                                                <h4 class="text-xs font-bold text-orange-400 uppercase tracking-widest"><i
                                                        class="fa-solid fa-arrow-up-right-from-square mr-1"></i> Payload
                                                    Sent (Request)</h4>
                                                <button type="button"
                                                    @click="navigator.clipboard.writeText($refs.sent_{{ $payment->id }}.innerText); alert('Đã copy Request!')"
                                                    class="text-[10px] bg-slate-700 hover:bg-slate-600 px-3 py-1.5 rounded text-white font-bold transition flex items-center gap-1 shadow-sm"><i
                                                        class="fa-regular fa-copy"></i> Copy</button>
                                            </div>
                                            <div
                                                class="bg-slate-900 rounded-xl p-4 border border-slate-700 flex-1 overflow-x-auto custom-scrollbar">
                                                <pre x-ref="sent_{{ $payment->id }}" class="text-[12px] font-mono text-green-400 leading-relaxed">{{ !empty($payment->payload_sent) ? json_encode($payment->payload_sent, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) : '[]' }}</pre>
                                            </div>
                                        </div>

                                        {{-- Cột Received (Nhận về) --}}
                                        <div class="flex flex-col h-full">
                                            <div class="flex items-center justify-between mb-3">
                                                <h4 class="text-xs font-bold text-blue-400 uppercase tracking-widest"><i
                                                        class="fa-solid fa-arrow-right-to-bracket mr-1"></i> Payload
                                                    Received (Response)</h4>
                                                <button type="button"
                                                    @click="navigator.clipboard.writeText($refs.received_{{ $payment->id }}.innerText); alert('Đã copy Response!')"
                                                    class="text-[10px] bg-slate-700 hover:bg-slate-600 px-3 py-1.5 rounded text-white font-bold transition flex items-center gap-1 shadow-sm"><i
                                                        class="fa-regular fa-copy"></i> Copy</button>
                                            </div>
                                            <div
                                                class="bg-slate-900 rounded-xl p-4 border border-slate-700 flex-1 overflow-x-auto custom-scrollbar">
                                                <pre x-ref="received_{{ $payment->id }}" class="text-[12px] font-mono text-blue-300 leading-relaxed">{{ !empty($payment->payload_received) ? json_encode($payment->payload_received, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) : '[]' }}</pre>
                                            </div>
                                        </div>

                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </template>
    </div>

    {{-- Style thanh cuộn mượt mà cho khối code --}}
    <style>
        .json-dark-scrollbar::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }

        .json-dark-scrollbar::-webkit-scrollbar-track {
            background: #0f172a;
            /* Màu nền track tối */
            border-radius: 6px;
        }

        .json-dark-scrollbar::-webkit-scrollbar-thumb {
            background: #475569;
            /* Màu thanh cuộn */
            border-radius: 6px;
        }

        .json-dark-scrollbar::-webkit-scrollbar-thumb:hover {
            background: #64748b;
        }
    </style>
@endsection
