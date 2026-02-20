@extends('layouts.app') {{-- Giả sử layout của bạn tên là app.blade.php --}}

@section('content')
    <div class="bg-gray-50 min-h-screen py-10" x-data="{ paymentMethod: '{{ old('payment_method', request('payment_method', $payment_method)) }}' }">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Breadcrumb --}}
            <nav class="flex mb-8 text-sm font-medium text-gray-500">
                <a href="{{ route('home') }}" class="hover:text-blue-600 transition">Trang chủ</a>
                <span class="mx-2">/</span>
                <span class="text-gray-900">Thanh toán</span>
            </nav>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">

                {{-- CỘT TRÁI: THÔNG TIN & PHƯƠNG THỨC THANH TOÁN (8 phần) --}}
                <div class="lg:col-span-8 space-y-6">

                    {{-- 1. Thông tin học viên --}}
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                        <h2 class="text-lg font-bold text-gray-900 mb-4 flex items-center gap-2">
                            <i class="fa-regular fa-id-card text-blue-600"></i> Thông tin đăng ký
                        </h2>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Họ và tên</label>

                                <input type="text" name="user_name" value="{{ old('user_name', $user->name) }}"
                                    form="form-purchase"
                                    class="w-full bg-white rounded-xl px-4 py-2.5 outline-none transition
                                    border
                                    {{ $errors->has('user_name')
                                        ? 'border-red-500 focus:border-red-500 focus:ring-red-100'
                                        : 'border-gray-300 focus:border-blue-500 focus:ring-blue-100' }}">
                                @error('user_name')
                                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                                <input type="email" name="user_email" value="{{ old('user_email', $user->email) }}"
                                    form="form-purchase"
                                    class="w-full bg-white rounded-xl px-4 py-2.5 outline-none transition
                                    border
                                    {{ $errors->has('user_email')
                                        ? 'border-red-500 focus:border-red-500 focus:ring-red-100'
                                        : 'border-gray-300 focus:border-blue-500 focus:ring-blue-100' }}">

                                @error('user_email')
                                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700 mb-1">Số điện thoại</label>
                                <input type="text" name="user_phone" placeholder="Nhập số điện thoại của bạn"
                                    form="form-purchase" value="{{ old('user_phone', $user->profile->phone) }}"
                                    class="w-full bg-white rounded-xl px-4 py-2.5 outline-none transition
                                    border
                                    {{ $errors->has('user_phone')
                                        ? 'border-red-500 focus:border-red-500 focus:ring-red-100'
                                        : 'border-gray-300 focus:border-blue-500 focus:ring-blue-100' }}">


                                @error('user_phone')
                                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700 mb-1">Note</label>
                                <textarea name="note" id="" cols="10" rows="2" form="form-purchase"
                                    class="w-full bg-white rounded-xl px-4 py-2.5 outline-none transition
                                    border
                                    {{ $errors->has('note')
                                        ? 'border-red-500 focus:border-red-500 focus:ring-red-100'
                                        : 'border-gray-300 focus:border-blue-500 focus:ring-blue-100' }}"
                                    placeholder="Note">{{ old('note') }}</textarea>


                                @error('note')
                                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    {{-- 2. Chọn phương thức thanh toán --}}
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                        <h2 class="text-lg font-bold text-gray-900 mb-4 flex items-center gap-2">
                            <i class="fa-solid fa-wallet text-blue-600"></i> Phương thức thanh toán
                        </h2>
                        <input type="hidden" name="payment_method" form="form-purchase" :value="paymentMethod">
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                            @foreach ($methods as $method)
                                <div @click="paymentMethod = '{{ $method->id }}'"
                                    class="cursor-pointer border rounded-xl p-4 flex flex-col items-center justify-center gap-2 transition relative overflow-hidden group"
                                    :class="paymentMethod === '{{ $method->id }}'
                                        ?
                                        'border-{{ $method->color }}-600 bg-{{ $method->color }}-50 ring-1 ring-{{ $method->color }}-600' :
                                        'border-gray-200 hover:border-{{ $method->color }}-300 hover:shadow-md bg-white'">

                                    {{-- Icon Circle --}}
                                    <div
                                        class="w-10 h-10 rounded-full bg-white flex items-center justify-center shadow-sm text-{{ $method->color }}-600 text-xl">
                                        @if ($method->icon_type == 'svg')
                                            <img src="{{ $method->icon }}" alt="{{ $method->name }}"
                                                class="w-full h-full block">
                                        @else
                                            <i class="{{ $method->icon }}"></i>
                                        @endif
                                    </div>

                                    {{-- Name --}}
                                    <span class="text-sm font-bold text-gray-900">{{ $method->name }}</span>

                                    {{-- Check Icon (Active State) --}}
                                    <div x-show="paymentMethod === '{{ $method->id }}'" x-transition.scale
                                        class="absolute top-2 right-2 text-{{ $method->color }}-600">
                                        <i class="fa-solid fa-circle-check"></i>
                                    </div>
                                </div>
                            @endforeach

                        </div>

                        @error('payment_method')
                            <div
                                class="bg-red-400 border border-red-700 font-bold text-white px-4 py-3 rounded-md relative mt-3 text-center text-sm">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                </div>

                {{-- CỘT PHẢI: TỔNG KẾT ĐƠN HÀNG (4 phần) --}}
                <div class="lg:col-span-4">
                    <div class="bg-white rounded-2xl shadow-xl shadow-gray-100 border border-gray-100 p-6 sticky top-24">
                        <h3 class="font-bold text-gray-900 text-lg mb-4">Đơn hàng của bạn</h3>

                        <ul class="space-y-4 mb-6 max-h-64 overflow-y-auto pr-2 custom-scrollbar">
                            @foreach ($courses as $course)
                                <li class="flex gap-3 bg-white p-2 rounded-lg hover:bg-gray-50 transition-colors group">
                                    {{-- 1. Thumbnail --}}
                                    <div
                                        class="w-16 h-16 rounded-lg overflow-hidden flex-shrink-0 border border-gray-200 relative">
                                        <img src="{{ $course->thumb ?? 'https://placehold.co/100' }}"
                                            class="w-full h-full object-cover">
                                    </div>

                                    {{-- 2. Info --}}
                                    <div class="flex-1 flex flex-col justify-center">
                                        <h4 class="text-sm font-bold text-gray-900 line-clamp-2 leading-tight">
                                            {{ $course->name }}</h4>
                                        <p class="text-xs text-gray-500 mt-1">{{ $course->duration_month }} Tháng</p>
                                    </div>

                                    {{-- 3. Price & Action --}}
                                    <div class="text-right flex flex-col items-end justify-center gap-1">
                                        {{-- Giá tiền --}}
                                        <div>
                                            <p class="text-sm font-bold text-blue-600">
                                                {{ $NumberHelper::formatCurrency($course->sale_price) }}
                                            </p>
                                            @if ($course->discount_type != null)
                                                <p class="text-xs text-gray-400 line-through">
                                                    {{ $NumberHelper::formatCurrency($course->price) }}
                                                </p>
                                            @endif
                                        </div>

                                        {{-- Nút Xóa (Thẻ A) --}}
                                        <form
                                            action="{{ route('cart.remove', ['cart' => $course->cart_id, 'open_cart' => false]) }}"
                                            method="POST" class="inline-block">
                                            @csrf
                                            @method('DELETE')
                                            <input type="hidden" name="payment_method" :value="paymentMethod">
                                            <button type="submit"
                                                class="text-xs text-gray-400 hover:text-red-600 flex items-center gap-1 transition-colors mt-1"
                                                title="Xóa khỏi đơn hàng">
                                                <i class="fa-regular fa-trash-can"></i>
                                                <span>Xóa</span>
                                            </button>
                                        </form>
                                    </div>
                                </li>
                            @endforeach
                        </ul>

                        {{-- Mã giảm giá --}}
                        <div class="mb-6">
                            <div class="relative mb-1">
                                <form action="{{ route('orders.checkout') }}" method="get">
                                    <input type="hidden" name="payment_method" :value="paymentMethod">
                                    <input type="text" placeholder="Nhập mã giảm giá" name="voucher_code"
                                        value="{{ request('voucher_code') }}"
                                        class="w-full pl-4 pr-20 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-1 focus:ring-blue-500">
                                    <button
                                        class="absolute right-1 top-1 bottom-1 px-4 bg-white text-blue-600 font-bold text-sm rounded-lg shadow-sm border border-gray-100 hover:bg-gray-50 transition">
                                        Áp dụng
                                    </button>
                                </form>

                            </div>
                            @if (!empty($voucher_message))
                                <p class="text-xs text-red-600">{{ $voucher_message }}</p>
                            @endif
                        </div>


                        {{-- Các dòng tính tiền --}}
                        <div class="border-t border-gray-100 pt-4 space-y-2 mb-6">
                            <div class="flex justify-between text-sm text-gray-600">
                                <span>Tạm tính:</span>
                                <span>{{ $NumberHelper::formatCurrency($subtotal) }}</span>
                            </div>
                            <div class="flex justify-between text-sm text-green-600">
                                <span>Giảm giá:</span>
                                <span>- {{ $NumberHelper::formatCurrency($voucher_discount_amount) }}</span>
                            </div>
                            <div
                                class="flex justify-between text-base font-bold text-gray-900 pt-2 border-t border-dashed border-gray-200 mt-2">
                                <span>Tổng thanh toán:</span>
                                <span
                                    class="text-xl text-blue-600">{{ $NumberHelper::formatCurrency($total_amount) }}</span>
                            </div>
                        </div>

                        {{-- Button Submit --}}
                        <form action="{{ route('orders.purchase') }}" method="post" id="form-purchase">
                            @csrf

                            <input type="hidden" name="voucher_code" value="{{ request('voucher_code') }}">
                            <button
                                class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-4 rounded-xl shadow-lg shadow-blue-200 transition active:scale-95 flex items-center justify-center gap-2">
                                <span>Thanh toán ngay</span>
                                <i class="fa-solid fa-arrow-right"></i>
                            </button>
                        </form>

                        <p class="text-center text-xs text-gray-400 mt-4">
                            <i class="fa-solid fa-lock"></i> Thông tin thanh toán được bảo mật 100%
                        </p>
                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection
