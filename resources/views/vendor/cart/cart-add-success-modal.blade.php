<div x-data="{ showCartModal: {{ session('add-cart-success') ? 'true' : 'false' }} }" @keydown.escape.window="showCartModal = false" class="relative z-[9999]">

    {{-- Khối pop-up Modal chức năng --}}
    <div x-show="showCartModal" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
        class="fixed inset-0 z-[9999] bg-gray-900/60 backdrop-blur-sm flex items-center justify-center p-4"
        style="display: none;">

        {{-- Hộp Modal --}}
        <div @click.away="showCartModal = false" x-show="showCartModal"
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 scale-90 translate-y-4"
            x-transition:enter-end="opacity-100 scale-100 translate-y-0"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100 scale-100 translate-y-0"
            x-transition:leave-end="opacity-0 scale-90 translate-y-4"
            class="bg-white rounded-[2rem] shadow-2xl w-full max-w-md relative overflow-hidden">

            {{-- Header trang trí --}}
            <div class="bg-green-50 p-6 text-center border-b border-green-100">
                <div
                    class="w-16 h-16 bg-green-500 rounded-full flex items-center justify-center mx-auto mb-4 shadow-lg shadow-green-200 animate-bounce">
                    <i class="fa-solid fa-check text-2xl text-white"></i>
                </div>
                <h3 class="text-xl font-black text-gray-900">Đã thêm vào giỏ hàng!</h3>
                <p class="text-sm text-gray-500 mt-1">Khóa học đã sẵn sàng để thanh toán.</p>
            </div>

            {{-- Body: Thông tin khóa học --}}
            <div class="p-6">
                <div class="flex gap-4 mb-6">

                    <div
                        class="w-20 h-20 rounded-xl bg-gray-100 flex items-center justify-center border border-gray-200">
                        <img src="{{ session('course_thumb') }}" alt="{{ session('course_name') }}">
                    </div>

                    <div class="flex-1">
                        <h4 class="font-bold text-gray-900 line-clamp-2 text-sm md:text-base">
                            {{ session('course_name') ?? 'Khóa học tiếng Anh' }}
                        </h4>
                        <p class="text-green-600 font-bold mt-1 text-sm">
                            <i class="fa-solid fa-check-circle"></i> Thành công
                        </p>
                    </div>
                </div>

                {{-- Actions --}}
                <div class="space-y-3">
                    <a href="{{ route('orders.checkout') }}"
                        class="block w-full py-4 bg-blue-600 text-white text-center rounded-xl font-black hover:bg-gray-900 transition-all shadow-lg shadow-blue-200 active:scale-95">
                        Tiến hành thanh toán ngay
                    </a>

                    <button @click="showCartModal = false"
                        class="block w-full py-4 bg-gray-50 text-gray-600 rounded-xl font-bold hover:bg-gray-100 transition-all">
                        Tìm thêm khóa học khác
                    </button>
                </div>
            </div>

            {{-- Nút tắt (X) --}}
            <button @click="showCartModal = false"
                class="absolute top-4 right-4 text-gray-400 hover:text-gray-900 transition w-8 h-8 flex items-center justify-center bg-white rounded-full shadow-sm">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
    </div>
</div>
