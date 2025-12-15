@if ($paginator->hasPages())
    <div
        class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 px-4 py-4 border-t border-gray-200 dark:border-neutral-700 bg-white dark:bg-neutral-800 rounded-b-lg select-none">

        {{-- Info jumlah data --}}
        <div class="text-xs text-gray-500 dark:text-neutral-400 text-center sm:text-left leading-relaxed">
            @if ($paginator->total() > 0)
                Menampilkan
                <span class="font-medium">{{ $paginator->firstItem() }}</span>
                –
                <span class="font-medium">{{ $paginator->lastItem() }}</span>
                dari
                <span class="font-medium">{{ $paginator->total() }}</span>
                data
            @else
                Tidak ada data untuk ditampilkan
            @endif
        </div>

        {{-- Navigasi Pagination --}}
        <div class="flex flex-wrap items-center justify-center sm:justify-end gap-1.5">
            {{-- Tombol Previous --}}
            @if ($paginator->onFirstPage())
                <button disabled class="px-3 py-2 text-xs text-gray-400 border rounded-md cursor-not-allowed">
                    ‹
                </button>
            @else
                <button wire:click="previousPage" wire:loading.attr="disabled"
                    class="px-3 py-2 text-xs text-gray-700 border rounded-md hover:bg-gray-100 dark:text-neutral-200 dark:hover:bg-neutral-700">
                    ‹
                </button>
            @endif

            {{-- Nomor Halaman --}}
            @foreach ($elements as $element)
                @if (is_string($element))
                    <span class="px-3 py-2 text-xs text-gray-500">{{ $element }}</span>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <button
                                class="px-3 py-2 text-xs font-semibold text-white bg-blue-600 border border-blue-600 rounded-md cursor-default shadow-sm">
                                {{ $page }}
                            </button>
                        @else
                            <button wire:click="gotoPage({{ $page }})" wire:loading.attr="disabled"
                                class="px-3 py-2 text-xs text-gray-700 border rounded-md hover:bg-gray-100 dark:text-neutral-200 dark:hover:bg-neutral-700 transition-colors duration-150">
                                {{ $page }}
                            </button>
                        @endif
                    @endforeach
                @endif
            @endforeach

            {{-- Tombol Next --}}
            @if ($paginator->hasMorePages())
                <button wire:click="nextPage" wire:loading.attr="disabled"
                    class="px-3 py-2 text-xs text-gray-700 border rounded-md hover:bg-gray-100 dark:text-neutral-200 dark:hover:bg-neutral-700">
                    ›
                </button>
            @else
                <button disabled class="px-3 py-2 text-xs text-gray-400 border rounded-md cursor-not-allowed">
                    ›
                </button>
            @endif
        </div>
    </div>
@endif
    @push('scripts')
<script>
  document.addEventListener('livewire:init', () => {
    // dipanggil setelah DOM di-morph (post-update)
    Livewire.hook('morph.updated', () => {
      // optional: batasi hanya di halaman tertentu (mis: admin blog/galeri)
      // if (!location.pathname.includes('/admin/blog')) return;
      window.scrollTo({ top: 0, behavior: 'smooth' });
    });
  });
</script>
@endpush


