<form x-data="{ selectedUsers: [] }" action="{{ route('admin.roles.users.store', $role->id) }}" method="POST">
    @csrf

    <div class="p-6">
        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-2">
                Chọn người dùng để thêm vào vai trò <span class="font-bold text-indigo-600">{{ $role->name }}</span>:
            </label>

            @if ($users->count() > 0)
                <div
                    class="max-h-60 overflow-y-auto border border-gray-200 rounded-lg p-2 bg-gray-50 space-y-1 custom-scrollbar">
                    @foreach ($users as $user)
                        <label
                            class="flex items-center p-2 rounded-md hover:bg-white hover:shadow-sm cursor-pointer transition border border-transparent hover:border-gray-100">
                            {{-- 1. Thêm x-model vào đây --}}
                            <input type="checkbox" name="user_ids[]" value="{{ $user->id }}" x-model="selectedUsers"
                                class="w-4 h-4 text-indigo-600 border-gray-300 rounded focus:ring-indigo-500">
                            <div class="ml-3">
                                <span class="block text-sm font-medium text-gray-900">{{ $user->name }}</span>
                                <span class="block text-xs text-gray-500">{{ $user->email }}</span>
                            </div>
                        </label>
                    @endforeach
                </div>

                {{-- Hiển thị số lượng đang chọn cho chuyên nghiệp --}}
                <div class="flex justify-between items-center mt-2">
                    <span class="text-xs font-bold text-indigo-600" x-show="selectedUsers.length > 0" x-transition>
                        Đã chọn: <span x-text="selectedUsers.length"></span> người
                    </span>
                    <p class="text-xs text-gray-500 text-right ml-auto">
                        Có sẵn {{ $users->count() }} người dùng.
                    </p>
                </div>
            @else
                <div class="text-center p-4 bg-yellow-50 text-yellow-700 rounded-lg border border-yellow-100 text-sm">
                    <i class="fa-solid fa-circle-exclamation mr-1"></i>
                    Tất cả người dùng đã có vai trò này rồi!
                </div>
            @endif
        </div>
    </div>

    <div class="px-6 py-4 bg-gray-50 border-t border-gray-100 flex justify-end gap-3">
        <button type="button" @click="closeAddUserModal()"
            class="px-4 py-2 bg-white border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 font-medium transition">
            Hủy bỏ
        </button>

        @if ($users->count() > 0)
            {{-- 2. Logic Disable nút Submit --}}
            <button type="submit" :disabled="selectedUsers.length === 0"
                :class="selectedUsers.length === 0 ? 'bg-gray-300 cursor-not-allowed text-gray-500' :
                    'bg-indigo-600 text-white hover:bg-indigo-700 shadow-indigo-200 shadow-md'"
                class="px-4 py-2 rounded-lg font-bold transition flex items-center">

                <i class="fa-solid fa-plus mr-1"></i>
                Thêm người dùng
            </button>
        @endif
    </div>
</form>
