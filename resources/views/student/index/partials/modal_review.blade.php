<template x-teleport="body">
    <div x-show="showReviewModal" class="fixed inset-0 z-[150] flex items-center justify-center px-4" x-cloak>
        <div x-show="showReviewModal" x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0" @click="showReviewModal = false"
            class="absolute inset-0 bg-gray-900/60 backdrop-blur-sm"></div>

        <div x-show="showReviewModal" x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 scale-95 translate-y-4"
            x-transition:enter-end="opacity-100 scale-100 translate-y-0"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100 scale-100 translate-y-0"
            x-transition:leave-end="opacity-0 scale-95 translate-y-4"
            class="relative bg-white w-full max-w-md rounded-3xl shadow-2xl overflow-hidden">

            <div class="bg-gradient-to-r from-blue-600 to-indigo-600 p-6 text-white text-center relative">
                <button @click="showReviewModal = false"
                    class="absolute top-4 right-4 text-white/70 hover:text-white transition">
                    <i class="fa-solid fa-xmark text-xl"></i>
                </button>
                <h3 class="text-xl font-bold mb-1">Đánh giá buổi học</h3>
                <p class="text-blue-100 text-sm">Ý kiến của bạn giúp chúng tôi cải thiện chất lượng.</p>
            </div>

            <form method="POST" action="{{ route('booking.review') }}" class="p-6">
                @csrf

                {{-- Báo lỗi chung hoặc lỗi booking_id bị sai --}}
                @error('booking_id')
                    <div
                        class="mb-4 p-3 bg-red-50 text-red-600 text-sm font-bold rounded-xl border border-red-100 flex items-center gap-2">
                        <i class="fa-solid fa-triangle-exclamation"></i> {{ $message }}
                    </div>
                @enderror

                <input type="hidden" name="booking_id" :value="reviewBookingId">
                <input type="hidden" name="rating" :value="reviewRating">

                <div class="text-center mb-6">
                    <p class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-3">Chấm điểm giáo viên</p>
                    <div class="flex items-center justify-center gap-2 text-3xl cursor-pointer">
                        <template x-for="i in 5">
                            <i class="fa-solid fa-star transition-all duration-200 hover:scale-110"
                                :class="(reviewHover >= i || reviewRating >= i) ? 'text-yellow-400' : 'text-gray-200'"
                                @mouseover="reviewHover = i" @mouseleave="reviewHover = 0"
                                @click="reviewRating = i"></i>
                        </template>
                    </div>
                    <p class="text-sm font-bold text-yellow-500 mt-2 h-5"
                        x-text="['','Tệ','Kém','Bình thường','Tốt','Tuyệt vời!'][reviewRating]"></p>

                    {{-- Báo lỗi chưa chọn Sao --}}
                    @error('rating')
                        <p class="text-xs font-bold text-red-500 mt-1 animate-pulse">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-6">
                    <label class="block text-xs font-bold text-gray-700 mb-2">Nhận xét chi tiết (Không bắt buộc)</label>
                    <textarea name="content" x-model="reviewContent" rows="3"
                        class="w-full p-4 rounded-2xl bg-gray-50 focus:bg-white transition text-sm resize-none placeholder-gray-400
                        {{ $errors->has('content') ? 'border-red-400 focus:border-red-500 focus:ring-4 focus:ring-red-50 text-red-700' : 'border-gray-200 focus:border-blue-500 focus:ring-4 focus:ring-blue-50' }}"
                        placeholder="Giáo viên dạy thế nào? Đường truyền ổn định không?..."></textarea>

                    {{-- Báo lỗi độ dài Content --}}
                    @error('content')
                        <p class="text-xs font-bold text-red-500 mt-2 flex items-center gap-1">
                            <i class="fa-solid fa-circle-exclamation"></i> {{ $message }}
                        </p>
                    @enderror
                </div>

                <button type="submit" :disabled="reviewRating === 0"
                    :class="reviewRating === 0 ? 'opacity-50 cursor-not-allowed bg-gray-400' :
                        'bg-blue-600 hover:bg-blue-700 active:scale-95 shadow-lg shadow-blue-200'"
                    class="w-full py-3.5 text-white font-bold rounded-2xl transition">
                    Gửi đánh giá
                </button>
            </form>
        </div>
    </div>
</template>
