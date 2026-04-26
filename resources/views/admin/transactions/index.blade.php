@extends('layouts.admin')

@section('title', 'Lịch sử Giao dịch')

@section('content')
    <div>
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
            <div>
                <h2 class="text-2xl font-black text-gray-800">Lịch sử Giao dịch</h2>
                <p class="text-gray-500 text-sm mt-1">Quản lý dòng tiền, đối soát thanh toán và biến động số dư.</p>
            </div>

            <div class="flex gap-2">
                {{-- <button type="button"
                    class="flex items-center justify-center gap-2 px-6 py-3 bg-white text-gray-700 font-bold rounded-xl border border-gray-200 hover:bg-gray-50 transition active:scale-95 shadow-sm w-full md:w-auto">
                    <i class="fa-solid fa-file-export"></i>
                    <span>Xuất Excel</span>
                </button> --}}
            </div>
        </div>


        <div class="bg-white p-6 rounded-[2rem] shadow-sm border border-gray-100 mb-6">
            <form method="GET" action="{{ route('admin.transactions') }}" class="w-full">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3">

                    {{-- 1. SEARCH --}}
                    <div class="sm:col-span-2 lg:col-span-4 relative">
                        <i class="fa-solid fa-magnifying-glass absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                        <input type="text" name="keyword" placeholder="Mã GD, Mã đơn, Email..."
                            value="{{ request('keyword') }}" onchange="this.form.submit()"
                            class="w-full h-11 pl-10 pr-4 bg-gray-50 border border-transparent focus:bg-white focus:border-blue-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-100 outline-none transition font-medium text-gray-700 placeholder-gray-400">
                    </div>

                    {{-- 2. LOẠI GIAO DỊCH --}}
                    <div class="lg:col-span-2">
                        <select name="type" onchange="this.form.submit()"
                            class="w-full h-11 px-4 bg-gray-50 border border-transparent focus:bg-white focus:border-blue-300 rounded-lg text-sm font-bold text-gray-600 outline-none focus:ring-2 focus:ring-blue-100 cursor-pointer hover:bg-gray-100 transition">
                            <option value="">Tất cả Loại GD</option>
                            <option value="{{ $TrasactionClass::TYPE_PAYMENT }}" @selected(request('type') == $TrasactionClass::TYPE_PAYMENT)>Thu tiền
                                (Payment)</option>
                            <option value="{{ $TrasactionClass::TYPE_REFUND }}" @selected(request('type') == $TrasactionClass::TYPE_REFUND)>Hoàn tiền
                                (Refund)</option>
                        </select>
                    </div>

                    {{-- 3. PAYMENT METHOD --}}
                    <div class="lg:col-span-2">
                        <select name="payment_method" onchange="this.form.submit()"
                            class="w-full h-11 px-4 bg-gray-50 border border-transparent focus:bg-white focus:border-blue-300 rounded-lg text-sm font-bold text-gray-600 outline-none focus:ring-2 focus:ring-blue-100 cursor-pointer hover:bg-gray-100 transition">
                            <option value="">Cổng thanh toán</option>
                            @foreach ($methods as $method)
                                <option value="{{ $method->id }}" @selected(request('payment_method') == $method->id)>
                                    {{ Str::upper($method->name) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- 4. STATUS --}}
                    <div class="lg:col-span-2">
                        <select name="status" onchange="this.form.submit()"
                            class="w-full h-11 px-4 bg-gray-50 border border-transparent focus:bg-white focus:border-blue-300 rounded-lg text-sm font-bold text-gray-600 outline-none focus:ring-2 focus:ring-blue-100 cursor-pointer hover:bg-gray-100 transition">
                            <option value="">Trạng thái</option>
                            <option value="{{ $TrasactionClass::STATUS_SUCCESS }}" @selected(request('status') == $TrasactionClass::STATUS_SUCCESS)>Thành công
                            </option>
                            <option value="{{ $TrasactionClass::STATUS_PENDING }}" @selected(request('status') == $TrasactionClass::STATUS_PENDING)>Đang chờ xử
                                lý
                            </option>
                            <option value="{{ $TrasactionClass::STATUS_FAILED }}" @selected(request('status') == $TrasactionClass::STATUS_FAILED)>Thất bại
                            </option>
                        </select>
                    </div>

                    {{-- 5. SUBMIT BUTTON --}}
                    <div class="sm:col-span-2 lg:col-span-2">
                        <button type="submit"
                            class="w-full h-11 bg-blue-600 text-white rounded-lg text-sm font-bold hover:bg-blue-700 transition shadow-lg shadow-blue-200 active:scale-95 flex items-center justify-center gap-2">
                            <i class="fa-solid fa-filter"></i> <span>Lọc</span>
                        </button>
                    </div>

                </div>
            </form>
        </div>

        <div class="bg-white rounded-[2rem] p-6 shadow-sm border border-gray-100 mb-8 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-gray-50 text-xs uppercase text-gray-500 font-bold tracking-wider rounded-xl">
                        <tr>
                            <th class="px-4 py-4 border-b border-gray-100 first:rounded-tl-xl last:rounded-tr-xl">Mã Giao
                                Dịch</th>
                            <th class="px-4 py-4 border-b border-gray-100">Đơn hàng / Khách</th>
                            <th class="px-4 py-4 border-b border-gray-100">Loại & Số tiền</th>
                            <th class="px-4 py-4 border-b border-gray-100">Cổng T.Toán</th>
                            <th class="px-4 py-4 border-b border-gray-100 text-center">Trạng thái</th>
                            <th class="px-4 py-4 border-b border-gray-100 text-right">Chi tiết</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50 text-sm">
                        @forelse ($transactions as $transaction)
                            <tr class="hover:bg-gray-50 transition duration-150 group">
                                {{-- Mã GD --}}
                                <td class="px-4 py-4 align-top">
                                    <div class="flex flex-col">
                                        <span class="font-mono font-bold text-blue-600 group-hover:underline cursor-pointer"
                                            @can('transactions.detail') onclick="window.location='{{ route('admin.transactions.detail', $transaction->id) }}'" @endcan>
                                            {{ $transaction->transaction_code }}
                                        </span>
                                        <span class="text-[10px] text-gray-400 mt-1 flex items-center gap-1">
                                            <i class="fa-regular fa-clock"></i>
                                            {{ $transaction->created_at->format('H:i d/m/Y') }}
                                        </span>
                                    </div>
                                </td>

                                {{-- Đơn hàng --}}
                                <td class="px-4 py-4 align-top">
                                    @if ($transaction->order)
                                        <div class="flex flex-col">
                                            <span
                                                @can('orders.detail')
                                                    onclick="window.location='{{ route('admin.orders.detail', $transaction->order_id) }}'"
                                                @endcan
                                                class="font-bold text-gray-800 hover:text-blue-600 transition cursor-pointer">
                                                {{ $transaction->order->order_code }}
                                            </span>
                                            <span class="text-xs text-gray-500 mt-0.5">
                                                {{ $transaction->order->user_name ?? 'Khách vãng lai' }}
                                            </span>
                                        </div>
                                    @else
                                        <span class="text-gray-400 italic text-xs">Đơn đã xóa</span>
                                    @endif
                                </td>

                                {{-- Loại & Số tiền --}}
                                <td class="px-4 py-4 align-top">
                                    @if ($transaction->type === 'refund' || $transaction->type === \App\Models\Transaction::TYPE_REFUND)
                                        <div class="flex flex-col items-start">
                                            <span class="font-black text-red-600">
                                                - {{ number_format($transaction->amount) }} <span
                                                    class="text-[10px] font-normal">đ</span>
                                            </span>
                                            <span
                                                class="inline-flex items-center gap-1 mt-1 text-[10px] font-bold text-red-500 bg-red-50 px-1.5 py-0.5 rounded border border-red-100">
                                                <i class="fa-solid fa-arrow-right-from-bracket"></i> Hoàn tiền
                                            </span>
                                        </div>
                                    @else
                                        <div class="flex flex-col items-start">
                                            <span class="font-black text-green-600">
                                                + {{ number_format($transaction->amount) }} <span
                                                    class="text-[10px] font-normal">đ</span>
                                            </span>
                                            <span
                                                class="inline-flex items-center gap-1 mt-1 text-[10px] font-bold text-green-600 bg-green-50 px-1.5 py-0.5 rounded border border-green-100">
                                                <i class="fa-solid fa-arrow-right-to-bracket"></i> Thu tiền
                                            </span>
                                        </div>
                                    @endif
                                </td>

                                {{-- Phương thức & Chứng từ --}}
                                <td class="px-4 py-4 align-top">
                                    <div class="inline-flex items-center px-2 py-1 rounded-lg text-xs font-bold border">
                                        @php
                                            $method = $PaymentClass::getMethodById(
                                                Str::lower($transaction->payment_method),
                                            );
                                        @endphp
                                        @if ($method->icon_type == 'svg')
                                            <img src="{{ $method->icon }}" class="w-5 h-5" alt="">
                                        @else
                                            <i class="{{ $method->icon }} text-{{ $method->color }}-700 text-lg"></i>
                                        @endif
                                        <span
                                            class="ms-2 text-xs text-{{ $method->color }}-700">{{ $method->name }}</span>
                                    </div>

                                    {{-- Bổ sung thông tin xử lý thủ công / hoàn tiền --}}
                                    @if ($transaction->proof_image || $transaction->processed_by)
                                        <div class="flex flex-col gap-1 mt-2">
                                            @if ($transaction->proof_image)
                                                <span class="text-[10px] text-gray-500 flex items-center gap-1"
                                                    title="Có chứng từ đính kèm">
                                                    <i class="fa-solid fa-paperclip text-blue-500"></i> Có đính kèm Bill
                                                </span>
                                            @endif

                                            @if ($transaction->processed_by)
                                                <span class="text-[10px] text-gray-500 flex items-center gap-1"
                                                    title="Người xử lý giao dịch">
                                                    <i class="fa-solid fa-user-shield text-orange-400"></i>
                                                    {{ $transaction->handler->name ?? 'Admin xử lý' }}
                                                </span>
                                            @endif
                                        </div>
                                    @endif
                                </td>

                                {{-- Trạng thái --}}
                                <td class="px-4 py-4 align-top text-center">
                                    <span
                                        class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-green-50 text-green-700 text-[10px] font-bold border border-green-100">
                                        <i class="fa-solid fa-circle-check"></i> {{ $transaction->status }}
                                    </span>
                                </td>

                                {{-- Action --}}
                                <td class="px-4 py-4 align-top text-right">
                                    @can('transactions.detail')
                                        <a href="{{ route('admin.transactions.detail', $transaction->id) }}"
                                            class="inline-flex items-center justify-center w-8 h-8 rounded-xl bg-gray-50 text-gray-400 hover:text-blue-600 hover:bg-blue-50 transition border border-transparent hover:border-blue-100">
                                            <i class="fa-solid fa-chevron-right text-xs"></i>
                                        </a>
                                    @endcan
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-12 text-center text-gray-500">
                                    <div
                                        class="w-16 h-16 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-4 text-2xl text-gray-300">
                                        <i class="fa-solid fa-file-invoice-dollar"></i>
                                    </div>
                                    <p class="font-medium">Không tìm thấy giao dịch nào.</p>
                                    <p class="text-xs mt-1">Thử thay đổi bộ lọc tìm kiếm.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            <div class="mt-4">
                {{ $transactions->withQueryString()->links() }}
            </div>
        </div>

    </div>
@endsection
