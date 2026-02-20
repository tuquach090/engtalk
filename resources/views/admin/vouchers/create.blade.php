@extends('layouts.admin')

@section('title', 'Thêm Voucher Mới')

@section('content')
    <div class="w-full mx-auto">
        {{-- Header --}}
        <div class="flex items-center justify-between mb-6">
            <div>
                <h2 class="text-2xl font-black text-gray-800">Thêm Voucher Mới</h2>
                <p class="text-sm text-gray-500">Tạo mã giảm giá cho các chiến dịch marketing.</p>
            </div>
            <a href="{{ route('admin.vouchers') }}"
                class="px-4 py-2 bg-white border border-gray-200 text-gray-600 rounded-xl hover:bg-gray-50 text-sm font-bold transition">
                <i class="fa-solid fa-arrow-left mr-1"></i> Quay lại
            </a>
        </div>
        {{-- Form --}}
        <form action="{{ route('admin.vouchers.store') }}" method="POST" x-data="managerVoucher()">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                {{-- Cột TRÁI: Thông tin chính --}}
                <div class="md:col-span-2 space-y-6">

                    {{-- Card 1: Thông tin chung --}}
                    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                        <h3 class="font-bold text-gray-800 mb-4 border-b border-gray-100 pb-2">Thông tin chung</h3>

                        <div class="space-y-4">
                            {{-- Tên chương trình --}}
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-1">Tên chương trình <span
                                        class="text-red-500">*</span></label>
                                <input type="text" name="name" value="{{ old('name') }}"
                                    placeholder="VD: Khuyến mãi tết 2026"
                                    class="w-full px-4 py-2 bg-gray-50 border rounded-xl focus:bg-white focus:border-blue-500 outline-none transition
                                    @error('name') border-red-500 bg-red-50 @else border-gray-200 @enderror">
                                @error('name')
                                    <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span>
                                @enderror
                            </div>

                            {{-- Mã Code --}}
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-1">Mã Voucher <span
                                        class="text-red-500">*</span></label>
                                <div class="relative">
                                    <input x-ref="codeInput" type="text" name="code" value="{{ old('code') }}"
                                        placeholder="VD: TET2026" style="text-transform:uppercase"
                                        class="w-full pl-4 pr-24 py-2 bg-gray-50 border rounded-xl focus:bg-white focus:border-blue-500 outline-none transition font-mono font-bold text-blue-600
                                        @error('code') border-red-500 bg-red-50 @else border-gray-200 @enderror">

                                    <button type="button" @click="generateCode()"
                                        class="absolute right-1 top-1 bottom-1 px-3 bg-white border border-gray-200 rounded-lg text-xs font-bold text-gray-600 hover:text-blue-600 hover:border-blue-300 transition">
                                        <i class="fa-solid fa-arrows-rotate mr-1"></i> Tạo mã
                                    </button>
                                </div>
                                @error('code')
                                    <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span>
                                @enderror
                            </div>

                            {{-- Mô tả --}}
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-1">Mô tả</label>
                                <textarea name="description" rows="3"
                                    class="w-full px-4 py-2 bg-gray-50 border rounded-xl focus:bg-white focus:border-blue-500 outline-none transition
                                    @error('description') border-red-500 bg-red-50 @else border-gray-200 @enderror">{{ old('description') }}</textarea>
                                @error('description')
                                    <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>

                    {{-- Card 2: Cấu hình giá trị --}}
                    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                        <h3 class="font-bold text-gray-800 mb-4 border-b border-gray-100 pb-2">Giá trị ưu đãi</h3>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            {{-- Loại giảm --}}
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-1">Loại giảm giá</label>
                                <select name="discount_type" x-model="discountType"
                                    class="w-full px-4 py-2 bg-gray-50 border rounded-xl focus:bg-white focus:border-blue-500 outline-none transition
                                    @error('discount_type') border-red-500 bg-red-50 @else border-gray-200 @enderror">
                                    <option value="fixed">Số tiền cố định (VNĐ)</option>
                                    <option value="percent">Theo phần trăm (%)</option>
                                </select>
                                @error('discount_type')
                                    <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span>
                                @enderror
                            </div>

                            {{-- Giá trị giảm --}}
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-1">Mức giảm <span
                                        class="text-red-500">*</span></label>
                                <div class="relative">
                                    <input type="number" name="discount_value" value="{{ old('discount_value') }}"
                                        min="0" placeholder="0"
                                        class="w-full px-4 py-2 bg-gray-50 border rounded-xl focus:bg-white focus:border-blue-500 outline-none transition
                                        @error('discount_value') border-red-500 bg-red-50 @else border-gray-200 @enderror">
                                    <span class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 text-sm font-bold"
                                        x-text="discountType === 'percent' ? '%' : 'VNĐ'"></span>
                                </div>
                                @error('discount_value')
                                    <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span>
                                @enderror
                            </div>

                            {{-- Giảm tối đa (Chỉ hiện khi chọn %) --}}
                            <div x-show="discountType === 'percent'" x-transition class="md:col-span-2">
                                <label class="block text-sm font-bold text-gray-700 mb-1">Giảm tối đa (VNĐ)</label>
                                <input type="number" name="max_discount_amount" value="{{ old('max_discount_amount') }}"
                                    placeholder="Để trống nếu không giới hạn"
                                    class="w-full px-4 py-2 bg-gray-50 border rounded-xl focus:bg-white focus:border-blue-500 outline-none transition
                                    @error('max_discount_amount') border-red-500 bg-red-50 @else border-gray-200 @enderror">
                                <p class="text-[10px] text-gray-400 mt-1">Ví dụ: Giảm 50% nhưng tối đa chỉ giảm 100.000đ.
                                </p>
                                @error('max_discount_amount')
                                    <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span>
                                @enderror
                            </div>

                            {{-- Đơn tối thiểu --}}
                            <div class="md:col-span-2 border-t border-dashed border-gray-200 pt-4">
                                <label class="block text-sm font-bold text-gray-700 mb-1">Giá trị đơn hàng tối
                                    thiểu</label>
                                <input type="number" name="min_order_value" value="{{ old('min_order_value', 0) }}"
                                    placeholder="0"
                                    class="w-full px-4 py-2 bg-gray-50 border rounded-xl focus:bg-white focus:border-blue-500 outline-none transition
                                    @error('min_order_value') border-red-500 bg-red-50 @else border-gray-200 @enderror">
                                <p class="text-[10px] text-gray-400 mt-1">Đơn hàng phải đạt mức này mới áp dụng được mã.
                                </p>
                                @error('min_order_value')
                                    <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>

                </div>

                {{-- Cột PHẢI: Cấu hình phụ --}}
                <div class="space-y-6">

                    {{-- Card 3: Thời gian & Trạng thái --}}
                    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                        <h3 class="font-bold text-gray-800 mb-4 border-b border-gray-100 pb-2">Thời gian & Trạng thái
                        </h3>

                        <div class="space-y-4">
                            {{-- Active Toggle --}}
                            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-xl border border-gray-200">
                                <span class="text-sm font-bold text-gray-700">Kích hoạt</span>
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="checkbox" name="is_active" value="1" class="sr-only peer"
                                        {{ old('is_active', true) ? 'checked' : '' }}>
                                    <div
                                        class="w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600">
                                    </div>
                                </label>
                            </div>

                            {{-- Ngày bắt đầu --}}
                            <div>
                                <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Bắt đầu</label>
                                <input type="datetime-local" name="start_date" value="{{ old('start_date') }}"
                                    class="w-full px-3 py-2 bg-white border rounded-lg text-sm focus:border-blue-500 outline-none
                                    @error('start_date') border-red-500 @else border-gray-200 @enderror">
                                @error('start_date')
                                    <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span>
                                @enderror
                            </div>

                            {{-- Ngày kết thúc --}}
                            <div>
                                <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Kết thúc</label>
                                <input type="datetime-local" name="end_date" value="{{ old('end_date') }}"
                                    class="w-full px-3 py-2 bg-white border rounded-lg text-sm focus:border-blue-500 outline-none
                                    @error('end_date') border-red-500 @else border-gray-200 @enderror">
                                @error('end_date')
                                    <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>

                    {{-- Card 4: Giới hạn sử dụng --}}
                    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                        <h3 class="font-bold text-gray-800 mb-4 border-b border-gray-100 pb-2">Giới hạn</h3>

                        <div class="space-y-4">
                            {{-- Tổng lượt dùng --}}
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-1">Tổng lượt sử dụng</label>
                                <input type="number" name="usage_limit" value="{{ old('usage_limit', 0) }}"
                                    class="w-full px-4 py-2 bg-gray-50 border rounded-xl focus:bg-white focus:border-blue-500 outline-none transition
                                    @error('usage_limit') border-red-500 bg-red-50 @else border-gray-200 @enderror">
                                <p class="text-[10px] text-gray-400 mt-1">Điền 0 nếu không giới hạn.</p>
                                @error('usage_limit')
                                    <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span>
                                @enderror
                            </div>

                            {{-- Giới hạn user --}}
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-1">Lượt dùng mỗi người</label>
                                <input type="number" name="user_limit" value="{{ old('user_limit', 1) }}"
                                    class="w-full px-4 py-2 bg-gray-50 border rounded-xl focus:bg-white focus:border-blue-500 outline-none transition
                                    @error('user_limit') border-red-500 bg-red-50 @else border-gray-200 @enderror">
                                <p class="text-[10px] text-gray-400 mt-1">Mỗi khách hàng được dùng bao nhiêu lần.</p>
                                @error('user_limit')
                                    <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>

                    {{-- Action Button --}}
                    <button type="submit"
                        class="w-full py-3 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-xl shadow-lg shadow-blue-200 transition transform active:scale-95 flex items-center justify-center gap-2">
                        <i class="fa-solid fa-save"></i> Lưu Voucher
                    </button>

                </div>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
    <script>
        function managerVoucher() {
            return {
                discountType: '{{ old('discount_type', 'fixed') }}',
                generateCode() {
                    const chars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
                    let result = '';
                    for (let i = 0; i < 8; i++) {
                        result += chars.charAt(Math.floor(Math.random() * chars.length));
                    }
                    this.$refs.codeInput.value = result;
                }
            }
        }
    </script>
@endpush
