@push('styles')
    <style>
        .hero-img.landscape {
            object-fit: cover;
        }

        .hero-img.portrait {
            object-fit: cover;
            object-position: top center;
            /* object-fit: contain;
                                    background: rgba(0, 0, 0, 0.4); */
        }
    </style>
@endpush
<div>
    <section id="announcement" class="scroll-mt-14 py-12 md:py-20 bg-gray-50 dark:bg-neutral-900">
        <div class="container mx-auto px-4">

            {{-- Section Header --}}
            <div class="text-center mb-8 md:mb-12">
                <div class="inline-block">
                    <span
                        class="text-indigo-600 dark:text-indigo-400 font-semibold text-sm uppercase tracking-wider">Publikasi</span>
                    <h2 class="text-3xl md:text-4xl font-bold text-gray-900 dark:text-white mt-2 mb-3">Berita Terbaru
                    </h2>
                    <div class="h-1 w-20 bg-gradient-to-r from-indigo-600 to-indigo-400 mx-auto rounded-full"></div>
                </div>
                <p class="text-gray-600 dark:text-neutral-300 mt-4 max-w-2xl mx-auto text-sm md:text-base px-4">
                    Temukan informasi dan berita terkini seputar transportasi dan perhubungan di Kalimantan Tengah
                </p>
            </div>

            {{-- Grid --}}
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 md:gap-8">

                {{-- 🔹 BERITA UTAMA --}}
                <div class="col-span-1 md:col-span-2 lg:col-span-2">
                    <div
                        class="bg-gradient-to-br from-indigo-50 to-white dark:from-neutral-800 dark:to-neutral-900 rounded-xl md:rounded-2xl p-4 md:p-6 shadow-lg h-full flex flex-col justify-between">

                        {{-- Tab Header --}}
                        <div class="flex gap-2 md:gap-3 mb-4 md:mb-6">
                            <button
                                class="tab-btn active px-4 md:px-6 py-2 md:py-2.5 rounded-lg font-semibold text-xs md:text-sm transition-all duration-300">
                                🔥 Berita Utama
                            </button>
                        </div>

                        {{-- Slider --}}
                        <div class="relative group flex-1">
                            <div class="swiper newsSwiper rounded-lg md:rounded-xl overflow-hidden h-[420px]">
                                <div class="swiper-wrapper">
                                    @foreach ($latestNews as $item)
                                        <div class="swiper-slide">
                                            <div
                                                class="relative bg-white dark:bg-neutral-800 rounded-xl overflow-hidden shadow-md hover:shadow-xl transition-all duration-500 group/card">

                                                {{-- Gambar --}}
                                                <div class="relative h-56 sm:h-64 md:h-72 overflow-hidden w-full">
                                                    <img src="{{ $item->images ? asset('storage/' . $item->images[0]) : asset('images/no-image.jpg') }}"
                                                        class="hero-img w-full h-full transition-transform duration-[10000ms] ease-out scale-100 group-hover/card:scale-110"
                                                        onload="
            const img = this;
            if (img.naturalWidth > img.naturalHeight) {
                img.classList.add('landscape');
            } else {
                img.classList.add('portrait');
            }
        "
                                                        alt="{{ $item->title }}">
                                                    <div
                                                        class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/30 to-transparent">
                                                    </div>

                                                    {{-- Badge Breaking News --}}
                                                    @if ($item->created_at->diffInDays(now()) <= 7)
                                                        <div class="absolute top-3 md:top-4 left-3 md:left-4">
                                                            <span
                                                                class="bg-red-600 text-white px-2 md:px-3 py-1 rounded-full text-xs font-bold uppercase shadow-lg">
                                                                Breaking News
                                                            </span>
                                                        </div>
                                                    @endif

                                                    {{-- Tanggal --}}
                                                    <div
                                                        class="absolute top-3 md:top-4 right-3 md:right-4 bg-white/90 dark:bg-neutral-800/90 backdrop-blur-sm rounded-lg px-2 md:px-3 py-1.5 md:py-2 text-center shadow-lg">
                                                        <div
                                                            class="text-xl md:text-2xl font-bold text-indigo-600 dark:text-indigo-400 leading-none">
                                                            {{ $item->created_at->format('d') }}
                                                        </div>
                                                        <div
                                                            class="text-xs text-gray-600 dark:text-neutral-300 font-medium">
                                                            {{ $item->created_at->format('M Y') }}
                                                        </div>
                                                    </div>
                                                </div>

                                                {{-- Konten --}}
                                                <div class="p-4 md:p-6">
                                                    <div
                                                        class="flex flex-col sm:flex-row items-start sm:items-center gap-1.5 sm:gap-3 text-xs text-gray-500 dark:text-neutral-400 mb-3">
                                                        <span class="flex items-center gap-1">
                                                            <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                                viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                                    stroke-width="2"
                                                                    d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                            </svg>
                                                            {{ $item->created_at->diffForHumans() }}
                                                        </span>
                                                        <span class="text-gray-400 hidden sm:inline">•</span>
                                                        <span class="flex items-center gap-1">
                                                            <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                                viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                                    stroke-width="2"
                                                                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                                            </svg>
                                                            {{ $item->user->name ?? 'Admin' }}
                                                        </span>
                                                    </div>

                                                    <h3
                                                        class="text-lg md:text-xl font-bold text-gray-900 dark:text-white mb-3 line-clamp-2 group-hover/card:text-indigo-600 dark:group-hover/card:text-indigo-400 transition-colors">
                                                        <a
                                                            href="{{ route('blog.show', $item->slug) }}">{{ $item->title }}</a>
                                                    </h3>

                                                    <p
                                                        class="text-gray-600 dark:text-neutral-300 text-sm line-clamp-2 mb-4">
                                                        {{ Str::limit(strip_tags($item->content ?? ''), 100) }}
                                                    </p>

                                                    <a href="{{ route('blog.show', $item->slug) }}"
                                                        class="inline-flex items-center gap-2 text-indigo-600 dark:text-indigo-400 font-semibold text-sm hover:gap-3 transition-all group/link">
                                                        Baca Selengkapnya
                                                        <svg class="w-4 h-4 transform group-hover/link:translate-x-1 transition-transform"
                                                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                                                        </svg>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>

                            {{-- Navigasi --}}
                            <button
                                class="swiper-button-prev-news absolute left-2 md:left-4 top-1/2 -translate-y-1/2 z-10 w-10 h-10 md:w-12 md:h-12 bg-white dark:bg-neutral-800 text-indigo-600 dark:text-indigo-400 rounded-full shadow-xl opacity-80 hover:opacity-100 transition-all duration-300 hover:scale-110 flex items-center justify-center">
                                <svg class="w-5 h-5 md:w-6 md:h-6" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 19l-7-7 7-7" />
                                </svg>
                            </button>
                            <button
                                class="swiper-button-next-news absolute right-2 md:right-4 top-1/2 -translate-y-1/2 z-10 w-10 h-10 md:w-12 md:h-12 bg-white dark:bg-neutral-800 text-indigo-600 dark:text-indigo-400 rounded-full shadow-xl opacity-80 hover:opacity-100 transition-all duration-300 hover:scale-110 flex items-center justify-center">
                                <svg class="w-5 h-5 md:w-6 md:h-6" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 5l7 7-7 7" />
                                </svg>
                            </button>

                            <div class="swiper-pagination-news mt-4 md:mt-6 !relative"></div>
                        </div>
                    </div>
                </div>

                {{-- 🔹 BERITA LAINNYA --}}
                <div class="col-span-1">
                    <div
                        class="bg-white dark:bg-neutral-800 rounded-xl md:rounded-2xl p-4 md:p-6 shadow-lg h-full flex flex-col">

                        {{-- Header --}}
                        <div
                            class="flex items-center justify-between mb-4 md:mb-6 pb-3 border-b-2 border-indigo-600 dark:border-indigo-400">
                            <h3
                                class="text-base md:text-lg font-bold text-gray-900 dark:text-white flex items-center gap-2">
                                <span
                                    class="w-1 md:w-1.5 h-5 md:h-6 bg-indigo-600 dark:bg-indigo-400 rounded-full"></span>
                                Berita Lainnya
                            </h3>
                            <a href="{{ route('blog.index') }}"
                                class="text-indigo-600 dark:text-indigo-400 hover:underline text-xs md:text-sm font-medium">
                                Lihat Semua
                            </a>
                        </div>

                        {{-- List Scrollable --}}
                        <div class="space-y-3 md:space-y-4 overflow-y-auto custom-scrollbar flex-1 max-h-[420px]">
                            @forelse($otherNews as $index => $item)
                                <article
                                    class="group/item flex gap-3 md:gap-4 p-2 md:p-3 rounded-xl hover:bg-gray-50 dark:hover:bg-neutral-700/50 transition-all duration-300 cursor-pointer border border-transparent hover:border-indigo-200 dark:hover:border-indigo-800">
                                    {{-- Number --}}
                                    <div class="flex-shrink-0 relative">
                                        <div
                                            class="w-8 h-8 md:w-9 md:h-9 rounded-full bg-gradient-to-br from-indigo-600 to-indigo-400 text-white flex items-center justify-center font-bold text-sm md:text-base shadow-md">
                                            {{ $index + 1 }}
                                        </div>
                                        @if ($item->is_pinned)
                                            <div
                                                class="absolute -top-1.5 -right-1.5 bg-white dark:bg-neutral-800 rounded-full p-0.5 shadow-md">
                                                <svg xmlns="http://www.w3.org/2000/svg"
                                                    class="w-4 h-4 md:w-5 md:h-5 text-red-500" fill="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path
                                                        d="M16 9V4h1c.55 0 1-.45 1-1s-.45-1-1-1H7c-.55 0-1 .45-1 1s.45 1 1 1h1v5c0 1.66-1.34 3-3 3v2h5.97v7l1 1 1-1v-7H19v-2c-1.66 0-3-1.34-3-3z" />
                                                </svg>
                                            </div>
                                        @endif
                                    </div>

                                    {{-- Thumbnail --}}
                                    <div
                                        class="relative flex-shrink-0 w-20 h-20 md:w-24 md:h-24 rounded-lg overflow-hidden shadow-md">
                                        <img src="{{ $item->images ? asset('storage/' . $item->images[0]) : asset('images/no-image.jpg') }}"
                                            class="w-full h-full object-cover transform group-hover/item:scale-110 transition-transform duration-500"
                                            alt="{{ $item->title }}">
                                    </div>

                                    {{-- Content --}}
                                    <div class="flex-1 min-w-0">
                                        <h4
                                            class="font-semibold text-sm md:text-base text-gray-900 dark:text-white line-clamp-2 mb-2 group-hover/item:text-indigo-600 dark:group-hover/item:text-indigo-400 transition-colors">
                                            <a href="{{ route('blog.show', $item->slug) }}">{{ $item->title }}</a>
                                        </h4>

                                        <div class="flex flex-wrap items-center gap-x-3 gap-y-1 text-xs md:text-sm">
                                            <div class="flex items-center gap-1.5 text-gray-600 dark:text-neutral-300">
                                                <svg class="w-4 h-4 flex-shrink-0" fill="none"
                                                    stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                                </svg>
                                                {{ $item->created_at->format('d M Y') }}
                                            </div>
                                            <span class="text-gray-400">•</span>
                                            <div class="flex items-center gap-1.5 text-gray-600 dark:text-neutral-300">
                                                <svg class="w-4 h-4 flex-shrink-0" fill="none"
                                                    stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                                </svg>
                                                {{ $item->user->name ?? 'Admin' }}
                                            </div>
                                        </div>
                                    </div>
                                </article>
                            @empty
                                <div class="text-center py-8 text-gray-500 dark:text-neutral-400 text-sm">Belum ada
                                    berita lainnya</div>
                            @endforelse
                        </div>

                        {{-- CTA --}}
                        <div class="mt-4 pt-4 border-t border-gray-200 dark:border-neutral-700">
                            <a href="{{ route('blog.index') }}"
                                class="block w-full bg-gradient-to-r from-indigo-600 to-indigo-500 hover:from-indigo-700 hover:to-indigo-600 text-white text-center px-6 py-3 rounded-xl font-semibold text-sm md:text-base shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-300">
                                <span class="flex items-center justify-center gap-2">
                                    Jelajahi Semua Berita
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M13 7l5 5m0 0l-5 5m5-5H6" />
                                    </svg>
                                </span>
                            </a>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
        <script>
            document.addEventListener("DOMContentLoaded", () => {
                const swiper = new Swiper(".newsSwiper", {
                    slidesPerView: 1,
                    spaceBetween: 20,
                    loop: true,
                    autoplay: {
                        delay: 5000,
                        disableOnInteraction: false,
                    },
                    speed: 800,
                    effect: "slide",
                    navigation: {
                        nextEl: ".swiper-button-next-news",
                        prevEl: ".swiper-button-prev-news",
                    },
                    pagination: {
                        el: ".swiper-pagination-news",
                        clickable: true,
                        dynamicBullets: true,
                    },
                    keyboard: {
                        enabled: true,
                        onlyInViewport: true,
                    },
                    breakpoints: {
                        768: {
                            spaceBetween: 30
                        },
                    },
                });

                // 🔹 Tambahkan indikator visual glowing
                const leftIndicator = document.createElement("div");
                const rightIndicator = document.createElement("div");
                leftIndicator.className = "key-indicator left";
                rightIndicator.className = "key-indicator right";

                // isi SVG panah
                leftIndicator.innerHTML = `
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                </svg>`;
                rightIndicator.innerHTML = `
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                </svg>`;

                // masukkan ke dalam swiper
                document.querySelector(".newsSwiper").append(leftIndicator, rightIndicator);

                // fungsi tampilkan indikator dengan efek getar halus
                const showIndicator = (direction) => {
                    const el = direction === "left" ? leftIndicator : rightIndicator;
                    el.classList.add("active", "shake");
                    setTimeout(() => el.classList.remove("active"), 800);
                    setTimeout(() => el.classList.remove("shake"), 500);
                };

                // 🔹 Keyboard control
                document.addEventListener("keydown", (e) => {
                    if (e.key === "ArrowLeft") {
                        swiper.slidePrev();
                        showIndicator("left");
                    } else if (e.key === "ArrowRight") {
                        swiper.slideNext();
                        showIndicator("right");
                    }
                });

                // 🔹 Tambahkan efek juga ke tombol UI swiper
                document.querySelector(".swiper-button-prev-news")?.addEventListener("click", () => showIndicator(
                    "left"));
                document.querySelector(".swiper-button-next-news")?.addEventListener("click", () => showIndicator(
                    "right"));
            });
        </script>
    @endpush


    @push('styles')
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
        <style>
            /* 🔵 Tombol Tab */
            .tab-btn {
                @apply bg-gradient-to-r from-indigo-600 to-indigo-500 text-white shadow-md;
            }

            .tab-btn.active {
                @apply shadow-lg;
            }

            /* 🔵 Pagination Bullet */
            .swiper-pagination-news .swiper-pagination-bullet {
                @apply w-2 h-2 bg-gray-300 dark:bg-neutral-600 opacity-100;
            }

            .swiper-pagination-news .swiper-pagination-bullet-active {
                @apply w-6 md:w-8 bg-indigo-600 dark:bg-indigo-400 rounded-full;
                transition: width 0.3s ease;
            }

            /* 🔵 Scrollbar Custom */
            .custom-scrollbar::-webkit-scrollbar {
                width: 4px;
            }

            @media (min-width: 768px) {
                .custom-scrollbar::-webkit-scrollbar {
                    width: 6px;
                }
            }

            .custom-scrollbar::-webkit-scrollbar-track {
                @apply bg-gray-100 dark:bg-neutral-700 rounded-full;
            }

            .custom-scrollbar::-webkit-scrollbar-thumb {
                @apply bg-indigo-400 dark:bg-indigo-600 rounded-full;
            }

            .custom-scrollbar::-webkit-scrollbar-thumb:hover {
                @apply bg-indigo-500 dark:bg-indigo-500;
            }

            /* 🔹 Keyboard Glow Indicators */
            .key-indicator {
                position: absolute;
                top: 50%;
                transform: translateY(-50%) scale(0.95);
                width: 44px;
                height: 44px;
                border-radius: 9999px;
                background: rgba(59, 130, 246, 0.15);
                box-shadow: 0 0 15px rgba(59, 130, 246, 0.3);
                display: flex;
                align-items: center;
                justify-content: center;
                opacity: 0;
                transition: all 0.3s ease;
                pointer-events: none;
                z-index: 30;
            }

            .key-indicator svg {
                width: 22px;
                height: 22px;
                stroke: #3b82f6;
                filter: drop-shadow(0 0 5px rgba(59, 130, 246, 0.8));
            }

            .key-indicator.left {
                left: 20px;
            }

            .key-indicator.right {
                right: 20px;
            }

            .key-indicator.active {
                opacity: 1;
                transform: translateY(-50%) scale(1.15);
                background: rgba(59, 130, 246, 0.35);
                box-shadow: 0 0 30px rgba(59, 130, 246, 0.8);
            }

            /* ✨ Efek Getar Halus */
            @keyframes shake-soft {
                0% {
                    transform: translateY(-50%) translateX(0) scale(1.1);
                }

                25% {
                    transform: translateY(-50%) translateX(-2px) scale(1.12);
                }

                50% {
                    transform: translateY(-50%) translateX(2px) scale(1.12);
                }

                75% {
                    transform: translateY(-50%) translateX(-1px) scale(1.12);
                }

                100% {
                    transform: translateY(-50%) translateX(0) scale(1.1);
                }
            }

            .shake {
                animation: shake-soft 0.35s ease-in-out;
            }

            /* 🌙 Dark Mode Adaptation */
            @media (prefers-color-scheme: dark) {
                .key-indicator {
                    background: rgba(96, 165, 250, 0.15);
                    box-shadow: 0 0 20px rgba(96, 165, 250, 0.3);
                }

                .key-indicator.active {
                    background: rgba(96, 165, 250, 0.35);
                    box-shadow: 0 0 35px rgba(96, 165, 250, 0.8);
                }

                .key-indicator svg {
                    stroke: #60a5fa;
                    filter: drop-shadow(0 0 6px rgba(96, 165, 250, 0.9));
                }
            }
        </style>
    @endpush

</div>
