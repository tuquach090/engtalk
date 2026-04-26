{{-- Dòng kẻ ngăn cách với các nút công cụ (In/Mail) ở trên --}}
<hr class="border-gray-100 border-dashed my-2">

@php
    $theme = $order->theme;
@endphp

<div class="text-center py-2">
    <div
        class="inline-flex items-center justify-center w-12 h-12 rounded-full mb-2 shadow-sm
        bg-{{ $theme['color'] }}-50 text-{{ $theme['color'] }}-600 {{ $theme['animation'] }}">
        <i class="fa-solid {{ $theme['icon'] }} text-lg"></i>
    </div>

    <p class="font-bold text-{{ $theme['color'] }}-700">
        {{ $theme['title'] }}
    </p>

    @if ($order->status == $OrderClass::STATUS_CANCELLED && $order->cancel_reason)
        <div class="mx-2 px-3 py-2 bg-gray-50 border border-gray-200 rounded-lg text-left relative mt-2">
            <div
                class="absolute -top-1.5 left-1/2 -translate-x-1/2 w-2.5 h-2.5 bg-gray-50 border-t border-l border-gray-200 rotate-45">
            </div>

            <p class="text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-0.5">
                Lý do hủy:
            </p>
            <p class="text-xs text-gray-700 font-medium italic line-clamp-3" title="{{ $order->cancel_reason }}">
                "{{ $order->cancel_reason }}"
            </p>
        </div>
    @endif

    @if ($order->status == $OrderClass::STATUS_FAILED)
        <div class="mx-2 px-3 py-2 bg-red-50 border border-red-100 rounded-lg text-left relative mt-2">
            <div
                class="absolute -top-1.5 left-1/2 -translate-x-1/2 w-2.5 h-2.5 bg-red-50 border-t border-l border-red-100 rotate-45">
            </div>

            <p class="text-[10px] font-bold text-red-400 uppercase tracking-wider mb-0.5">
                Lý do:
            </p>
            <p class="text-xs text-red-700 font-mono font-bold break-all" title="{{ $order->cancel_reason }}">
                {{ $order->cancel_reason }}
            </p>
        </div>
    @endif

</div>
@can('orders.edit')
    {{-- Vùng chứa state chung cho tất cả hành động --}}
    <div class="space-y-2.5 pt-1" x-data="{
        activeModal: null,
        refundType: '{{ $TransactionClass::REFUND_TYPE_API ?? 'api' }}'
    }">

        {{-- CASE 1: ĐÃ THANH TOÁN (PAID) -> Chỉ hiện nút Hoàn tiền --}}
        @if ($order->status == $OrderClass::STATUS_PAID)
            <button type="button" @click="activeModal = 'refund'"
                class="w-full py-2.5 bg-white border border-red-100 text-red-600 text-xs font-bold rounded-xl hover:bg-red-50 transition flex items-center justify-center gap-2">
                <i class="fa-solid fa-rotate-left"></i> Hoàn tiền (Refund)
            </button>

            {{-- CASE 2: CHỜ XỬ LÝ / CHỜ THANH TOÁN -> Hiện Xác nhận & Hủy --}}
        @elseif($order->status == $OrderClass::STATUS_PROCESSING || $order->status == $OrderClass::STATUS_PENDING)
            <button type="button" @click="activeModal = 'confirm_payment'"
                class="w-full py-2.5 bg-green-600 text-white text-xs font-bold rounded-xl shadow-md shadow-green-200 hover:bg-green-700 hover:-translate-y-0.5 transition flex items-center justify-center gap-2">
                <i class="fa-solid fa-circle-check"></i> Xác nhận thanh toán
            </button>

            <button type="button" @click="activeModal = 'cancel'"
                class="w-full py-2.5 bg-white border border-red-100 text-red-600 text-xs font-bold rounded-xl hover:bg-red-50 transition flex items-center justify-center gap-2">
                <i class="fa-solid fa-ban"></i> Hủy đơn hàng
            </button>

            {{-- CASE 3: ĐÃ ĐÓNG (CANCELLED, FAILED, REFUNDED) --}}
        @elseif(
            $order->status == $OrderClass::STATUS_CANCELLED ||
                $order->status == $OrderClass::STATUS_FAILED ||
                $order->status == $OrderClass::STATUS_REFUNDED)
            <div class="py-2 px-3 bg-gray-50 rounded-lg border border-gray-100 text-center">
                <span class="text-[10px] font-bold text-gray-400 uppercase tracking-wide">Đã đóng</span>
            </div>
        @endif

        {{-- ==================== MODAL ĐỘNG (XỬ LÝ CHUNG 3 FORM) ==================== --}}
        <template x-teleport="body">
            <div x-show="activeModal !== null" style="display: none;" class="fixed inset-0 z-[999] overflow-y-auto"
                aria-labelledby="modal-title" role="dialog" aria-modal="true">

                {{-- Backdrop --}}
                <div x-show="activeModal !== null" x-transition:enter="ease-out duration-300"
                    x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                    x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100"
                    x-transition:leave-end="opacity-0" class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity"
                    @click="activeModal = null"></div>

                <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
                    <div x-show="activeModal !== null" x-transition:enter="ease-out duration-300"
                        x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                        x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                        x-transition:leave="ease-in duration-200"
                        x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                        x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                        class="relative transform overflow-hidden rounded-lg bg-white text-left shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-lg">

                        {{-- 1. FORM HOÀN TIỀN (REFUND) --}}
                        <form x-show="activeModal === 'refund'"
                            action="{{ route('admin.orders.update', ['order' => $order->id]) }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf @method('PUT')
                            <input type="hidden" name="status" value="{{ $OrderClass::STATUS_REFUNDED }}">
                            <div class="bg-white px-4 pb-4 pt-5 sm:p-6 sm:pb-4">
                                <div class="sm:flex sm:items-start">
                                    <div
                                        class="mx-auto flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-full bg-blue-100 sm:mx-0 sm:h-10 sm:w-10">
                                        <i class="fa-solid fa-money-bill-transfer text-blue-600"></i>
                                    </div>
                                    <div class="mt-3 text-center sm:ml-4 sm:mt-0 sm:text-left w-full">
                                        <h3 class="text-base font-semibold leading-6 text-gray-900">Xử lý Hoàn tiền</h3>
                                        <div class="mt-2">
                                            <p class="text-sm text-gray-500 mb-4">Vui lòng chọn phương thức hoàn tiền cho
                                                đơn hàng <b>#{{ $order->order_code }}</b>.</p>

                                            {{-- Chọn phương thức hoàn tiền --}}
                                            <div class="space-y-3">

                                                {{-- Option 1: Qua API (Chỉ hiển thị nếu KHÔNG PHẢI chuyển khoản tay) --}}
                                                @if ($order->payment_method !== $PaymentClass::METHOD_BANK)
                                                    <label
                                                        class="flex items-start p-3 border rounded-lg cursor-pointer transition-colors"
                                                        :class="refundType === '{{ $TransactionClass::REFUND_TYPE_API ?? 'api' }}'
                                                            ?
                                                            'border-blue-500 bg-blue-50' :
                                                            'border-gray-200 hover:bg-gray-50'">
                                                        <div class="flex-shrink-0 mt-0.5">
                                                            <input type="radio" x-model="refundType" name="refund_type"
                                                                value="{{ $TransactionClass::REFUND_TYPE_API ?? 'api' }}"
                                                                class="w-4 h-4 text-blue-600 border-gray-300 focus:ring-blue-500">
                                                        </div>
                                                        <div class="ml-3 text-sm">
                                                            <span class="block font-medium text-gray-900">Hoàn tiền tự động
                                                                (API)</span>
                                                            <span class="block text-gray-500">Gọi cổng thanh toán để trả
                                                                tiền về tài khoản khách.</span>
                                                        </div>
                                                    </label>
                                                @else
                                                    {{-- Thông báo giải thích cho Admin tại sao không được dùng API --}}
                                                    <div
                                                        class="bg-yellow-50 border border-yellow-200 text-yellow-700 px-3 py-2 rounded-lg text-xs font-medium flex gap-2 items-start">
                                                        <i class="fa-solid fa-circle-info mt-0.5 text-yellow-500"></i>
                                                        <p>Khách hàng thanh toán qua chuyển khoản. Bắt buộc Admin phải
                                                            chuyển tiền bằng App Ngân hàng ngoài và tải lên chứng từ (Ủy
                                                            nhiệm chi).</p>
                                                    </div>
                                                @endif

                                                {{-- Option 2: Thủ công (Luôn luôn hiển thị) --}}
                                                <label
                                                    class="flex items-start p-3 border rounded-lg cursor-pointer transition-colors"
                                                    :class="refundType === '{{ $TransactionClass::REFUND_TYPE_MANUAL ?? 'manual' }}'
                                                        ?
                                                        'border-blue-500 bg-blue-50' :
                                                        'border-gray-200 hover:bg-gray-50'">
                                                    <div class="flex-shrink-0 mt-0.5">
                                                        <input type="radio" x-model="refundType" name="refund_type"
                                                            value="{{ $TransactionClass::REFUND_TYPE_MANUAL ?? 'manual' }}"
                                                            class="w-4 h-4 text-blue-600 border-gray-300 focus:ring-blue-500">
                                                    </div>
                                                    <div class="ml-3 text-sm">
                                                        <span class="block font-medium text-gray-900">Chuyển khoản thủ
                                                            công</span>
                                                        <span class="block text-gray-500">Admin tự CK ngoài và tải lên chứng
                                                            từ đối soát.</span>
                                                    </div>
                                                </label>
                                            </div>

                                            <div x-show="refundType === '{{ $TransactionClass::REFUND_TYPE_MANUAL ?? 'manual' }}'"
                                                x-transition
                                                class="mt-4 p-4 bg-gray-50 rounded-lg border border-gray-200 space-y-4">
                                                <div>
                                                    <label class="block text-sm font-medium text-gray-700 mb-1">Lý do / Ghi
                                                        chú <span class="text-red-500">*</span></label>
                                                    <textarea name="refund_note" rows="2"
                                                        :required="refundType === '{{ $TransactionClass::REFUND_TYPE_MANUAL ?? 'manual' }}'"
                                                        class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm border p-2"
                                                        placeholder="Nhập lý do hoàn tiền..."></textarea>
                                                </div>
                                                <div>
                                                    <label class="block text-sm font-medium text-gray-700 mb-1">Ảnh chứng
                                                        từ (Bill CK) <span class="text-red-500">*</span></label>
                                                    <input type="file" name="proof_image" accept="image/*"
                                                        :required="refundType === '{{ $TransactionClass::REFUND_TYPE_MANUAL ?? 'manual' }}'"
                                                        class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="bg-gray-50 px-4 py-3 sm:flex sm:flex-row-reverse sm:px-6">
                                <button type="submit"
                                    class="inline-flex w-full justify-center rounded-md bg-blue-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-blue-500 sm:ml-3 sm:w-auto">Xác
                                    nhận Hoàn tiền</button>
                                <button type="button" @click="activeModal = null"
                                    class="mt-3 inline-flex w-full justify-center rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 sm:mt-0 sm:w-auto">Đóng
                                    lại</button>
                            </div>
                        </form>

                        {{-- 2. FORM XÁC NHẬN THANH TOÁN (CONFIRM PAYMENT) --}}
                        <form x-show="activeModal === 'confirm_payment'"
                            action="{{ route('admin.orders.update', ['order' => $order->id]) }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf @method('PUT')
                            <input type="hidden" name="status" value="{{ $OrderClass::STATUS_PAID }}">
                            <div class="bg-white px-4 pb-4 pt-5 sm:p-6 sm:pb-4">
                                <div class="sm:flex sm:items-start">
                                    <div
                                        class="mx-auto flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-full bg-green-100 sm:mx-0 sm:h-10 sm:w-10">
                                        <i class="fa-solid fa-file-invoice-dollar text-green-600"></i>
                                    </div>
                                    <div class="mt-3 text-center sm:ml-4 sm:mt-0 sm:text-left w-full">
                                        <h3 class="text-base font-semibold leading-6 text-gray-900">Xác nhận Đã thu tiền
                                        </h3>
                                        <div class="mt-2 space-y-4">
                                            <p class="text-sm text-gray-500">
                                                Vui lòng tải lên biên lai / ủy nhiệm chi để xác nhận khách hàng đã thanh
                                                toán cho đơn <b>#{{ $order->order_code }}</b>.
                                            </p>
                                            <div class="p-4 bg-gray-50 rounded-lg border border-gray-200 space-y-4">
                                                <div>
                                                    <label class="block text-sm font-medium text-gray-700 mb-1">Ảnh chứng
                                                        từ (Bill CK) <span class="text-red-500">*</span></label>
                                                    <input type="file" name="proof_image" accept="image/*"
                                                        :required="activeModal === 'confirm_payment'"
                                                        class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-green-50 file:text-green-700 hover:file:bg-green-100">
                                                </div>
                                                <div>
                                                    <label class="block text-sm font-medium text-gray-700 mb-1">Ghi chú xác
                                                        nhận</label>
                                                    <textarea name="description" rows="2"
                                                        class="w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500 sm:text-sm border p-2"
                                                        placeholder="Ví dụ: Khách gửi tiền mặt, đã nhận ck qua VCB..."></textarea>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="bg-gray-50 px-4 py-3 sm:flex sm:flex-row-reverse sm:px-6">
                                <button type="submit"
                                    class="inline-flex w-full justify-center rounded-md bg-green-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-green-500 sm:ml-3 sm:w-auto">Xác
                                    nhận Duyệt đơn</button>
                                <button type="button" @click="activeModal = null"
                                    class="mt-3 inline-flex w-full justify-center rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 sm:mt-0 sm:w-auto">Đóng
                                    lại</button>
                            </div>
                        </form>

                        {{-- 3. FORM HỦY ĐƠN HÀNG (CANCEL) --}}
                        <form x-show="activeModal === 'cancel'"
                            action="{{ route('admin.orders.update', ['order' => $order->id]) }}" method="POST">
                            @csrf @method('PUT')
                            <input type="hidden" name="status" value="{{ $OrderClass::STATUS_CANCELLED }}">
                            <div class="bg-white px-4 pb-4 pt-5 sm:p-6 sm:pb-4">
                                <div class="sm:flex sm:items-start">
                                    <div
                                        class="mx-auto flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-full bg-red-100 sm:mx-0 sm:h-10 sm:w-10">
                                        <i class="fa-solid fa-triangle-exclamation text-red-600"></i>
                                    </div>
                                    <div class="mt-3 text-center sm:ml-4 sm:mt-0 sm:text-left w-full">
                                        <h3 class="text-base font-semibold leading-6 text-gray-900">Xác nhận hủy đơn hàng
                                        </h3>
                                        <div class="mt-2">
                                            <p class="text-sm text-gray-500 mb-3">Bạn có chắc chắn muốn hủy đơn hàng
                                                <b>#{{ $order->order_code }}</b>? Hành động này không thể hoàn tác.
                                            </p>
                                            <label class="block text-sm font-medium text-gray-700 mb-1">Lý do hủy đơn <span
                                                    class="text-red-500">*</span></label>
                                            <textarea name="cancel_reason" rows="3" :required="activeModal === 'cancel'"
                                                class="w-full rounded-md border-gray-300 shadow-sm focus:border-red-500 focus:ring-red-500 sm:text-sm border p-2"
                                                placeholder="Nhập lý do hủy đơn hàng..."></textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="bg-gray-50 px-4 py-3 sm:flex sm:flex-row-reverse sm:px-6">
                                <button type="submit"
                                    class="inline-flex w-full justify-center rounded-md bg-red-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-red-500 sm:ml-3 sm:w-auto">Xác
                                    nhận Hủy</button>
                                <button type="button" @click="activeModal = null"
                                    class="mt-3 inline-flex w-full justify-center rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 sm:mt-0 sm:w-auto">Đóng
                                    lại</button>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </template>
    </div>
@endcan
