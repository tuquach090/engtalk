<div x-show="showRegister" class="fixed inset-0 z-[100] flex items-center justify-center p-4" x-cloak>
    <div class="fixed inset-0 bg-gray-900/60 backdrop-blur-sm transition-opacity" @click="showRegister = false"></div>

    <div class="relative bg-white w-full max-w-md rounded-2xl p-8 shadow-2xl transform transition-all"
        x-show="showRegister" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 scale-95"
        x-transition:enter-end="opacity-100 scale-100">

        <button @click="showRegister = false" class="absolute top-4 right-4 text-gray-400 hover:text-black transition">
            <i class="fa-solid fa-xmark text-xl"></i>
        </button>

        <div class="text-center mb-6">
            <h2 class="text-2xl font-black text-gray-900">Tạo tài khoản mới</h2>
            <p class="text-gray-500 text-sm mt-2">Bắt đầu hành trình chinh phục tiếng Anh ngay hôm nay.</p>
        </div>

        {{-- CẬP NHẬT ACTION VÀ METHOD --}}
        <form method="POST" action="{{ route('register') }}" class="space-y-4">
            @csrf

            <div>
                <label class="block text-sm font-bold text-gray-700 mb-1">Họ và tên</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400">
                        <i class="fa-solid fa-user"></i>
                    </span>
                    <input type="text" name="name" value="{{ old('name') }}" required autofocus
                        class="w-full pl-10 pr-4 py-3 border {{ $errors->has('name') ? 'border-red-500' : 'border-gray-200' }} rounded-xl focus:ring-2 focus:ring-blue-500 outline-none transition"
                        placeholder="Nguyễn Văn A">
                </div>
                @error('name')
                    <p class="text-red-500 text-xs mt-1 font-bold">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-bold text-gray-700 mb-1">Email</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400">
                        <i class="fa-solid fa-envelope"></i>
                    </span>
                    <input type="email" name="email" value="{{ old('email') }}" required
                        class="w-full pl-10 pr-4 py-3 border {{ $errors->has('email') ? 'border-red-500' : 'border-gray-200' }} rounded-xl focus:ring-2 focus:ring-blue-500 outline-none transition"
                        placeholder="example@gmail.com">
                </div>
                @error('email')
                    <p class="text-red-500 text-xs mt-1 font-bold">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-bold text-gray-700 mb-1">Mật khẩu</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400">
                        <i class="fa-solid fa-lock"></i>
                    </span>
                    <input type="password" name="password" required
                        class="w-full pl-10 pr-4 py-3 border {{ $errors->has('password') ? 'border-red-500' : 'border-gray-200' }} rounded-xl focus:ring-2 focus:ring-blue-500 outline-none transition"
                        placeholder="••••••••">
                </div>
                @error('password')
                    <p class="text-red-500 text-xs mt-1 font-bold">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-bold text-gray-700 mb-1">Nhập lại mật khẩu</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400">
                        <i class="fa-solid fa-shield-halved"></i>
                    </span>
                    <input type="password" name="password_confirmation" required
                        class="w-full pl-10 pr-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none transition"
                        placeholder="••••••••">
                </div>
            </div>

            <div class="flex items-start text-sm">
                <label class="flex items-center gap-2 text-gray-600 cursor-pointer">
                    <input type="checkbox" required class="rounded text-blue-600 focus:ring-blue-500 mt-1">
                    <span>Tôi đồng ý với <a href="{{ route('pages', ['slug' => 'dieu-khoan-dich-vu']) }}"
                            target="_blank" class="text-blue-600 font-bold hover:underline">Điều khoản & Chính
                            sách</a></span>
                </label>
            </div>

            <div class="flex flex-col items-center justify-center">
                {!! NoCaptcha::display() !!}
                @error('g-recaptcha-response')
                    <p class="text-red-500 text-xs mt-1 font-bold">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit"
                class="w-full py-3 bg-blue-600 text-white rounded-xl font-bold hover:bg-blue-700 shadow-lg shadow-blue-200 transition">
                Đăng ký miễn phí
            </button>
        </form>

        <div class="relative my-6">
            <div class="absolute inset-0 flex items-center">
                <div class="w-full border-t border-gray-200"></div>
            </div>
            <div class="relative flex justify-center text-xs uppercase text-gray-400 bg-white px-2">Hoặc đăng ký
                với</div>
        </div>

        <a href="{{ route('auth.google') }}"
            class="w-full py-3 border border-gray-200 rounded-xl font-bold text-gray-700 hover:bg-gray-50 transition flex items-center justify-center gap-2">
            <i class="fa-brands fa-google text-red-500"></i> Google
        </a>

        <p class="mt-6 text-center text-sm text-gray-600">
            Đã có tài khoản?
            <button @click="showRegister = false; showLogin = true" class="text-blue-600 font-bold hover:underline">Đăng
                nhập ngay</button>
        </p>
    </div>
</div>
