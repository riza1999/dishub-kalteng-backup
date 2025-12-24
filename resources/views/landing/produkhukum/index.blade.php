<x-layouts.landing>
    @section('title', 'Produk Hukum')

    {{-- 🟣 HERO HEADER --}}
    <section class="relative py-20 bg-gradient-to-br from-indigo-700 via-indigo-600 to-blue-500 overflow-hidden">
        <div class="absolute inset-0 bg-black/20"></div>
        <div class="relative max-w-5xl mx-auto px-4 text-center">
            <h1 class="text-4xl md:text-5xl font-bold text-white mb-4 drop-shadow">
                Produk Hukum
            </h1>
            <p class="text-white/90 max-w-2xl mx-auto">
                Kumpulan peraturan dan produk hukum yang diterbitkan oleh instansi.
            </p>
        </div>
    </section>

    {{-- 🟢 CONTENT --}}
    <section class="py-16 bg-gray-50 dark:bg-neutral-900"
        x-data="produkHukumAjax()">

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- FILTER (AJAX, TANPA TOMBOL) --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-10">

                <input type="text"
                    x-model.debounce.500ms="q"
                    placeholder="Cari judul / nomor..."
                    class="rounded-lg border px-4 py-2 text-sm
                           border-gray-300 dark:border-neutral-700
                           bg-white dark:bg-neutral-800">

                <select x-model="tahun"
                    class="rounded-lg border px-4 py-2 text-sm
                           border-gray-300 dark:border-neutral-700
                           bg-white dark:bg-neutral-800">
                    <option value="">Semua Tahun</option>
                    @foreach ($tahunList as $th)
                        <option value="{{ $th }}">{{ $th }}</option>
                    @endforeach
                </select>

                <select x-model="bentuk"
                    class="rounded-lg border px-4 py-2 text-sm
                           border-gray-300 dark:border-neutral-700
                           bg-white dark:bg-neutral-800">
                    <option value="">Semua Bentuk</option>
                    <option value="perda">Peraturan Daerah</option>
                    <option value="pergub">Peraturan Gubernur</option>
                    <option value="peraturandprd">Peraturan DPRD</option>
                </select>

                {{-- placeholder biar grid 4 kolom tetap rapi --}}
                <div></div>
            </div>

            {{-- GRID PRODUK HUKUM --}}
            <div id="produk-hukum-grid" x-html="html">
                @if ($items->count())
                    <div class="grid sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                        @foreach ($items as $item)
                            @php $status = $item->statusBadge(); @endphp

                            <a href="{{ route('produk.hukum.detail', $item->slug) }}"
                               class="group block rounded-2xl overflow-hidden
                                      bg-white dark:bg-neutral-800
                                      shadow hover:shadow-2xl transition-all
                                      transform hover:-translate-y-2">

                                {{-- HEADER CARD --}}
                                <div class="p-4 border-b dark:border-neutral-700">
                                    <span class="inline-block text-xs font-semibold px-2 py-1 rounded
                                        @if($status['color'] === 'green') bg-green-100 text-green-700
                                        @elseif($status['color'] === 'yellow') bg-yellow-100 text-yellow-700
                                        @elseif($status['color'] === 'red') bg-red-100 text-red-700
                                        @else bg-gray-100 text-gray-700 @endif">
                                        {{ $status['label'] }}
                                    </span>
                                </div>

                                {{-- BODY --}}
                                <div class="p-4 space-y-3">
                                    <h3 class="font-semibold text-sm md:text-base line-clamp-3 text-gray-800 dark:text-white">
                                        {{ $item->judul }}
                                    </h3>

                                    <div class="text-xs text-gray-500 dark:text-neutral-400 space-y-1">
                                        <div>Nomor: {{ $item->nomor_peraturan ?? '-' }}</div>
                                        <div>Tahun: {{ $item->tahun_terbit ?? '-' }}</div>
                                        <div>Bentuk: {{ strtoupper($item->bentuk_peraturan) }}</div>
                                    </div>
                                </div>

                                {{-- FOOTER --}}
                                <div class="px-4 pb-4 text-xs text-indigo-600 dark:text-indigo-300 font-semibold group-hover:underline">
                                    Lihat Detail →
                                </div>
                            </a>
                        @endforeach
                    </div>

                    {{-- PAGINATION --}}
                    <div class="mt-12">
                        {{ $items->links('vendor.pagination.tailwind') }}
                    </div>
                @else
                    {{-- EMPTY STATE --}}
                    <div class="text-center py-20">
                        <svg class="mx-auto h-20 w-20 text-gray-300 dark:text-neutral-600 mb-4"
                            fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M9 13h6m-6 4h6M5 7h14M5 17h14" />
                        </svg>
                        <p class="text-gray-500 dark:text-neutral-400 text-lg">
                            Belum ada produk hukum tersedia.
                        </p>
                    </div>
                @endif
            </div>
        </div>
    </section>

    {{-- STYLE --}}
    <style>
        .line-clamp-3 {
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
    </style>

    {{-- AJAX SCRIPT --}}
    <script>
        function produkHukumAjax() {
            return {
                q: '',
                tahun: '',
                bentuk: '',
                html: document.getElementById('produk-hukum-grid').innerHTML,

                fetch(url = null) {
                    const params = new URLSearchParams({
                        q: this.q,
                        tahun: this.tahun,
                        bentuk: this.bentuk,
                    });

                    fetch(url ?? `{{ route('produk.hukum.ajax') }}?${params}`)
                        .then(res => res.text())
                        .then(html => this.html = html);
                },

                init() {
                    this.$watch('q', () => this.fetch());
                    this.$watch('tahun', () => this.fetch());
                    this.$watch('bentuk', () => this.fetch());

                    // AJAX pagination
                    document.addEventListener('click', e => {
                        const link = e.target.closest('.pagination a');
                        if (link) {
                            e.preventDefault();
                            this.fetch(link.href);
                        }
                    });
                }
            }
        }
    </script>
</x-layouts.landing>
