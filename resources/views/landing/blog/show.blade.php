<style>
    .article-content {
        transition: all 0.3s ease;
        text-align: justify;
        line-height: 1.8;
    }

    .tag-item {
        transition: all 0.3s ease;
    }

    .tag-item:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(59, 130, 246, 0.3);
    }

    .sidebar-card {
        transition: all 0.3s ease;
    }

    .sidebar-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
    }

    .meta-badge {
        backdrop-filter: blur(10px);
        background: rgba(59, 130, 246, 0.1);
    }

    @keyframes slideIn {
        from {
            opacity: 0;
            transform: translateY(20px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .animate-slide-in {
        animation: slideIn 0.6s ease-out;
    }

    .article-content p {
        margin-bottom: 1.25em;
        text-align: justify;
    }

    .article-content p:last-child {
        margin-bottom: 0;
    }

    .video-thumbnail {
        position: relative;
        overflow: hidden;
    }

    .video-thumbnail::after {
        content: '';
        position: absolute;
        inset: 0;
        background: linear-gradient(to top, rgba(0, 0, 0, 0.6), transparent);
        pointer-events: none;
    }

    .play-button {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        width: 60px;
        height: 60px;
        background: rgba(255, 255, 255, 0.95);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s ease;
        pointer-events: none;
    }

    .video-thumbnail:hover .play-button {
        transform: translate(-50%, -50%) scale(1.1);
        background: white;
    }

    /* 🟢 Modal image */
    #articleImageModal {
        transition: opacity 0.3s ease;
    }

    #articleImageModal.hidden {
        opacity: 0;
        pointer-events: none;
    }

    #articleImageModal.flex {
        opacity: 1;
    }

    /* 🟢 FIX IMAGE DISPLAY */
    .featured-image {
        display: none !important;
        width: 100%;
        height: auto;
        object-fit: contain;
        background-color: #000;
        opacity: 0;
        transition: opacity .3s ease-in-out;
    }

    .featured-image.active {
        display: block !important;
        opacity: 1;
    }
</style>

<x-layouts.landing>
    @section('title', $blog->title)

    <div class="bg-gradient-to-b from-gray-50 to-white dark:from-neutral-900 dark:to-neutral-950 py-8 md:py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- 🧭 Breadcrumb --}}
            <nav class="flex items-center gap-2 text-sm text-gray-600 dark:text-neutral-400 mb-6 md:mb-8 animate-slide-in"
                aria-label="Breadcrumb">
                <a href="/" class="hover:text-blue-600 dark:hover:text-blue-400 transition-colors">Home</a>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                </svg>
                <a href="/blog" class="hover:text-blue-600 dark:hover:text-blue-400 transition-colors">Blog</a>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                </svg>
                <span class="text-gray-900 dark:text-neutral-100 font-medium truncate">Article</span>
            </nav>
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 md:gap-8">

                {{-- 📰 MAIN ARTICLE --}}
                <article class="lg:col-span-2 animate-slide-in">
                    <div
                        class="bg-white dark:bg-neutral-800 rounded-xl md:rounded-2xl shadow-xl overflow-hidden border border-gray-100 dark:border-neutral-700">

                        {{-- 📸 FEATURED IMAGES --}}
                        @if ($blog->images && count($blog->images) > 0)
                            <div id="article-featured-gallery" class="relative group w-full bg-black">
                                {{-- Loop semua gambar --}}
                                @foreach ($blog->images as $index => $image)
                                    <img src="{{ asset('storage/' . $image) }}"
                                        alt="{{ $blog->title }} {{ $index + 1 }}"
                                        class="featured-image {{ $index === 0 ? 'active' : '' }}"
                                        data-index="{{ $index }}">
                                @endforeach

                                {{-- Navigasi jika lebih dari 1 gambar --}}
                                @if (count($blog->images) > 1)
                                    <button id="prevFeatureBtn"
                                        class="absolute top-1/2 left-4 -translate-y-1/2 text-white bg-black/50 hover:bg-black/70
                       rounded-full p-2 md:p-3 transition hidden group-hover:flex items-center justify-center z-20">
                                        ←
                                    </button>
                                    <button id="nextFeatureBtn"
                                        class="absolute top-1/2 right-4 -translate-y-1/2 text-white bg-black/50 hover:bg-black/70
                       rounded-full p-2 md:p-3 transition hidden group-hover:flex items-center justify-center z-20">
                                        →
                                    </button>
                                @endif
                            </div>
                        @endif


                        <div class="p-4 sm:p-6 md:p-8 lg:p-10">
                            {{-- Meta Info --}}
                            <div class="flex flex-wrap items-center gap-2 md:gap-3 mb-4 md:mb-6">
                                <div
                                    class="meta-badge inline-flex items-center gap-1.5 md:gap-2 px-3 md:px-4 py-1.5 md:py-2 rounded-full border border-blue-200 dark:border-blue-800">
                                    <svg class="w-3.5 h-3.5 md:w-4 md:h-4 text-blue-600 dark:text-blue-400"
                                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                    <time datetime="{{ $blog->created_at->format('Y-m-d') }}"
                                        class="text-xs md:text-sm font-medium text-gray-700 dark:text-neutral-300">
                                        {{ $blog->created_at->format('d M Y') }}
                                    </time>
                                </div>
                                <div
                                    class="meta-badge inline-flex items-center gap-1.5 md:gap-2 px-3 md:px-4 py-1.5 md:py-2 rounded-full border border-purple-200 dark:border-purple-800">
                                    <svg class="w-3.5 h-3.5 md:w-4 md:h-4 text-purple-600 dark:text-purple-400"
                                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                    </svg>
                                    <span class="text-xs md:text-sm font-medium text-gray-700 dark:text-neutral-300">
                                        {{ $blog->user->name }}
                                    </span>
                                </div>
                            </div>

                            <h1
                                class="text-2xl sm:text-3xl md:text-4xl font-bold mb-4 md:mb-6 text-gray-900 dark:text-neutral-100 leading-tight">
                                {{ $blog->title }}
                            </h1>

                            <div
                                class="w-16 md:w-20 h-1 bg-gradient-to-r from-blue-600 to-purple-600 rounded-full mb-6 md:mb-8">
                            </div>

                            {{-- 🖋️ Article Content --}}
                            <div
                                class="article-content prose prose-sm md:prose-lg dark:prose-invert max-w-none text-gray-700 dark:text-neutral-300 leading-relaxed">
                                {!! $blog->description !!}
                            </div>

                            {{-- 🏷️ Tags --}}
                            @if ($blog->tags && count($blog->tags) > 0)
                                <div
                                    class="mt-8 md:mt-10 pt-6 md:pt-8 border-t border-gray-200 dark:border-neutral-700">
                                    <div class="flex items-center gap-2 md:gap-3 mb-3 md:mb-4">
                                        <svg class="w-4 h-4 md:w-5 md:h-5 text-blue-600 dark:text-blue-400"
                                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                                        </svg>
                                        <h4 class="font-bold text-base md:text-lg text-gray-900 dark:text-neutral-100">
                                            Tags</h4>
                                    </div>
                                    <div class="flex flex-wrap gap-2 md:gap-3">
                                        @foreach ($blog->tags as $tag)
                                            <span
                                                class="tag-item inline-flex items-center gap-1 bg-gradient-to-r from-blue-50 to-purple-50 dark:from-blue-900/20 dark:to-purple-900/20 text-blue-700 dark:text-blue-300 px-3 md:px-4 py-1.5 md:py-2 rounded-full text-xs md:text-sm font-semibold border border-blue-200 dark:border-blue-800 cursor-pointer">
                                                #{{ $tag }}
                                            </span>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </article>
                {{-- Sidebar --}}
                <aside class="lg:col-span-1 space-y-4 md:space-y-6" x-data="{
                    showModal: false,
                    videoSrc: '',
                    openModal(src) {
                        this.videoSrc = src;
                        this.showModal = true;
                        document.body.style.overflow = 'hidden';
                    },
                    closeModal() {
                        this.showModal = false;
                        this.videoSrc = '';
                        document.body.style.overflow = '';
                    }
                }"
                    x-on:keydown.escape.window="closeModal()">

                    {{-- Latest News --}}
                    <div
                        class="sidebar-card bg-white dark:bg-neutral-800 rounded-xl md:rounded-2xl shadow-xl p-4 md:p-6 border border-gray-100 dark:border-neutral-700">
                        <div class="flex items-center justify-between gap-3 mb-4 md:mb-6">
                            <div class="flex items-center gap-2 md:gap-3">
                                <div class="w-1 h-6 md:h-8 bg-gradient-to-b from-blue-600 to-purple-600 rounded-full">
                                </div>
                                <h2 class="font-bold text-lg md:text-xl text-gray-900 dark:text-neutral-100">Berita
                                    Terbaru</h2>
                            </div>
                            <a href="{{ route('blog.index') }}"
                                class="text-xs md:text-sm text-blue-600 dark:text-blue-400 hover:underline whitespace-nowrap">Semua</a>
                        </div>
                        <x-latest-news :blogs="$latestBlogs ?? null" />
                    </div>

                    {{-- Gallery Foto --}}
                    <div
                        class="sidebar-card bg-white dark:bg-neutral-800 rounded-xl md:rounded-2xl shadow-xl p-4 md:p-6 border border-gray-100 dark:border-neutral-700">
                        <div class="flex items-center justify-between gap-3 mb-4 md:mb-6">
                            <div class="flex items-center gap-2 md:gap-3">
                                <div class="w-1 h-6 md:h-8 bg-gradient-to-b from-blue-600 to-purple-600 rounded-full">
                                </div>
                                <h2 class="font-bold text-lg md:text-xl text-gray-900 dark:text-neutral-100">Gallery
                                    Foto</h2>
                            </div>
                            <a href="{{ route('gallery.foto') }}"
                                class="text-xs md:text-sm text-blue-600 dark:text-blue-400 hover:underline whitespace-nowrap">
                                Semua
                            </a>
                        </div>

                        @if ($galleryPhotos->count())
                            <div class="relative rounded-lg md:rounded-xl overflow-hidden"
                                data-hs-carousel='{"isAutoPlay": true, "interval": 3500}'>
                                <div
                                    class="hs-carousel relative overflow-hidden w-full h-48 md:h-56 rounded-lg md:rounded-xl">
                                    <div
                                        class="hs-carousel-body absolute top-0 bottom-0 start-0 flex transition-transform duration-700 ease-in-out">
                                        @foreach ($galleryPhotos as $gallery)
                                            @php $image = $gallery->images->first(); @endphp
                                            @if ($image)
                                                <div class="hs-carousel-slide relative flex-shrink-0 w-full">
                                                    <a href="{{ route('gallery.photos.show', $gallery->slug) }}"
                                                        class="block w-full h-48 md:h-56 overflow-hidden rounded-lg md:rounded-xl group">
                                                        <img src="{{ asset('storage/' . ltrim($image->file, '/')) }}"
                                                            class="w-full h-48 md:h-56 object-cover group-hover:scale-105 transition-transform duration-500"
                                                            alt="{{ $gallery->title }}" loading="lazy">
                                                        <div
                                                            class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                                        </div>
                                                    </a>
                                                </div>
                                            @endif
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        @else
                            <p class="text-gray-500 dark:text-neutral-400 text-xs md:text-sm text-center py-6 md:py-8">
                                Tidak ada foto tersedia</p>
                        @endif
                    </div>

                    {{-- Gallery Video --}}
                    <div
                        class="sidebar-card bg-white dark:bg-neutral-800 rounded-xl md:rounded-2xl shadow-xl p-4 md:p-6 border border-gray-100 dark:border-neutral-700">
                        <div class="flex items-center justify-between gap-3 mb-4 md:mb-6">
                            <div class="flex items-center gap-2 md:gap-3">
                                <div class="w-1 h-6 md:h-8 bg-gradient-to-b from-purple-600 to-pink-600 rounded-full">
                                </div>
                                <h2 class="font-bold text-lg md:text-xl text-gray-900 dark:text-neutral-100">Gallery
                                    Video</h2>
                            </div>
                            <a href="{{ route('gallery.video') }}"
                                class="text-xs md:text-sm text-purple-600 dark:text-purple-400 hover:underline whitespace-nowrap">
                                Semua
                            </a>
                        </div>

                        @if ($galleryVideos->count())
                            <div class="relative rounded-lg md:rounded-xl overflow-hidden"
                                data-hs-carousel='{"isAutoPlay": true, "interval": 4000}'>
                                <div
                                    class="hs-carousel relative overflow-hidden w-full h-48 md:h-56 rounded-lg md:rounded-xl">
                                    <div
                                        class="hs-carousel-body absolute top-0 bottom-0 start-0 flex transition-transform duration-700 ease-in-out">
                                        @foreach ($galleryVideos as $gallery)
                                            @php $item = $gallery->images->first(); @endphp
                                            @if ($item)
                                                <div class="hs-carousel-slide relative flex-shrink-0 w-full">
                                                    <div class="video-thumbnail block w-full h-48 md:h-56 rounded-lg md:rounded-xl overflow-hidden group relative cursor-pointer"
                                                        @click="openModal('{{ $item->embed_url ?? asset('storage/' . $item->file) }}')">
                                                        @if ($item->embed_url)
                                                            <iframe src="{{ $item->embed_url }}"
                                                                class="w-full h-48 md:h-56 rounded-lg md:rounded-xl pointer-events-none"
                                                                loading="lazy"
                                                                title="{{ $gallery->title }}"></iframe>
                                                        @else
                                                            <video class="w-full h-48 md:h-56 object-cover" muted loop
                                                                playsinline preload="metadata">
                                                                <source src="{{ asset('storage/' . $item->file) }}"
                                                                    type="video/mp4">
                                                                Browser Anda tidak mendukung video.
                                                            </video>
                                                        @endif
                                                        <div class="play-button">
                                                            <svg class="w-5 h-5 md:w-6 md:h-6 text-gray-900 ml-1"
                                                                fill="currentColor" viewBox="0 0 24 24">
                                                                <path d="M8 5v14l11-7z" />
                                                            </svg>
                                                        </div>
                                                        <div
                                                            class="absolute inset-0 flex items-end pointer-events-none">
                                                            <div
                                                                class="p-2 md:p-3 text-white text-xs md:text-sm font-semibold truncate w-full">
                                                                {{ $gallery->title }}
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endif
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        @else
                            <p class="text-gray-500 dark:text-neutral-400 text-xs md:text-sm text-center py-6 md:py-8">
                                Tidak ada video tersedia</p>
                        @endif
                    </div>

                    {{-- Modal Video --}}
                    <template x-if="showModal">
                        <div x-cloak
                            class="fixed inset-0 z-50 flex items-center justify-center bg-black/80 backdrop-blur-sm p-4"
                            @click.self="closeModal()" x-transition:enter="transition ease-out duration-300"
                            x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                            x-transition:leave="transition ease-in duration-200"
                            x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" role="dialog"
                            aria-modal="true">
                            <div class="relative max-w-4xl w-full">
                                <button
                                    class="absolute -top-10 md:-top-12 right-0 text-white bg-red-600 hover:bg-red-700 rounded-full w-9 h-9 md:w-10 md:h-10 flex items-center justify-center text-lg md:text-xl font-bold z-50 transition-colors"
                                    @click="closeModal()" aria-label="Tutup video">
                                    ✕
                                </button>

                                <template x-if="videoSrc.includes('http')">
                                    <iframe :src="videoSrc"
                                        class="w-full aspect-video rounded-lg md:rounded-xl shadow-2xl" allowfullscreen
                                        title="Video player"></iframe>
                                </template>

                                <template x-if="!videoSrc.includes('http')">
                                    <video :src="videoSrc" controls autoplay
                                        class="w-full aspect-video rounded-lg md:rounded-xl shadow-2xl bg-black"></video>
                                </template>
                            </div>
                        </div>
                    </template>

                </aside>
            </div>
        </div>
    </div>

    {{-- 🟢 MODAL PREVIEW GAMBAR ARTIKEL --}}
    <div id="articleImageModal"
        class="fixed inset-0 hidden items-center justify-center bg-black/90 backdrop-blur-sm z-50 transition-opacity duration-300">
        <div class="relative max-w-6xl w-full p-4 flex flex-col items-center">
            <button id="closeArticleModal"
                class="absolute top-4 right-4 text-white bg-red-600 rounded-full w-9 h-9 flex items-center justify-center hover:bg-red-700 text-lg">
                ✖
            </button>

            {{-- Container Zoomable --}}
            <div id="zoomContainer" class="overflow-hidden cursor-grab rounded-lg">
                <img id="articleModalImage" src="" alt="Preview"
                    class="rounded-lg max-h-[85vh] object-contain transition-transform duration-300 select-none" />
            </div>

            <div class="flex justify-between w-full text-white text-sm mt-4">
                <button id="articlePrevBtn"
                    class="px-3 py-1 rounded bg-white/20 hover:bg-white/30 disabled:opacity-30">← Sebelumnya</button>
                <span id="articleImageCounter"></span>
                <button id="articleNextBtn"
                    class="px-3 py-1 rounded bg-white/20 hover:bg-white/30 disabled:opacity-30">Selanjutnya →</button>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const modal = document.getElementById('articleImageModal');
            const modalImg = document.getElementById('articleModalImage');
            const counter = document.getElementById('articleImageCounter');
            const prevBtn = document.getElementById('articlePrevBtn');
            const nextBtn = document.getElementById('articleNextBtn');
            const closeBtn = document.getElementById('closeArticleModal');
            const zoomContainer = document.getElementById('zoomContainer');
            const featuredImgs = document.querySelectorAll('.featured-image');
            const prevFeatureBtn = document.getElementById('prevFeatureBtn');
            const nextFeatureBtn = document.getElementById('nextFeatureBtn');

            let current = 0;
            let scale = 1,
                originX = 0,
                originY = 0,
                isDragging = false,
                startX = 0,
                startY = 0;

            featuredImgs.forEach((img, index) => {
                img.addEventListener('click', () => {
                    current = index;
                    openModal();
                });
            });

            function openModal() {
                modal.classList.remove('hidden');
                modal.classList.add('flex');
                document.body.classList.add('overflow-hidden');
                updateModal();
            }

            function closeModal() {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
                document.body.classList.remove('overflow-hidden');
                resetZoom();
            }
            closeBtn.addEventListener('click', closeModal);

            function updateModal() {
                modalImg.src = featuredImgs[current].src;
                counter.textContent = `${current + 1} / ${featuredImgs.length}`;
                prevBtn.disabled = current === 0;
                nextBtn.disabled = current === featuredImgs.length - 1;
                resetZoom();
            }

            prevBtn.addEventListener('click', () => {
                if (current > 0) {
                    current--;
                    updateModal();
                }
            });
            nextBtn.addEventListener('click', () => {
                if (current < featuredImgs.length - 1) {
                    current++;
                    updateModal();
                }
            });

            modal.addEventListener('click', (e) => {
                if (e.target === modal) closeModal();
            });

            document.addEventListener('keydown', (e) => {
                if (modal.classList.contains('hidden')) return;
                if (e.key === 'Escape') closeModal();
                if (e.key === 'ArrowRight') nextBtn.click();
                if (e.key === 'ArrowLeft') prevBtn.click();
            });

            if (prevFeatureBtn && nextFeatureBtn) {
                function showImage(i) {
                    featuredImgs.forEach((img, idx) =>
                        img.classList.toggle('active', idx === i)
                    );
                }
                prevFeatureBtn.addEventListener('click', () => {
                    current = (current - 1 + featuredImgs.length) % featuredImgs.length;
                    showImage(current);
                });
                nextFeatureBtn.addEventListener('click', () => {
                    current = (current + 1) % featuredImgs.length;
                    showImage(current);
                });
            }

            zoomContainer.addEventListener('wheel', (e) => {
                e.preventDefault();
                const delta = e.deltaY > 0 ? -0.1 : 0.1;
                scale = Math.min(Math.max(1, scale + delta), 4);
                modalImg.style.transform = `scale(${scale}) translate(${originX}px, ${originY}px)`;
            });

            zoomContainer.addEventListener('mousedown', (e) => {
                if (scale <= 1) return;
                isDragging = true;
                zoomContainer.style.cursor = 'grabbing';
                startX = e.clientX;
                startY = e.clientY;
            });

            zoomContainer.addEventListener('mousemove', (e) => {
                if (!isDragging) return;
                const dx = (e.clientX - startX) / 100;
                const dy = (e.clientY - startY) / 100;
                originX += dx;
                originY += dy;
                modalImg.style.transform = `scale(${scale}) translate(${originX}px, ${originY}px)`;
                startX = e.clientX;
                startY = e.clientY;
            });

            zoomContainer.addEventListener('mouseup', () => {
                isDragging = false;
                zoomContainer.style.cursor = 'grab';
            });

            zoomContainer.addEventListener('mouseleave', () => {
                isDragging = false;
                zoomContainer.style.cursor = 'grab';
            });

            let pinchStartDist = 0;
            zoomContainer.addEventListener('touchstart', (e) => {
                if (e.touches.length === 2) {
                    pinchStartDist = Math.hypot(
                        e.touches[0].pageX - e.touches[1].pageX,
                        e.touches[0].pageY - e.touches[1].pageY
                    );
                }
            });

            zoomContainer.addEventListener('touchmove', (e) => {
                if (e.touches.length === 2) {
                    const dist = Math.hypot(
                        e.touches[0].pageX - e.touches[1].pageX,
                        e.touches[0].pageY - e.touches[1].pageY
                    );
                    const delta = (dist - pinchStartDist) * 0.005;
                    scale = Math.min(Math.max(1, scale + delta), 4);
                    modalImg.style.transform = `scale(${scale}) translate(${originX}px, ${originY}px)`;
                    pinchStartDist = dist;
                }
            });

            function resetZoom() {
                scale = 1;
                originX = 0;
                originY = 0;
                modalImg.style.transform = `scale(1) translate(0, 0)`;
            }
        });
    </script>

</x-layouts.landing>