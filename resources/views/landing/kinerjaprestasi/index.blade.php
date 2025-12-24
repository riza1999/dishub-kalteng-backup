<x-layouts.landing>
    @section('title', 'Dokumen Kinerja & Prestasi')

    <section class="py-16 bg-gray-50 dark:bg-neutral-900">
        <div class="max-w-7xl mx-auto px-4">

            {{-- HEADER --}}
            <div class="text-center mb-10">
                <h1 class="text-3xl md:text-4xl font-bold text-indigo-800 dark:text-white">
                    Dokumen Kinerja & Prestasi
                </h1>
                <p class="text-gray-600 dark:text-neutral-400 mt-2">
                    Informasi capaian kinerja dan prestasi Dinas Perhubungan
                </p>
            </div>

            {{-- TABS --}}
            <div x-data="{ tab: 'kinerja' }">

                {{-- TAB BUTTON --}}
                <div class="flex justify-center mb-8">
                    <div class="inline-flex bg-white dark:bg-neutral-800 rounded-xl shadow p-1">
                        <button
                            @click="tab = 'kinerja'"
                            :class="tab === 'kinerja'
                                ? 'bg-indigo-600 text-white'
                                : 'text-gray-600 dark:text-neutral-300'"
                            class="px-6 py-2 rounded-lg text-sm font-semibold transition">
                            Kinerja
                        </button>
                        <button
                            @click="tab = 'prestasi'"
                            :class="tab === 'prestasi'
                                ? 'bg-green-600 text-white'
                                : 'text-gray-600 dark:text-neutral-300'"
                            class="px-6 py-2 rounded-lg text-sm font-semibold transition">
                            Prestasi
                        </button>
                    </div>
                </div>

                {{-- =====================
                    TAB KINERJA
                ===================== --}}
                <div x-show="tab === 'kinerja'" x-transition>
                    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                        @forelse ($kinerjas as $item)
                            <div class="bg-white dark:bg-neutral-800 rounded-xl shadow p-5 flex flex-col justify-between">
                                <div>
                                    <span class="text-xs text-indigo-600 dark:text-indigo-200 font-semibold">
                                        Tahun {{ $item->tahun }}
                                    </span>

                                    <h3 class="font-bold text-gray-800 dark:text-white mt-2">
                                        {{ $item->judul }}
                                    </h3>

                                    @if($item->jenis)
                                        <p class="text-sm text-gray-500 dark:text-neutral-400 mt-1">
                                            {{ $item->jenis }}
                                        </p>
                                    @endif
                                </div>

                                <a href="{{ asset('storage/'.$item->file_pdf) }}"
                                   target="_blank"
                                   class="mt-4 inline-flex items-center justify-center gap-2 text-sm font-semibold
                                          text-indigo-600 border border-indigo-600 dark:text-gray-300 rounded-lg px-4 py-2 hover:bg-indigo-600 hover:text-white transition">
                                    Unduh Dokumen
                                </a>
                            </div>
                        @empty
                            <p class="col-span-full text-center text-gray-500">
                                Belum ada dokumen kinerja.
                            </p>
                        @endforelse
                    </div>
                </div>

                {{-- =====================
                    TAB PRESTASI
                ===================== --}}
                <div x-show="tab === 'prestasi'" x-transition>
                    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                        @forelse ($prestasis as $item)
                            <div class="bg-white dark:bg-neutral-800 rounded-xl shadow p-5 flex flex-col justify-between">
                                <div>
                                    <span class="text-xs text-green-600 font-semibold">
                                        Tahun {{ $item->tahun }}
                                    </span>

                                    <h3 class="font-bold text-gray-800 dark:text-white mt-2">
                                        {{ $item->judul }}
                                    </h3>

                                    @if($item->jenis)
                                        <p class="text-sm text-gray-500 dark:text-neutral-400 mt-1">
                                            {{ $item->jenis }}
                                        </p>
                                    @endif
                                </div>

                                {{-- FILE --}}
                                <div class="mt-4">
                                    @if(Str::endsWith($item->file_pdf, ['.jpg','.jpeg','.png','.webp']))
                                        <a href="{{ asset('storage/'.$item->file_pdf) }}"
                                           target="_blank"
                                           class="inline-flex items-center justify-center gap-2 text-sm font-semibold
                                                  text-green-600 border border-green-600 rounded-lg px-4 py-2 hover:bg-green-600 hover:text-white transition">
                                            Lihat Gambar
                                        </a>
                                    @else
                                        <a href="{{ asset('storage/'.$item->file_pdf) }}"
                                           target="_blank"
                                           class="inline-flex items-center justify-center gap-2 text-sm font-semibold
                                                  text-green-600 border border-green-600 rounded-lg px-4 py-2 hover:bg-green-600 hover:text-white transition">
                                            Unduh Dokumen
                                        </a>
                                    @endif
                                </div>
                            </div>
                        @empty
                            <p class="col-span-full text-center text-gray-500">
                                Belum ada dokumen prestasi.
                            </p>
                        @endforelse
                    </div>
                </div>

            </div>
        </div>
    </section>
</x-layouts.landing>
