<x-layouts.landing>
    @section('title', $produk->judul)

    {{-- HERO SEDERHANA --}}
    <section class="relative py-14 bg-gradient-to-br from-indigo-700 via-indigo-600 to-blue-500">
        <div class="absolute inset-0 bg-black/25"></div>

        <div class="relative max-w-5xl mx-auto px-4 text-center text-white">
            <h1 class="text-2xl md:text-3xl font-bold tracking-wide">
                DETAIL PRODUK HUKUM
            </h1>
            <p class="mt-2 text-sm text-white/80">
                Informasi lengkap dan status peraturan perundang-undangan
            </p>
        </div>
    </section>

    {{-- CONTENT --}}
    <section class="py-14 bg-gray-50 dark:bg-neutral-900">
        <div class="max-w-5xl mx-auto px-4">

            {{-- BREADCRUMB & BACK BUTTON --}}
            <div class="mb-6">
                <a href="{{ route('produk.hukum.index') }}"
                   class="inline-flex items-center gap-2 text-sm text-indigo-600 dark:text-indigo-300 hover:underline mb-4">
                    ← Kembali ke Produk Hukum
                </a>
            </div>

            {{-- CARD UTAMA --}}
            <div class="bg-white dark:bg-neutral-800 rounded-xl shadow-lg overflow-hidden">

                {{-- HEADER DOKUMEN --}}
                <div class="bg-gradient-to-r from-indigo-50 to-blue-50 dark:from-neutral-700 dark:to-neutral-800 p-6 border-b border-gray-200 dark:border-neutral-700">
                    <div class="flex flex-wrap gap-2 mb-3">
                        <span class="px-3 py-1 bg-indigo-100 text-indigo-700 rounded-full text-xs font-semibold">
                            {{ strtoupper($produk->bentuk_peraturan) }}
                        </span>
                        <span class="px-3 py-1 bg-gray-100 text-gray-700 rounded-full text-xs font-medium">
                            Nomor {{ $produk->nomor_peraturan }}
                        </span>
                        <span class="px-3 py-1 bg-gray-100 text-gray-700 rounded-full text-xs font-medium">
                            Tahun {{ $produk->tahun_terbit }}
                        </span>
                    </div>

                    <h2 class="text-xl md:text-2xl font-bold leading-relaxed text-gray-800 dark:text-white">
                        {{ $produk->judul }}
                    </h2>
                </div>

                {{-- INFORMASI DETAIL --}}
                <div class="p-6">
                    <h3 class="text-lg font-bold text-gray-800 dark:text-white mb-4 pb-2 border-b border-gray-200 dark:border-neutral-700">
                        Informasi Peraturan
                    </h3>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        {{-- Kolom Kiri --}}
                        <div class="space-y-4">
                            <div>
                                <label class="block text-xs font-semibold text-gray-500 dark:text-gray-400 mb-1 uppercase tracking-wide">
                                    Tanggal Penetapan
                                </label>
                                <p class="text-sm font-medium text-gray-800 dark:text-white">
                                    {{ \Carbon\Carbon::parse($produk->tanggal_penetapan)->format('d F Y') }}
                                </p>
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-gray-500 dark:text-gray-400 mb-1 uppercase tracking-wide">
                                    Status Peraturan
                                </label>
                                @php($status = $produk->statusBadge())
                                <span class="inline-block px-3 py-1 text-xs font-semibold rounded-full
                                    @if($status['color'] === 'green') bg-green-100 text-green-700
                                    @elseif($status['color'] === 'yellow') bg-yellow-100 text-yellow-700
                                    @elseif($status['color'] === 'red') bg-red-100 text-red-700
                                    @else bg-gray-100 text-gray-700 @endif">
                                    {{ $status['label'] }}
                                </span>
                            </div>
                        </div>

                        {{-- Kolom Kanan --}}
                        <div class="space-y-4">
                            <div>
                                <label class="block text-xs font-semibold text-gray-500 dark:text-gray-400 mb-1 uppercase tracking-wide">
                                    File Peraturan
                                </label>
                                @if($produk->file_pdf)
                                    <a href="{{ asset('storage/'.$produk->file_pdf) }}"
                                       target="_blank"
                                       class="inline-flex items-center gap-2 text-sm text-indigo-600 dark:text-indigo-300 font-semibold hover:underline">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                        </svg>
                                        {{ basename($produk->file_pdf) }}
                                    </a>
                                @else
                                    <p class="text-sm text-gray-500 italic">Tidak tersedia</p>
                                @endif
                            </div>

                            @if($produk->file_abstrak)
                            <div>
                                <label class="block text-xs font-semibold text-gray-500 dark:text-gray-400 mb-1 uppercase tracking-wide">
                                    File Abstrak
                                </label>
                                <a href="{{ asset('storage/'.$produk->file_abstrak) }}"
                                   target="_blank"
                                   class="inline-flex items-center gap-2 text-sm text-indigo-600 font-semibold hover:underline">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                    </svg>
                                    Unduh Abstrak
                                </a>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>

            </div>

            {{-- STATUS PERUBAHAN --}}
            @if($produk->relasiMasuk->count())
                <div class="mt-8 bg-white dark:bg-neutral-800 rounded-xl shadow-lg overflow-hidden">
                    <div class="bg-red-50 dark:bg-red-900/20 p-4 border-b border-red-200 dark:border-red-800">
                        <h3 class="font-bold text-red-600 dark:text-red-500 flex items-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                            </svg>
                            Status Perubahan
                        </h3>
                    </div>

                    <div class="p-6">
                        <ul class="space-y-4">
                            @foreach($produk->relasiMasuk as $relasi)
                                <li class="p-4 bg-gray-50 dark:bg-neutral-700 rounded-lg border border-gray-200 dark:border-neutral-600">
                                    <div class="flex flex-col gap-2">
                                        <span class="inline-block px-2 py-1 bg-red-100 text-red-700 text-xs font-semibold rounded w-fit">
                                            {{ $relasi->labelMasuk() }}
                                        </span>

                                        <a href="{{ route('produk.hukum.detail', $relasi->dokumenAsal->slug) }}"
                                           class="text-sm font-medium text-indigo-600 dark:text-indigo-300 hover:underline">
                                            {{ $relasi->dokumenAsal->judul }}
                                            <span class="text-gray-500">({{ $relasi->dokumenAsal->tahun_terbit }})</span>
                                        </a>

                                        @if($relasi->catatan)
                                            <div class="mt-1 p-2 bg-white dark:bg-neutral-800 rounded border-l-2 border-gray-300 dark:border-neutral-600">
                                                <span class="text-xs text-gray-600 dark:text-gray-400">
                                                    <strong>Catatan:</strong> {{ $relasi->catatan }}
                                                </span>
                                            </div>
                                        @endif
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif

        </div>
    </section>
</x-layouts.landing>
