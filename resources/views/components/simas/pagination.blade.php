@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Navigasi Halaman" class="flex flex-col sm:flex-row items-center justify-between gap-3 pt-2">
        <div class="text-[12px] text-gray-500 tabular-nums">
            Menampilkan <span class="font-semibold text-gray-800">{{ $paginator->firstItem() ?? 0 }}</span>–<span class="font-semibold text-gray-800">{{ $paginator->lastItem() ?? 0 }}</span> dari <span class="font-semibold text-gray-800">{{ $paginator->total() }}</span> data
        </div>

        <div class="inline-flex items-center gap-1.5">
            {{-- Previous Page Link --}}
            @if ($paginator->onFirstPage())
                <span aria-disabled="true" class="inline-flex h-8 w-8 items-center justify-center rounded-full border border-gray-100 bg-[#F8F9FB] text-gray-300 cursor-not-allowed">
                    <x-simas.icon name="chevron-left" class="w-4 h-4" />
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="Sebelumnya" class="inline-flex h-8 w-8 items-center justify-center rounded-full border border-gray-200 bg-white text-gray-700 hover:bg-gray-50 transition">
                    <x-simas.icon name="chevron-left" class="w-4 h-4" />
                </a>
            @endif

            {{-- Pagination Elements --}}
            @foreach ($elements as $element)
                @if (is_string($element))
                    <span class="inline-flex h-8 min-w-8 items-center justify-center px-2 text-[12px] text-gray-400">{{ $element }}</span>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span aria-current="page" class="inline-flex h-8 min-w-8 items-center justify-center rounded-full bg-[#1A1A1A] px-3 text-[12px] font-semibold text-white shadow-sm tabular-nums">{{ $page }}</span>
                        @else
                            <a href="{{ $url }}" class="inline-flex h-8 min-w-8 items-center justify-center rounded-full border border-gray-200 bg-white px-3 text-[12px] font-medium text-gray-700 hover:bg-gray-50 transition tabular-nums">{{ $page }}</a>
                        @endif
                    @endforeach
                @endif
            @endforeach

            {{-- Next Page Link --}}
            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="Berikutnya" class="inline-flex h-8 w-8 items-center justify-center rounded-full border border-gray-200 bg-white text-gray-700 hover:bg-gray-50 transition">
                    <x-simas.icon name="chevron-right" class="w-4 h-4" />
                </a>
            @else
                <span aria-disabled="true" class="inline-flex h-8 w-8 items-center justify-center rounded-full border border-gray-100 bg-[#F8F9FB] text-gray-300 cursor-not-allowed">
                    <x-simas.icon name="chevron-right" class="w-4 h-4" />
                </span>
            @endif
        </div>
    </nav>
@endif

