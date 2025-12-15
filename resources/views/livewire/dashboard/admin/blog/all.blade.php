@section('title', 'Semua Blog (Berita/Artikel)')
<div>
    <div class="p-4 sm:p-6 lg:p-8">
        <div class="max-w-7xl mx-auto space-y-8">

            {{-- 🏷️ Header with Gradient --}}
            <div
                class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-blue-600 via-blue-700 to-indigo-800 p-8 shadow-2xl">
                <div class="absolute inset-0 bg-black/10"></div>
                <div class="relative z-10">
                    <div class="flex flex-wrap justify-between items-center gap-6">
                        <div>
                            <h1 class="text-3xl font-bold text-white mb-2 flex items-center gap-3">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z" />
                                </svg>
                                Semua Berita
                            </h1>
                            <p class="text-blue-100 text-sm">Jelajahi berita terkini dari seluruh penulis</p>
                        </div>

                        {{-- 🔍 Search dengan backdrop blur --}}
                        <div class="relative max-w-md w-full">
                            <input wire:model.live="search" type="text" placeholder="Cari judul atau penulis..."
                                class="w-full pl-12 pr-4 py-3.5 rounded-2xl bg-white/20 backdrop-blur-lg border border-white/30 text-white placeholder-blue-100 focus:outline-none focus:ring-2 focus:ring-white/50 focus:bg-white/30 transition-all duration-300" />
                            <svg class="w-5 h-5 absolute left-4 top-1/2 -translate-y-1/2 text-blue-100"
                                xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M21 21l-4.35-4.35M11 18a7 7 0 100-14 7 7 0 000 14z" />
                            </svg>
                        </div>
                    </div>
                </div>

                {{-- Decorative circles --}}
                <div class="absolute -right-8 -top-8 w-40 h-40 bg-white/10 rounded-full blur-3xl"></div>
                <div class="absolute -left-8 -bottom-8 w-32 h-32 bg-blue-400/20 rounded-full blur-2xl"></div>
            </div>

            {{-- 📰 Grid of Cards dengan hover effect yang lebih menarik --}}
            <div class="grid sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                @forelse ($blogs as $blog)
                    <div
                        class="group relative bg-white dark:bg-neutral-800 rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-500 overflow-hidden border border-gray-100 dark:border-neutral-700 hover:-translate-y-2">

                        {{-- Gambar dengan overlay gradient --}}
                        <div class="relative overflow-hidden h-48">
                            @php
                                $image = is_array($blog->images)
                                    ? $blog->images[0] ?? null
                                    : json_decode($blog->images ?? '[]')[0] ?? null;
                            @endphp
                            @if ($image)
                                <img src="{{ asset('storage/' . $image) }}" alt="{{ $blog->title }}"
                                    class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                                <div
                                    class="absolute inset-0 bg-gradient-to-t from-black/60 via-black/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500">
                                </div>
                            @else
                                <div
                                    class="w-full h-full bg-gradient-to-br from-gray-100 to-gray-200 dark:from-neutral-700 dark:to-neutral-800 flex items-center justify-center">
                                    <svg class="w-12 h-12 text-gray-300 dark:text-neutral-600" fill="none"
                                        stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                </div>
                            @endif

                            {{-- Status badge floating --}}
                            <div class="absolute top-3 right-3">
                                <span
                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-semibold backdrop-blur-md border {{ $blog->is_active ? 'bg-green-500/90 text-white border-green-400/50' : 'bg-red-500/90 text-white border-red-400/50' }}">
                                    <div
                                        class="w-1.5 h-1.5 rounded-full {{ $blog->is_active ? 'bg-white animate-pulse' : 'bg-white' }}">
                                    </div>
                                    {{ $blog->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </div>
                        </div>

                        {{-- Konten --}}
                        <div class="p-5 space-y-4">
                            {{-- Title --}}
                            <h3
                                class="text-lg font-bold text-gray-800 dark:text-white line-clamp-2 group-hover:text-blue-600 dark:group-hover:text-blue-400 transition-colors duration-300">
                                {{ $blog->title }}
                            </h3>

                            {{-- Description --}}
                            <p class="text-sm text-gray-600 dark:text-neutral-400 line-clamp-3 leading-relaxed">
                                {{ Str::limit(strip_tags($blog->description), 100) }}
                            </p>

                            {{-- Meta info --}}
                            <div
                                class="flex items-center justify-between pt-3 border-t border-gray-100 dark:border-neutral-700">
                                <div class="flex items-center gap-2 text-xs text-gray-500 dark:text-neutral-400">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    {{ $blog->created_at->translatedFormat('d M Y') }}
                                </div>
                            </div>

                            {{-- Author & Action --}}
                            <div class="flex items-center justify-between pt-2">
                                <div class="flex items-center gap-2">
                                    <div
                                        class="w-8 h-8 rounded-full bg-gradient-to-br from-blue-500 to-purple-600 flex items-center justify-center text-white text-xs font-semibold">
                                        {{ strtoupper(substr($blog->user->name ?? 'U', 0, 1)) }}
                                    </div>
                                    <div>
                                        <p class="text-xs font-medium text-gray-700 dark:text-neutral-300">
                                            {{ $blog->user->name ?? 'Tidak diketahui' }}
                                        </p>
                                    </div>
                                </div>

                                @if ($blog->is_active)
                                    <a href="{{ route('blog.show', $blog->slug) }}" target="_blank"
                                        class="inline-flex items-center gap-1.5 px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold rounded-lg transition-all duration-300 group-hover:shadow-lg group-hover:shadow-blue-500/30">
                                        Lihat
                                        <svg class="w-3.5 h-3.5 group-hover:translate-x-0.5 transition-transform"
                                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M9 5l7 7-7 7" />
                                        </svg>
                                    </a>
                                @else
                                    <span
                                        class="inline-flex items-center gap-1.5 px-4 py-2 bg-gray-400 text-white text-xs font-semibold rounded-lg cursor-not-allowed">
                                        Belum Dipublikasikan
                                        <svg class="w-3.5 h-3.5 opacity-70" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M18 12H6" />
                                        </svg>
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    {{-- Empty state dengan ilustrasi lebih menarik --}}
                    <div class="col-span-full">
                        <div class="text-center py-20 px-4">
                            <div class="relative inline-block mb-6">
                                <div
                                    class="w-24 h-24 bg-gradient-to-br from-blue-100 to-indigo-100 dark:from-blue-900/20 dark:to-indigo-900/20 rounded-3xl flex items-center justify-center mx-auto rotate-6 group-hover:rotate-12 transition-transform">
                                    <svg class="w-12 h-12 text-blue-500 dark:text-blue-400 -rotate-6" fill="none"
                                        stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z" />
                                    </svg>
                                </div>
                            </div>
                            <h3 class="text-xl font-bold text-gray-800 dark:text-white mb-2">Belum Ada Berita</h3>
                            <p class="text-gray-500 dark:text-gray-400 max-w-md mx-auto">
                                Tidak ada berita dari penulis lain saat ini. Mulai buat berita pertama Anda!
                            </p>
                        </div>
                    </div>
                @endforelse
            </div>

            {{-- 📄 Pagination --}}
            <div class="mt-10 flex justify-center">
                {{ $blogs->links('vendor.pagination.custom') }}
            </div>
        </div>
    </div>
</div>
