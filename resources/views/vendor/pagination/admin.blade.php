@if ($paginator->hasPages())
    <nav role="navigation" aria-label="{{ __('Pagination Navigation') }}"
        class="flex items-center justify-between w-full p-4 md:p-6 border-t border-gray-50 bg-gray-50/10">

        <div class=" flex-1 flex items-center justify-center">
            <div class="flex gap-2">
                {{-- Previous Page Link --}}
                @if ($paginator->onFirstPage())
                    <button disabled
                        class="px-3 py-1 rounded-lg bg-gray-100 text-gray-400 text-xs font-bold cursor-not-allowed">Prev</button>
                @else
                    <a href="{{ $paginator->previousPageUrl() }}"
                        class="px-3 py-1 rounded-lg bg-gray-100 text-gray-500 text-xs font-bold hover:bg-gray-200 transition">Prev</a>
                @endif

                {{-- Pagination Elements --}}
                @foreach ($elements as $index => $element)
                    {{-- "Three Dots" Separator --}}
                    {{-- @if (is_string($element))
                        <span class="pagination-dots px-3 py-1 rounded-lg text-gray-500 text-xs font-bold">...</span>
                    @endif --}}

                    {{-- Array Of Links --}}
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
                                    if (
                                        $page == $currentPage ||
                                        $page == $currentPage - 1 ||
                                        $page == $currentPage + 1
                                    ) {
                                        $displayPages[$page] = $url;
                                    }
                                }
                            }
                        @endphp

                        @foreach ($displayPages as $page => $url)
                            @if ($page == $paginator->currentPage())
                                <button
                                    class="px-3 py-1 rounded-lg bg-blue-600 text-white text-xs font-bold shadow-md cursor-default">{{ $page }}</button>
                            @else
                                <a href="{{ $url }}"
                                    class="px-3 py-1 rounded-lg hover:bg-gray-100 text-gray-600 text-xs font-bold transition">{{ $page }}</a>
                            @endif
                        @endforeach
                    @endif
                @endforeach

                {{-- Next Page Link --}}
                @if ($paginator->hasMorePages())
                    <a href="{{ $paginator->nextPageUrl() }}"
                        class="px-3 py-1 rounded-lg bg-gray-100 text-gray-500 text-xs font-bold hover:bg-gray-200 transition">Next</a>
                @else
                    <button disabled
                        class="px-3 py-1 rounded-lg bg-gray-100 text-gray-400 text-xs font-bold cursor-not-allowed">Next</button>
                @endif
            </div>
        </div>
    </nav>
@endif
