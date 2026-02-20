<nav class="hidden md:flex flex-1 justify-center px-4 space-x-8">
    @if (isset($globalData['menus']['desktop']) && $globalData['menus']['desktop'])
        @foreach ($globalData['menus']['desktop']->items as $item)
            @php
                $url = $item->type === 'system' ? (Route::has($item->route_name) ? url($item->params) : $item->params) : $item->params;
                $isActive =
                    $item->type === 'system' ? request()->routeIs($item->route_name) : request()->fullUrlIs($url);
            @endphp
            <a href="{{ $url }}" target="{{ $item->target ?? '_self' }}"
                class="{{ $isActive ? 'text-blue-600' : 'text-gray-600' }} hover:text-blue-600 font-bold transition">
                {{ $item->name }}
            </a>
        @endforeach
    @else
        <a href="/" class="text-gray-600 font-bold">Trang chủ</a>
    @endif
</nav>
