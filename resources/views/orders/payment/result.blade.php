@extends('layouts.app')


@section('content')
    <div class="min-h-[85vh] flex items-center justify-center py-12 px-4 bg-gray-50">
        <div
            class="max-w-md w-full bg-white rounded-3xl shadow-2xl shadow-gray-200/50 border border-gray-100 p-8 text-center relative overflow-hidden">

            {{-- 1. BACKGROUND DECOR (Hiệu ứng nền) --}}
            {{-- Dùng class dynamic dựa trên màu của theme --}}
            <div class="absolute top-0 left-0 w-full h-1.5 bg-{{ $theme['color'] }}-500"></div>

            <div class="absolute -top-10 -right-10 w-32 h-32 bg-{{ $theme['color'] }}-100 rounded-full blur-2xl opacity-50">
            </div>
            <div
                class="absolute -bottom-10 -left-10 w-32 h-32 bg-{{ $theme['color'] }}-100 rounded-full blur-2xl opacity-50">
            </div>

            {{-- 2. ICON CHÍNH --}}
            <div
                class="relative z-10 w-24 h-24 bg-{{ $theme['color'] }}-50 rounded-full flex items-center justify-center mx-auto mb-6 ring-4 ring-{{ $theme['color'] }}-50">
                <i
                    class="fa-solid {{ $theme['icon'] }} text-5xl text-{{ $theme['color'] }}-500 {{ $theme['animation'] }}"></i>
            </div>

            {{-- 3. TIÊU ĐỀ & MÔ TẢ --}}
            <h1 class="relative z-10 text-2xl font-bold text-gray-900 mb-2">
                {{ $theme['title'] }}
            </h1>

            <p class="relative z-10 text-gray-500 mb-8 px-4">
                {{-- Ưu tiên hiển thị: Message từ Session -> Error từ Session -> Mặc định của Theme --}}
                {{ session('message') ?? (session('error') ?? $theme['desc']) }}
            </p>

            {{-- 4. CHI TIẾT ĐƠN HÀNG (Chỉ hiện khi có biến $order) --}}
            @if (isset($order))
                <div
                    class="relative z-10 bg-gray-50 rounded-2xl p-5 mb-8 text-sm text-gray-600 text-left border border-gray-100">

                    {{-- Dòng 1: Mã đơn & Giá tiền --}}
                    <div class="flex justify-between items-start mb-4 pb-4 border-b border-gray-200 border-dashed">
                        <div>
                            <p class="text-xs text-gray-400 mb-1">Mã đơn hàng</p>
                            <p class="font-bold text-gray-800 font-mono text-base">#{{ $order->order_code }}</p>
                        </div>
                        <div class="text-right">
                            <p class="text-xs text-gray-400 mb-1">Tổng thanh toán</p>
                            <p class="font-bold text-{{ $theme['color'] }}-600 text-base">
                                {{ number_format($order->total_amount) }}đ
                            </p>
                        </div>
                    </div>

                    {{-- Dòng 2: Thông tin chi tiết --}}
                    <div class="space-y-2.5">
                        <div class="flex justify-between">
                            <span class="text-gray-500">Phương thức:</span>
                            <span class="font-medium text-gray-800">
                                {{ $order->payment_method_label ?? 'Không xác định' }}
                            </span>
                        </div>

                        <div class="flex justify-between">
                            <span class="text-gray-500">Thời gian:</span>
                            <span class="font-medium text-gray-800">
                                {{ $order->updated_at ? $order->updated_at->format('H:i - d/m/Y') : now()->format('H:i - d/m/Y') }}
                            </span>
                        </div>

                        {{-- Trạng thái (Badge màu) --}}
                        <div class="flex justify-between items-center">
                            <span class="text-gray-500">Trạng thái:</span>
                            <span
                                class="px-2.5 py-0.5 rounded text-xs font-bold bg-{{ $theme['color'] }}-100 text-{{ $theme['color'] }}-700 border border-{{ $theme['color'] }}-200">
                                {{ $order->status_label ?? Str::upper($order->status) }}
                            </span>
                        </div>

                        {{-- Lý do hủy nếu có --}}
                        @if (!empty($order->cancel_reason))
                            <div class="flex justify-between items-center">
                                <span class="text-gray-500">Lý do hủy:</span>
                                <p class="text-xs text-gray-600">{{ $order->cancel_reason }}</p>
                            </div>
                        @endif
                    </div>
                </div>
            @endif

            {{-- 5. NÚT HÀNH ĐỘNG --}}
            <div class="relative z-10 space-y-3">

                {{-- Nút chính (Primary Button): Màu sắc & Hành động thay đổi theo Theme --}}
                <a href="{{ $theme['primary_btn']['url'] }}"
                    class="flex items-center justify-center w-full py-3.5 text-white rounded-xl font-bold transition-all shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 bg-{{ $theme['color'] }}-600 hover:bg-{{ $theme['color'] }}-700 shadow-{{ $theme['color'] }}-200">
                    <i class="fa-solid {{ $theme['primary_btn']['icon'] }} mr-2"></i>
                    {{ $theme['primary_btn']['text'] }}
                </a>


            </div>

        </div>
    </div>

    {{-- CSS nội bộ cho animation xoay icon (dùng cho trạng thái Processing) --}}
    <style>
        .animate-spin-slow {
            animation: spin 3s linear infinite;
        }

        @keyframes spin {
            from {
                transform: rotate(0deg);
            }

            to {
                transform: rotate(360deg);
            }
        }
    </style>
@endsection
