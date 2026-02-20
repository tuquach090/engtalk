   <!-- MODAL CREATE / EDIT -->
   <div x-show="isModalOpen" class="fixed inset-0 z-[60] flex items-center justify-center px-4" x-cloak>
       <div class="absolute inset-0 bg-gray-900/60 backdrop-blur-sm" @click="closeModal()" x-show="isModalOpen"
           x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0"
           x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-200"
           x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"></div>

       <div class="bg-white w-full max-w-lg rounded-[2rem] p-8 shadow-2xl relative z-10" x-show="isModalOpen"
           x-transition:enter="transition ease-out duration-300"
           x-transition:enter-start="opacity-0 scale-95 md:translate-y-10"
           x-transition:enter-end="opacity-100 scale-100 md:translate-y-0"
           x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 scale-100"
           x-transition:leave-end="opacity-0 scale-95 md:translate-y-10">

           <div class="flex justify-between items-center mb-6">
               <h3 class="font-black text-gray-900 text-xl"
                   x-text="modalMode === 'create' ? 'Thêm quyền mới' : 'Cập nhật quyền'"></h3>
               <button @click="closeModal()"
                   class="w-8 h-8 rounded-full bg-white border border-gray-200 text-gray-400 hover:text-gray-600 flex items-center justify-center transition shadow-sm">
                   <i class="fa-solid fa-xmark text-lg"></i>
               </button>
           </div>

           <form :action="formAction" method="POST" class="space-y-5">
               @csrf
               <template x-if="modalMode === 'edit'">
                   <input type="hidden" name="_method" value="PUT">
               </template>

               {{-- Input ID ẩn để giữ ID khi có lỗi validation --}}
               <input type="hidden" name="id" x-model="formData.id">

               <div>
                   <label class="block text-xs font-bold text-gray-700 mb-2">Tên Quyền (Display Name) <span
                           class="text-red-500">*</span></label>
                   <input type="text" name="name" x-model="formData.name"
                       class="w-full px-4 py-3 bg-gray-50 border-none rounded-xl text-sm focus:ring-2 focus:ring-blue-100 font-bold text-gray-800 @error('name') border border-red-500 bg-red-50 @enderror"
                       placeholder="Ví dụ: Xem danh sách bài viết">
                   @error('name')
                       <p class="text-red-500 text-xs mt-1 italic message-error">{{ $message }}</p>
                   @enderror
               </div>

               <div>
                   <label class="block text-xs font-bold text-gray-700 mb-2">Mã Quyền (Slug) <span
                           class="text-red-500">*</span></label>
                   <input type="text" name="slug" x-model="formData.slug"
                       class="w-full px-4 py-3 bg-gray-50 border-none rounded-xl text-sm focus:ring-2 focus:ring-blue-100 font-mono text-blue-600 font-bold @error('slug') border border-red-500 bg-red-50 @enderror"
                       placeholder="Ví dụ: blog.view">
                   @error('slug')
                       <p class="text-red-500 text-xs mt-1 italic message-error">{{ $message }}</p>
                   @enderror
               </div>
               <div>
                   <label class="block text-xs font-bold text-gray-700 mb-2">Tên nhóm quyền (Group Name) <span
                           class="text-red-500">*</span></label>
                   <input type="text" name="group_name" x-model="formData.group_name"
                       class="w-full px-4 py-3 bg-gray-50 border-none rounded-xl text-sm focus:ring-2 focus:ring-blue-100 font-mono text-blue-600 font-bold @error('group_name') border border-red-500 bg-red-50 @enderror"
                       placeholder="VD: Tin tức & Bài Viết">
                   @error('group_name')
                       <p class="text-red-500 text-xs mt-1 italic message-error">{{ $message }}</p>
                   @enderror
               </div>

               <div>
                   <label class="block text-xs font-bold text-gray-700 mb-2">Mô tả chi tiết</label>
                   <textarea name="desc" x-model="formData.desc" rows="3"
                       class="w-full px-4 py-3 bg-gray-50 border-none rounded-xl text-sm focus:ring-2 focus:ring-blue-100 resize-none font-medium text-gray-600"
                       placeholder="Mô tả chức năng của quyền này..."></textarea>

               </div>

               <div class="pt-4 flex gap-3">
                   <button type="button" @click="closeModal()"
                       class="flex-1 py-3 bg-gray-50 text-gray-600 font-bold rounded-xl hover:bg-gray-100 transition">Hủy</button>
                   <button type="submit"
                       class="flex-1 py-3 bg-blue-600 text-white font-bold rounded-xl shadow-lg shadow-blue-200 hover:bg-blue-700 transition active:scale-95">Lưu
                       lại</button>
               </div>
           </form>
       </div>
   </div>
