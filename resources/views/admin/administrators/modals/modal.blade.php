<div x-show="isModalOpen" class="fixed inset-0 z-[60] flex items-end sm:items-center justify-center p-0 sm:p-4" x-cloak>
    
    <div class="absolute inset-0 bg-gray-900/60 backdrop-blur-sm" @click="closeModal()" x-show="isModalOpen"
        x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0">
    </div>

    <div class="bg-white w-full max-w-4xl rounded-t-[1.5rem] sm:rounded-[2rem] p-5 xl:p-8 shadow-2xl relative z-10 flex flex-col max-h-[90vh] sm:max-h-[85vh]"
        x-show="isModalOpen" x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 translate-y-full sm:translate-y-10 sm:scale-95"
        x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
        x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
        x-transition:leave-end="opacity-0 translate-y-full sm:translate-y-10 sm:scale-95">

        <div class="flex justify-between items-start mb-4 xl:mb-6 border-b border-gray-100 pb-4 shrink-0">
            <div>
                <h3 class="font-black text-gray-900 text-lg xl:text-xl line-clamp-1"
                    x-text="modalMode === 'create' ? 'Thêm nhân viên mới' : 'Cập nhật nhân viên'">
                </h3>
                <p class="text-xs text-gray-500 mt-1 font-medium hidden sm:block">Quản lý thông tin đăng nhập và phân quyền hệ thống.</p>
                <p class="text-xs text-gray-500 mt-1 font-medium sm:hidden" x-text="formData.name || 'Nhập thông tin bên dưới'"></p>
            </div>
            <button @click="closeModal()"
                class="w-9 h-9 xl:w-10 xl:h-10 rounded-full bg-gray-50 text-gray-400 hover:bg-red-50 hover:text-red-500 flex items-center justify-center transition shadow-sm border border-transparent hover:border-red-100 shrink-0 ml-2">
                <i class="fa-solid fa-xmark text-lg"></i>
            </button>
        </div>

        <div class="overflow-y-auto custom-scrollbar flex-1 pr-1 xl:pr-2">
            <form :action="formAction" method="POST" id="user-form-submit">
                @csrf
                <template x-if="modalMode === 'edit'">
                    <input type="hidden" name="_method" value="PUT">
                </template>
                <input type="hidden" name="id" x-model="formData.id">

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 lg:gap-8">

                    <div class="space-y-4 xl:space-y-5">
                        <div class="flex items-center gap-2 mb-2">
                            <span class="w-1 h-5 xl:h-6 bg-blue-500 rounded-full"></span>
                            <h4 class="font-bold text-gray-800 text-sm xl:text-base">Thông tin tài khoản</h4>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-1.5 uppercase tracking-wide">Họ & Tên <span class="text-red-500">*</span></label>
                            <input type="text" name="name" x-model="formData.name"
                                class="w-full px-4 py-2.5 xl:py-3 bg-gray-50 border border-transparent focus:bg-white focus:border-blue-200 focus:ring-4 focus:ring-blue-500/10 rounded-xl text-sm font-bold transition outline-none placeholder:font-normal @error('name') !bg-red-50 !border-red-500 @enderror"
                                placeholder="Ví dụ: Nguyễn Văn A">
                            @error('name') <p class="text-red-500 text-xs mt-1 italic message-error">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-1.5 uppercase tracking-wide">Email <span class="text-red-500">*</span></label>
                            <input type="email" name="email" x-model="formData.email"
                                class="w-full px-4 py-2.5 xl:py-3 bg-gray-50 border border-transparent focus:bg-white focus:border-blue-200 focus:ring-4 focus:ring-blue-500/10 rounded-xl text-sm font-bold transition outline-none placeholder:font-normal @error('email') !bg-red-50 !border-red-500 @enderror"
                                placeholder="admin@example.com">
                            @error('email') <p class="text-red-500 text-xs mt-1 italic message-error">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-1.5 uppercase tracking-wide">
                                Mật khẩu <span x-show="modalMode === 'create'" class="text-red-500">*</span>
                            </label>
                            <input type="password" name="password" x-model="formData.password"
                                class="w-full px-4 py-2.5 xl:py-3 bg-gray-50 border border-transparent focus:bg-white focus:border-blue-200 focus:ring-4 focus:ring-blue-500/10 rounded-xl text-sm font-bold transition outline-none placeholder:font-normal @error('password') !bg-red-50 !border-red-500 @enderror"
                                :placeholder="modalMode === 'create' ? 'Nhập mật khẩu...' : 'Để trống nếu giữ nguyên'">
                            @error('password') <p class="text-red-500 text-xs mt-1 italic message-error">{{ $message }}</p> @enderror
                            
                            <p x-show="modalMode === 'edit'" class="text-[10px] text-gray-400 mt-1.5 ml-1 flex items-start gap-1">
                                <i class="fa-solid fa-circle-info mt-0.5"></i>
                                <span>Chỉ nhập nếu muốn đổi mật khẩu mới.</span>
                            </p>
                        </div>

                        <div class="pt-1">
                            <div class="bg-gray-50 rounded-xl p-3 flex items-center justify-between border border-transparent hover:border-gray-200 transition cursor-pointer select-none touch-manipulation"
                                @click="formData.status = formData.status == 1 ? 0 : 1">
                                <div class="flex flex-col">
                                    <span class="text-xs font-bold text-gray-700 uppercase tracking-wide">Trạng thái</span>
                                    <span class="text-[10px] font-medium mt-0.5"
                                        :class="formData.status == 1 ? 'text-green-600' : 'text-gray-400'"
                                        x-text="formData.status == 1 ? 'Đang hoạt động' : 'Đang bị khóa'">
                                    </span>
                                </div>
                                <div class="relative w-11 h-6 transition-colors duration-200 ease-in-out rounded-full shadow-inner"
                                    :class="formData.status == 1 ? 'bg-green-500' : 'bg-gray-300'">
                                    <div class="absolute left-0 inline-block w-4 h-4 mt-1 ml-1 transition-transform duration-200 ease-in-out bg-white rounded-full shadow transform"
                                        :class="formData.status == 1 ? 'translate-x-5' : 'translate-x-0'"></div>
                                </div>
                                <input type="hidden" name="status" :value="formData.status">
                            </div>
                        </div>
                    </div>

                    <div class="flex flex-col h-full mt-4 lg:mt-0" x-data="{ roleSearch: '' }">

                        <div class="mb-3 shrink-0">
                            <div class="flex items-center gap-2 mb-2">
                                <span class="w-1 h-5 xl:h-6 bg-orange-500 rounded-full"></span>
                                <h4 class="font-bold text-gray-800 text-sm xl:text-base">Phân quyền vai trò</h4>
                            </div>

                            <div class="relative">
                                <i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-xs"></i>
                                <input type="text" x-model="roleSearch"
                                    class="w-full pl-9 pr-8 py-2 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:bg-white focus:outline-none focus:border-blue-300 focus:ring-2 focus:ring-blue-100 transition"
                                    placeholder="Tìm role...">
                                <button x-show="roleSearch.length > 0" @click="roleSearch = ''"
                                    class="absolute right-3 top-1/2 -translate-y-1/2 w-6 h-6 flex items-center justify-center text-gray-400 hover:text-red-500">
                                    <i class="fa-solid fa-xmark"></i>
                                </button>
                            </div>
                        </div>

                        <div class="bg-gray-50 rounded-2xl border flex-1 overflow-hidden relative transition-colors h-64 lg:h-auto min-h-[250px]"
                             class="@error('role_ids') !border-red-300 !bg-red-50/10 @else border-gray-100 @enderror">

                            <div class="absolute inset-0 overflow-y-auto custom-scrollbar p-2">
                                @if (!empty($roles))
                                    <div class="grid grid-cols-1 gap-2">
                                        @foreach ($roles as $role)
                                            <div x-show="roleSearch === '' || '{{ strtolower($role->name) }}'.includes(roleSearch.toLowerCase())">
                                                <label class="flex items-center gap-3 p-3 rounded-xl border bg-white cursor-pointer transition-all hover:shadow-sm hover:border-blue-300 select-none group touch-manipulation"
                                                    :class="formData.role_ids.includes({{ $role->id }}) ? 'border-blue-500 bg-blue-50/30' : 'border-transparent shadow-sm'">

                                                    <input type="checkbox" name="role_ids[]"
                                                        x-model="formData.role_ids" :value="{{ $role->id }}"
                                                        class="peer w-4 h-4 xl:w-5 xl:h-5 rounded border-gray-300 text-blue-600 focus:ring-blue-500 cursor-pointer shrink-0">

                                                    <span class="text-sm font-medium text-gray-700 group-hover:text-gray-900"
                                                        :class="formData.role_ids.includes({{ $role->id }}) ? 'text-blue-700 font-bold' : ''">
                                                        {{ $role->name }}
                                                    </span>
                                                </label>
                                            </div>
                                        @endforeach
                                    </div>
                                    <div x-show="roleSearch !== '' && $el.parentElement.querySelectorAll('div[x-show]').length > 0 && Array.from($el.parentElement.querySelectorAll('div[x-show]')).every(el => el.style.display === 'none')"
                                        class="text-center py-8 text-gray-400 text-xs" x-cloak>
                                        Không tìm thấy role nào.
                                    </div>
                                @else
                                    <div class="text-center text-gray-400 text-xs py-10">Chưa có vai trò nào.</div>
                                @endif
                            </div>
                        </div>
                        <div class="shrink-0">
                             @error('role_ids')
                                <p class="text-red-500 text-xs mt-2 italic message-error flex items-center gap-1">
                                    <i class="fa-solid fa-circle-exclamation"></i> {{ $message }}
                                </p>
                            @enderror
                        </div>
                    </div>
                </div>
            </form>
        </div>

        <div class="pt-4 xl:pt-5 mt-4 xl:mt-5 border-t border-gray-100 flex flex-row gap-3 justify-end shrink-0">
            <button type="button" @click="closeModal()"
                class="flex-1 sm:flex-none px-4 xl:px-6 py-2.5 bg-white border border-gray-200 text-gray-500 font-bold rounded-xl hover:bg-gray-50 hover:text-gray-700 transition text-sm xl:text-base">
                Hủy
            </button>
            <button type="submit" form="user-form-submit"
                class="flex-1 sm:flex-none px-4 xl:px-6 py-2.5 bg-blue-600 text-white font-bold rounded-xl shadow-lg shadow-blue-500/30 hover:bg-blue-700 hover:shadow-blue-500/50 transition active:scale-95 flex items-center justify-center gap-2 text-sm xl:text-base">
                <i class="fa-solid fa-floppy-disk"></i>
                <span x-text="modalMode === 'create' ? 'Tạo' : 'Lưu'"></span>
                <span class="hidden sm:inline" x-text="modalMode === 'create' ? 'tài khoản' : 'thay đổi'"></span>
            </button>
        </div>
    </div>
</div>