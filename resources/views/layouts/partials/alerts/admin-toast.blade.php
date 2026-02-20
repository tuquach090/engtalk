{{-- 
    Component hiển thị Flash Message từ Laravel Session
    Hỗ trợ: success, error, warning, info
    Style: Centered, Bold Background
--}}
@if (session()->has('success') || session()->has('error') || session()->has('warning') || session()->has('info'))
    <div x-data="{ 
            show: true,
            message: '{{ session('success') ?? session('error') ?? session('warning') ?? session('info') }}',
            type: '{{ session('success') ? 'success' : (session('error') ? 'error' : (session('warning') ? 'warning' : 'info')) }}'
         }"
         x-init="setTimeout(() => show = false, 5000)" 
         x-show="show"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 -translate-y-full"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 -translate-y-full"
         class="fixed top-10 left-1/2 -translate-x-1/2 z-[200] flex items-center w-full max-w-md p-4 mb-4 rounded-xl shadow-2xl border-l-4"
         :class="{
             'bg-green-100 border-green-600 text-green-900': type === 'success',
             'bg-red-100 border-red-600 text-red-900': type === 'error',
             'bg-orange-100 border-orange-500 text-orange-900': type === 'warning',
             'bg-blue-100 border-blue-600 text-blue-900': type === 'info'
         }"
         role="alert">
        
        <!-- Icon (Nền đậm để nổi bật) -->
        <div class="inline-flex items-center justify-center flex-shrink-0 w-10 h-10 rounded-full shadow-sm"
             :class="{
                 'bg-green-600 text-white': type === 'success',
                 'bg-red-600 text-white': type === 'error',
                 'bg-orange-500 text-white': type === 'warning',
                 'bg-blue-600 text-white': type === 'info'
             }">
            <template x-if="type === 'success'"><i class="fa-solid fa-check text-lg"></i></template>
            <template x-if="type === 'error'"><i class="fa-solid fa-xmark text-lg"></i></template>
            <template x-if="type === 'warning'"><i class="fa-solid fa-triangle-exclamation text-lg"></i></template>
            <template x-if="type === 'info'"><i class="fa-solid fa-info text-lg"></i></template>
        </div>
        
        <!-- Message -->
        <div class="ml-4 flex-1">
             <h4 class="font-bold text-sm uppercase mb-0.5" x-text="type === 'success' ? 'Thành công' : (type === 'error' ? 'Lỗi' : (type === 'warning' ? 'Cảnh báo' : 'Thông tin'))"></h4>
             <p class="text-sm font-medium opacity-90" x-html="message"></p>
        </div>
        
        <!-- Close Button -->
        <button type="button" @click="show = false" 
                class="ml-auto -mx-1.5 -my-1.5 rounded-lg focus:ring-2 p-2 inline-flex items-center justify-center h-8 w-8 hover:bg-black/10 transition"
                :class="{
                    'text-green-900 focus:ring-green-400': type === 'success',
                    'text-red-900 focus:ring-red-400': type === 'error',
                    'text-orange-900 focus:ring-orange-400': type === 'warning',
                    'text-blue-900 focus:ring-blue-400': type === 'info'
                }">
            <span class="sr-only">Close</span>
            <i class="fa-solid fa-xmark text-lg"></i>
        </button>
    </div>
@endif