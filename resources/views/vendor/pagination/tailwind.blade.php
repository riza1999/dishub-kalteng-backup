@if ($paginator->hasPages())
    <div class="w-full flex justify-center mt-10 px-4">
        <div class="w-full max-w-md bg-white dark:bg-neutral-800 rounded-xl shadow-lg border border-gray-200 dark:border-neutral-700 p-4 text-center">

            {{-- Info --}}
            <div class="text-sm text-gray-600 dark:text-neutral-300 mb-3">
                Menampilkan
                <span class="font-bold">{{ $paginator->firstItem() }}</span>
                –
                <span class="font-bold">{{ $paginator->lastItem() }}</span>
                dari
                <span class="font-bold">{{ $paginator->total() }}</span>
                data
            </div>

            {{-- Pagination --}}
            <nav class="flex flex-wrap items-center justify-center gap-2">

                {{-- Previous Page --}}
                @if ($paginator->onFirstPage())
                    <span class="px-3 py-1.5 text-sm bg-gray-100 dark:bg-neutral-700 text-gray-400 rounded-lg">‹</span>
                @else
                    <a href="{{ $paginator->previousPageUrl() }}"
                        class="px-3 py-1.5 text-sm bg-white dark:bg-neutral-800 border rounded-lg hover:bg-gray-100 dark:hover:bg-neutral-700">
                        ‹
                    </a>
                @endif

                {{-- Page Numbers --}}
                @foreach ($elements as $element)

                    {{-- Separator --}}
                    @if (is_string($element))
                        <span class="px-3 py-1.5 text-sm text-gray-400 dark:text-neutral-500">{{ $element }}</span>
                    @endif

                    {{-- Number Links --}}
                    @if (is_array($element))
                        @foreach ($element as $page => $url)
                            @if ($page == $paginator->currentPage())
                                <span
                                    class="px-3 py-1.5 text-sm bg-blue-600 text-white font-bold rounded-lg shadow">
                                    {{ $page }}
                                </span>
                            @else
                                <a href="{{ $url }}"
                                    class="px-3 py-1.5 text-sm bg-white dark:bg-neutral-800 border rounded-lg
                                           hover:bg-blue-500 hover:text-white transition">
                                    {{ $page }}
                                </a>
                            @endif
                        @endforeach
                    @endif

                @endforeach

                {{-- Next Page --}}
                @if ($paginator->hasMorePages())
                    <a href="{{ $paginator->nextPageUrl() }}"
                        class="px-3 py-1.5 text-sm bg-white dark:bg-neutral-800 border rounded-lg hover:bg-gray-100 dark:hover:bg-neutral-700">
                        ›
                    </a>
                @else
                    <span class="px-3 py-1.5 text-sm bg-gray-100 dark:bg-neutral-700 text-gray-400 rounded-lg">›</span>
                @endif

            </nav>

        </div>
    </div>
@endif
