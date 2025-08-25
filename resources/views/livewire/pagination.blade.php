@if ($paginator->hasPages())
    <div class="mt-4 flex justify-center text-sm text-gray-600">
        <nav role="navigation" aria-label="Pagination Navigation"
             class="inline-flex items-center rounded-md shadow border border-gray-300">

            {{-- Previous Page --}}
            @if ($paginator->onFirstPage())
                <span class="px-4 py-2 bg-gray-100 text-gray-400 cursor-not-allowed">
                    Prev
                </span>
            @else
                <button wire:click="previousPage('{{ $paginator->getPageName() }}')"
                        class="px-4 py-2 bg-white text-gray-700 hover:bg-indigo-50">
                    Prev
                </button>
            @endif

            {{-- Page Numbers --}}
            @foreach ($elements as $element)
                @if (is_string($element))
                    <span class="px-4 py-2">{{ $element }}</span>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span class="px-4 py-2 bg-indigo-600 text-white font-semibold">{{ $page }}</span>
                        @else
                            <button wire:click="gotoPage({{ $page }}, '{{ $paginator->getPageName() }}')"
                                    class="px-4 py-2 bg-white text-gray-700 hover:bg-indigo-50">
                                {{ $page }}
                            </button>
                        @endif
                    @endforeach
                @endif
            @endforeach

            {{-- Next Page --}}
            @if ($paginator->hasMorePages())
                <button wire:click="nextPage('{{ $paginator->getPageName() }}')"
                        class="px-4 py-2 bg-white text-gray-700 hover:bg-indigo-50">
                    Next
                </button>
            @else
                <span class="px-4 py-2 bg-gray-100 text-gray-400 cursor-not-allowed">
                    Next
                </span>
            @endif
        </nav>
    </div>
@endif
