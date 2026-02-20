<section>
    <header class="mb-8">
        <h2 class="text-xl font-bold text-gray-900 flex items-center gap-2">
            <i class="fa-solid fa-shield-halved text-blue-600"></i>
            {{-- Đổi tiêu đề dựa trên trạng thái --}}
            @if (Auth::user()->password)
                {{ __('Đổi mật khẩu') }}
            @else
                {{ __('Tạo mật khẩu') }}
            @endif
        </h2>
        <p class="mt-1 text-sm text-gray-500">
            @if (Auth::user()->password)
                {{ __('Đảm bảo tài khoản của bạn sử dụng mật khẩu dài và ngẫu nhiên để duy trì bảo mật.') }}
            @else
                {{ __('Bạn đang đăng nhập bằng Google. Hãy tạo mật khẩu để có thể đăng nhập bằng Email.') }}
            @endif
        </p>
    </header>

    <form method="post" action="{{ route('password.update') }}" class="space-y-6" x-data="{ showOld: false, showNew: false, showConfirm: false }">
        @csrf
        @method('put')

        {{-- CHỈ HIỆN KHI USER ĐÃ CÓ PASSWORD --}}
        @if (Auth::user()->password)
            <div>
                <label class="block mb-2 text-sm font-bold text-gray-700">Mật khẩu hiện tại</label>
                <div class="relative">
                    <input :type="showOld ? 'text' : 'password'" name="current_password"
                        class="w-full px-5 py-3.5 bg-gray-50 border border-gray-100 rounded-2xl focus:bg-white focus:border-blue-600 focus:ring-4 focus:ring-blue-50 transition-all">
                    <button type="button" @click="showOld = !showOld"
                        class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 hover:text-blue-600">
                        <i class="fa-solid" :class="showOld ? 'fa-eye-slash' : 'fa-eye'"></i>
                    </button>
                </div>
                <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-2" />
            </div>
        @endif

        <div>
            <label class="block mb-2 text-sm font-bold text-gray-700">
                @if (Auth::user()->password)
                    Mật khẩu mới
                @else
                    Nhập mật khẩu
                @endif
            </label>
            <div class="relative">
                <input :type="showNew ? 'text' : 'password'" name="password"
                    class="w-full px-5 py-3.5 bg-gray-50 border border-gray-100 rounded-2xl focus:bg-white focus:border-blue-600 focus:ring-4 focus:ring-blue-50 transition-all">
                <button type="button" @click="showNew = !showNew"
                    class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 hover:text-blue-600">
                    <i class="fa-solid" :class="showNew ? 'fa-eye-slash' : 'fa-eye'"></i>
                </button>
            </div>
            <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-2" />
        </div>

        <div>
            <label class="block mb-2 text-sm font-bold text-gray-700">Xác nhận mật khẩu mới</label>
            <div class="relative">
                <input :type="showConfirm ? 'text' : 'password'" name="password_confirmation"
                    class="w-full px-5 py-3.5 bg-gray-50 border border-gray-100 rounded-2xl focus:bg-white focus:border-blue-600 focus:ring-4 focus:ring-blue-50 transition-all">
                <button type="button" @click="showConfirm = !showConfirm"
                    class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 hover:text-blue-600">
                    <i class="fa-solid" :class="showConfirm ? 'fa-eye-slash' : 'fa-eye'"></i>
                </button>
            </div>
            <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex items-center gap-4">
            <button type="submit"
                class="px-8 py-3.5 bg-blue-600 text-white font-black rounded-2xl shadow-xl shadow-blue-100 hover:bg-blue-700 active:scale-95 transition-all">
                {{ __('Lưu mật khẩu') }}
            </button>

            @if (session('status') === 'password-updated')
                <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm font-bold text-green-500 flex items-center gap-2">
                    <i class="fa-solid fa-circle-check"></i> {{ __('Đã cập nhật.') }}
                </p>
            @endif
        </div>
    </form>
</section>
