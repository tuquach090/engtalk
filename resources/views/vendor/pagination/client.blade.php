@if ($paginator->hasPages())
    <div class="flex justify-center items-center gap-2 aos-init aos-animate" data-aos="fade-up">

        {{-- Nút Previous (<) --}}
        @if ($paginator->onFirstPage())
            {{-- Nếu đang ở trang 1 thì disable (xám mờ, không click được) --}}
            <span
                class="w-12 h-12 flex items-center justify-center rounded-xl border-2 border-gray-100 text-gray-300 cursor-not-allowed">
                <i class="fa-solid fa-chevron-left"></i>
            </span>
        @else
            {{-- Nút Previous hoạt động --}}
            <a href="{{ $paginator->previousPageUrl() }}"
                class="w-12 h-12 flex items-center justify-center rounded-xl border-2 border-gray-100 text-gray-400 hover:border-blue-500 hover:text-blue-500 transition">
                <i class="fa-solid fa-chevron-left"></i>
            </a>
        @endif

        {{-- Các số trang --}}
        @foreach ($elements as $element)

            {{-- Trường hợp là mảng các trang --}}
            @if (is_array($element))
                @php
                    $currentPage = $paginator->currentPage();
                    $lastPage = $paginator->lastPage();
                    $displayPages = [];

                    foreach ($element as $page => $url) {
                        if ($page == 1 || $page == $lastPage) {
                            $displayPages[$page] = $url;
                            continue;
                        }
                        if ($currentPage <= 4) {
                            if ($page >= 2 && $page <= 4) {
                                $displayPages[$page] = $url;
                            }
                        } elseif ($currentPage >= $lastPage - 3) {
                            if ($page >= $lastPage - 3 && $page <= $lastPage - 1) {
                                $displayPages[$page] = $url;
                            }
                        } else {
                            if ($page == $currentPage || $page == $currentPage - 1 || $page == $currentPage + 1) {
                                $displayPages[$page] = $url;
                            }
                        }
                    }
                @endphp
                @foreach ($displayPages as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <span
                            class="w-12 h-12 flex items-center justify-center rounded-xl bg-blue-600 text-white font-bold shadow-lg shadow-blue-100 cursor-default">
                            {{ $page }}
                        </span>
                    @else
                        <a href="{{ $url }}"
                            class="w-12 h-12 flex items-center justify-center rounded-xl border-2 border-gray-100 text-gray-600 font-bold hover:border-blue-500 hover:text-blue-500 transition">
                            {{ $page }}
                        </a>
                    @endif
                @endforeach
            @endif
        @endforeach

        {{-- Nút Next (>) --}}
        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}"
                class="w-12 h-12 flex items-center justify-center rounded-xl border-2 border-gray-100 text-gray-400 hover:border-blue-500 hover:text-blue-500 transition">
                <i class="fa-solid fa-chevron-right"></i>
            </a>
        @else
            {{-- Nếu ở trang cuối thì disable --}}
            <span
                class="w-12 h-12 flex items-center justify-center rounded-xl border-2 border-gray-100 text-gray-300 cursor-not-allowed">
                <i class="fa-solid fa-chevron-right"></i>
            </span>
        @endif
    </div>
@endif
