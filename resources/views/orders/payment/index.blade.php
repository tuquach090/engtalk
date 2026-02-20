@extends('layouts.app')
@section('styles')
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css">
    <link rel="stylesheet" href="{{ asset('css/index/custom-toastify.css') }}">
    <link rel="stylesheet" href="{{ asset('css/index/custom-select2.css') }}">
    <style>
        html {
            scroll-behavior: smooth;
        }
    </style>
@endsection
@section('content')
    <div class="max-w-4xl mx-auto py-12 px-4">

        {{-- Header --}}
        <div class="text-center mb-10">
            <h1 class="text-3xl font-bold text-gray-900">Thanh toán đơn hàng</h1>
            <p class="text-gray-500 mt-2">Mã đơn hàng: <span
                    class="font-mono font-bold text-blue-600">#{{ $order->order_code }}</span></p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-12 gap-8">

            {{-- CỘT TRÁI: Khu vực thanh toán (Logic chính) --}}
            <div class="md:col-span-7">
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="p-6">
                        <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-3 mb-6 text-center">
                            <p class="text-yellow-800 text-sm">Đơn hàng sẽ hết hạn sau:</p>
                            <div class="text-2xl font-bold text-red-600" id="countdown">--:--</div>
                        </div>
                        {{-- CASE 1: CHUYỂN KHOẢN NGÂN HÀNG --}}
                        @if ($order->payment_method === 'bank_transfer')
                            @include('orders.payment.bank_transfer', [
                                $qrUrl,
                                $bankAccount,
                                $bankCode,
                                $bankAccountName,
                                $content,
                            ])
                        @endif
                    </div>
                </div>

                {{-- Nút Quay lại --}}
                <div class="mt-6 text-center">
                    {{-- Form thực hiện hành động Hủy --}}
                    <form action="{{ route('payment.callback') }}" method="POST" class="inline-block"
                        id="form-cancel-order">
                        @csrf
                        <input type="hidden" name="payment_method" value="{{ $payment_method }}">
                        <input type="hidden" name="order_code" value="{{ $order->order_code }}">
                        <input type="hidden" name="payment" value="false">
                        <button type="submit"
                            class="text-sm text-red-500 hover:text-red-700 transition-colors flex items-center gap-1">
                            <i class="fa-solid fa-xmark"></i> Hủy đơn hàng & Quay về trang chủ
                        </button>
                    </form>


                    {{-- Hoặc nếu chỉ muốn để họ thoát ra mà không hủy ngay (để đơn Pending tự hết hạn) --}}

                    <div class="mt-2">
                        <a href="{{ route('home') }}" class="text-xs text-gray-400 hover:text-gray-600 underline">
                            Để sau thanh toán (Về trang chủ)
                        </a>
                    </div>

                </div>


            </div>

            {{-- CỘT PHẢI: Thông tin đơn hàng (Snapshot) --}}
            <div class="md:col-span-5">
                <div class="bg-gray-50 rounded-2xl p-6 border border-gray-200 sticky top-4">
                    <h3 class="font-bold text-gray-900 mb-4">Thông tin đơn hàng</h3>

                    {{-- List Items --}}
                    <div class="space-y-4 mb-6 border-b border-gray-200 pb-6">
                        @foreach ($order->items as $item)
                            <div class="flex gap-3">

                                <div class="flex-1">
                                    <p class="text-sm font-bold text-gray-900 line-clamp-2">{{ $item->course_name }}</p>
                                    <p class="text-xs text-gray-500">{{ number_format($item->sale_price) }}đ</p>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    {{-- Tổng kết tiền --}}
                    <div class="space-y-2 text-sm">
                        <div class="flex justify-between text-gray-500">
                            <span>Tạm tính:</span>
                            <span>{{ number_format($order->subtotal) }}đ</span>
                        </div>
                        @if ($order->voucher_discount_amount > 0)
                            <div class="flex justify-between text-green-600">
                                <span>Mã giảm giá ({{ $order->voucher_code }}):</span>
                                <span>-{{ number_format($order->voucher_discount_amount) }}đ</span>
                            </div>
                        @endif
                        <div
                            class="flex justify-between text-lg font-bold text-gray-900 pt-2 border-t border-gray-200 mt-2">
                            <span>Tổng thanh toán:</span>
                            <span class="text-blue-600">{{ number_format($order->total_amount) }}đ</span>
                        </div>
                    </div>

                    {{-- Thông tin người mua --}}
                    <div class="mt-6 pt-6 border-t border-gray-200">
                        <h4 class="text-xs font-bold text-gray-400 uppercase mb-3">Thông tin liên hệ</h4>
                        <p class="text-sm text-gray-900"><i class="fa-regular fa-user w-5"></i> {{ $order->user_name }}</p>
                        <p class="text-sm text-gray-900 mt-1"><i class="fa-regular fa-envelope w-5"></i>
                            {{ $order->user_email }}</p>
                        <p class="text-sm text-gray-900 mt-1"><i class="fa-solid fa-phone w-5"></i>
                            {{ $order->user_phone }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('scripts')
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/toastify-js"></script>
    <script src="{{ asset('js/index/toastify.js') }}"></script>
    <script src="{{ asset('js/index/sweetalert.js') }}"></script>
    @include('vendor.partials.toastify')

    <script>
        $(document).ready(function() {
            $(document).on('submit', '#form-cancel-order', function(e) {
                e.preventDefault();
                const form = this;

                const data = {
                    icon: 'question',
                    title: "Hủy đơn hàng",
                    content: `<p>Bạn muốn hủy đơn hàng này ?</p>`,
                }

                confirmSweetAlert(data, function() {
                    form.submit();
                });
            });
        })
    </script>

    <script>
        let secondsVal = parseInt("{{ $secondsRemaining }}");
        let countDownDate = new Date().getTime() + (secondsVal * 1000);

        const timer = setInterval(function() {
            let now = new Date().getTime();
            let distance = countDownDate - now;

            if (distance < 0) {
                clearInterval(timer);
                document.getElementById("countdown").innerHTML = "HẾT HẠN";
                window.location.reload();
            } else {
                let m = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
                let s = Math.floor((distance % (1000 * 60)) / 1000);

                m = m < 10 ? "0" + m : m;
                s = s < 10 ? "0" + s : s;

                document.getElementById("countdown").innerHTML = m + ":" + s;
            }
        }, 1000);
    </script>
@endsection
