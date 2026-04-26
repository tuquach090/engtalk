   <div x-show="isConfirmOpen" class="fixed inset-0 z-[100] flex items-center justify-center px-4" x-cloak>

       <div class="absolute inset-0 bg-gray-900/60 backdrop-blur-sm" @click="closeConfirm()" x-show="isConfirmOpen"
           x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0"
           x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-200"
           x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0">
       </div>

       <div class="bg-white w-full max-w-sm rounded-[2rem] p-6 shadow-2xl relative z-10 text-center"
           x-show="isConfirmOpen" x-transition:enter="transition ease-out duration-300"
           x-transition:enter-start="opacity-0 scale-95 md:translate-y-10"
           x-transition:enter-end="opacity-100 scale-100 md:translate-y-0"
           x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 scale-100"
           x-transition:leave-end="opacity-0 scale-95 md:translate-y-10">

           <div class="w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4 text-3xl shadow-sm border transition-colors duration-300"
               :class="confirmConfig.colorClass">
               <i class="fa-solid" :class="confirmConfig.icon"></i>
           </div>

           <h3 class="text-xl font-black text-gray-900 mb-2" x-text="confirmConfig.title"></h3>

           <p class="text-sm text-gray-500 mb-6" x-html="confirmConfig.message"></p>

           <div class="flex gap-3 justify-center">
               <button @click="closeConfirm()"
                   class="px-5 py-2.5 bg-gray-100 text-gray-600 font-bold rounded-xl hover:bg-gray-200 transition">
                   Hủy bỏ
               </button>

               <form :action="confirmConfig.action" method="POST">
                   @csrf
                   <input type="hidden" name="_method" :value="confirmConfig.method">

                   {{-- Nếu có thông tin body thì thêm vào form --}}
                   <template x-if="confirmConfig.body">
                       <template x-for="(value, key) in confirmConfig.body" :key="key">
                           <input type="hidden" :name="key" :value="value">
                       </template>
                   </template>


                   <button type="submit"
                       class="px-5 py-2.5 text-white font-bold rounded-xl shadow-lg transition active:scale-95"
                       :class="confirmConfig.btnClass" x-text="confirmConfig.buttonText">
                   </button>
               </form>
           </div>
       </div>
   </div>
