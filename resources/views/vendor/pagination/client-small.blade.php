@if ($paginator->hasPages())
    @php
        $edgeCount = 1;
        $neighborCount = 1;
        $totalPages = $paginator->lastPage();
        $currentPage = $paginator->currentPage();
        $pagesToShow = [];

        for ($i = 1; $i <= min($edgeCount, $totalPages); $i++) {
            $pagesToShow[] = $i;
        }

        for ($i = max(1, $totalPages - $edgeCount + 1); $i <= $totalPages; $i++) {
            $pagesToShow[] = $i;
        }
        for ($i = max(1, $currentPage - $neighborCount); $i <= min($totalPages, $currentPage + $neighborCount); $i++) {
            $pagesToShow[] = $i;
        }

        $pagesToShow = array_unique($pagesToShow);
        sort($pagesToShow);

        $previousPage = 0;
    @endphp

    <div class="flex items-center justify-center gap-1 mt-4">

        {{-- Nút Previous --}}
        @if ($paginator->onFirstPage())
            <span
                class="w-8 h-8 flex items-center justify-center rounded-lg border-2 border-gray-100 text-gray-300 cursor-not-allowed">
                <i class="fa-solid fa-chevron-left text-xs"></i>
            </span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}"
                class="w-8 h-8 flex items-center justify-center rounded-lg border border-gray-200 bg-white text-gray-600 hover:bg-gray-50 transition">
                <i class="fa-solid fa-chevron-left text-xs"></i>
            </a>
        @endif

        {{-- VÒNG LẶP HIỂN THỊ CÁC TRANG ĐÃ TÍNH TOÁN --}}
        @foreach ($pagesToShow as $page)
            {{-- Kiểm tra xem có cần chèn dấu "..." không --}}
            @if ($previousPage > 0 && $page > $previousPage + 1)
                <span class="w-8 h-8 flex items-center justify-center text-gray-400 text-xs font-bold">...</span>
            @endif

            {{-- Hiển thị nút số trang --}}
            @if ($page == $currentPage)
                <span
                    class="w-8 h-8 flex items-center justify-center rounded-lg border border-blue-600 bg-blue-600 text-white text-xs font-bold shadow-sm">
                    {{ $page }}
                </span>
            @else
                <a href="{{ $paginator->url($page) }}"
                    class="w-8 h-8 flex items-center justify-center rounded-lg border border-gray-200 bg-white text-gray-600 text-xs font-bold hover:bg-gray-50 transition flex">
                    {{ $page }}
                </a>
            @endif

            @php $previousPage = $page; @endphp
        @endforeach

        {{-- Nút Next --}}
        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}"
                class="w-8 h-8 flex items-center justify-center rounded-lg border border-gray-200 bg-white text-gray-600 text-xs font-bold hover:bg-gray-50 transition">
                <i class="fa-solid fa-chevron-right"></i>
            </a>
        @else
            <span
                class="w-8 h-8 flex items-center justify-center rounded-lg border-2 border-gray-100 text-gray-300 cursor-not-allowed">
                <i class="fa-solid fa-chevron-right"></i>
            </span>
        @endif
    </div>
@endif
