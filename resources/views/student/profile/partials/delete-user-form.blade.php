<section class="space-y-6">
    <header>
        <h2 class="text-xl font-bold text-red-600 flex items-center gap-2">
            <i class="fa-solid fa-user-xmark"></i>
            {{ __('Xóa tài khoản') }}
        </h2>
        <p class="mt-1 text-sm text-gray-500">
            {{ __('Khi tài khoản bị xóa, tất cả dữ liệu sẽ bị mất vĩnh viễn. Vui lòng tải xuống dữ liệu bạn muốn giữ lại trước khi thực hiện.') }}
        </p>
    </header>

    <button x-data="" x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
        class="px-6 py-3 bg-red-50 text-red-600 font-bold rounded-2xl border border-red-100 hover:bg-red-600 hover:text-white transition-all duration-200">
        {{ __('Xóa vĩnh viễn tài khoản') }}
    </button>

    <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
        <form method="post" action="{{ route('student.profile.destroy') }}" class="p-8">
            @csrf
            @method('delete')

            <h2 class="text-2xl font-black text-gray-900 mb-4">
                {{ __('Bạn có chắc chắn muốn xóa?') }}
            </h2>

            <p class="text-gray-500 mb-6">
                {{ __('Hành động này không thể hoàn tác. Vui lòng nhập mật khẩu để xác nhận bạn chính là chủ sở hữu tài khoản này.') }}
            </p>

            <div class="mb-6">
                <input id="password" name="password" type="password"
                    placeholder="{{ __('Nhập mật khẩu xác nhận...') }}"
                    class="w-full px-5 py-3.5 bg-gray-50 border border-gray-100 rounded-2xl focus:bg-white focus:border-red-600 focus:ring-4 focus:ring-red-50 transition-all" />
                <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-2" />
            </div>

            <div class="flex justify-end gap-3">
                <button type="button" x-on:click="$dispatch('close')"
                    class="px-6 py-3 bg-gray-100 text-gray-600 font-bold rounded-2xl hover:bg-gray-200 transition">
                    {{ __('Hủy bỏ') }}
                </button>

                <button type="submit"
                    class="px-6 py-3 bg-red-600 text-white font-black rounded-2xl shadow-lg shadow-red-100 hover:bg-red-700 active:scale-95 transition">
                    {{ __('Xác nhận xóa') }}
                </button>
            </div>
        </form>
    </x-modal>
</section>
