<div x-show="isModalOpen" class="fixed inset-0 z-50 flex items-center justify-center p-4" x-cloak>
    <div class="fixed inset-0 bg-gray-900/40 backdrop-blur-sm transition-opacity" x-show="isModalOpen"
        x-transition.opacity @click="closeModal()"></div>

    <div class="relative bg-white w-full max-w-md rounded-3xl p-6 md:p-8 shadow-2xl transform transition-all flex flex-col max-h-[90vh] border border-gray-100"
        x-show="isModalOpen" x-transition:enter="ease-out duration-300"
        x-transition:enter-start="opacity-0 translate-y-8 sm:translate-y-0 sm:scale-95"
        x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" x-transition:leave="ease-in duration-200"
        x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
        x-transition:leave-end="opacity-0 translate-y-8 sm:translate-y-0 sm:scale-95">

        <button @click="closeModal()"
            class="absolute top-4 right-4 w-8 h-8 flex items-center justify-center bg-gray-50 hover:bg-gray-100 text-gray-400 hover:text-gray-600 rounded-full transition-colors z-10">
            <i class="fa-solid fa-xmark"></i>
        </button>

        {{-- ================= TRƯỜNG HỢP 1: CHƯA CÓ GÓI HỌC ================= --}}
        <template x-if="!hasPackages && !bookingSuccess">
            <div class="text-center py-4">
                <div
                    class="w-20 h-20 bg-orange-50 text-orange-500 rounded-full flex items-center justify-center text-3xl mx-auto mb-5 border border-orange-100">
                    <i class="fa-solid fa-crown"></i>
                </div>
                <h3 class="text-2xl font-black text-gray-900 mb-3">Sẵn sàng để bắt đầu?</h3>
                <p class="text-gray-500 leading-relaxed mb-8">
                    Chào bạn! Để đặt lịch học với giáo viên <strong class="text-gray-900"
                        x-text="modalTeacher"></strong>, bạn cần sở hữu ít nhất một gói học đang hoạt động.
                </p>

                <a href="{{ route('courses') }}"
                    class="w-full py-3.5 bg-gradient-to-r from-orange-500 to-orange-600 hover:from-orange-600 hover:to-orange-700 text-white font-bold rounded-xl shadow-lg shadow-orange-500/30 transition-all flex items-center justify-center gap-2">
                    <i class="fa-solid fa-rocket"></i> Khám phá các khóa học
                </a>
                <button @click="closeModal()" class="mt-4 text-sm font-bold text-gray-400 hover:text-gray-600">
                    Để sau nhé
                </button>
            </div>
        </template>

        {{-- ================= TRƯỜNG HỢP 2: LÀ HỌC VIÊN VÀ ĐÃ MUA GÓI HỌC ================= --}}
        <template x-if="hasPackages && !bookingSuccess">
            <form action="{{ route('booking.store') }}" method="POST" class="flex flex-col h-full">
                @csrf

                {{-- CÁC TRƯỜNG ẨN (Lấy dữ liệu từ AlpineJS gán vào value) --}}
                <input type="hidden" name="teacher_id" :value="modalTeacherId">
                <input type="hidden" name="date" :value="selectedDate">
                <input type="hidden" name="time" :value="modalTime">

                <div class="text-center mb-6 mt-2">
                    <div
                        class="w-16 h-16 bg-blue-50 text-blue-600 rounded-full flex items-center justify-center text-2xl mx-auto mb-4 border border-blue-100/50">
                        <i class="fa-solid fa-calendar-check"></i>
                    </div>
                    <h3 class="text-2xl font-black text-gray-900 mb-2">Xác nhận đặt lịch</h3>
                    <p class="text-sm text-gray-500 leading-relaxed mb-4">
                        Lớp học với <strong class="text-gray-900" x-text="modalTeacher"></strong> <br>
                        Lúc <span
                            class="text-blue-700 font-bold bg-blue-50 px-2 py-0.5 rounded border border-blue-100/50"
                            x-text="modalTime"></span>
                        ngày <span
                            class="text-blue-700 font-bold bg-blue-50 px-2 py-0.5 rounded border border-blue-100/50"
                            x-text="formatDate(selectedDate)"></span>
                    </p>

                    {{-- GLOBAL ERROR ALERT (Hứng lỗi chung hoặc lỗi từ các trường ẩn) --}}
                    @if ($errors->any())
                        <div
                            class="mx-1 p-3 bg-red-50 border border-red-100 rounded-xl flex items-start gap-2 text-left error-message">
                            <i class="fa-solid fa-circle-exclamation text-red-500 mt-0.5"></i>
                            <div class="text-xs text-red-600 font-medium">
                                Vui lòng kiểm tra lại thông tin đặt lịch bên dưới.
                            </div>
                        </div>

                        <ul class="mt-3 mx-1 p-3 bg-red-50 border border-red-100 rounded-xl text-left error-message">
                            @foreach ($errors->all() as $error)
                                <li class="text-xs text-red-500 flex items-center gap-1">
                                    <i class="fa-solid fa-triangle-exclamation text-lg me-2"></i> {{ $error }}
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>

                <div class="space-y-5 overflow-y-auto no-scrollbar px-1 flex-1">
                    {{-- SELECT GÓI HỌC --}}
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Trừ vào gói học <span
                                class="text-red-500">*</span></label>
                        <div class="relative group">
                            <select name="enrollment_id" x-model="selectedPackage" required
                                class="w-full pl-4 pr-10 py-3.5 bg-gray-50 border-2 rounded-xl outline-none appearance-none transition-all text-sm font-semibold cursor-pointer text-gray-800 
                                @error('enrollment_id') border-red-400 focus:bg-white focus:border-red-500 focus:ring-4 focus:ring-red-500/10 
                                @else border-gray-100 focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 @enderror">

                                <option value="" disabled selected>-- Chọn gói học đã mua --</option>
                                <template x-for="pkg in packages" :key="pkg.id">
                                    <option :value="pkg.id" :selected="pkg.id === selectedPackage"
                                        x-text="`${pkg.course_name} (Còn ${pkg.remaining_sessions} buổi)`">
                                    </option>
                                </template>
                            </select>
                            <div
                                class="absolute inset-y-0 right-0 flex items-center px-4 pointer-events-none @error('enrollment_id') text-red-400 @else text-gray-400 group-focus-within:text-blue-500 @enderror">
                                <i class="fa-solid fa-chevron-down text-sm"></i>
                            </div>
                        </div>

                        {{-- THÔNG BÁO LỖI CHO TRƯỜNG NÀY --}}
                        @error('enrollment_id')
                            <p class="text-red-500 text-xs font-bold mt-1.5 flex items-center gap-1 error-message">
                                <i class="fa-solid fa-triangle-exclamation"></i> {{ $message }}
                            </p>
                        @enderror
                    </div>

                    {{-- TEXTAREA GHI CHÚ --}}
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Ghi chú cho giáo viên <span
                                class="text-gray-400 font-medium text-xs">(Không bắt buộc)</span></label>
                        <textarea name="note" x-model="studentNote" rows="3"
                            placeholder="VD: Em muốn tập trung sửa phát âm đuôi s/es..."
                            class="w-full px-4 py-3.5 bg-gray-50 border-2 rounded-xl outline-none transition-all text-sm resize-none font-medium placeholder-gray-400
                            @error('note') border-red-400 focus:bg-white focus:border-red-500 focus:ring-4 focus:ring-red-500/10 
                            @else border-gray-100 focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 @enderror"></textarea>

                        {{-- THÔNG BÁO LỖI CHO TRƯỜNG NÀY --}}
                        @error('note')
                            <p class="text-red-500 text-xs font-bold mt-1.5 flex items-center gap-1 error-message">
                                <i class="fa-solid fa-triangle-exclamation"></i> {{ $message }}
                            </p>
                        @enderror
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3 mt-8 pt-6 border-t border-gray-100">
                    <button type="button" @click="closeModal()"
                        class="py-3.5 border-2 border-gray-100 rounded-xl font-bold text-gray-500 hover:bg-gray-50 hover:text-gray-700 transition-colors">
                        Đóng lại
                    </button>
                    <button type="submit" :disabled="!selectedPackage"
                        :class="!selectedPackage ? 'bg-gray-200 text-gray-400 cursor-not-allowed' :
                            'bg-blue-600 hover:bg-blue-700 text-white shadow-lg shadow-blue-600/30'"
                        class="py-3.5 rounded-xl font-bold transition-all flex items-center justify-center gap-2">
                        <span>Xác nhận đặt</span>
                        <i class="fa-solid fa-arrow-right text-sm"></i>
                    </button>
                </div>
            </form>
        </template>
        {{-- ================= TRƯỜNG HỢP 3: ĐẶT LỊCH HỌC THÀNH CÔNG ================= --}}
        <template x-if="bookingSuccess">
            <div class="text-center py-4">
                {{-- Icon Thành công --}}
                <div
                    class="w-20 h-20 bg-emerald-50 text-emerald-500 rounded-full flex items-center justify-center text-4xl mx-auto mb-5 border border-emerald-100 shadow-sm">
                    <i class="fa-solid fa-circle-check"></i>
                </div>

                <h3 class="text-2xl font-black text-gray-900 mb-4">Đặt lịch thành công! 🎉</h3>

                {{-- KHUNG BIÊN LAI CHUYỂN TỪ CONTROLLER SANG ĐÂY --}}
                <div class="bg-gray-50 rounded-2xl p-5 mb-8 border border-gray-100 text-left shadow-inner">
                    <p class='mb-4 text-base text-gray-700'>
                        Bạn đã đặt lịch thành công với giáo viên <strong class='text-gray-900'
                            x-text="successData.teacher_name"></strong>.
                    </p>

                    <ul
                        class='mb-5 space-y-2.5 pl-4 border-l-4 border-emerald-400 bg-white py-3 pr-3 rounded-r-xl shadow-sm'>
                        <li>
                            <span class='text-gray-500 text-sm inline-block w-20'>Thời gian:</span>
                            <strong class='text-emerald-600 text-base' x-text="successData.time"></strong>
                            <span class='text-sm text-gray-500 mx-1'>ngày</span>
                            <strong class='text-gray-900 text-base' x-text="successData.date"></strong>
                        </li>
                        <li>
                            <span class='text-gray-500 text-sm inline-block w-20'>Gói học:</span>
                            <strong class='text-gray-900' x-text="successData.course_name"></strong>
                        </li>
                    </ul>

                    <p class='text-[13px] text-gray-500 italic leading-relaxed'>
                        * Vui lòng kiểm tra email hoặc trang cá nhân để biết chi tiết lịch học và thông tin liên lạc của
                        giáo viên. Cảm ơn bạn đã tin tưởng sử dụng dịch vụ!
                    </p>
                </div>

                {{-- Nút điều hướng --}}
                <div class="space-y-3">
                    <a href="{{ route('student.index') }}"
                        class="w-full py-3.5 bg-emerald-500 hover:bg-emerald-600 text-white font-bold rounded-xl shadow-lg shadow-emerald-500/30 transition-all flex items-center justify-center gap-2">
                        <i class="fa-solid fa-calendar-days"></i> Xem lịch học của tôi
                    </a>
                    <button @click="closeModal(); bookingSuccess = false;"
                        class="w-full py-3.5 bg-transparent border-2 border-gray-100 hover:bg-gray-50 text-gray-600 font-bold rounded-xl transition-all">
                        Đóng và tiếp tục xem
                    </button>
                </div>
            </div>
        </template>

    </div>
</div>
