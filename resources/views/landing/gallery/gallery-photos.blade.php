
    <x-layouts.landing>
        @section('title', 'Galeri Foto')

        {{-- Alpine.js Lightbox --}}
        <div 
            x-data="{
                showModal: false,
                images: [],
                titles: [],
                albumTitle: '',
                index: 0,
                openModal(imgs, ttls, albumTtl, i = 0) {
                    this.images = imgs;
                    this.titles = ttls;
                    this.albumTitle = albumTtl;
                    this.index = i;
                    this.showModal = true;
                    document.body.style.overflow = 'hidden';
                },
                next() {
                    if (this.images.length)
                        this.index = (this.index + 1) % this.images.length;
                },
                prev() {
                    if (this.images.length)
                        this.index = (this.index - 1 + this.images.length) % this.images.length;
                },
                close() {
                    this.showModal = false;
                    document.body.style.overflow = '';
                },
                handleKeydown(e) {
                    if (!this.showModal) return;
                    if (e.key === 'ArrowRight') this.next();
                    if (e.key === 'ArrowLeft') this.prev();
                    if (e.key === 'Escape') this.close();
                }
            }"
            x-init="window.addEventListener('keydown', e => handleKeydown(e))"
        >
            {{-- Header Section --}}
            <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8 mb-8">
                <div class="text-center space-y-4">
                    <h1 class="text-4xl md:text-5xl font-bold bg-gradient-to-r from-orange-500 to-pink-600 bg-clip-text text-transparent">
                        Galeri Foto
                    </h1>
                    <p class="text-gray-600 dark:text-gray-400 max-w-2xl mx-auto">
                        Koleksi momen berharga dalam gambar
                    </p>
                </div>
            </div>

            {{-- 📷 FOTO GRID --}}
            <div id="photosContent" class="fade-in mb-16">
                <div class="max-w-7xl px-4 sm:px-6 lg:px-8 mx-auto">
                    @if($photos->count() > 0)
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                            @foreach ($photos as $index => $photo)
                                @php
                                    $images = $photo->images->pluck('file')->map(fn($f) => asset('storage/' . ltrim($f, '/')));
                                    $titles = $photo->images->pluck('title')->map(fn($t) => $t ?? $photo->title);
                                    $first = $images->first();
                                    if (!$first) continue;
                                @endphp

                                <div class="group relative">
                                    <div 
                                        class="relative block rounded-2xl overflow-hidden shadow-lg hover:shadow-2xl transition-all duration-300 cursor-pointer transform hover:-translate-y-2"
                                        x-on:click="openModal({{ $images->toJson() }}, {{ $titles->toJson() }}, '{{ addslashes($photo->title) }}', 0)"
                                    >
                                        {{-- Image Container dengan aspect ratio --}}
                                        <div class="relative aspect-[4/3] overflow-hidden bg-gray-100 dark:bg-neutral-800">
                                            <img 
                                                class="absolute inset-0 w-full h-full object-cover group-hover:scale-110 transition-transform duration-500 ease-out"
                                                src="{{ $first }}"
                                                alt="{{ $photo->title }}"
                                                loading="lazy"
                                            >
                                            
                                            {{-- Overlay gradient --}}
                                            <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/0 to-black/0 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                                            
                                            {{-- Badge jumlah foto --}}
                                            @if($images->count() > 1)
                                                <div class="absolute top-3 right-3 bg-black/70 backdrop-blur-sm text-white px-3 py-1.5 rounded-full text-xs font-semibold flex items-center gap-1.5">
                                                    <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20">
                                                        <path fill-rule="evenodd" d="M4 3a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V5a2 2 0 00-2-2H4zm12 12H4l4-8 3 6 2-4 3 6z" clip-rule="evenodd"/>
                                                    </svg>
                                                    {{ $images->count() }}
                                                </div>
                                            @endif
                                        </div>

                                        {{-- Title overlay --}}
                                        <div class="absolute bottom-0 left-0 right-0 p-4 transform translate-y-0 group-hover:translate-y-0 transition-transform duration-300">
                                            <div class="bg-white/95 dark:bg-neutral-800/95 backdrop-blur-sm rounded-xl p-3 shadow-lg">
                                                <h3 class="text-sm md:text-base font-semibold text-gray-800 dark:text-white line-clamp-2">
                                                    {{ $photo->title }}
                                                </h3>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        {{-- Pagination --}}
                        @if($photos->hasPages())
                            <div class="mt-12">
                                {{ $photos->links('vendor.pagination.tailwind') }}
                            </div>
                        @endif
                    @else
                        <div class="text-center py-16">
                            <svg class="mx-auto h-24 w-24 text-gray-300 dark:text-neutral-600 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            <p class="text-gray-500 dark:text-neutral-400 text-lg">
                                Belum ada galeri foto tersedia.
                            </p>
                        </div>
                    @endif
                </div>
            </div>

            {{-- 🟣 MODAL LIGHTBOX --}}
            <template x-if="showModal">
                <div 
                    x-cloak
                    x-show="showModal"
                    x-transition.opacity.duration.300ms
                    class="fixed inset-0 z-50 flex flex-col items-center justify-center bg-black/95 backdrop-blur-md"
                    x-on:click.self="close()"
                >
                    {{-- Top Bar dengan Close Button --}}
                    <div class="absolute top-0 left-0 right-0 p-4 flex items-center justify-between bg-gradient-to-b from-black/50 to-transparent z-10">
                        <div class="flex-1"></div>
                        <button 
                            class="bg-red-600 hover:bg-red-700 text-white rounded-full w-12 h-12 flex items-center justify-center transition-all duration-300 hover:scale-110 shadow-lg"
                            x-on:click="close()"
                            aria-label="Close">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </div>

                    {{-- Main Image Container --}}
                    <div class="relative max-w-7xl w-full h-full flex items-center justify-center p-4 md:p-8">
                        <img 
                            x-bind:src="images[index]" 
                            x-bind:alt="titles[index]"
                            class="max-h-[75vh] max-w-full rounded-xl shadow-2xl object-contain transition-all duration-500"
                            x-transition:enter="transition ease-out duration-300"
                            x-transition:enter-start="opacity-0 scale-95"
                            x-transition:enter-end="opacity-100 scale-100"
                        >

                        {{-- Navigation Buttons --}}
                        <template x-if="images.length > 1">
                            <div>
                                <button 
                                    x-on:click="prev()" 
                                    class="absolute left-4 md:left-8 top-1/2 -translate-y-1/2 bg-white/10 hover:bg-white/20 backdrop-blur-sm text-white rounded-full w-12 h-12 md:w-14 md:h-14 flex items-center justify-center transition-all duration-300 hover:scale-110 shadow-lg"
                                    aria-label="Previous">
                                    <svg class="w-6 h-6 md:w-8 md:h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                                    </svg>
                                </button>
                                <button 
                                    x-on:click="next()" 
                                    class="absolute right-4 md:right-8 top-1/2 -translate-y-1/2 bg-white/10 hover:bg-white/20 backdrop-blur-sm text-white rounded-full w-12 h-12 md:w-14 md:h-14 flex items-center justify-center transition-all duration-300 hover:scale-110 shadow-lg"
                                    aria-label="Next">
                                    <svg class="w-6 h-6 md:w-8 md:h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                    </svg>
                                </button>
                            </div>
                        </template>
                    </div>

                    {{-- Bottom Info Bar --}}
                    <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black/80 via-black/50 to-transparent p-6">
                        {{-- Album Title --}}
                        <div class="max-w-7xl mx-auto mb-4">
                            <div class="bg-white/10 backdrop-blur-md rounded-xl p-4 border border-white/20">
                                <h2 class="text-white text-xl md:text-2xl font-bold text-center" x-text="albumTitle"></h2>
                            </div>
                        </div>

                        {{-- Individual Image Title & Counter --}}
                        <div class="max-w-7xl mx-auto text-center space-y-2">
                            <h3 class="text-gray-200 text-base md:text-lg font-medium" x-text="titles[index] || 'Foto ' + (index + 1)"></h3>
                            <p class="text-gray-400 text-sm" x-text="`${index + 1} dari ${images.length} foto`"></p>
                        </div>

                        {{-- Thumbnail Strip --}}
                        <template x-if="images.length > 1">
                            <div class="flex items-center justify-center gap-2 mt-4 overflow-x-auto max-w-full pb-2 scrollbar-thin scrollbar-thumb-white/20 scrollbar-track-transparent">
                                <template x-for="(img, i) in images" :key="i">
                                    <img 
                                        :src="img"
                                        @click="index = i"
                                        class="w-16 h-12 md:w-20 md:h-16 object-cover rounded-lg cursor-pointer transition-all duration-300 flex-shrink-0"
                                        :class="i === index 
                                            ? 'ring-2 ring-orange-500 scale-110 opacity-100' 
                                            : 'ring-1 ring-white/30 opacity-50 hover:opacity-80 hover:scale-105'"
                                        :alt="`Thumbnail ${i + 1}`"
                                    >
                                </template>
                            </div>
                        </template>
                    </div>
                </div>
            </template>
        </div>
    </x-layouts.landing>


<style>
    @keyframes fade-in {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .fade-in {
        animation: fade-in 0.6s ease-out;
    }

    /* Scrollbar styling */
    .scrollbar-thin::-webkit-scrollbar {
        height: 6px;
    }

    .scrollbar-thin::-webkit-scrollbar-track {
        background: transparent;
    }

    .scrollbar-thin::-webkit-scrollbar-thumb {
        background: rgba(255, 255, 255, 0.2);
        border-radius: 3px;
    }

    .scrollbar-thin::-webkit-scrollbar-thumb:hover {
        background: rgba(255, 255, 255, 0.3);
    }

    /* Line clamp utility */
    .line-clamp-2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
</style>