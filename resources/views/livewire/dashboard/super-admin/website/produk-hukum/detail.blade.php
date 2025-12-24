@section('title', 'Detail Produk Hukum')

<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    @php
        $produk = $this->produk_hukum;
    @endphp

    {{-- HEADER JUDUL --}}
    <div class="mb-8">
        <div class="border-l-4 border-blue-600 pl-4">
            <h1 class="text-3xl font-bold text-gray-900 dark:text-neutral-100 leading-tight">
                {{ $produk->judul }}
            </h1>
        </div>
    </div>

    {{-- DETAIL CARD --}}
    <div class="bg-white dark:bg-neutral-900 rounded-lg shadow-md border border-gray-200 dark:border-neutral-700 overflow-hidden">

        {{-- HEADER CARD --}}
        <div class="bg-gradient-to-r from-blue-600 to-blue-700 px-6 py-4">
            <h2 class="text-lg font-semibold text-white">Informasi Produk Hukum</h2>
        </div>

        {{-- CONTENT TABLE --}}
        <div class="overflow-x-auto">
            <table class="w-full">
                <tbody class="divide-y divide-gray-200 dark:divide-neutral-700">

                    <tr class="hover:bg-gray-50 dark:hover:bg-neutral-800 transition-colors">
                        <td class="w-1/3 px-6 py-4 font-semibold text-gray-700 dark:text-gray-300 align-top">
                            Nomor Peraturan
                        </td>
                        <td class="px-6 py-4 text-gray-900 dark:text-neutral-100">
                            {{ $produk->nomor_peraturan ?? '-' }}
                        </td>
                    </tr>

                    <tr class="hover:bg-gray-50 dark:hover:bg-neutral-800 transition-colors">
                        <td class="px-6 py-4 font-semibold text-gray-700 dark:text-gray-300 align-top">
                            Tahun Terbit
                        </td>
                        <td class="px-6 py-4 text-gray-900 dark:text-neutral-100">
                            {{ $produk->tahun_terbit ?? '-' }}
                        </td>
                    </tr>

                    <tr class="hover:bg-gray-50 dark:hover:bg-neutral-800 transition-colors">
                        <td class="px-6 py-4 font-semibold text-gray-700 dark:text-gray-300 align-top">
                            Tanggal Penetapan
                        </td>
                        <td class="px-6 py-4 text-gray-900 dark:text-neutral-100">
                            {{ \Carbon\Carbon::parse($produk->tanggal_penetapan)->translatedFormat('d F Y') }}
                        </td>
                    </tr>

                    <tr class="hover:bg-gray-50 dark:hover:bg-neutral-800 transition-colors">
                        <td class="px-6 py-4 font-semibold text-gray-700 dark:text-gray-300 align-top">
                            Bentuk Peraturan
                        </td>
                        <td class="px-6 py-4">
                            <span class="inline-flex items-center px-3 py-1 rounded-md bg-blue-50 dark:bg-blue-900/30 text-blue-700 dark:text-blue-300 text-sm font-medium uppercase">
                                {{ $produk->bentuk_peraturan }}
                            </span>
                        </td>
                    </tr>

                    <tr class="hover:bg-gray-50 dark:hover:bg-neutral-800 transition-colors">
                        <td class="px-6 py-4 font-semibold text-gray-700 dark:text-gray-300 align-top">
                            File Produk Hukum
                        </td>
                        <td class="px-6 py-4">
                            @if ($produk->file_pdf)
                                <a href="{{ asset('storage/' . $produk->file_pdf) }}"
                                   target="_blank"
                                   class="inline-flex items-center gap-2 px-4 py-2 bg-red-600 hover:bg-red-700 text-white text-sm font-medium rounded-md transition-colors shadow-sm">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                    </svg>
                                    Unduh PDF
                                </a>
                                <p class="text-xs text-gray-500 dark:text-gray-400 mt-2">
                                    {{ basename($produk->file_pdf) }}
                                </p>
                            @else
                                <span class="text-gray-400 dark:text-gray-500 italic">Tidak tersedia</span>
                            @endif
                        </td>
                    </tr>

                    @if ($produk->file_abstrak)
                    <tr class="hover:bg-gray-50 dark:hover:bg-neutral-800 transition-colors">
                        <td class="px-6 py-4 font-semibold text-gray-700 dark:text-gray-300 align-top">
                            File Abstrak
                        </td>
                        <td class="px-6 py-4">
                            <a href="{{ asset('storage/' . $produk->file_abstrak) }}"
                               target="_blank"
                               class="inline-flex items-center gap-2 px-4 py-2 bg-gray-600 hover:bg-gray-700 text-white text-sm font-medium rounded-md transition-colors shadow-sm">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                                Unduh Abstrak
                            </a>
                        </td>
                    </tr>
                    @endif

                    {{-- STATUS --}}
                    <tr class="hover:bg-gray-50 dark:hover:bg-neutral-800 transition-colors">
                        <td class="px-6 py-4 font-semibold text-gray-700 dark:text-gray-300 align-top">
                            Status Peraturan
                        </td>
                        <td class="px-6 py-4">
                            @if ($produk->relasiMasuk->isEmpty())
                                <span class="inline-flex items-center gap-2 px-4 py-2 text-sm font-semibold bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-400 rounded-full shadow-sm">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                    </svg>
                                    Masih Berlaku
                                </span>
                            @else
                                <div class="space-y-3">
                                    @foreach ($produk->relasiMasuk as $relasi)
                                        <div class="flex items-start gap-3 p-3 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-lg">
                                            <svg class="w-5 h-5 text-red-600 dark:text-red-400 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                                            </svg>
                                            <div class="flex-1">
                                                <p class="text-sm font-medium text-red-800 dark:text-red-300 mb-1">
                                                    {{ $relasi->labelMasuk() }}
                                                </p>
                                                <a href="{{ route('superadmin.produkhukum.detail', $relasi->dokumenAsal->slug) }}"
                                                   class="text-sm text-red-600 dark:text-red-400 hover:text-red-800 dark:hover:text-red-300 hover:underline font-medium">
                                                    {{ $relasi->dokumenAsal->judul }}
                                                </a>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </td>
                    </tr>

                </tbody>
            </table>
        </div>
    </div>

    {{-- TOMBOL KEMBALI --}}
    <div class="mt-8">
        <a href="{{ route('superadmin.produkhukum.index') }}"
           class="inline-flex items-center gap-2 px-5 py-2.5 bg-gray-600 hover:bg-gray-700 text-white text-sm font-medium rounded-md transition-colors shadow-sm">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            Kembali ke Daftar
        </a>
    </div>
</div>
