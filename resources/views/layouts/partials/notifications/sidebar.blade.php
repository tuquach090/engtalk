@php
    $user = Auth::guard('teacher')->user() ?? Auth::guard('web')->user();
    $unreadCount = $user ? $user->unreadNotifications()->count() : 0;
    $notifications = $user ? $user->notification_preview : collect();
@endphp

{{-- NOTIFICATION SIDEBAR (OFF-CANVAS) --}}
<div id="notification-sidebar" class="relative z-[80]" x-show="notifyOpen" style="display: none;">
    {{-- Backdrop --}}
    <div x-show="notifyOpen" x-transition:enter="ease-in-out duration-500" x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100" x-transition:leave="ease-in-out duration-500"
        x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
        class="fixed inset-0 bg-gray-900/60 backdrop-blur-sm transition-opacity" @click="notifyOpen = false">
    </div>

    <div class="fixed inset-0 overflow-hidden">
        <div class="absolute inset-0 overflow-hidden">
            <div class="pointer-events-none fixed inset-y-0 right-0 flex max-w-full pl-0 sm:pl-10">

                {{-- Panel chính --}}
                <div x-show="notifyOpen"
                    x-transition:enter="transform transition ease-in-out duration-500 sm:duration-700"
                    x-transition:enter-start="translate-x-full" x-transition:enter-end="translate-x-0"
                    x-transition:leave="transform transition ease-in-out duration-500 sm:duration-700"
                    x-transition:leave-start="translate-x-0" x-transition:leave-end="translate-x-full"
                    class="pointer-events-auto w-screen max-w-full sm:max-w-md">

                    <div class="flex h-full flex-col bg-white shadow-2xl">

                        {{-- Header --}}
                        <div class="flex items-center justify-between px-5 py-5 bg-white border-b border-gray-100">
                            <h2 class="text-lg font-bold text-gray-900 flex items-center gap-2">
                                <div class="w-9 h-9 bg-blue-600 rounded-xl flex items-center justify-center">
                                    <i class="fa-solid fa-bell text-white text-sm"></i>
                                </div>
                                Thông báo
                                @if ($unreadCount > 0)
                                    <span class="bg-red-100 text-red-600 text-xs font-bold px-2 py-0.5 rounded-full">
                                        {{ $unreadCount }} chưa đọc
                                    </span>
                                @endif
                            </h2>
                            <button type="button" @click="notifyOpen = false"
                                class="p-2 text-gray-400 hover:text-gray-600 hover:bg-gray-100 rounded-xl transition">
                                <i class="fa-solid fa-xmark text-xl"></i>
                            </button>
                        </div>

                        {{-- Body: Danh sách thông báo --}}
                        <div class="flex-1 overflow-y-auto">
                            @if ($notifications->count() > 0)
                                <div class="divide-y divide-gray-50">
                                    @foreach ($notifications as $notif)
                                        <a href="{{ route('notifications.read', $notif->id) }}"
                                            class="w-full text-left flex gap-4 px-5 py-4 hover:bg-blue-50/50 transition group">

                                            {{-- Icon --}}
                                            <div class="flex-shrink-0 mt-0.5">
                                                <div
                                                    class="w-10 h-10 rounded-2xl bg-blue-100 {{ $notif->data['color'] ?? 'text-blue-600' }} flex items-center justify-center text-sm group-hover:scale-110 transition">
                                                    <i class="{{ $notif->data['icon'] ?? 'fa-solid fa-bell' }}"></i>
                                                </div>
                                            </div>

                                            {{-- Nội dung --}}
                                            <div class="flex-1 min-w-0">
                                                <div class="flex items-start justify-between gap-2">
                                                    <p class="text-sm font-bold text-gray-900 leading-tight">
                                                        {{ $notif->data['title'] ?? 'Thông báo' }}
                                                    </p>
                                                    @if (!$notif->read_at)
                                                        <span
                                                            class="flex-shrink-0 w-2 h-2 bg-blue-500 rounded-full mt-1.5"></span>
                                                    @endif
                                                </div>
                                                <p class="text-sm text-gray-600 mt-1 leading-snug">
                                                    {{ $notif->data['message'] ?? '' }}
                                                </p>
                                                <p class="text-xs text-gray-400 mt-1.5 flex items-center gap-1">
                                                    <i class="fa-regular fa-clock"></i>
                                                    {{ $notif->created_at->diffForHumans() }}
                                                </p>
                                            </div>
                                        </a>
                                    @endforeach
                                </div>
                            @else
                                {{-- Empty State --}}
                                <div
                                    class="h-full flex flex-col items-center justify-center text-center space-y-4 opacity-70 py-20">
                                    <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center">
                                        <i class="fa-regular fa-bell-slash text-3xl text-gray-400"></i>
                                    </div>
                                    <div>
                                        <p class="text-base font-bold text-gray-900">Chưa có thông báo</p>
                                        <p class="text-sm text-gray-500 mt-1">Các thông báo mới sẽ hiện tại đây!</p>
                                    </div>
                                </div>
                            @endif
                        </div>

                        {{-- Footer --}}
                        @if ($unreadCount > 0)
                            <div class="border-t border-gray-100 px-5 py-4 bg-gray-50">
                                <form action="{{ route('notifications.read-all') }}" method="POST">
                                    @csrf
                                    <button type="submit"
                                        class="w-full flex items-center justify-center gap-2 py-3 rounded-xl border-2 border-blue-600 text-blue-600 font-bold text-sm hover:bg-blue-600 hover:text-white transition-all active:scale-95">
                                        <i class="fa-solid fa-check-double"></i>
                                        Đánh dấu tất cả đã đọc
                                    </button>
                                </form>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
