<div class="h-full w-full">
    <style>
        /* Tùy chỉnh thanh cuộn */
        .scrollbar-custom::-webkit-scrollbar {
            width: 6px;
        }

        .scrollbar-custom::-webkit-scrollbar-thumb {
            background-color: #cbd5e1;
            border-radius: 10px;
        }

        .scrollbar-custom::-webkit-scrollbar-track {
            background-color: transparent;
        }
    </style>

    <div class="flex h-full w-full bg-white overflow-hidden">

        <!-- Sidebar -->
        <div
            class="w-full md:w-1/3 lg:w-1/4 bg-white border-r border-gray-200 flex flex-col h-full {{ $activeChat ? 'hidden md:flex' : 'flex' }}">

            <div class="p-4 border-b border-gray-100 flex justify-between items-center bg-gray-50">
                <h2 class="text-xl font-bold text-gray-800">Chats</h2>
                {{-- <div class="flex gap-2">
                    <button class="p-2 text-gray-500 hover:bg-gray-200 rounded-full">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                    </button>
                </div> --}}
            </div>

            <div class="px-4 py-2">
                <div class="relative">
                    <input type="text" wire:model.live.debounce.300ms="search" placeholder="Tìm kiếm người dùng..."
                        class="w-full bg-gray-100 text-gray-700 border-none rounded-full pl-10 pr-4 py-2 focus:ring-2 focus:ring-indigo-500 text-base md:text-sm">
                    <svg class="w-5 h-5 text-gray-400 absolute left-3 top-2.5" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                </div>
            </div>

            <div class="flex-1 overflow-y-auto scrollbar-custom pb-4">
                @php
                    $roleLabels = [
                        'admin' => 'Quản trị viên',
                        'teacher' => 'Giáo viên',
                        'student' => 'Học viên',
                    ];
                @endphp

                @forelse ($contacts as $type => $groupContacts)
                    @if (count($groupContacts) > 0)
                        <div
                            class="sticky top-0 z-10 bg-gray-100/90 backdrop-blur-sm px-4 py-2 border-y border-gray-200">
                            <h3 class="text-xs font-bold text-gray-500 uppercase tracking-wider">
                                {{ $roleLabels[$type] ?? $type }}
                            </h3>
                        </div>
                        <ul>
                            @foreach ($groupContacts as $user)
                                <li wire:click="selectContact({{ $user['id'] }})"
                                    class="px-4 py-3 cursor-pointer transition hover:bg-indigo-50 flex items-center gap-3 {{ $activeChat && $activeChat['id'] == $user['id'] ? 'bg-indigo-50 border-r-4 border-indigo-600' : '' }}">

                                    <div class="relative flex-shrink-0">
                                        <img src="{{ $user['avatar'] }}" class="w-12 h-12 rounded-full object-cover">
                                        @if ($user['online'])
                                            <span
                                                class="absolute bottom-0 right-0 w-3 h-3 bg-green-500 border-2 border-white rounded-full"></span>
                                        @endif
                                    </div>

                                    <div class="flex-1 min-w-0">
                                        <div class="flex justify-between items-baseline mb-1">
                                            <h3
                                                class="font-semibold text-gray-800 truncate {{ $user['unread'] > 0 ? 'font-bold' : '' }}">
                                                {{ $user['name'] }}
                                            </h3>
                                            <span
                                                class="text-xs {{ $user['unread'] > 0 ? 'text-indigo-600 font-bold' : 'text-gray-400' }}">
                                                {{ $user['lastTime'] }}
                                            </span>
                                        </div>
                                        <div class="flex justify-between items-center">
                                            <p
                                                class="text-sm truncate w-32 {{ $user['unread'] > 0 ? 'text-gray-900 font-bold' : 'text-gray-500' }}">
                                                {{ $user['lastMessage'] }}
                                            </p>
                                            @if ($user['unread'] > 0)
                                                <span
                                                    class="bg-indigo-600 text-white text-[10px] font-bold px-2 py-0.5 rounded-full shadow-sm animate-pulse">
                                                    {{ $user['unread'] }}
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                @empty
                    <div class="p-6 flex flex-col items-center justify-center text-gray-400">
                        <svg class="w-12 h-12 mb-3 text-gray-300" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z">
                            </path>
                        </svg>
                        <p class="text-sm">Không tìm thấy người liên hệ nào.</p>
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Chat Area -->
        <div
            class="flex-1 flex flex-col h-full bg-gray-50 relative {{ !$activeChat ? 'hidden md:flex' : 'flex w-full' }}">

            @if (!$activeChat)
                <div class="hidden md:flex flex-col items-center justify-center h-full text-center p-6">
                    <div class="w-32 h-32 bg-indigo-100 rounded-full flex items-center justify-center mb-4">
                        <svg class="w-16 h-16 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z">
                            </path>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-800">Welcome to One2Eng Chat</h3>
                    <p class="text-gray-500 mt-2">Chọn một giáo viên hoặc bạn học để bắt đầu trò chuyện.</p>
                </div>
            @else
                <div class="flex flex-col flex-1 min-h-0 w-full h-full">
                    <!-- Header -->
                    <div
                        class="h-16 px-4 bg-white border-b border-gray-200 flex items-center justify-between shadow-sm z-10">
                        <div class="flex items-center gap-3">
                            <button wire:click="$set('activeChat', null)"
                                class="md:hidden p-2 -ml-2 text-gray-600 hover:bg-gray-100 rounded-full">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 19l-7-7 7-7"></path>
                                </svg>
                            </button>

                            <img src="{{ $activeChat['avatar'] }}"
                                class="w-10 h-10 flex-shrink-0 rounded-full object-cover">
                            <div>
                                <h3 class="font-bold text-gray-800 leading-tight">{{ $activeChat['name'] }}</h3>
                                <p class="text-xs text-gray-500 flex items-center gap-1">
                                    {{-- Tạm thời ẩn status online để làm sau --}}
                                </p>
                            </div>
                        </div>

                        <div class="flex items-center gap-2 text-indigo-600">
                            <button class="p-2 hover:bg-indigo-50 rounded-full hidden sm:block" title="Info">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <!-- Messages Container -->
                    <div class="flex-1 overflow-y-auto p-4 space-y-4 scrollbar-custom bg-[#f0f2f5]"
                        id="messagesContainer">

                        @if ($hasMoreMessages)
                            <div class="flex justify-center py-2">
                                <button wire:click="loadMore" wire:loading.attr="disabled"
                                    class="text-xs font-semibold text-indigo-600 bg-indigo-50 hover:bg-indigo-100 px-4 py-2 rounded-full transition shadow-sm border border-indigo-100 disabled:opacity-50">
                                    <span wire:loading.remove wire:target="loadMore">Xem tin nhắn cũ hơn</span>
                                    <span wire:loading wire:target="loadMore">Đang tải...</span>
                                </button>
                            </div>
                        @else
                            <div class="flex justify-center">
                                <span class="text-xs text-gray-500 bg-gray-200 px-3 py-1 rounded-full">Bắt đầu lịch sử
                                    trò chuyện</span>
                            </div>
                        @endif

                        @php $previousDate = null; @endphp
                        @foreach ($messages as $msg)
                            @if ($previousDate !== $msg['date'])
                                <div class="flex justify-center my-4">
                                    <span class="text-xs font-semibold text-gray-500 bg-gray-200/70 border border-gray-300 px-3 py-1 rounded-full shadow-sm">
                                        {{ $msg['displayDate'] }}
                                    </span>
                                </div>
                                @php $previousDate = $msg['date']; @endphp
                            @endif

                            <div class="flex flex-col {{ $msg['isMe'] ? 'items-end' : 'items-start' }}">
                                <div
                                    class="flex items-end gap-2 max-w-[80%] md:max-w-[70%] {{ $msg['isMe'] ? 'flex-row-reverse' : 'flex-row' }}">
                                    @if (!$msg['isMe'])
                                        <img src="{{ $activeChat['avatar'] }}"
                                            class="w-8 h-8 flex-shrink-0 rounded-full object-cover mb-1">
                                    @endif

                                    <div
                                        class="px-4 py-2 shadow-sm text-sm break-words relative group {{ $msg['isMe'] ? 'bg-indigo-600 text-white rounded-2xl rounded-tr-sm' : 'bg-white text-gray-800 rounded-2xl rounded-tl-sm border border-gray-100' }}">
                                        <p>{{ $msg['text'] }}</p>
                                        <span
                                            class="text-[10px] mt-1 block opacity-70 {{ $msg['isMe'] ? 'text-indigo-200 text-right' : 'text-gray-400' }}">
                                            {{ $msg['time'] }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        @endforeach

                        <!-- Typing Indicator Bị Trùng Chỗ Này Sẽ Xoá -->

                    </div>

                    <!-- Input Area -->
                    <div class="p-3 bg-white border-t border-gray-200">
                        <form wire:submit.prevent="sendMessage" class="flex items-end gap-2">
                            <div
                                class="flex-1 bg-gray-100 rounded-2xl flex items-center px-4 py-2 border border-transparent focus-within:border-indigo-500 focus-within:bg-white transition">
                                <input type="text" wire:model="newMessage" placeholder="Nhập tin nhắn..."
                                    id="chatInput"
                                    class="w-full bg-transparent border-none focus:ring-0 text-base md:text-sm py-1 max-h-20 outline-none">
                            </div>

                            <button type="submit"
                                class="p-3 rounded-full shadow-md transition flex-shrink-0 bg-indigo-600 hover:bg-indigo-700 text-white cursor-pointer">
                                <svg class="w-5 h-5 transform rotate-90" fill="currentColor" viewBox="0 0 20 20">
                                    <path
                                        d="M10.894 2.553a1 1 0 00-1.788 0l-7 14a1 1 0 001.169 1.409l5-1.429A1 1 0 009 15.571V11a1 1 0 112 0v4.571a1 1 0 00.725.962l5 1.428a1 1 0 001.17-1.408l-7-14z">
                                    </path>
                                </svg>
                            </button>
                        </form>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>

@script
    <script>
        // Cập nhật Title theo tin nhắn chưa đọc
        $wire.watch('totalUnread', (value) => {
            if (!window.titleInterval) {
                document.title = (value > 0 ? '(' + value + ') ' : '') + 'One2Eng Chat';
            }
        });

        // Hiện thông báo tên người gửi nếu đang ở tab khác
        window.titleInterval = null;
        $wire.on('new-message-received', (event) => {
            if (document.visibilityState === 'hidden') {
                if (window.titleInterval) clearInterval(window.titleInterval);

                const count = $wire.get('totalUnread');
                const standardTitle = (count > 0 ? '(' + count + ') ' : '') + 'One2Eng Chat';
                const notifyTitle = event.senderName + ' vừa gửi tin nhắn...';

                let isNotify = true;
                document.title = notifyTitle;

                window.titleInterval = setInterval(() => {
                    isNotify = !isNotify;
                    document.title = isNotify ? notifyTitle : standardTitle;
                }, 1000);

                // Dừng nháy sau 10 giây
                setTimeout(() => {
                    if (window.titleInterval) {
                        clearInterval(window.titleInterval);
                        window.titleInterval = null;
                        const finalCount = $wire.get('totalUnread');
                        document.title = (finalCount > 0 ? '(' + finalCount + ') ' : '') + 'One2Eng Chat';
                    }
                }, 10000);
            }
        });

        // Dừng nháy khi quay lại tab
        document.addEventListener('visibilitychange', () => {
            if (document.visibilityState === 'visible' && window.titleInterval) {
                clearInterval(window.titleInterval);
                window.titleInterval = null;
                const count = $wire.get('totalUnread');
                document.title = (count > 0 ? '(' + count + ') ' : '') + 'One2Eng Chat';
            }
        });

        // Xử lý cuộn tin nhắn
        Livewire.hook('commit', ({
            component,
            commit,
            respond,
            succeed,
            fail
        }) => {
            // Lưu lại chiều cao cũ TRƯỚC khi DOM cập nhật
            const containerBefore = document.getElementById('messagesContainer');
            let oldScrollHeight = 0;
            if (containerBefore) {
                oldScrollHeight = containerBefore.scrollHeight;
            }

            succeed(({
                snapshot,
                effect
            }) => {
                // Đợi Livewire cập nhật HTML xong
                setTimeout(() => {
                    const container = document.getElementById('messagesContainer');
                    if (!container) return;

                    const loadedCount = $wire.get('loadedCount');
                    const perPage = $wire.get('perPage');

                    // logic xác định có phải đang 'Xem thêm' không
                    const isLoadMore = (container.scrollHeight > oldScrollHeight) && (loadedCount >
                        perPage) && (oldScrollHeight > 0);

                    if (isLoadMore) {
                        // Giữ vị trí đang đọc khi tải thêm tin nhắn cũ
                        container.scrollTop = container.scrollHeight - oldScrollHeight;
                    } else {
                        // Mặc định cuộn xuống cuối (khi mới chọn người chat, gửi tin hoặc nhận tin mới)
                        container.scrollTop = container.scrollHeight;
                    }
                }, 100);
            });
        });
    </script>
@endscript
