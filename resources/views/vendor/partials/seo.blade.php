 {{-- Card: SEO --}}
 <div class="bg-white p-4 md:p-6 rounded-2xl md:rounded-[2rem] shadow-sm border border-gray-100">
     <h3 class="font-bold text-gray-900 mb-6 flex items-center gap-2 border-b border-gray-100 pb-4">
         <i class="fa-brands fa-google text-blue-500 text-lg"></i>
         Tối ưu hóa SEO
     </h3>

     <div class="space-y-6">
         <div class="bg-gray-50 p-4 rounded-xl border border-gray-200">
             <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-3">Preview trên
                 Google</p>
             <div
                 class="google-preview bg-white p-4 rounded-lg shadow-sm border border-gray-100 cursor-default select-none">
                 <div class="google-title truncate text-[#1a0dab] text-lg hover:underline cursor-pointer"
                     id="preview-title">Tiêu đề {{ $title ?? '' }} sẽ hiện ở đây...</div>
                 <div class="google-url truncate text-[#006621] text-sm">
                     {{ request()->getHost() }}/{{ $slug . '/' ?? '' }}<span id="preview-slug"
                         class="text-[#5f6368]">duong-dan</span></div>
                 <div class="google-desc line-clamp-2 text-[#545454] text-sm mt-1" id="preview-desc">Mô
                     tả
                     ngắn gọn về nội dung {{ $title ?? '' }} sẽ xuất hiện ở đây trên kết quả tìm kiếm Google...
                 </div>
             </div>
         </div>

         <div>
             <div class="flex justify-between mb-2">
                 <label class="block text-sm font-bold text-gray-700">Meta Title</label>
                 <span class="text-xs font-medium text-gray-400"><span id="title-count">0</span>/60</span>
             </div>
             <input type="text" name="meta_title" id="meta_title" value="{{ $meta_title }}"
                 class="w-full px-4 py-3 bg-gray-50 border-none rounded-xl text-sm focus:ring-2 focus:ring-blue-100 outline-none @error('meta_title') ring-1 ring-red-500 bg-red-50 @enderror"
                 placeholder="Nhập tiêu đề hiển thị trên Google...">
             <div class="h-1 w-full bg-gray-100 mt-2 rounded-full overflow-hidden">
                 <div id="title-progress" class="h-full bg-blue-500 w-0 transition-all duration-300">
                 </div>
             </div>
         </div>

         <div>
             <div class="flex justify-between mb-2">
                 <label class="block text-sm font-bold text-gray-700">Meta Description</label>
                 <span class="text-xs font-medium text-gray-400"><span id="desc-count">0</span>/160</span>
             </div>
             <textarea name="meta_desc" id="meta_description" rows="3"
                 class="w-full px-4 py-3 bg-gray-50 border-none rounded-xl text-sm focus:ring-2 focus:ring-blue-100 outline-none resize-none @error('meta_desc') ring-1 ring-red-500 bg-red-50 @enderror"
                 placeholder="Nhập mô tả ngắn gọn về nội dung {{ $title ?? '' }}...">{{ $meta_desc }}</textarea>
             <div class="h-1 w-full bg-gray-100 mt-2 rounded-full overflow-hidden">
                 <div id="desc-progress" class="h-full bg-blue-500 w-0 transition-all duration-300">
                 </div>
             </div>
         </div>
     </div>
 </div>
