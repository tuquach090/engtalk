    <div class="text-center">
        <div class="mb-4">
            <span class="inline-block px-3 py-1 rounded-full bg-blue-50 text-blue-700 text-sm font-bold">
                <i class="fa-solid fa-building-columns mr-1"></i> Chuyển khoản ngân hàng
            </span>
        </div>

        <div class="flex justify-center mb-6">
            <div class="p-2 border rounded-xl shadow-sm bg-white">
                <img src="{{ $qrUrl }}" alt="QR Code" class="w-64 h-64 object-contain">
            </div>
        </div>

        <div class="space-y-3 text-left bg-gray-50 p-4 rounded-xl text-sm">
            <div class="flex justify-between">
                <span class="text-gray-500">Ngân hàng:</span>
                <span class="font-bold text-gray-900">{{ $bankCode }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-500">Số tài khoản:</span>
                <span class="font-bold text-gray-900">{{ $bankAccount }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-500">Chủ tài khoản:</span>
                <span class="font-bold text-gray-900">{{ $bankAccountName }}</span>
            </div>
            <div class="flex justify-between items-center">
                <span class="text-gray-500">Nội dung CK:</span>
                <span class="font-bold text-red-600 bg-red-50 px-2 py-0.5 rounded border border-red-100 select-all">
                    {{ $content }}
                </span>
            </div>
        </div>

        <div class="mt-6">

            <form action="{{ route('payment.callback') }}" method="POST">
                @csrf
                <input type="hidden" name="payment_method" value="{{ $payment_method }}">
                <input type="hidden" name="order_code" value="{{ $order->order_code }}">
                <input type="hidden" name="payment" value="true">
                <button type="submit"
                    class="block w-full py-3 bg-gray-900 text-white rounded-xl font-bold hover:bg-black transition shadow-lg shadow-gray-300">
                    <i class="fa-solid fa-check mr-2"></i> Tôi đã chuyển khoản
                </button>
            </form>


            @if ($errors->any())
                <div class="rounded-xl bg-red-50 p-4 border border-red-100 animate-fade-in-up mt-2">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <i class="fa-solid fa-circle-exclamation text-red-500 mt-0.5"></i>
                        </div>
                        <div class="ml-3">
                            <h3 class="text-sm font-bold text-red-800">
                                Giao dịch chưa thành công
                            </h3>
                            @foreach ($errors->all() as $error)
                                <div class="mt-1 text-sm text-red-700">
                                    {{ $error }}
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
