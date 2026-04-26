{{-- ==========================================
     MODAL CHI TIẾT LỚP HỌC (Alpine.js)
   ========================================== --}}
<template x-teleport="body">
    <div x-show="showClassModal" class="fixed inset-0 z-[150] flex items-center justify-center px-4" x-cloak>

        {{-- Backdrop --}}
        <div x-show="showClassModal" x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0" @click="showClassModal = false"
            class="absolute inset-0 bg-gray-900/60 backdrop-blur-sm"></div>

        {{-- Modal Panel --}}
        <div x-show="showClassModal" x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 scale-95 translate-y-4"
            x-transition:enter-end="opacity-100 scale-100 translate-y-0"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100 scale-100 translate-y-0"
            x-transition:leave-end="opacity-0 scale-95 translate-y-4"
            class="relative bg-white w-full max-w-2xl rounded-[2rem] shadow-2xl overflow-hidden flex flex-col max-h-[90vh]">

            {{-- Header --}}
            <div class="bg-blue-600 p-6 flex justify-between items-center shrink-0">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-white/20 flex items-center justify-center text-white">
                        <i class="fa-solid fa-graduation-cap text-lg"></i>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold text-white">
                            Chi tiết ca học</h3>
                        <p class="text-blue-100 text-sm mt-0.5 capitalize"
                            x-text="`${classDetail.date} • ${classDetail.time}`">
                        </p>
                    </div>
                </div>
                <button @click="showClassModal = false"
                    class="w-8 h-8 rounded-full bg-white/20 text-white flex items-center justify-center hover:bg-white/30 transition hover:rotate-90">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            {{-- Body (Có scroll nếu nội dung quá dài) --}}
            <div class="p-6 overflow-y-auto custom-scrollbar">

                {{-- 1. Thông tin tổng quan (Grid 2 cột) --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                    {{-- Khối Học viên --}}
                    <div class="bg-gray-50 p-4 rounded-2xl border border-gray-100 flex items-center gap-4">
                        <div class="w-14 h-14 rounded-2xl shadow-sm border border-white overflow-hidden">
                            <img :src="classDetail.studentAvatar" class="w-full h-full object-cover">
                        </div>

                        <div>
                            <span class="text-[10px] font-bold text-gray-500 uppercase tracking-wider">Học viên</span>
                            <h4 class="text-lg font-black text-gray-900 leading-tight" x-text="classDetail.studentName">
                            </h4>
                        </div>
                    </div>

                    {{-- Khối Khóa học --}}
                    <div class="bg-blue-50/50 p-4 rounded-2xl border border-blue-100 flex items-center gap-4">

                        {{-- Thêm shrink-0 vào đây để khóa cứng kích thước 14x14 --}}
                        <div
                            class="shrink-0 w-14 h-14 rounded-2xl bg-blue-100 text-blue-600 flex items-center justify-center shadow-sm border border-white">
                            <i class="fa-solid fa-book-open-reader text-xl"></i>
                        </div>

                        {{-- Thêm flex-1 và min-w-0 để quản lý text dài --}}
                        <div class="flex-1 min-w-0">
                            <span class="text-[10px] font-bold text-blue-500 uppercase tracking-wider block truncate">
                                Khóa học / Gói
                            </span>
                            <h4 class="text-base font-bold text-blue-900 leading-tight break-words"
                                x-text="classDetail.courseName">
                            </h4>
                        </div>

                    </div>
                </div>

                {{-- 2. Khối Yêu cầu / Ghi chú --}}
                <div class="space-y-4">

                    {{-- Ghi chú của Admin (Chỉ hiện nếu có) --}}
                    <template x-if="classDetail.adminNote">
                        <div
                            class="bg-purple-50 p-5 rounded-2xl border border-purple-100 relative overflow-hidden group">
                            <div
                                class="absolute top-0 right-0 w-16 h-16 bg-gradient-to-bl from-purple-200/50 to-transparent rounded-bl-full -z-0">
                            </div>
                            <h5
                                class="text-xs font-bold text-purple-800 uppercase tracking-wider mb-2 flex items-center gap-2 relative z-10">
                                <i class="fa-solid fa-user-tie text-purple-600"></i> Lời nhắn từ Quản lý (Admin)
                            </h5>
                            <div class="text-sm text-purple-900 font-medium relative z-10 prose prose-sm prose-purple max-w-none"
                                x-html="classDetail.adminNote"></div>
                        </div>
                    </template>

                    {{-- Yêu cầu của Học viên (Chỉ hiện nếu có) --}}
                    <template x-if="classDetail.note">
                        <div class="bg-orange-50 p-5 rounded-2xl border border-orange-100 relative overflow-hidden">
                            <div
                                class="absolute top-0 right-0 w-16 h-16 bg-gradient-to-bl from-orange-200/50 to-transparent rounded-bl-full -z-0">
                            </div>
                            <h5
                                class="text-xs font-bold text-orange-800 uppercase tracking-wider mb-2 flex items-center gap-2 relative z-10">
                                <i class="fa-solid fa-hand-sparkles text-orange-500"></i> Học viên yêu cầu
                            </h5>
                            <div class="text-sm text-orange-900 font-medium italic whitespace-pre-line relative z-10">
                                "<span x-text="classDetail.note"></span>"
                            </div>
                        </div>
                    </template>

                    {{-- Thông báo trống (Nếu không có ghi chú nào) --}}
                    <template x-if="!classDetail.note && !classDetail.adminNote">
                        <div class="text-center py-8 bg-gray-50 rounded-2xl border border-dashed border-gray-200">
                            <i class="fa-regular fa-folder-open text-3xl text-gray-300 mb-2"></i>
                            <p class="text-sm text-gray-500 font-medium">Không có ghi chú hay yêu cầu đặc biệt nào cho
                                ca học này.</p>
                        </div>
                    </template>

                </div>
            </div>

            {{-- Footer (Chỉ có nút Đóng) --}}
            <div class="p-4 border-t border-gray-100 bg-gray-50 flex justify-end shrink-0">
                <button @click="showClassModal = false"
                    class="px-6 py-2.5 bg-white border border-gray-300 text-gray-700 font-bold rounded-xl hover:bg-gray-100 hover:text-gray-900 transition shadow-sm">
                    Đóng cửa sổ
                </button>
            </div>
        </div>
    </div>
</template>
