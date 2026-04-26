<template x-teleport="body">
    <div x-show="showCancelModal" class="fixed inset-0 z-[150] flex items-center justify-center px-4" x-cloak>
        {{-- Nền mờ phía sau --}}
        <div x-show="showCancelModal" x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0" @click="showCancelModal = false"
            class="absolute inset-0 bg-gray-900/60 backdrop-blur-sm"></div>

        {{-- Nội dung Modal --}}
        <div x-show="showCancelModal" x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 scale-95 translate-y-4"
            x-transition:enter-end="opacity-100 scale-100 translate-y-0"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100 scale-100 translate-y-0"
            x-transition:leave-end="opacity-0 scale-95 translate-y-4"
            class="relative bg-white w-full max-w-md rounded-3xl shadow-2xl overflow-hidden">

            <div class="bg-red-50 p-6 text-center border-b border-red-100">
                <div
                    class="mx-auto w-12 h-12 bg-red-100 text-red-600 rounded-full flex items-center justify-center mb-3">
                    <i class="fa-solid fa-triangle-exclamation text-xl"></i>
                </div>
                <h3 class="text-xl font-bold text-red-700">Xác nhận hủy lớp</h3>
                <p class="text-red-500 text-sm mt-1">Thao tác này không thể hoàn tác.</p>
            </div>

            {{-- Form submit lên Backend --}}
            <form method="POST" action="{{ route('booking.cancel') }}" class="p-6">
                @csrf
                <input type="hidden" name="booking_id" :value="cancelBookingId">
                <div class="mb-5">
                    <label class="block text-sm font-bold text-gray-700 mb-2">Lý do hủy (Bắt buộc)</label>
                    <textarea name="cancel_reason" x-model="cancelReason" required rows="3"
                        class="w-full p-3 rounded-xl border-gray-200 bg-gray-50 focus:bg-white focus:border-red-400 focus:ring-4 focus:ring-red-50 transition text-sm resize-none"
                        placeholder="Vui lòng cho giáo viên biết lý do bạn không thể tham gia..."></textarea>
                </div>

                <div class="flex gap-3">
                    <button type="button" @click="showCancelModal = false; cancelReason = ''"
                        class="flex-1 py-3 bg-gray-100 text-gray-600 font-bold rounded-xl hover:bg-gray-200 active:scale-95 transition">
                        Đóng lại
                    </button>
                    {{-- Nút Submit chỉ bật khi đã nhập lý do --}}
                    <button type="submit" :disabled="cancelReason.trim() === ''"
                        :class="cancelReason.trim() === '' ? 'opacity-50 cursor-not-allowed' :
                            'hover:bg-red-700 active:scale-95 shadow-lg shadow-red-200'"
                        class="flex-1 py-3 bg-red-600 text-white font-bold rounded-xl transition">
                        Chắc chắn hủy
                    </button>
                </div>
            </form>
        </div>
    </div>
</template>
