<!-- Modal Xem Đánh Giá -->
<div x-show="isReviewModalOpen" style="display: none;" class="relative z-[100]" aria-labelledby="modal-title" role="dialog"
    aria-modal="true">
    <div x-show="isReviewModalOpen" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100" x-transition:leave="ease-in duration-200"
        x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
        class="fixed inset-0 bg-gray-900/40 backdrop-blur-sm transition-opacity"></div>

    <div class="fixed inset-0 z-10 overflow-y-auto">
        <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
            <div x-show="isReviewModalOpen" @click.away="closeReviewModal()" x-transition:enter="ease-out duration-300"
                x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                x-transition:leave="ease-in duration-200"
                x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                class="relative transform overflow-hidden rounded-[2rem] bg-white text-left shadow-2xl transition-all sm:my-8 w-full sm:max-w-5xl border border-gray-100 text-gray-800">

                <!-- Header -->
                <div class="bg-gray-50/80 px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                    <h3 class="text-lg font-black text-gray-800 flex items-center gap-2">
                        <div
                            class="w-8 h-8 rounded-xl bg-yellow-100 text-yellow-600 flex items-center justify-center text-sm shadow-sm">
                            <i class="fa-solid fa-star-half-stroke"></i>
                        </div>
                        Đánh giá & Nhận xét Ca học
                    </h3>
                    <button type="button" @click="closeReviewModal()"
                        class="text-gray-400 hover:text-red-500 hover:bg-red-50 rounded-xl p-2 transition-colors focus:outline-none">
                        <i class="fa-solid fa-xmark text-lg"></i>
                    </button>
                </div>

                <!-- Body -->
                <div class="px-6 py-6 pb-8 text-sm text-gray-600 flex flex-col gap-8">

                    <!-- Cột 1: Học viên đánh giá Giáo viên -->
                    <div class="bg-blue-50/50 rounded-2xl p-5 border border-blue-100 flex flex-col h-full shadow-inner">
                        <h4
                            class="font-black text-blue-800 mb-4 flex items-center gap-2 text-sm uppercase tracking-wider">
                            <i class="fa-solid fa-user-graduate bg-blue-100 p-1.5 rounded-lg text-blue-600"></i> Học
                            viên đánh giá
                        </h4>

                        <template x-if="currentReviewData.studentReview">
                            <div
                                class="bg-white rounded-xl p-5 shadow-sm border border-blue-50 flex-1 relative overflow-hidden">
                                <div
                                    class="absolute top-0 right-0 w-16 h-16 bg-blue-50 rounded-bl-[100%] z-0 opacity-50">
                                </div>
                                <div class="relative z-10 flex flex-col gap-4">
                                    <div class="flex justify-between items-center pb-3 border-b border-blue-50">
                                        <span class="text-xs font-bold text-gray-500 uppercase">Mức độ hài lòng</span>
                                        <div class="flex items-center gap-1 text-yellow-400 text-base">
                                            <template x-for="i in 5">
                                                <i class="fa-solid fa-star transition-colors"
                                                    :class="i <= currentReviewData.studentReview.rating ? 'text-yellow-400' :
                                                        'text-gray-200'"></i>
                                            </template>
                                        </div>
                                    </div>
                                    <div>
                                        <span class="text-xs font-bold text-gray-500 uppercase block mb-1.5">Ghi chú
                                            thêm:</span>
                                        <p class="text-gray-700 italic text-sm leading-relaxed whitespace-pre-wrap bg-gray-50/50 p-3 rounded-lg border border-gray-100"
                                            x-text="currentReviewData.studentReview.content || 'Không có nhận xét chi tiết.'">
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </template>

                        <template x-if="!currentReviewData.studentReview">
                            <div
                                class="flex-1 border-2 border-dashed border-blue-100 rounded-xl flex items-center justify-center p-6 text-center bg-white/50">
                                <div class="text-gray-400 italic text-sm flex flex-col gap-2 items-center">
                                    <i class="fa-regular fa-face-frown-open text-3xl opacity-30 text-blue-400"></i>
                                    <span>Học viên chưa thực hiện đánh giá cho buổi học này.</span>
                                </div>
                            </div>
                        </template>
                    </div>

                    <!-- Cột 2: Giáo viên đánh giá Học viên -->
                    <div
                        class="bg-orange-50/50 rounded-2xl p-5 border border-orange-100 flex flex-col h-full shadow-inner">
                        <h4
                            class="font-black text-orange-800 mb-4 flex items-center gap-2 text-sm uppercase tracking-wider">
                            <i class="fa-solid fa-chalkboard-user bg-orange-100 p-1.5 rounded-lg text-orange-600"></i>
                            Giáo viên nhận xét
                        </h4>

                        <template x-if="currentReviewData.teacherEvaluation">
                            <div
                                class="bg-white rounded-xl p-5 shadow-sm border border-orange-50 flex-1 flex flex-col gap-4 relative overflow-hidden">
                                <div
                                    class="absolute top-0 right-0 w-16 h-16 bg-orange-50 rounded-bl-[100%] z-0 opacity-50">
                                </div>
                                <div class="relative z-10 flex flex-col gap-4">
                                    <!-- Hiển thị điểm Skill (Nếu có) -->
                                    <template x-if="currentReviewData.teacherEvaluation.average_score">
                                        <div
                                            class="grid grid-cols-2 sm:grid-cols-4 gap-2 mb-2 pb-4 border-b border-orange-50">
                                            <div
                                                class="bg-red-50 p-2 rounded-lg text-center shadow-[inset_0_1px_2px_rgba(0,0,0,0.05)]">
                                                <div class="text-[9px] text-red-500 font-bold uppercase mb-0.5">Speaking
                                                </div>
                                                <div class="text-[15px] font-black text-red-700"
                                                    x-text="currentReviewData.teacherEvaluation.score_speaking || '-'">
                                                </div>
                                            </div>
                                            <div
                                                class="bg-green-50 p-2 rounded-lg text-center shadow-[inset_0_1px_2px_rgba(0,0,0,0.05)]">
                                                <div class="text-[9px] text-green-500 font-bold uppercase mb-0.5">
                                                    Listening</div>
                                                <div class="text-[15px] font-black text-green-700"
                                                    x-text="currentReviewData.teacherEvaluation.score_listening || '-'">
                                                </div>
                                            </div>
                                            <div
                                                class="bg-blue-50 p-2 rounded-lg text-center shadow-[inset_0_1px_2px_rgba(0,0,0,0.05)]">
                                                <div class="text-[9px] text-blue-500 font-bold uppercase mb-0.5">Reading
                                                </div>
                                                <div class="text-[15px] font-black text-blue-700"
                                                    x-text="currentReviewData.teacherEvaluation.score_reading || '-'">
                                                </div>
                                            </div>
                                            <div
                                                class="bg-purple-50 p-2 rounded-lg text-center shadow-[inset_0_1px_2px_rgba(0,0,0,0.05)]">
                                                <div class="text-[9px] text-purple-500 font-bold uppercase mb-0.5">
                                                    Writing</div>
                                                <div class="text-[15px] font-black text-purple-700"
                                                    x-text="currentReviewData.teacherEvaluation.score_writing || '-'">
                                                </div>
                                            </div>
                                        </div>
                                    </template>

                                    <div x-show="currentReviewData.teacherEvaluation.feedback">
                                        <span
                                            class="text-xs font-bold text-gray-500 uppercase flex mb-1.5 items-center gap-1.5">
                                            <i class="fa-solid fa-comment-dots text-orange-400"></i> Nhận xét chi tiết:
                                        </span>
                                        <div class="text-gray-700 text-sm leading-relaxed bg-gray-50 p-3 rounded-lg border border-gray-100 whitespace-pre-wrap"
                                            x-html="currentReviewData.teacherEvaluation.feedback"></div>
                                    </div>

                                </div>
                            </div>
                        </template>

                        <template x-if="!currentReviewData.teacherEvaluation">
                            <div
                                class="flex-1 border-2 border-dashed border-orange-100 rounded-xl flex items-center justify-center p-6 text-center bg-white/50">
                                <div class="text-gray-400 italic text-sm flex flex-col gap-2 items-center">
                                    <i class="fa-solid fa-clock-rotate-left text-3xl opacity-30 text-orange-400"></i>
                                    <span>Giáo viên chưa cập nhật nhận xét cho buổi học này.</span>
                                </div>
                            </div>
                        </template>
                    </div>

                </div>

                <!-- Footer -->
                <div class="bg-gray-50/80 px-6 py-4 border-t border-gray-100 flex justify-end gap-3">
                    <button type="button" @click="closeReviewModal()"
                        class="px-6 py-2.5 text-sm font-bold text-gray-700 bg-white border border-gray-200 rounded-xl hover:bg-gray-100 hover:text-gray-900 transition shadow-sm focus:outline-none focus:ring-2 focus:ring-gray-200">
                        Đóng lại
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
