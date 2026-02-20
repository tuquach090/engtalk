 <div x-show="showLogin" class="fixed inset-0 z-[110] flex items-center justify-center p-4" x-cloak>
     <div class="fixed inset-0 bg-gray-900/60 backdrop-blur-sm transition-opacity" @click="showLogin = false"></div>

     <div class="relative bg-white w-full max-w-md rounded-2xl p-8 shadow-2xl transform transition-all" x-show="showLogin"
         x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 scale-95"
         x-transition:enter-end="opacity-100 scale-100">

         <button @click="showLogin = false" class="absolute top-4 right-4 text-gray-400 hover:text-black transition">
             <i class="fa-solid fa-xmark text-xl"></i>
         </button>

         <div class="text-center mb-8">
             <h2 class="text-2xl font-black text-gray-900">Chào mừng trở lại!</h2>
             <p class="text-gray-500 text-sm mt-2">Đăng nhập để tiếp tục lộ trình học tập.</p>
         </div>

         @if (session('status'))
             <div class="mb-4 font-medium text-sm text-green-600 bg-green-50 p-3 rounded-lg">
                 {{ session('status') }}
             </div>
         @endif

         <form method="POST" action="{{ route('login') }}" class="space-y-4">
             @csrf

             <div>
                 <label for="email" class="block text-sm font-bold text-gray-700 mb-1">Email</label>
                 <div class="relative">
                     <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400">
                         <i class="fa-solid fa-envelope"></i>
                     </span>
                     <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                         placeholder="user@example.com"
                         class="w-full pl-10 pr-4 py-3 border @error('email') border-red-500 @else border-gray-200 @enderror rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition">
                 </div>
                 @error('email')
                     <p class="mt-1 text-xs text-red-600 font-bold">{{ $message }}</p>
                 @enderror
             </div>

             <div>
                 <label for="password" class="block text-sm font-bold text-gray-700 mb-1">Mật khẩu</label>
                 <div class="relative">
                     <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400">
                         <i class="fa-solid fa-lock"></i>
                     </span>
                     <input id="password" type="password" name="password" required autocomplete="current-password"
                         placeholder="**********"
                         class="w-full pl-10 pr-4 py-3 border @error('password') border-red-500 @else border-gray-200 @enderror rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition">
                 </div>
                 @error('password')
                     <p class="mt-1 text-xs text-red-600 font-bold">{{ $message }}</p>
                 @enderror
             </div>

             <div class="flex justify-between items-center text-sm">
                 <label for="remember_me" class="flex items-center gap-2 text-gray-600 cursor-pointer">
                     <input id="remember_me" type="checkbox" name="remember"
                         class="rounded border-gray-300 text-blue-600 focus:ring-blue-500 shadow-sm">
                     Ghi nhớ tôi
                 </label>

                 @if (Route::has('password.request'))
                     <a href="{{ route('password.request') }}" class="text-blue-600 font-bold hover:underline">
                         Quên mật khẩu?
                     </a>
                 @endif
             </div>

             <button type="submit"
                 class="w-full py-3 bg-blue-600 text-white rounded-xl font-bold hover:bg-blue-700 shadow-lg shadow-blue-200 transition active:scale-[0.98]">
                 Đăng nhập
             </button>
         </form>

         <div class="relative my-6">
             <div class="absolute inset-0 flex items-center">
                 <div class="w-full border-t border-gray-200"></div>
             </div>
             <div class="relative flex justify-center text-xs uppercase text-gray-400 bg-white px-2">Hoặc đăng nhập
                 với</div>
         </div>

         <a href="{{ route('auth.google') }}"
             class="w-full py-3 border border-gray-200 rounded-xl font-bold text-gray-700 hover:bg-gray-50 transition flex items-center justify-center gap-2">
             <i class="fa-brands fa-google text-red-500"></i> Google
         </a>
         <p class="mt-6 text-center text-sm text-gray-600">
             Chưa có tài khoản?
             <button @click="showLogin = false; showRegister = true"
                 class="text-blue-600 font-bold hover:underline">Đăng ký miễn phí</button>
         </p>
     </div>
 </div>
