<div x-show="isCancelModalOpen" class="fixed inset-0 z-[100] flex items-center justify-center px-4" x-cloak>

    <div class="absolute inset-0 bg-gray-900/60 backdrop-blur-sm" @click="closeCancelModal()" x-show="isCancelModalOpen"
        x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0">
    </div>

    <div class="bg-white w-full max-w-md rounded-[2rem] p-6 shadow-2xl relative z-10 text-center"
        x-show="isCancelModalOpen" x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 scale-95 md:translate-y-10"
        x-transition:enter-end="opacity-100 scale-100 md:translate-y-0"
        x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 scale-100"
        x-transition:leave-end="opacity-0 scale-95 md:translate-y-10">

        <div
            class="w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4 text-3xl shadow-sm border transition-colors duration-300 bg-red-50 text-red-500 border-red-100">
            <i class="fa-solid fa-triangle-exclamation"></i>
        </div>

        <h3 class="text-xl font-black text-gray-900 mb-2">Xác nhận hủy lớp</h3>
        <p class="text-sm text-gray-500 mb-6">Thao tác này sẽ thay đổi trạng thái ca học.</p>

        <form :action="cancelForm.action" method="POST" x-ref="cancelFormElement" class="text-left mb-6 space-y-4">
            @csrf
            <input type="hidden" name="_method" value="PATCH">
            <input type="hidden" name="status" value="{{ $statusCancelled }}">

            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1.5">Lý do hủy (Bắt buộc)</label>
                <select name="cancel_reason" x-model="cancelForm.reason"
                    class="w-full text-sm font-bold text-gray-700 border-gray-300 rounded-xl focus:ring-red-500 focus:border-red-500 shadow-sm py-2.5">
                    <option value="">-- Chọn trạng thái --</option>
                    @foreach ($cancelReasons as $key => $reason)
                        <option value="{{ $key }}">{{ $reason }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1.5">Ghi chú hủy (Nội bộ)</label>
                <textarea name="cancel_note" x-model="cancelForm.note" rows="3"
                    class="w-full text-sm border-gray-300 rounded-xl focus:ring-red-500 focus:border-red-500 shadow-sm"
                    placeholder="Nhập thêm nội dung chi tiết..."></textarea>
            </div>
        </form>

        <div class="flex gap-3 justify-center">
            <button type="button" @click="closeCancelModal()"
                class="px-5 py-2.5 bg-gray-100 text-gray-600 font-bold rounded-xl hover:bg-gray-200 transition w-full">
                Hủy bỏ
            </button>
            
            <button type="button" @click="submitCancel()"
                :disabled="!cancelForm.reason || cancelForm.note.trim() === ''"
                :class="(!cancelForm.reason || cancelForm.note.trim() === '') ? 'opacity-50 cursor-not-allowed bg-red-600' : 'hover:bg-red-700 shadow-red-200 bg-red-600'"
                class="px-5 py-2.5 text-white font-bold rounded-xl shadow-lg transition active:scale-95 w-full">
                Xác nhận Hủy
            </button>
        </div>
    </div>
</div>
