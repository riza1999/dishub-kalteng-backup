<x-layouts.landing>
    @section('title', 'Semua Berita')

    <section
        class="relative bg-gradient-to-br from-blue-50 via-white to-indigo-50 dark:from-neutral-900 dark:via-neutral-950 dark:to-blue-950/20 py-20 overflow-hidden">
        {{-- Decorative Elements --}}
        <div
            class="absolute top-0 left-0 w-96 h-96 bg-blue-200/30 dark:bg-blue-900/10 rounded-full blur-3xl -translate-x-1/2 -translate-y-1/2">
        </div>
        <div
            class="absolute bottom-0 right-0 w-96 h-96 bg-indigo-200/30 dark:bg-indigo-900/10 rounded-full blur-3xl translate-x-1/2 translate-y-1/2">
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">

            {{-- Hero Section --}}
            <div class="text-center mb-16 animate-fade-in">
                <div class="inline-flex items-center gap-2 px-4 py-2 bg-blue-100 dark:bg-blue-900/30 rounded-full mb-6">
                    <svg class="w-5 h-5 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor"
                        stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z" />
                    </svg>
                    <span class="text-sm font-semibold text-blue-700 dark:text-blue-300">Berita & Informasi
                        Terkini</span>
                </div>

                <h1 class="text-5xl md:text-6xl font-extrabold text-gray-900 dark:text-white mb-6 leading-tight">
                    Portal Berita
                    <span
                        class="bg-gradient-to-r from-blue-600 to-indigo-600 dark:from-blue-400 dark:to-indigo-400 bg-clip-text text-transparent">Dishub
                        Kalteng</span>
                </h1>

                <p class="text-gray-600 dark:text-neutral-400 text-lg md:text-xl max-w-3xl mx-auto leading-relaxed">
                    Ikuti perkembangan terbaru seputar kegiatan, pengumuman, dan informasi penting dari
                    <span class="font-semibold text-blue-600 dark:text-blue-400">Dinas Perhubungan Kalimantan
                        Tengah</span>
                </p>

                {{-- Stats --}}
                @if ($blogs->total() > 0)
                    <div class="flex items-center justify-center gap-8 mt-8 text-sm">
                        <div class="flex items-center gap-2">
                            <div class="w-2 h-2 bg-green-500 rounded-full animate-pulse"></div>
                            <span class="text-gray-600 dark:text-neutral-400">
                                <span class="font-bold text-gray-900 dark:text-white">{{ $blogs->total() }}</span>
                                Berita Tersedia
                            </span>
                        </div>
                    </div>
                @endif
            </div>

            {{-- Grid Berita --}}
            @if ($blogs->count())
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    @foreach ($blogs as $index => $blog)
                        <article onclick="window.location.href='{{ route('blog.show', $blog->slug) }}'" role="link"
                            tabindex="0" style="animation-delay: {{ $index * 100 }}ms"
                            class="group bg-white dark:bg-neutral-800/50 backdrop-blur-sm rounded-3xl shadow-lg overflow-hidden
                                   border border-gray-200/50 dark:border-neutral-700/50 hover:shadow-2xl hover:-translate-y-2
                                   transition-all duration-500 animate-slide-up cursor-pointer focus:ring-2 focus:ring-blue-500">

                            {{-- Gambar --}}
                            <div class="relative h-64 overflow-hidden">
                                @if ($blog->images && count($blog->images) > 0)
                                    <img src="{{ asset('storage/' . $blog->images[0]) }}" alt="{{ $blog->title }}"
                                        class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                                @else
                                    <div
                                        class="w-full h-full bg-gradient-to-br from-blue-100 to-indigo-100 dark:from-blue-900/20
                                               dark:to-indigo-900/20 flex items-center justify-center">
                                        <svg class="w-16 h-16 text-blue-300 dark:text-blue-700" fill="none"
                                            stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2
                                                   13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z" />
                                        </svg>
                                    </div>
                                @endif

                                {{-- Overlay --}}
                                <div
                                    class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent">
                                </div>

                                {{-- Badge Baru --}}
                                @if ($blog->created_at->diffInDays(now()) < 7)
                                    <div class="absolute top-3 left-3">
                                        <span
                                            class="bg-gradient-to-r from-red-500 to-pink-500 text-white text-xs font-bold px-3 py-1
                                                   rounded-full shadow-lg animate-pulse">
                                            BARU
                                        </span>
                                    </div>
                                @endif

                                {{-- Tanggal --}}
                                <div class="absolute bottom-4 left-4 flex items-center gap-2 text-white">
                                    <div
                                        class="backdrop-blur-md bg-white/20 rounded-lg px-3 py-1.5 border border-white/30">
                                        <div class="flex items-center gap-2">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2
                                                       0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                            </svg>
                                            <span
                                                class="text-sm font-semibold">{{ $blog->created_at->format('d F Y') }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- Konten --}}
                            <div class="p-6">
                                {{-- Tag --}}
                                @if ($blog->tags && count($blog->tags) > 0)
                                    <div class="flex flex-wrap items-center gap-2 mb-3">
                                        @foreach ($blog->tags as $tag)
                                            <span
                                                class="px-3 py-1 bg-blue-50 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400
                                                       text-xs font-semibold rounded-full capitalize">
                                                {{ $tag }}
                                            </span>
                                        @endforeach
                                    </div>
                                @endif

                                {{-- Judul --}}
                                <h2
                                    class="text-xl font-bold text-gray-900 dark:text-neutral-100 mb-3 line-clamp-2
                                           group-hover:text-blue-600 dark:group-hover:text-blue-400 transition-colors duration-300">
                                    {{ $blog->title }}
                                </h2>

                                {{-- Deskripsi --}}
                                <p
                                    class="text-gray-600 dark:text-neutral-400 text-sm leading-relaxed mb-5 line-clamp-3">
                                    {{ Str::limit(strip_tags($blog->description), 140) }}
                                </p>

                                {{-- Footer --}}
                                <div
                                    class="flex items-center justify-between pt-4 border-t border-gray-100 dark:border-neutral-700">
                                    <a href="{{ route('blog.show', $blog->slug) }}" onclick="event.stopPropagation()"
                                        class="inline-flex items-center gap-2 text-sm font-bold text-blue-600 dark:text-blue-400
                                               hover:gap-3 transition-all duration-300 group/link">
                                        <span>Baca Selengkapnya</span>
                                        <svg class="w-4 h-4 group-hover/link:translate-x-1 transition-transform"
                                            fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M13 7l5 5m0 0l-5 5m5-5H6" />
                                        </svg>
                                    </a>

                                    <span class="text-xs text-gray-400 dark:text-neutral-500 flex items-center gap-1">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                        {{ ceil(str_word_count(strip_tags($blog->description)) / 200) }} min
                                    </span>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>

                <div class="mt-16 flex justify-center">
                    <div class="w-full max-w-md mx-auto">
                        {{ $blogs->links('vendor.pagination.tailwind') }}
                    </div>
                </div>
            @else
                {{-- Empty State --}}
                <div class="text-center py-20">
                    <div
                        class="inline-flex items-center justify-center w-20 h-20 bg-gray-100 dark:bg-neutral-800 rounded-full mb-6">
                        <svg class="w-10 h-10 text-gray-400 dark:text-neutral-600" fill="none" stroke="currentColor"
                            stroke-width="1.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2
                                   13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z" />
                        </svg>
                    </div>
                    <h3 class="text-center text-2xl font-bold text-gray-900 dark:text-white mb-3">
                        Belum Ada Berita
                    </h3>
                    <p class="text-center text-gray-500 dark:text-neutral-400 text-lg">
                        Berita dan informasi akan segera hadir. Silakan cek kembali nanti.
                    </p>
                </div>
            @endif
        </div>
    </section>

    {{-- CSS Animations --}}
    <style>
        @keyframes fade-in {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes slide-up {
            from {
                opacity: 0;
                transform: translateY(30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-fade-in {
            animation: fade-in 0.8s ease-out;
        }

        .animate-slide-up {
            animation: slide-up 0.6s ease-out backwards;
        }
    </style>
</x-layouts.landing>
