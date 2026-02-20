@extends('layouts.admin')

@section('title', 'Quản lý Voucher')

@section('content')
    <div>
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
            <div>
                <h2 class="text-2xl font-black text-gray-800">Danh sách Voucher</h2>
                <p class="text-gray-500 text-sm mt-1">Quản lý mã giảm giá và theo dõi lượt sử dụng.</p>
            </div>

            @can('vouchers.create')
                <a href="{{ route('admin.vouchers.create') }}"
                    class="flex items-center justify-center gap-2 px-6 py-3 bg-blue-600 text-white font-bold rounded-xl shadow-xl shadow-blue-200 hover:bg-blue-700 transition active:scale-95 w-full md:w-auto">
                    <i class="fa-solid fa-plus"></i>
                    <span>Tạo Voucher Mới</span>
                </a>
            @endcan
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 md:gap-6 mb-8">
            <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 flex items-center justify-between">
                <div>
                    <span class="text-xs font-bold text-gray-400 uppercase tracking-wider">Tổng Voucher</span>
                    <p class="text-2xl font-black text-gray-900 mt-1">{{ $totalvouchers ?? 0 }}</p>
                </div>
                <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
                    <i class="fa-solid fa-ticket"></i>
                </div>
            </div>
            <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 flex items-center justify-between">
                <div>
                    <span class="text-xs font-bold text-gray-400 uppercase tracking-wider">Đang hoạt động</span>
                    <p class="text-2xl font-black text-gray-900 mt-1">{{ $activevouchers ?? 0 }}</p>
                </div>
                <div class="w-10 h-10 rounded-xl bg-green-50 text-green-600 flex items-center justify-center">
                    <i class="fa-regular fa-circle-check"></i>
                </div>
            </div>
            <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 flex items-center justify-between">
                <div>
                    <span class="text-xs font-bold text-gray-400 uppercase tracking-wider">Hết hạn/Hết lượt</span>
                    <p class="text-2xl font-black text-gray-900 mt-1">{{ ($totalvouchers ?? 0) - ($activevouchers ?? 0) }}
                    </p>
                </div>
                <div class="w-10 h-10 rounded-xl bg-red-50 text-red-600 flex items-center justify-center">
                    <i class="fa-solid fa-ban"></i>
                </div>
            </div>
            <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 flex items-center justify-between">
                <div>
                    <span class="text-xs font-bold text-gray-400 uppercase tracking-wider">Loại giảm giá</span>
                    <div class="flex gap-2 mt-1">
                        <span class="text-xs bg-purple-100 text-purple-700 px-2 py-1 rounded font-bold">% Percent</span>
                        <span class="text-xs bg-orange-100 text-orange-700 px-2 py-1 rounded font-bold">$ Fixed</span>
                    </div>
                </div>
                <div class="w-10 h-10 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center">
                    <i class="fa-solid fa-tags"></i>
                </div>
            </div>
        </div>

        <div class="bg-white p-6 rounded-[2rem] shadow-sm border border-gray-100 mb-6">
            <form method="GET" action="{{ route('admin.vouchers') }}" class="w-full">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 xl:grid-cols-9 gap-3">

                    {{-- 1. SEARCH --}}
                    <div class="sm:col-span-2 xl:col-span-3 relative">
                        <i class="fa-solid fa-magnifying-glass absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                        <input type="text" name="keyword" placeholder="Nhập mã code hoặc tên voucher..."
                            value="{{ request('keyword') }}"
                            class="w-full h-11 pl-10 pr-4 bg-gray-50 border border-transparent focus:bg-white focus:border-blue-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-100 outline-none transition font-medium text-gray-700 placeholder-gray-400">
                    </div>

                    {{-- 2. TYPE FILTER --}}
                    <div class="xl:col-span-2">
                        <select name="type" onchange="this.form.submit()"
                            class="w-full h-11 px-4 bg-gray-50 border border-transparent focus:bg-white focus:border-blue-300 rounded-lg text-sm font-bold text-gray-600 outline-none focus:ring-2 focus:ring-blue-100 cursor-pointer hover:bg-gray-100 transition">
                            <option value="">Tất cả loại</option>
                            <option value="percent" @selected(request('type') == 'percent')>Theo phần trăm (%)</option>
                            <option value="fixed" @selected(request('type') == 'fixed')>Số tiền cố định (VNĐ)</option>
                        </select>
                    </div>

                    {{-- 3. STATUS --}}
                    <div class="xl:col-span-2">
                        <select name="status" onchange="this.form.submit()"
                            class="w-full h-11 px-4 bg-gray-50 border border-transparent focus:bg-white focus:border-blue-300 rounded-lg text-sm font-bold text-gray-600 outline-none focus:ring-2 focus:ring-blue-100 cursor-pointer hover:bg-gray-100 transition">
                            <option value="">Trạng thái</option>
                            <option value="active" @selected(request('status') == 'active')>Đang hoạt động</option>
                            <option value="expired" @selected(request('status') == 'expired')>Đã hết hạn</option>
                            <option value="inactive" @selected(request('status') == 'inactive')>Đã khóa</option>
                            <option value="deleted" @selected(request('status') == 'deleted')>Đã xóa</option>
                        </select>
                    </div>

                    {{-- 4. SUBMIT BUTTON --}}
                    <div class="sm:col-span-2 lg:col-span-1 xl:col-span-2">
                        <button type="submit"
                            class="w-full h-11 bg-blue-600 text-white rounded-lg text-sm font-bold hover:bg-blue-700 transition shadow-lg shadow-blue-200 active:scale-95 flex items-center justify-center gap-2">
                            <i class="fa-solid fa-filter"></i> <span>Lọc kết quả</span>
                        </button>
                    </div>

                </div>
            </form>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 2xl:grid-cols-4 gap-6 mb-8">
            @forelse ($vouchers as $voucher)
                <div
                    class="bg-white rounded-[1.5rem] p-6 shadow-sm border border-gray-100 hover:shadow-lg hover:-translate-y-1 transition duration-300 group relative overflow-hidden">

                    {{-- Status Indicator Bar (Left Border) --}}
                    <div
                        class="absolute left-0 top-0 bottom-0 w-1.5 {{ $voucher->is_active ? 'bg-green-500' : 'bg-gray-300' }}">
                    </div>

                    {{-- Header: Discount Info --}}
                    <div class="flex items-start justify-between mb-4 pl-3">
                        <div class="flex items-center gap-3">
                            {{-- Icon Type --}}
                            <div
                                class="w-12 h-12 rounded-2xl flex items-center justify-center text-xl shadow-inner
                                {{ $voucher->discount_type == 'percent' ? 'bg-purple-50 text-purple-600' : 'bg-orange-50 text-orange-600' }}">
                                @if ($voucher->discount_type == 'percent')
                                    <i class="fa-solid fa-percent"></i>
                                @else
                                    <i class="fa-solid fa-dollar-sign"></i>
                                @endif
                            </div>

                            <div>
                                {{-- Discount Value --}}
                                <h4 class="font-black text-xl text-gray-900 group-hover:text-blue-600 transition">
                                    @if ($voucher->discount_type == 'percent')
                                        {{ (float) $voucher->discount_value }}%
                                    @else
                                        {{ number_format($voucher->discount_value / 1000) }}k
                                    @endif
                                    <span class="text-xs font-normal text-gray-400">OFF</span>
                                </h4>
                                <p class="text-xs text-gray-500 font-medium line-clamp-1" title="{{ $voucher->name }}">
                                    {{ $voucher->name }}
                                </p>
                            </div>
                        </div>

                        {{-- Action Menu --}}
                        @include('admin.vouchers.partials.actions')
                    </div>

                    {{-- Code Display --}}
                    <div x-data="{
                        copied: false,
                        code: '{{ $voucher->code }}',
                        copyToClipboard() {
                            navigator.clipboard.writeText(this.code);
                            this.copied = true;
                            setTimeout(() => this.copied = false, 2000);
                        }
                    }" @click="copyToClipboard()"
                        class="relative border rounded-lg p-2.5 mb-4 text-center cursor-pointer transition group/code pl-3 ml-2 select-none overflow-hidden"
                        :class="copied
                            ?
                            'bg-green-50 border-green-400 text-green-700 scale-[1.02]' :
                            'bg-gray-50 border-dashed border-gray-300 text-gray-700 hover:bg-blue-50 hover:border-blue-300 hover:text-blue-600'">
                        {{-- Hiệu ứng chữ Code --}}
                        <span class="font-mono font-bold text-lg tracking-widest transition-all duration-300">
                            {{ $voucher->code }}
                        </span>

                        {{-- Icon thay đổi: Copy <-> Check --}}
                        <i class="ml-2 text-xs transition-all duration-300"
                            :class="copied
                                ?
                                'fa-solid fa-check scale-125' :
                                'fa-regular fa-copy text-gray-400 group-hover/code:text-blue-600'">
                        </i>

                        {{-- Thông báo 'Đã copy' hiện lên (Tooltip nội bộ) --}}
                        <div x-show="copied" x-transition:enter="transition ease-out duration-200"
                            x-transition:enter-start="opacity-0 translate-y-full"
                            x-transition:enter-end="opacity-100 translate-y-0"
                            x-transition:leave="transition ease-in duration-150"
                            x-transition:leave-start="opacity-100 translate-y-0"
                            x-transition:leave-end="opacity-0 translate-y-full"
                            class="absolute inset-0 flex items-center justify-center bg-green-500 text-white font-bold text-sm z-10">
                            <i class="fa-solid fa-check-circle mr-1"></i> Đã Copy!
                        </div>
                    </div>

                    {{-- Usage Progress Bar --}}
                    <div class="mb-4 pl-3">
                        <div class="flex justify-between text-xs mb-1">
                            <span class="text-gray-500">Đã dùng</span>
                            <span class="font-bold text-gray-700">
                                {{ $voucher->usage_count }}
                                <span class="text-gray-400 font-normal">/
                                    {{ $voucher->usage_limit > 0 ? $voucher->usage_limit : '∞' }}</span>
                            </span>
                        </div>
                        <div class="w-full bg-gray-100 rounded-full h-2 overflow-hidden">
                            @php
                                $percent =
                                    $voucher->usage_limit > 0
                                        ? ($voucher->usage_count / $voucher->usage_limit) * 100
                                        : 0;
                                // Nếu không giới hạn thì set mặc định 5% để hiện màu cho đẹp
                                if ($voucher->usage_limit == 0 && $voucher->usage_count > 0) {
                                    $percent = 100;
                                }
                            @endphp
                            <div class="bg-blue-500 h-2 rounded-full" style="width: {{ $percent }}%"></div>
                        </div>
                    </div>

                    <hr class="border-gray-50 my-3 ml-3">

                    {{-- Footer Info --}}
                    <div class="flex items-center justify-between pl-3 text-xs text-gray-400">
                        <div class="flex flex-col gap-1">
                            <span><i class="fa-regular fa-calendar mr-1"></i>
                                {{ $voucher->start_date ? $voucher->start_date->format('d/m') : '...' }} -
                                {{ $voucher->end_date ? $voucher->end_date->format('d/m/Y') : 'Vô hạn' }}
                            </span>
                            <span><i class="fa-solid fa-cart-shopping mr-1"></i> Min:
                                {{ number_format($voucher->min_order_value) }}đ</span>
                        </div>

                        {{-- Active Status Badge --}}
                        @if ($voucher->is_active)
                            @if ($voucher->end_date && now()->gt($voucher->end_date))
                                <span class="px-2 py-1 bg-gray-100 text-gray-500 rounded text-[10px] font-bold">Hết
                                    hạn</span>
                            @else
                                <span
                                    class="px-2 py-1 bg-green-50 text-green-600 rounded text-[10px] font-bold border border-green-100">Active</span>
                            @endif
                        @else
                            <span
                                class="px-2 py-1 bg-red-50 text-red-600 rounded text-[10px] font-bold border border-red-100">Khóa</span>
                        @endif
                    </div>

                </div>
            @empty
                <div
                    class="col-span-full py-16 text-center text-gray-500 bg-white rounded-[2rem] border-2 border-dashed border-gray-200">
                    <div
                        class="w-20 h-20 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-4 text-3xl text-gray-300">
                        <i class="fa-solid fa-ticket"></i>
                    </div>
                    <p class="font-bold text-lg text-gray-700">Chưa có Voucher nào</p>
                    <p class="text-sm mt-1 mb-6">Hãy tạo voucher đầu tiên để bắt đầu chương trình khuyến mãi.</p>
                    <a href="{{ route('admin.vouchers.create') }}"
                        class="inline-flex items-center gap-2 px-5 py-2.5 bg-blue-600 text-white font-bold rounded-lg shadow-lg shadow-blue-200 hover:bg-blue-700 transition">
                        <i class="fa-solid fa-plus"></i> Tạo Voucher ngay
                    </a>
                </div>
            @endforelse
        </div>

        <div class="mt-4">
            {!! $vouchers->withQueryString()->links() !!}
        </div>
    </div>
@endsection
