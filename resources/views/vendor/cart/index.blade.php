{{-- CART SIDEBAR (OFF-CANVAS) --}}
@auth('web')
    @php
        $cartItems = Auth::user()->cartItems()->with('course')->get();
        $totalPrice = $cartItems->sum(function ($item) {
            return $item->course->sale_price > 0 ? $item->course->sale_price : $item->course->price;
        });
    @endphp

    <div class="relative z-[80]" aria-labelledby="slide-over-title" role="dialog" aria-modal="true" x-show="cartOpen"
        style="display: none;">

        {{-- Backdrop (Nền tối) --}}
        <div x-show="cartOpen" x-transition:enter="ease-in-out duration-500" x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100" x-transition:leave="ease-in-out duration-500"
            x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
            class="fixed inset-0 bg-gray-900/75 backdrop-blur-sm transition-opacity"></div>

        <div class="fixed inset-0 overflow-hidden">
            <div class="absolute inset-0 overflow-hidden">
                <div class="pointer-events-none fixed inset-y-0 right-0 flex max-w-full pl-0 sm:pl-10">

                    {{-- Panel chính --}}
                    <div x-show="cartOpen" @click.outside="cartOpen = false"
                        x-transition:enter="transform transition ease-in-out duration-500 sm:duration-700"
                        x-transition:enter-start="translate-x-full" x-transition:enter-end="translate-x-0"
                        x-transition:leave="transform transition ease-in-out duration-500 sm:duration-700"
                        x-transition:leave-start="translate-x-0" x-transition:leave-end="translate-x-full"
                        class="pointer-events-auto w-screen max-w-full sm:max-w-md">

                        <div class="flex h-full flex-col overflow-y-scroll bg-white shadow-xl">

                            {{-- Header Giỏ hàng --}}
                            <div
                                class="flex items-start justify-between px-4 py-6 sm:px-6 bg-gray-50 border-b border-gray-100">
                                <h2 class="text-lg font-bold text-gray-900 flex items-center gap-2" id="slide-over-title">
                                    <i class="fa-solid fa-cart-shopping text-blue-600"></i>
                                    Giỏ hàng của bạn
                                    <span class="text-sm font-normal text-gray-500">({{ $cartItems->count() }} khóa
                                        học)</span>
                                </h2>
                                <div class="ml-3 flex h-7 items-center">
                                    <button type="button" @click="cartOpen = false"
                                        class="relative -m-2 p-2 text-gray-400 hover:text-gray-500">
                                        <span class="absolute -inset-0.5"></span>
                                        <span class="sr-only">Close panel</span>
                                        <i class="fa-solid fa-xmark text-xl"></i>
                                    </button>
                                </div>
                            </div>

                            {{-- Body: Danh sách sản phẩm --}}
                            <div class="flex-1 overflow-y-auto px-4 py-6 sm:px-6">
                                @if ($cartItems->count() > 0)
                                    <ul role="list" class="-my-6 divide-y divide-gray-200">
                                        @foreach ($cartItems as $item)
                                            <li class="flex py-6">
                                                {{-- Ảnh --}}
                                                <div
                                                    class="h-20 w-20 flex-shrink-0 overflow-hidden rounded-xl border border-gray-200">
                                                    <img src="{{ $item->course->thumb ?? 'https://placehold.co/100' }}"
                                                        alt="{{ $item->course->name }}"
                                                        class="h-full w-full object-cover object-center">
                                                </div>

                                                {{-- Thông tin --}}
                                                <div class="ml-4 flex flex-1 flex-col">
                                                    <div>
                                                        <div class="flex justify-between text-base font-bold text-gray-900">
                                                            <h3 class="line-clamp-2 leading-tight">
                                                                <a href="#">{{ $item->course->name }}</a>
                                                            </h3>
                                                            <p class="ml-4 text-blue-600 whitespace-nowrap">
                                                                {{ number_format($item->course->sale_price > 0 ? $item->course->sale_price : $item->course->price) }}đ
                                                            </p>
                                                        </div>

                                                    </div>
                                                    <div class="flex flex-1 items-end justify-between text-sm">
                                                        <span
                                                            class="bg-blue-50 text-blue-700 px-2 py-1 rounded-md whitespace-nowrap">
                                                            <i class="fa-regular fa-calendar-days mr-1"></i>
                                                            {{ $item->course->duration_month }} Tháng
                                                        </span>


                                                        {{-- Nút Xóa --}}
                                                        <form action="{{ route('cart.remove', $item->id) }}" method="POST">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit"
                                                                class="font-bold text-red-500 hover:text-red-700 flex items-center gap-1">
                                                                <i class="fa-regular fa-trash-can"></i> Xóa
                                                            </button>
                                                        </form>
                                                    </div>
                                                </div>
                                            </li>
                                        @endforeach
                                    </ul>
                                @else
                                    {{-- Empty State --}}
                                    <div
                                        class="h-full flex flex-col items-center justify-center text-center space-y-4 opacity-60">
                                        <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center">
                                            <i class="fa-solid fa-basket-shopping text-3xl text-gray-400"></i>
                                        </div>
                                        <div>
                                            <p class="text-lg font-bold text-gray-900">Giỏ hàng trống</p>
                                            <p class="text-sm text-gray-500">Hãy tìm khóa học phù hợp với bạn nhé!</p>
                                        </div>
                                        <button @click="cartOpen = false" class="text-blue-600 font-bold hover:underline">
                                            Tiếp tục xem khóa học
                                        </button>
                                    </div>
                                @endif
                            </div>

                            {{-- Footer: Tổng tiền & Thanh toán --}}
                            @if ($cartItems->count() > 0)
                                <div class="border-t border-gray-200 px-4 py-6 sm:px-6 bg-gray-50">
                                    <div class="flex justify-between text-base font-black text-gray-900 mb-4">
                                        <p>Tổng cộng</p>
                                        <p class="text-xl text-blue-600">{{ number_format($totalPrice) }} VNĐ</p>
                                    </div>

                                    <div class="space-y-3">
                                        {{-- Nút Checkout --}}
                                        <a href="{{ route('orders.checkout') }}"
                                            class="flex items-center justify-center rounded-xl border border-transparent bg-blue-600 px-6 py-4 text-base font-bold text-white shadow-lg shadow-blue-200 hover:bg-blue-700 transition-all active:scale-95">
                                            Thanh toán ngay <i class="fa-solid fa-arrow-right ml-2"></i>
                                        </a>

                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endauth
