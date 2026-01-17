@if ($paginator->hasPages())
    <nav class="flex items-center justify-center gap-2" role="navigation">
        {{-- Previous --}}
        @if ($paginator->onFirstPage())
            <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl border border-gray-200 text-gray-400">
                ‹
            </span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}"
               class="inline-flex h-10 w-10 items-center justify-center rounded-xl border border-gray-200 bg-white text-gray-700 hover:bg-gray-50">
                ‹
            </a>
        @endif

        {{-- Pages --}}
        @foreach ($elements as $element)
            {{-- Dots --}}
            @if (is_string($element))
                <span class="inline-flex h-10 min-w-[40px] items-center justify-center rounded-xl border border-gray-200 px-3 text-gray-500">
                    {{ $element }}
                </span>
            @endif

            {{-- Links --}}
            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <span class="inline-flex h-10 min-w-[40px] items-center justify-center rounded-xl bg-gray-900 px-3 text-sm font-semibold text-white">
                            {{ $page }}
                        </span>
                    @else
                        <a href="{{ $url }}"
                           class="inline-flex h-10 min-w-[40px] items-center justify-center rounded-xl border border-gray-200 bg-white px-3 text-sm text-gray-700 hover:bg-gray-50">
                            {{ $page }}
                        </a>
                    @endif
                @endforeach
            @endif
        @endforeach

        {{-- Next --}}
        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}"
               class="inline-flex h-10 w-10 items-center justify-center rounded-xl border border-gray-200 bg-white text-gray-700 hover:bg-gray-50">
                ›
            </a>
        @else
            <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl border border-gray-200 text-gray-400">
                ›
            </span>
        @endif
    </nav>
@endif
