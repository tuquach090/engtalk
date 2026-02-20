    <div
        class="bg-gradient-to-br from-gray-900 to-gray-800 text-white p-6 rounded-[2rem] shadow-xl relative overflow-hidden group">
        <div
            class="absolute top-0 right-0 p-4 opacity-10 group-hover:opacity-20 transition transform group-hover:scale-110">
            <i class="fa-solid fa-shield-cat text-8xl"></i>
        </div>

        <div class="relative z-10">
            <div class="flex justify-between items-start mb-4">
                <div
                    class="w-12 h-12 rounded-2xl bg-white/10 backdrop-blur-md flex items-center justify-center text-2xl shadow-inner border border-white/10">
                    <i class="fa-solid fa-crown text-yellow-400"></i>
                </div>
                <span
                    class="px-3 py-1 rounded-full bg-white/10 text-xs font-bold border border-white/20 backdrop-blur-md">
                    System
                </span>
            </div>

            <h3 class="text-xl font-black mb-1">{{ $role->name }}</h3>
            <p class="text-sm text-gray-400 mb-6">{{ $role->desc }}</p>

            {{-- Users Avatar --}}
            <div class="flex items-center gap-2 mb-6">
                <div class="flex -space-x-3">
                    @if (!empty($role->users))
                        @foreach ($role->users->take(4) as $user)
                            <img class="w-9 h-9 rounded-full border-2 border-gray-800" title="{{ $user->name }}"
                                src="{{ $user->avatar_url }}" alt="">
                        @endforeach
                    @endif
                    @if ($role->users->count() > 4)
                        <span
                            class="w-8 h-8 rounded-full border-2 border-white bg-gray-50 ring-1 ring-gray-50 flex items-center justify-center text-[10px] font-bold text-gray-500">
                            + {{ $role->users->count() - 4 }}
                        </span>
                    @endif
                </div>
                <span class="text-xs text-gray-400 font-bold ml-2">{{ $role->users->count() }} tài khoản</span>
            </div>

            <button
                class="w-full py-3 bg-white/10 hover:bg-white/20 rounded-xl text-sm font-bold transition flex items-center justify-center gap-2 cursor-not-allowed opacity-70">
                <i class="fa-solid fa-lock"></i> Không thể chỉnh sửa
            </button>
        </div>
    </div>
