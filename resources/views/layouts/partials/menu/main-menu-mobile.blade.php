<div class="p-6">
    <p class="text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] mb-4">Khám phá EngTalk</p>
    <nav class="flex flex-col gap-2">

        @if (isset($globalData['menus']['mobile']) && $globalData['menus']['mobile'])
            @foreach ($globalData['menus']['mobile']->items as $item)
                @php
                    $url =
                        $item->type === 'system'
                            ? (Route::has($item->route_name)
                                ? url($item->params)
                                : $item->params)
                            : $item->params;
                @endphp
                <a href="{{ $url }}" target="{{ $item->target ?? '_self' }}"
                    class="flex items-center justify-between p-4 bg-gray-50 rounded-2xl font-bold text-gray-700 active:bg-blue-600 active:text-white transition">
                    <span>{{ $item->name }}</span>
                    <i class="fa-solid fa-chevron-right text-[10px] opacity-30"></i>
                </a>
            @endforeach
        @else
            <a href="{{ route('home') }}"
                class="flex items-center justify-between p-4 bg-gray-50 rounded-2xl font-bold text-gray-700 active:bg-blue-600 active:text-white transition">
                <span>Trang chủ</span>
                <i class="fa-solid fa-chevron-right text-[10px] opacity-30"></i>
            </a>
        @endif
    </nav>
</div>
