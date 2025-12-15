
    <x-layouts.landing>
        @section('title', 'Galeri Video')

        {{-- Alpine.js Video Modal --}}
        <div 
            x-data="{
                showModal: false,
                currentVideo: null,
                currentTitle: '',
                currentDate: '',
                isEmbed: false,
                openModal(video, title, date, isEmbed) {
                    this.currentVideo = video;
                    this.currentTitle = title;
                    this.currentDate = date;
                    this.isEmbed = isEmbed;
                    this.showModal = true;
                    document.body.style.overflow = 'hidden';
                },
                close() {
                    this.showModal = false;
                    document.body.style.overflow = '';
                    this.currentVideo = null;
                },
                handleKeydown(e) {
                    if (!this.showModal) return;
                    if (e.key === 'Escape') this.close();
                }
            }"
            x-init="window.addEventListener('keydown', e => handleKeydown(e))"
        >
            {{-- Header Section --}}
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 mb-8">
                <div class="text-center space-y-4">
                    <h1 class="text-4xl md:text-5xl font-bold bg-gradient-to-r from-purple-500 to-pink-600 bg-clip-text text-transparent">
                        Galeri Video
                    </h1>
                    <p class="text-gray-600 dark:text-gray-400 max-w-2xl mx-auto">
                        Dokumentasi video kegiatan dan momen berharga
                    </p>
                </div>
            </div>

            {{-- 🎥 VIDEO GRID --}}
            <section class="fade-in mb-16">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    @if($videos->count() > 0)
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                            @foreach ($videos as $video)
                                @php 
                                    $file = $video->images->first();
                                    $isEmbed = $file && $file->embed_url;
                                    $videoUrl = $isEmbed ? $file->embed_url : ($file && $file->file ? asset('storage/' . $file->file) : null);
                                    
                                    // Extract YouTube thumbnail
                                    $thumbnail = null;
                                    if ($isEmbed && preg_match('/youtube\.com\/embed\/([a-zA-Z0-9_-]+)/', $file->embed_url, $matches)) {
                                        $thumbnail = "https://img.youtube.com/vi/{$matches[1]}/maxresdefault.jpg";
                                    }
                                @endphp

                                @if($videoUrl)
                                    <div class="group relative">
                                        <div class="bg-white dark:bg-neutral-800 rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 overflow-hidden transform hover:-translate-y-2">
                                            {{-- Video Thumbnail/Preview --}}
                                            <div 
                                                class="relative aspect-video bg-gradient-to-br from-purple-100 to-pink-100 dark:from-neutral-700 dark:to-neutral-800 overflow-hidden cursor-pointer"
                                                x-on:click="openModal('{{ $videoUrl }}', '{{ addslashes($video->title) }}', '{{ $video->created_at->translatedFormat('d F Y') }}', {{ $isEmbed ? 'true' : 'false' }})"
                                            >
                                                @if($thumbnail)
                                                    {{-- YouTube Thumbnail --}}
                                                    <img 
                                                        src="{{ $thumbnail }}" 
                                                        alt="{{ $video->title }}"
                                                        class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500"
                                                        loading="lazy"
                                                    >
                                                @elseif($isEmbed)
                                                    {{-- Embed Preview --}}
                                                    <div class="absolute inset-0 flex items-center justify-center bg-gradient-to-br from-purple-500 to-pink-600">
                                                        <svg class="w-20 h-20 text-white opacity-80" fill="currentColor" viewBox="0 0 20 20">
                                                            <path d="M10 18a8 8 0 100-16 8 8 0 000 16zM9.555 7.168A1 1 0 008 8v4a1 1 0 001.555.832l3-2a1 1 0 000-1.664l-3-2z"/>
                                                        </svg>
                                                    </div>
                                                @else
                                                    {{-- Video File Preview --}}
                                                    <video 
                                                        class="w-full h-full object-cover"
                                                        preload="metadata"
                                                        muted
                                                    >
                                                        <source src="{{ $videoUrl }}#t=0.1" type="video/mp4">
                                                    </video>
                                                @endif

                                                {{-- Play Button Overlay --}}
                                                <div class="absolute inset-0 flex items-center justify-center bg-black/20 group-hover:bg-black/40 transition-all duration-300">
                                                    <div class="w-16 h-16 md:w-20 md:h-20 bg-white/90 backdrop-blur-sm rounded-full flex items-center justify-center shadow-xl transform group-hover:scale-110 transition-transform duration-300">
                                                        <svg class="w-8 h-8 md:w-10 md:h-10 text-purple-600 ml-1" fill="currentColor" viewBox="0 0 20 20">
                                                            <path d="M6.3 2.841A1.5 1.5 0 004 4.11V15.89a1.5 1.5 0 002.3 1.269l9.344-5.89a1.5 1.5 0 000-2.538L6.3 2.84z"/>
                                                        </svg>
                                                    </div>
                                                </div>

                                                {{-- Video Type Badge --}}
                                                <div class="absolute top-3 left-3 flex gap-2">
                                                    @if($isEmbed)
                                                        <span class="bg-red-600 text-white px-3 py-1 rounded-full text-xs font-semibold flex items-center gap-1.5">
                                                            <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20">
                                                                <path d="M10 12a2 2 0 100-4 2 2 0 000 4z"/>
                                                                <path fill-rule="evenodd" d="M.458 10C1.732 5.943 5.522 3 10 3s8.268 2.943 9.542 7c-1.274 4.057-5.064 7-9.542 7S1.732 14.057.458 10zM14 10a4 4 0 11-8 0 4 4 0 018 0z" clip-rule="evenodd"/>
                                                            </svg>
                                                            YouTube
                                                        </span>
                                                    @else
                                                        <span class="bg-purple-600 text-white px-3 py-1 rounded-full text-xs font-semibold flex items-center gap-1.5">
                                                            <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20">
                                                                <path fill-rule="evenodd" d="M4 3a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V5a2 2 0 00-2-2H4zm3 2h6v4H7V5zm8 8v2h1v-2h-1zm-2-2H7v4h6v-4zm2 0h1V9h-1v2zm1-4V5h-1v2h1zM5 5v2H4V5h1zm0 4H4v2h1V9zm-1 4h1v2H4v-2z" clip-rule="evenodd"/>
                                                            </svg>
                                                            Video
                                                        </span>
                                                    @endif
                                                </div>

                                                {{-- Duration Badge (optional - for video files) --}}
                                                @if(!$isEmbed)
                                                    <div class="absolute bottom-3 right-3 bg-black/70 backdrop-blur-sm text-white px-2 py-1 rounded text-xs font-semibold">
                                                        <svg class="w-3 h-3 inline-block mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/>
                                                        </svg>
                                                        Video
                                                    </div>
                                                @endif
                                            </div>

                                            {{-- Video Info --}}
                                            <div class="p-5">
                                                <h3 class="text-base md:text-lg font-bold text-gray-800 dark:text-white mb-2 line-clamp-2 group-hover:text-purple-600 dark:group-hover:text-purple-400 transition-colors">
                                                    {{ $video->title }}
                                                </h3>
                                                <div class="flex items-center gap-2 text-sm text-gray-500 dark:text-gray-400">
                                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                                        <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"/>
                                                    </svg>
                                                    <span>{{ $video->created_at->translatedFormat('d F Y') }}</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            @endforeach
                        </div>

                        {{-- Pagination --}}
                        @if($videos->hasPages())
                            <div class="mt-12">
                                {{ $videos->links('vendor.pagination.tailwind') }}
                            </div>
                        @endif
                    @else
                        {{-- Empty State --}}
                        <div class="text-center py-16">
                            <div class="inline-flex items-center justify-center w-24 h-24 bg-gradient-to-br from-purple-100 to-pink-100 dark:from-neutral-800 dark:to-neutral-700 rounded-full mb-6">
                                <svg class="w-12 h-12 text-purple-500 dark:text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                                </svg>
                            </div>
                            <h3 class="text-xl font-semibold text-gray-700 dark:text-gray-300 mb-2">
                                Belum Ada Video
                            </h3>
                            <p class="text-gray-500 dark:text-gray-400">
                                Video dokumentasi akan ditampilkan di sini.
                            </p>
                        </div>
                    @endif
                </div>
            </section>

            {{-- 🎬 VIDEO MODAL --}}
            <template x-if="showModal">
                <div 
                    x-cloak
                    x-show="showModal"
                    x-transition.opacity.duration.300ms
                    class="fixed inset-0 z-50 flex flex-col items-center justify-center bg-black/95 backdrop-blur-md p-4"
                    x-on:click.self="close()"
                >
                    {{-- Top Bar dengan Close Button --}}
                    <div class="absolute top-0 left-0 right-0 p-4 flex items-center justify-between bg-gradient-to-b from-black/70 to-transparent z-10">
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

                    {{-- Video Container --}}
                    <div class="relative max-w-6xl w-full">
                        <div class="aspect-video bg-black rounded-xl overflow-hidden shadow-2xl">
                            <template x-if="isEmbed">
                                <iframe 
                                    x-bind:src="currentVideo" 
                                    class="w-full h-full"
                                    allowfullscreen
                                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                ></iframe>
                            </template>
                            <template x-if="!isEmbed">
                                <video 
                                    x-bind:src="currentVideo"
                                    class="w-full h-full"
                                    controls
                                    autoplay
                                    controlsList="nodownload"
                                >
                                    Your browser does not support the video tag.
                                </video>
                            </template>
                        </div>

                        {{-- Video Info --}}
                        <div class="mt-6 bg-white/10 backdrop-blur-md rounded-xl p-6 border border-white/20">
                            <h2 class="text-white text-xl md:text-2xl font-bold mb-2" x-text="currentTitle"></h2>
                            <div class="flex items-center gap-2 text-gray-300">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"/>
                                </svg>
                                <span x-text="currentDate"></span>
                            </div>
                        </div>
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

    .line-clamp-2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    /* Hide scrollbar for Chrome, Safari and Opera */
    .aspect-video::-webkit-scrollbar {
        display: none;
    }

    /* Hide scrollbar for IE, Edge and Firefox */
    .aspect-video {
        -ms-overflow-style: none;
        scrollbar-width: none;
    }
</style>