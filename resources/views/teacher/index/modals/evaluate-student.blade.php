 <style>
     .border-red-400 .tox-tinymce {
         border: none !important;
     }
 </style>


 <div x-show="showEvaluateModal" class="fixed inset-0 z-[60] flex items-center justify-center p-4" x-cloak>

     {{-- Backdrop (Màn hình đen) --}}
     <div class="fixed inset-0 bg-gray-900/60 backdrop-blur-sm transition-opacity" x-show="showEvaluateModal"
         x-transition.opacity>
     </div>

     {{-- Khung Modal --}}
     <div class="relative bg-white w-full max-w-7xl rounded-3xl shadow-2xl transform transition-all flex flex-col max-h-[90vh] overflow-hidden"
         x-show="showEvaluateModal" x-transition:enter="ease-out duration-300"
         x-transition:enter-start="opacity-0 translate-y-8 sm:translate-y-0 sm:scale-95"
         x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" x-transition:leave="ease-in duration-200"
         x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
         x-transition:leave-end="opacity-0 translate-y-8 sm:translate-y-0 sm:scale-95">

         {{-- Nút Đóng X --}}
         <button @click="confirmCloseEvaluate()"
             class="absolute top-4 right-4 w-8 h-8 flex items-center justify-center bg-gray-50 hover:bg-red-50 text-gray-400 hover:text-red-500 rounded-full transition-colors z-10">
             <i class="fa-solid fa-xmark"></i>
         </button>

         {{-- Header Modal --}}
         <div class="p-6 md:p-8 md:pb-6 border-b border-gray-100 bg-green-50/30">
             <div class="flex items-center gap-3 mb-2">
                 <div
                     class="w-12 h-12 bg-green-100 text-green-600 rounded-xl flex items-center justify-center text-xl shadow-sm border border-green-200">
                     <i class="fa-solid fa-graduation-cap"></i>
                 </div>
                 <div>
                     <h3 class="text-xl font-black text-gray-900 leading-tight">Đánh giá học viên</h3>
                     <p class="text-sm text-gray-500 font-medium" x-text="evalStudentName"></p>
                 </div>
             </div>
             <div
                 class="inline-flex items-center gap-1.5 px-2.5 py-1 bg-white border border-gray-200 rounded-lg text-xs font-bold text-gray-600 mt-2 shadow-sm">
                 <i class="fa-solid fa-book-open text-blue-500"></i>
                 <span x-text="evalCourseName"></span>
             </div>
         </div>

         {{-- Form Đánh Giá --}}
         <form action="{{ route('booking.evaluate') }}" method="POST"
             class="flex flex-col flex-1 overflow-y-auto custom-scrollbar">
             @csrf
             {{-- ID Ẩn: Trỏ vào biến của parent --}}
             <input type="hidden" name="booking_id" :value="evalBookingId">
             <input type="hidden" name="student_name_hidden" :value="evalStudentName">
             <input type="hidden" name="course_name_hidden" :value="evalCourseName">

             <div class="p-6 md:p-8 space-y-8">

                 {{-- Khu vực Chấm điểm 4 Kỹ năng (Dàn hàng ngang trên desktop) --}}
                 <div>
                     <label class="block text-sm font-bold text-gray-900 mb-4 flex items-center gap-2">
                         <span class="w-1.5 h-4 bg-green-500 rounded-full"></span>
                         Chấm điểm Kỹ năng
                     </label>
                     <div class="grid grid-cols-2 lg:grid-cols-4 gap-x-3 gap-y-7 mb-4"> {{-- Tăng gap-y để có chỗ cho label lỗi tuyệt đối --}}

                         {{-- KỸ NĂNG: SPEAKING --}}
                         <div class="relative group">
                             <div
                                 class="bg-gray-50/50 p-3 rounded-2xl border transition-all shadow-sm flex flex-col gap-2 
            @error('score_speaking') border-red-400 bg-red-50/30 @else border-gray-100 focus-within:border-blue-400 focus-within:bg-white @enderror">
                                 <span
                                     class="text-[11px] font-bold uppercase tracking-tight flex items-center gap-1.5 @error('score_speaking') text-red-500 @else text-gray-500 @enderror">
                                     <i
                                         class="fa-solid fa-microphone-lines @error('score_speaking') text-red-500 @else text-blue-500 @enderror"></i>
                                     Speaking
                                 </span>
                                 <input type="number" name="score_speaking" min="0" max="10"
                                     step="0.5" value="{{ old('score_speaking', null) }}" placeholder="0"
                                     class="w-full h-10 bg-white border @error('score_speaking') border-red-200 text-red-600 @else border-gray-200 text-gray-900 @enderror rounded-xl text-center text-base font-black outline-none transition-all focus:ring-4 @error('score_speaking') focus:ring-red-500/10 @else focus:ring-blue-500/10 @enderror">
                             </div>
                             @error('score_speaking')
                                 <div class="absolute -bottom-5 left-0 right-0 text-center animate-fade-in">
                                     <span
                                         class="text-[9px] font-black text-red-500 uppercase tracking-tighter">{{ $message }}</span>
                                 </div>
                             @enderror
                         </div>

                         {{-- KỸ NĂNG: LISTENING --}}
                         <div class="relative group">
                             <div
                                 class="bg-gray-50/50 p-3 rounded-2xl border transition-all shadow-sm flex flex-col gap-2 
            @error('score_listening') border-red-400 bg-red-50/30 @else border-gray-100 focus-within:border-emerald-400 focus-within:bg-white @enderror">
                                 <span
                                     class="text-[11px] font-bold uppercase tracking-tight flex items-center gap-1.5 @error('score_listening') text-red-500 @else text-gray-500 @enderror">
                                     <i
                                         class="fa-solid fa-headphones @error('score_listening') text-red-500 @else text-emerald-500 @enderror"></i>
                                     Listening
                                 </span>
                                 <input type="number" name="score_listening" min="0" max="10"
                                     step="0.5" value="{{ old('score_listening', null) }}" placeholder="0"
                                     class="w-full h-10 bg-white border @error('score_listening') border-red-200 text-red-600 @else border-gray-200 text-gray-900 @enderror rounded-xl text-center text-base font-black outline-none transition-all focus:ring-4 @error('score_listening') focus:ring-red-500/10 @else focus:ring-emerald-500/10 @enderror">
                             </div>
                             @error('score_listening')
                                 <div class="absolute -bottom-5 left-0 right-0 text-center">
                                     <span
                                         class="text-[9px] font-black text-red-500 uppercase tracking-tighter">{{ $message }}</span>
                                 </div>
                             @enderror
                         </div>

                         {{-- KỸ NĂNG: READING --}}
                         <div class="relative group">
                             <div
                                 class="bg-gray-50/50 p-3 rounded-2xl border transition-all shadow-sm flex flex-col gap-2 
            @error('score_reading') border-red-400 bg-red-50/30 @else border-gray-100 focus-within:border-orange-400 focus-within:bg-white @enderror">
                                 <span
                                     class="text-[11px] font-bold uppercase tracking-tight flex items-center gap-1.5 @error('score_reading') text-red-500 @else text-gray-500 @enderror">
                                     <i
                                         class="fa-solid fa-book @error('score_reading') text-red-500 @else text-orange-500 @enderror"></i>
                                     Reading
                                 </span>
                                 <input type="number" name="score_reading" min="0" max="10" step="0.5"
                                     value="{{ old('score_reading', null) }}" placeholder="0"
                                     class="w-full h-10 bg-white border @error('score_reading') border-red-200 text-red-600 @else border-gray-200 text-gray-900 @enderror rounded-xl text-center text-base font-black outline-none transition-all focus:ring-4 @error('score_reading') focus:ring-red-500/10 @else focus:ring-orange-500/10 @enderror">
                             </div>
                             @error('score_reading')
                                 <div class="absolute -bottom-5 left-0 right-0 text-center">
                                     <span
                                         class="text-[9px] font-black text-red-500 uppercase tracking-tighter">{{ $message }}</span>
                                 </div>
                             @enderror
                         </div>

                         {{-- KỸ NĂNG: WRITING --}}
                         <div class="relative group">
                             <div
                                 class="bg-gray-50/50 p-3 rounded-2xl border transition-all shadow-sm flex flex-col gap-2 
            @error('score_writing') border-red-400 bg-red-50/30 @else border-gray-100 focus-within:border-purple-400 focus-within:bg-white @enderror">
                                 <span
                                     class="text-[11px] font-bold uppercase tracking-tight flex items-center gap-1.5 @error('score_writing') text-red-500 @else text-gray-500 @enderror">
                                     <i
                                         class="fa-solid fa-pen-nib @error('score_writing') text-red-500 @else text-purple-500 @enderror"></i>
                                     Writing
                                 </span>
                                 <input type="number" name="score_writing" min="0" max="10" step="0.5"
                                     value="{{ old('score_writing', null) }}" placeholder="0"
                                     class="w-full h-10 bg-white border @error('score_writing') border-red-200 text-red-600 @else border-gray-200 text-gray-900 @enderror rounded-xl text-center text-base font-black outline-none transition-all focus:ring-4 @error('score_writing') focus:ring-red-500/10 @else focus:ring-purple-500/10 @enderror">
                             </div>
                             @error('score_writing')
                                 <div class="absolute -bottom-5 left-0 right-0 text-center">
                                     <span
                                         class="text-[9px] font-black text-red-500 uppercase tracking-tighter">{{ $message }}</span>
                                 </div>
                             @enderror
                         </div>

                     </div>


                 </div>

                 {{-- Khung Nhận Xét --}}
                 <div>
                     <label class="block text-sm font-bold text-gray-900 mb-3 flex items-center gap-2">
                         <span class="w-1.5 h-4 bg-blue-500 rounded-full"></span>
                         Nhận xét và Góp ý chi tiết
                     </label>

                     <div
                         class="rounded-2xl overflow-hidden border-2 transition-all 
        @error('feedback') border-red-400 @else border-gray-100 focus-within:border-green-500 @enderror">

                         {{-- Đổ lại nội dung cũ nếu có lỗi validation --}}
                         <textarea id="evaluate-editor" name="feedback" rows="6">{{ old('feedback') }}</textarea>
                     </div>

                     {{-- Thông báo lỗi chi tiết --}}
                     @error('feedback')
                         <p class="text-red-500 text-xs font-bold mt-2 flex items-center gap-1.5">
                             <i class="fa-solid fa-circle-exclamation"></i>
                             {{ $message }}
                         </p>
                     @enderror
                 </div>
             </div>

             {{-- Nút hành động --}}
             <div
                 class="p-5 md:p-6 border-t border-gray-100 mt-auto bg-gray-50/80 flex items-center justify-end gap-3">
                 <button type="button" @click="confirmCloseEvaluate()"
                     class="px-6 py-2.5 bg-white border border-gray-200 text-gray-600 text-sm font-bold rounded-xl hover:bg-gray-100 hover:text-gray-900 transition-all active:scale-95 shadow-sm">
                     Hủy bỏ
                 </button>
                 <button type="submit"
                     class="px-8 py-2.5 bg-emerald-600 text-white text-sm font-bold rounded-xl hover:bg-emerald-700 transition-all active:scale-95 flex items-center gap-2 shadow-sm border border-emerald-700/10">
                     <span>Gửi đánh giá</span>
                     <i class="fa-solid fa-paper-plane text-[10px]"></i>
                 </button>
             </div>
         </form>


         <div x-show="showConfirmClose"
             class="absolute inset-0 z-[70] flex items-center justify-center p-6 bg-gray-900/20 backdrop-blur-[2px]"
             x-transition.opacity x-cloak>

             <div class="bg-white w-full max-w-[320px] rounded-2xl shadow-2xl p-6 text-center border border-gray-100"
                 @click.away="showConfirmClose = false" x-show="showConfirmClose"
                 x-transition:enter="ease-out duration-200" x-transition:enter-start="opacity-0 scale-90"
                 x-transition:enter-end="opacity-100 scale-100">

                 <div
                     class="w-14 h-14 bg-amber-50 text-amber-500 rounded-full flex items-center justify-center text-2xl mx-auto mb-4 border border-amber-100">
                     <i class="fa-solid fa-triangle-exclamation"></i>
                 </div>

                 <h4 class="text-lg font-bold text-gray-900 mb-2">Chưa lưu đánh giá!</h4>
                 <p class="text-sm text-gray-500 mb-6 leading-relaxed">
                     Nội dung bạn vừa nhập sẽ bị mất nếu đóng ngay bây giờ. Bạn chắc chứ?
                 </p>

                 <div class="flex flex-col gap-2">
                     <button type="button" @click="forceCloseAll()"
                         class="w-full py-2.5 bg-red-500 hover:bg-red-600 text-white font-bold rounded-xl transition-colors text-sm">
                         Xác nhận đóng
                     </button>
                     <button type="button" @click="showConfirmClose = false"
                         class="w-full py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-600 font-bold rounded-xl transition-colors text-sm">
                         Tiếp tục viết
                     </button>
                 </div>
             </div>
         </div>
     </div>
 </div>
