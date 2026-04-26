<div class="flex flex-col h-full bg-white relative">

    <!-- Header Chat -->
    <div class="px-4 py-3 border-b border-gray-100 flex items-center justify-between bg-gray-50 shrink-0">
        <div class="flex items-center gap-3">
            <div class="relative">
                <img src="{{ $partner->avatar_url }}" alt="{{ $partner->name }}"
                    class="w-10 h-10 rounded-full object-cover ring-2 ring-white">
                <span class="absolute bottom-0 right-0 w-3 h-3 bg-green-500 border-2 border-white rounded-full"></span>
            </div>
            <div>
                <h3 class="font-bold text-gray-800 text-sm">{{ $partner->name }}</h3>
                <p class="text-xs text-green-600 font-medium">Đang trong phòng</p>
            </div>
        </div>
        <!-- Nút đóng (Gọi sự kiện cho AlpineJS bên ngoài) -->
        <button @click="chatOpen = false"
            class="w-8 h-8 flex items-center justify-center rounded-full hover:bg-gray-200 text-gray-500 transition-colors">
            <i class="fa-solid fa-xmark"></i>
        </button>
    </div>

    <!-- Khung tin nhắn -->
    <div class="flex-1 overflow-y-auto p-4 space-y-4 bg-gray-50/50 custom-scroll relative" id="chat-messages-container"
        x-init="// Cuộn xuống khi mở chat
        $watch('chatOpen', value => {
            if (value) {
                setTimeout(() => {
                    $el.scrollTop = $el.scrollHeight;
                }, 100);
            }
        });" x-on:message-sent.window="$el.scrollTop = $el.scrollHeight"
        x-on:message-received.window="setTimeout(() => { $el.scrollTop = $el.scrollHeight; }, 100)">

        @if (empty($messages))
            <div class="h-full flex flex-col items-center justify-center text-center opacity-50">
                <i class="fa-regular fa-comments text-4xl mb-3 text-gray-400"></i>
                <p class="text-sm text-gray-500">Chưa có tin nhắn nào.<br>Hãy là người mở lời!</p>
            </div>
        @endif

        @php $currentDate = null; @endphp

        @foreach ($messages as $msg)
            <!-- Hiển thị Dấu Mốc Thời Gian -->
            @if ($currentDate !== $msg['display_date'])
                <div class="flex justify-center my-4">
                    <span class="px-3 py-1 bg-gray-200 text-gray-600 text-xs font-semibold rounded-full shadow-sm">
                        {{ $msg['display_date'] }}
                    </span>
                </div>
                @php $currentDate = $msg['display_date']; @endphp
            @endif

            <div class="flex flex-col {{ $msg['sender_id'] == $me->id ? 'items-end' : 'items-start' }}">
                <div
                    class="max-w-[85%] rounded-2xl px-4 py-2.5 shadow-sm text-sm {{ $msg['sender_id'] == $me->id ? 'bg-indigo-600 text-white rounded-br-none' : 'bg-white border border-gray-100 text-gray-800 rounded-bl-none' }}">
                    {{ $msg['message'] }}
                </div>
                <span class="text-[10px] text-gray-400 mt-1 px-1 font-medium">{{ $msg['time'] }}</span>
            </div>
        @endforeach
    </div>

    <!-- Thanh soạn tin -->
    <div class="p-3 bg-white border-t border-gray-100 shrink-0">
        <form wire:submit="sendMessage" class="flex items-center gap-2">
            <input type="text" wire:model="newMessage" placeholder="Nhập tin nhắn..."
                class="flex-1 border border-gray-200 bg-gray-50 text-sm rounded-full px-4 py-2.5 focus:outline-none focus:ring-2 text-black focus:ring-indigo-500 focus:border-indigo-500 transition-shadow">
            <button type="submit"
                class="w-10 h-10 flex items-center justify-center bg-indigo-600 hover:bg-indigo-700 text-white rounded-full shadow-md transition-transform active:scale-95 disabled:opacity-50"
                wire:loading.attr="disabled">
                <i class="fa-solid fa-paper-plane" wire:loading.remove wire:target="sendMessage"></i>
                <i class="fa-solid fa-circle-notch fa-spin" wire:loading wire:target="sendMessage"></i>
            </button>
        </form>
    </div>
</div>
