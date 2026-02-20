{{-- Chỉ hiện khi chưa kích hoạt --}}
@if (auth()->check() && !auth()->user()->email_verified_at)
    <div x-ref="alertBanner"
        class="sticky top-0 z-[110] bg-gradient-to-r from-amber-500 to-orange-600 text-white py-2.5 px-4 shadow-md transition-all duration-300">

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex items-center justify-between flex-wrap gap-2">

            {{-- LOGIC: Nếu vừa gửi xong thì hiện thông báo Xanh, chưa gửi thì hiện Cảnh báo Vàng --}}
            @if (session('status') == 'verification-link-sent')
                {{-- Trạng thái: Đã gửi thành công --}}
                <div class="flex items-center gap-3 animate-pulse">
                    <span class="flex p-1.5 bg-green-500/30 rounded-lg">
                        <i class="fa-solid fa-circle-check text-white"></i>
                    </span>
                    <p class="text-sm font-bold tracking-wide">
                        Link kích hoạt mới đã được gửi!
                        <span class="opacity-90 font-medium">Vui lòng kiểm tra hộp thư (cả mục Spam).</span>
                    </p>
                </div>
            @else
                {{-- Trạng thái: Cảnh báo chưa kích hoạt (Mặc định) --}}
                <div class="flex items-center gap-3">
                    <span class="flex p-1.5 bg-white/20 rounded-lg animate-pulse">
                        <i class="fa-solid fa-circle-exclamation text-white"></i>
                    </span>
                    <p class="text-sm font-bold tracking-wide">
                        Tài khoản chưa được kích hoạt!
                        <span class="hidden md:inline opacity-90 font-medium">Vui lòng xác thực email để mở khóa tính
                            năng.</span>
                    </p>
                </div>
            @endif

            <div class="flex items-center gap-4">
                {{-- Chỉ hiện nút gửi lại nếu chưa vừa gửi xong --}}
                @if (session('status') != 'verification-link-sent')
                    <form method="POST" action="{{ route('verification.send') }}" class="inline">
                        @csrf
                        <button type="submit"
                            class="text-xs font-black uppercase tracking-tighter bg-white text-orange-600 px-4 py-1.5 rounded-full hover:bg-orange-50 transition active:scale-95 shadow-sm">
                            Gửi lại mã
                        </button>
                    </form>
                @else
                    {{-- Nút đóng tạm thời nếu đã gửi xong --}}
                    <button @click="$refs.alertBanner.remove(); alertHeight = 0"
                        class="text-white hover:bg-white/20 rounded-full p-1 px-3 text-xs font-bold transition">
                        Đóng x
                    </button>
                @endif
            </div>
        </div>
    </div>
@endif
