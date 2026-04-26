{{-- ==========================================
     MODAL XEM ĐÁNH GIÁ CỦA GIÁO VIÊN (Học viên xem)
   ========================================== --}}
<template x-teleport="body">
    <div x-show="showEvalModal" class="fixed inset-0 z-[200] flex items-center justify-center px-4" x-cloak>

        {{-- Backdrop --}}
        <div x-show="showEvalModal" x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0" @click="closeStudentEvalModal()"
            class="absolute inset-0 bg-gray-900/70 backdrop-blur-sm"></div>

        {{-- Modal Panel --}}
        <div x-show="showEvalModal" x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 scale-95 translate-y-4"
            x-transition:enter-end="opacity-100 scale-100 translate-y-0"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100 scale-100 translate-y-0"
            x-transition:leave-end="opacity-0 scale-95 translate-y-4"
            class="relative bg-white w-full max-w-3xl rounded-[2.5rem] shadow-2xl overflow-hidden flex flex-col max-h-[90vh]">

            <template x-if="evalData">
                <div class="flex flex-col h-full overflow-hidden">

                    <div
                        class="bg-gradient-to-r from-amber-500 to-orange-400 p-6 sm:p-8 flex justify-between items-start shrink-0">
                        <div class="text-white">
                            <span
                                class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-white/20 text-[11px] font-black uppercase tracking-wider mb-3">
                                <i class="fa-solid fa-star text-yellow-300"></i> Báo cáo học tập
                            </span>
                            <h3 class="text-2xl sm:text-3xl font-black leading-tight">Nhận xét từ Giáo viên</h3>
                        </div>
                        <button @click="closeStudentEvalModal()"
                            class="w-10 h-10 rounded-full bg-white/20 text-white flex items-center justify-center hover:bg-white/40 hover:rotate-90 transition-all shadow-sm">
                            <i class="fa-solid fa-xmark text-lg"></i>
                        </button>
                    </div>

                    {{-- Body (Scroll) --}}
                    <div class="p-6 sm:p-8 overflow-y-auto custom-scrollbar flex-1 bg-gray-50/30">

                        {{-- KHỐI ĐIỂM SỐ (Chỉ hiện nếu có chấm điểm, tránh trường hợp có lớp ko chấm) --}}
                        <div class="bg-white p-6 rounded-[2rem] shadow-sm border border-gray-100 mb-8"
                            x-show="evalData.average_score > 0">

                            {{-- Điểm trung bình (GPA) --}}
                            <div class="flex items-center gap-5 mb-8 border-b border-gray-50 pb-6">
                                <div
                                    class="w-20 h-20 rounded-[1.5rem] bg-gradient-to-br from-amber-400 to-orange-500 text-white flex items-center justify-center shadow-lg shadow-orange-200/50 shrink-0 transform -rotate-3">
                                    <span class="text-3xl font-black" x-text="evalData.average_score"></span>
                                </div>
                                <div>
                                    <h4 class="text-lg font-black text-gray-900">Điểm đánh giá chung</h4>
                                    <p class="text-sm text-gray-500 font-medium mt-1">Tổng hợp dựa trên 4 kỹ năng chính
                                        của buổi học.</p>
                                </div>
                            </div>

                            {{-- 4 Thanh Kỹ năng (Progress Bars) --}}
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-8 gap-y-6">
                                {{-- Speaking --}}
                                <div>
                                    <div class="flex justify-between items-end mb-2">
                                        <span
                                            class="text-xs font-bold text-blue-600 uppercase tracking-wider flex items-center gap-1.5"><i
                                                class="fa-solid fa-microphone-lines"></i> Speaking</span>
                                        <span class="text-sm font-black text-gray-900"
                                            x-text="evalData.score_speaking + '/10'"></span>
                                    </div>
                                    <div
                                        class="h-2.5 w-full bg-blue-50 rounded-full overflow-hidden border border-blue-100/50">
                                        <div class="h-full bg-blue-500 rounded-full transition-all duration-1000 ease-out"
                                            :style="`width: ${(evalData.score_speaking / 10) * 100}%`"></div>
                                    </div>
                                </div>

                                {{-- Listening --}}
                                <div>
                                    <div class="flex justify-between items-end mb-2">
                                        <span
                                            class="text-xs font-bold text-emerald-600 uppercase tracking-wider flex items-center gap-1.5"><i
                                                class="fa-solid fa-headphones"></i> Listening</span>
                                        <span class="text-sm font-black text-gray-900"
                                            x-text="evalData.score_listening + '/10'"></span>
                                    </div>
                                    <div
                                        class="h-2.5 w-full bg-emerald-50 rounded-full overflow-hidden border border-emerald-100/50">
                                        <div class="h-full bg-emerald-500 rounded-full transition-all duration-1000 ease-out"
                                            :style="`width: ${(evalData.score_listening / 10) * 100}%`"></div>
                                    </div>
                                </div>

                                {{-- Reading --}}
                                <div>
                                    <div class="flex justify-between items-end mb-2">
                                        <span
                                            class="text-xs font-bold text-orange-600 uppercase tracking-wider flex items-center gap-1.5"><i
                                                class="fa-solid fa-book"></i> Reading</span>
                                        <span class="text-sm font-black text-gray-900"
                                            x-text="evalData.score_reading + '/10'"></span>
                                    </div>
                                    <div
                                        class="h-2.5 w-full bg-orange-50 rounded-full overflow-hidden border border-orange-100/50">
                                        <div class="h-full bg-orange-500 rounded-full transition-all duration-1000 ease-out"
                                            :style="`width: ${(evalData.score_reading / 10) * 100}%`"></div>
                                    </div>
                                </div>

                                {{-- Writing --}}
                                <div>
                                    <div class="flex justify-between items-end mb-2">
                                        <span
                                            class="text-xs font-bold text-purple-600 uppercase tracking-wider flex items-center gap-1.5"><i
                                                class="fa-solid fa-pen-nib"></i> Writing</span>
                                        <span class="text-sm font-black text-gray-900"
                                            x-text="evalData.score_writing + '/10'"></span>
                                    </div>
                                    <div
                                        class="h-2.5 w-full bg-purple-50 rounded-full overflow-hidden border border-purple-100/50">
                                        <div class="h-full bg-purple-500 rounded-full transition-all duration-1000 ease-out"
                                            :style="`width: ${(evalData.score_writing / 10) * 100}%`"></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- KHỐI NHẬN XÉT CHI TIẾT (TINYMCE HTML) --}}
                        <div x-show="evalData.feedback">
                            <h4 class="font-bold text-gray-900 mb-4 flex items-center gap-2">
                                <i class="fa-solid fa-quote-left text-amber-500 text-xl"></i> Nhận xét & Bài tập về nhà
                            </h4>
                            <div class="bg-amber-50/50 p-6 sm:p-8 rounded-[2rem] border border-amber-100/50 relative">
                                <div class="prose prose-sm sm:prose-base prose-amber max-w-none prose-headings:font-bold prose-a:text-amber-600"
                                    x-html="evalData.feedback"></div>
                            </div>
                        </div>

                    </div>

                    {{-- Footer --}}
                    <div class="p-4 bg-white border-t border-gray-100 flex justify-end shrink-0">
                        <button @click="closeStudentEvalModal()"
                            class="px-6 py-2.5 bg-gray-100 text-gray-700 font-bold rounded-xl hover:bg-gray-200 transition">
                            Đóng cửa sổ
                        </button>
                    </div>

                </div>
            </template>

        </div>
    </div>
</template>
