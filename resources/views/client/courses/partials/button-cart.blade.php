<div class="space-y-3 mb-6 md:mb-8 relative z-10">

    @if (auth()->guard('web')->check() && auth()->user()->hasInCart($course->id))
        <a href="{{ route('orders.checkout') }}"
            class="w-full py-4 bg-yellow-50 text-yellow-700 border-2 border-yellow-200 rounded-xl md:rounded-2xl font-black text-base md:text-lg flex items-center justify-center gap-2 hover:bg-yellow-100 transition-all">
            <i class="fa-solid fa-cart-shopping"></i>
            {{ __('Đến giỏ hàng thanh toán') }}
        </a>
    @else
        <form action="{{ route('cart.add', ['course' => $course->id, 'buy_now' => true]) }}" method="POST">
            @csrf
            <button type="submit"
                class="w-full py-3 md:py-4 bg-blue-600 text-white rounded-xl md:rounded-2xl font-black text-base md:text-lg hover:bg-gray-900 transition-all shadow-xl shadow-blue-200 active:scale-95 flex items-center justify-center gap-2 group">
                <i class="fa-solid fa-bolt group-hover:animate-pulse"></i>
                {{ __('Mua ngay') }}
            </button>
        </form>

        {{-- Nút THÊM VÀO GIỎ --}}
        <form action="{{ route('cart.add', $course->id) }}" method="POST">
            @csrf
            <button type="submit"
                class="w-full py-3 md:py-4 bg-white border-2 border-gray-100 text-gray-700 rounded-xl md:rounded-2xl font-bold text-sm md:text-base hover:border-blue-600 hover:text-blue-600 transition-all flex items-center justify-center gap-2">
                <i class="fa-solid fa-cart-plus"></i>
                {{ __('Thêm vào giỏ hàng') }}
            </button>
        </form>
    @endif

</div>
