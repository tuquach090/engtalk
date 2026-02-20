{{-- MODAL CREATE | EDIT --}}
<div x-show="isModalOpen" class="fixed inset-0 z-[60] flex items-center justify-center px-4" x-cloak>
    <div class="absolute inset-0 bg-gray-900/60 backdrop-blur-sm" @click="closeModal()" x-show="isModalOpen"
        x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"></div>

    <div class="bg-white w-full max-w-5xl rounded-[2rem] shadow-2xl relative z-10 flex flex-col max-h-[90vh]"
        x-show="isModalOpen" x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 scale-95 md:translate-y-10"
        x-transition:enter-end="opacity-100 scale-100 md:translate-y-0"
        x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 scale-100"
        x-transition:leave-end="opacity-0 scale-95 md:translate-y-10">

        <div
            class="px-8 py-6 border-b border-gray-100 flex justify-between items-center bg-gray-50/50 rounded-t-[2rem]">
            <div>
                <h3 class="font-black text-gray-900 text-2xl"
                    x-text="modalMode === 'create' ? 'Tạo vai trò mới' : 'Cập nhật vai trò: ' + formData.name"></h3>
                <p class="text-sm text-gray-500 mt-1">Cấu hình tên và ma trận phân quyền chi tiết.</p>
            </div>
            <button @click="closeModal()"
                class="w-10 h-10 rounded-full bg-white border border-gray-200 text-gray-400 hover:text-gray-600 flex items-center justify-center transition shadow-sm">
                <i class="fa-solid fa-xmark text-lg"></i>
            </button>
        </div>

        <div class="p-8 overflow-y-auto custom-scrollbar flex-1">
            <form :action="formAction" method="POST" class="space-y-8" id="form-submit">
                @csrf
                <template x-if="modalMode === 'edit'">
                    <input type="hidden" name="_method" value="PUT">
                </template>

                <input type="hidden" name="id" x-model="formData.id">

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Tên Vai
                            trò <span class="text-red-500">*</span></label>
                        <input type="text" name="name" x-model="formData.name"
                            class="w-full px-4 py-3 bg-gray-50 border-none rounded-xl text-sm focus:ring-2 focus:ring-blue-100 font-bold text-gray-800 @error('name') border border-red-500 bg-red-50 @enderror"
                            placeholder="Ví dụ: Accountant">

                        @error('name')
                            <p class="text-red-500 text-xs mt-1 italic message-error">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Mô tả
                            ngắn</label>
                        <input type="text" name="desc" x-model="formData.desc"
                            class="w-full px-4 py-3 bg-gray-50 border-none rounded-xl text-sm focus:ring-2 focus:ring-blue-100 @error('desc') border border-red-500 bg-red-50 @enderror"
                            placeholder="Mô tả chức năng...">

                        @error('desc')
                            <p class="text-red-500 text-xs mt-1 italic message-error">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="border-t border-gray-100"></div>

                <div>
                    <div class="flex flex-col sm:flex-row justify-between items-end sm:items-center mb-6 gap-4">
                        <div>
                            <h4 class="font-bold text-gray-900 text-lg flex items-center gap-2">
                                <i class="fa-solid fa-key text-blue-600"></i> Phân quyền chức năng
                            </h4>
                            <p class="text-xs text-gray-500 mt-1">Tích chọn các quyền hạn cho vai trò này.</p>
                        </div>
                        <div class="flex gap-2">
                            <button type="button" @click="toggleAll(true)"
                                class="text-xs font-bold text-blue-600 bg-blue-50 hover:bg-blue-100 px-3 py-2 rounded-lg transition">
                                <i class="fa-solid fa-check-double mr-1"></i> Chọn tất cả
                            </button>
                            <button type="button" @click="toggleAll(false)"
                                class="text-xs font-bold text-gray-500 bg-gray-100 hover:bg-gray-200 px-3 py-2 rounded-lg transition">
                                <i class="fa-solid fa-xmark mr-1"></i> Bỏ chọn
                            </button>
                        </div>
                    </div>
                    @error('permission_ids')
                        <div
                            class="mb-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700 flex items-start gap-2 message-error">
                            <i class="fa-solid fa-circle-exclamation mt-0.5"></i>
                            <span>{{ $message }}</span>
                        </div>
                    @enderror
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 ">

                        @if (!empty($permissions))
                            @foreach ($permissions as $group_name => $permissionGroup)
                                <div
                                    class="permission-group bg-white p-5 rounded-2xl border border-gray-200 hover:border-blue-300 hover:shadow-md transition group-container">
                                    <div class="flex items-center justify-between mb-4 border-b border-gray-100 pb-3">
                                        <h5 class="font-bold text-gray-800 flex items-center gap-2">
                                            <span class="w-2 h-2 rounded-full bg-orange-500"></span> {{ Str::ucwords($group_name) }}
                                        </h5>
                                        <div class="flex">
                                            <label
                                                class="text-[10px] me-2 text-blue-600 cursor-pointer hover:underline">
                                                <input type="checkbox" class="hidden"
                                                    @click="toggleGroup({{ $permissionGroup->pluck('id') }}, true)">All
                                            </label>
                                            <label class="text-[10px] text-blue-600 cursor-pointer hover:underline">
                                                <input type="checkbox" class="hidden"
                                                    @click="toggleGroup({{ $permissionGroup->pluck('id') }}, false)">remove
                                                All
                                            </label>
                                        </div>
                                    </div>
                                    <div class="space-y-3 pl-2">
                                        @foreach ($permissionGroup as $permission)
                                            <label class="flex items-center gap-3 cursor-pointer group select-none">
                                                <input type="checkbox" name="permission_ids[]"
                                                    x-model="formData.permission_ids" :value="{{ $permission->id }}"
                                                    class="perm-checkbox w-4 h-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                                                <span
                                                    class="text-sm text-gray-600 group-hover:text-gray-900">{{ $permission->name }}</span>
                                            </label>
                                        @endforeach

                                    </div>
                                </div>
                            @endforeach
                        @endif



                    </div>
                </div>

            </form>
        </div>

        <div class="px-8 py-5 border-t border-gray-100 bg-gray-50/50 rounded-b-[2rem] flex justify-end gap-3">
            <button @click="closeModal()"
                class="px-6 py-3 bg-white border border-gray-200 text-gray-600 font-bold rounded-xl hover:bg-gray-100 transition">Hủy
                bỏ</button>
            <button type="submit" form="form-submit"
                class="px-6 py-3 bg-blue-600 text-white font-bold rounded-xl shadow-lg shadow-blue-200 hover:bg-blue-700 transition active:scale-95 flex items-center gap-2">
                <i class="fa-solid fa-floppy-disk"></i> Lưu vai trò
            </button>
        </div>
    </div>
</div>

{{-- MODAL SHOW --}}
<div x-show="isShowModalOpen" class="fixed inset-0 z-[80] flex items-center justify-center px-4" x-cloak>

    <div class="absolute inset-0 bg-gray-900/60 backdrop-blur-sm" @click="closeShowModal()" x-show="isShowModalOpen"
        x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0">
    </div>

    <div class="bg-white w-full max-w-4xl rounded-2xl shadow-2xl relative z-10 overflow-hidden flex flex-col min-h-[200px]"
        x-show="isShowModalOpen" x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 scale-95 md:translate-y-10"
        x-transition:enter-end="opacity-100 scale-100 md:translate-y-0"
        x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 scale-100"
        x-transition:leave-end="opacity-0 scale-95 md:translate-y-10">

        <div x-show="isLoadingShow" class="absolute inset-0 flex flex-col items-center justify-center bg-white z-20">
            <i class="fa-solid fa-circle-notch fa-spin text-3xl text-blue-500 mb-3"></i>
            <span class="text-gray-500 text-sm font-medium">Đang tải dữ liệu...</span>
        </div>

        <div x-html="showContentHTML"></div>

    </div>
</div>


{{-- MODAL ADD USER TO ROLE --}}
<div x-show="isAddUserModalOpen" class="fixed inset-0 z-[80] flex items-center justify-center px-4" x-cloak>

    <div class="absolute inset-0 bg-gray-900/60 backdrop-blur-sm" @click="closeAddUserModal()"
        x-show="isAddUserModalOpen" x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0">
    </div>

    <div class="bg-white w-full max-w-lg rounded-2xl shadow-2xl relative z-10 overflow-hidden flex flex-col min-h-[200px]"
        x-show="isAddUserModalOpen" x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 scale-95 md:translate-y-10"
        x-transition:enter-end="opacity-100 scale-100 md:translate-y-0"
        x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 scale-100"
        x-transition:leave-end="opacity-0 scale-95 md:translate-y-10">

        <div x-show="isLoadingAddUser"
            class="absolute inset-0 flex flex-col items-center justify-center bg-white z-20">
            <i class="fa-solid fa-circle-notch fa-spin text-3xl text-indigo-500 mb-3"></i>
            <span class="text-gray-500 text-sm font-medium">Đang tải danh sách người dùng...</span>
        </div>

        <div x-html="addUserContentHTML"></div>

    </div>
</div>
