@push('styles')
    <style>
        /* FULL WIDTH SECTION */
        #blog {
            width: 100%;
            margin: 0;
            padding: 0;
            position: relative;
            overflow: hidden;
        }

        .hero-img {
            width: 100%;
            height: 100%;
            object-fit: cover !important;
            object-position: center center !important;
        }

        @media (max-width: 640px) {
            .hero-img.landscape {
                object-position: center top !important;
            }

            .hero-img.portrait {
                object-position: top center !important;
            }
        }

        .hero-wrapper {
            position: relative;
            overflow: hidden;
        }

        .hero-slide-wrapper {
            position: relative;
            width: 100%;
            min-height: 500px;
            padding-bottom: 4rem;
        }

        .hero-text {
            display: flex;
            flex-direction: column;
            gap: 1rem;
            justify-content: flex-end;
            padding-bottom: 1rem;
            padding-top: 5rem;
            max-width: 850px;
        }

        /* ============ MOBILE FIX ============ */
        @media (max-width: 640px) {
            .hero-slide-wrapper {
                min-height: 430px;
                padding-bottom: 5rem !important;
            }

            .hero-text h1 {
                font-size: 1.35rem !important;
                line-height: 1.25 !important;
                font-weight: 800;
                max-width: 92%;
                display: -webkit-box;
                -webkit-line-clamp: 3;
                -webkit-box-orient: vertical;
                overflow: hidden;
            }

            .hero-text p {
                font-size: 0.85rem !important;
                max-width: 92%;
            }

            .hero-text a {
                padding: 0.55rem 0.9rem !important;
                font-size: 0.75rem !important;
                border-radius: 0.55rem !important;
            }

            .hero-text {
                gap: 0.55rem;
                padding-top: 2rem;
            }

            /* Mobile Dots Navigation */
            .mobile-dots-nav {
                display: flex !important;
            }

            /* Dot pagination hilang di mobile */
            .swiper-pagination-hero {
                display: none !important;
            }

            /* Prev next kiri kanan hilang di mobile */
            .swiper-button-prev-hero,
            .swiper-button-next-hero {
                display: none !important;
            }
        }

        /* ========= MOBILE DOTS NAVIGATION ========= */
        .mobile-dots-nav {
            position: absolute;
            bottom: 1rem;
            left: 50%;
            transform: translateX(-50%);
            z-index: 30;
            display: none;
            gap: 0.5rem;
            align-items: center;
            padding: 0.75rem 1.25rem;
            background: rgba(0, 0, 0, 0.5);
            backdrop-filter: blur(10px);
            border-radius: 999px;
        }

        .mobile-dot {
            width: 8px;
            height: 8px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.4);
            cursor: pointer;
            transition: all 0.3s ease;
            border: none;
            padding: 0;
        }

        .mobile-dot.active {
            width: 24px;
            background: #3b82f6;
        }

        /* ========= DOT PAGINATION (DESKTOP ONLY) ========= */
        .swiper-pagination-hero {
            position: absolute !important;
            bottom: 1.5rem !important;
            left: 50% !important;
            transform: translateX(-50%) !important;
            z-index: 20 !important;
        }

        .swiper-pagination-hero .swiper-pagination-bullet {
            width: 10px !important;
            height: 10px !important;
            background: #d1d5db !important;
            opacity: 1 !important;
            border-radius: 999px !important;
            transition: all 0.3s ease;
        }

        .swiper-pagination-hero .swiper-pagination-bullet-active {
            width: 30px !important;
            background: #2563eb !important;
        }

        /* ========= DESKTOP SIDE NAV BUTTONS ========= */
        .swiper-button-prev-hero,
        .swiper-button-next-hero {
            position: absolute;
            top: 50%;
            z-index: 25;
            transform: translateY(-50%);
            background: white;
            color: #2563eb;
            width: 45px;
            height: 45px;
            border-radius: 999px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 3px 15px rgba(0, 0, 0, 0.25);
            cursor: pointer;
            transition: all 0.3s ease;
        }

        /* ==== MAKE DESKTOP NAV BUTTONS TRANSPARENT ==== */
        .swiper-button-prev-hero,
        .swiper-button-next-hero {
            background: rgba(255, 255, 255, 0.15) !important;
            backdrop-filter: blur(6px);
            box-shadow: none !important;
            border: 1px solid rgba(255, 255, 255, 0.35);
            color: white !important;
        }

        .swiper-button-prev-hero:hover,
        .swiper-button-next-hero:hover {
            background: rgba(59, 130, 246, 0.65) !important;
            border-color: rgba(59, 130, 246, 0.9);
            transform: translateY(-50%) scale(1.1);
        }


        .swiper-button-prev-hero.swiper-button-disabled,
        .swiper-button-next-hero.swiper-button-disabled {
            opacity: 0.3;
            cursor: not-allowed;
        }

        .swiper-button-prev-hero {
            left: 20px;
        }

        .swiper-button-next-hero {
            right: 20px;
        }

        /* Progress bar animation */
        .swiper-progress-bar {
            transition: none;
        }
    </style>
@endpush

<section id="blog" class="relative scroll-mt-14 overflow-hidden px-4 sm:px-0">
    <div class="hero-wrapper">

        <div class="swiper hero-swiper w-full h-[700px]">
            <div class="swiper-wrapper">

                @forelse($sliders as $slider)
                    <div class="swiper-slide hero-slide-wrapper relative group">

                        {{-- Background --}}
                        <div class="absolute inset-0 overflow-hidden">
                            <img src="{{ $slider->image_url }}" class="hero-img" alt="{{ $slider->title }}" loading="lazy"
                                onload="
                                const img = this;
                                if (img.naturalWidth > img.naturalHeight) img.classList.add('landscape');
                                else img.classList.add('portrait');
                             ">
                        </div>

                        {{-- Overlays --}}
                        <div
                            class="absolute inset-0 bg-gradient-to-t from-black/60 via-black/20 to-transparent dark:hidden">
                        </div>
                        <div
                            class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/50 to-transparent hidden dark:block">
                        </div>
                        <div class="absolute inset-0 bg-gradient-to-r from-black/40 via-transparent to-transparent">
                        </div>

                        {{-- Text --}}
                        <div class="absolute inset-0 flex items-end pb-16 md:pb-24">
                            <div class="container mx-auto px-4 sm:px-6 md:px-8">
                                <div class="hero-text">
                                    <h1
                                        class="text-white font-extrabold text-3xl sm:text-5xl md:text-6xl lg:text-4xl drop-shadow-2xl leading-snug md:leading-normal">
                                        {{ $slider->title }}
                                    </h1>

                                    <p class="text-gray-100 text-lg sm:text-xl drop-shadow dark:hidden">
                                        Portal Informasi Resmi Dinas Perhubungan Provinsi Kalimantan Tengah
                                    </p>
                                    <p class="text-gray-300 text-lg sm:text-xl drop-shadow hidden dark:block">
                                        Portal Informasi Resmi Dinas Perhubungan Provinsi Kalimantan Tengah
                                    </p>

                                    <div class="flex flex-wrap gap-4 pt-2">
                                        <a href="{{ route('blog.show', $slider->slug) }}"
                                            class="inline-flex items-center gap-2 bg-gradient-to-r from-indigo-600 to-indigo-500 text-white px-4 py-2 sm:px-8 sm:py-4 rounded-xl font-semibold shadow-lg hover:-translate-y-1 transition">
                                            Baca Selengkapnya
                                        </a>

                                        <a href="{{ route('blog.index') }}"
                                            class="inline-flex items-center gap-2 bg-white/10 backdrop-blur-md hover:bg-white/20 text-white border-2 border-white/30 px-4 py-2 sm:px-8 sm:py-4 rounded-xl font-semibold shadow-lg hover:-translate-y-1 transition">
                                            Berita Lainnya
                                        </a>
                                    </div>

                                    <div class="text-gray-200 text-xs dark:hidden sm:text-sm">
                                        Diperbarui {{ $slider->created_at->format('d F Y') }} •
                                        {{ $slider->user->name ?? 'Admin' }}
                                    </div>

                                    <div class="text-gray-300 text-sm hidden dark:block">
                                        Diperbarui {{ $slider->created_at->format('d F Y') }} •
                                        {{ $slider->user->name ?? 'Admin' }}
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Progress Bar --}}
                        <div class="absolute bottom-0 left-0 right-0 h-1 bg-white/20 z-10">
                            <div class="h-full bg-blue-500 swiper-progress-bar" style="width:0%;"></div>
                        </div>

                    </div>
                @empty
                    <div class="swiper-slide bg-gray-700 flex items-center justify-center text-gray-300">
                        Belum Ada Slider
                    </div>
                @endforelse

            </div>

            {{-- DOT PAGINATION (DESKTOP ONLY) --}}
            <div class="swiper-pagination-hero"></div>

            {{-- SIDE NAV BUTTONS (DESKTOP ONLY) --}}
            <div class="swiper-button-prev-hero">
                <svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M15 19l-7-7 7-7" />
                </svg>
            </div>

            <div class="swiper-button-next-hero">
                <svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M9 5l7 7-7 7" />
                </svg>
            </div>

        </div>

        {{-- MOBILE DOTS NAVIGATION --}}
        <div class="mobile-dots-nav" id="mobileDotsNav">
            @for ($i = 0; $i < count($sliders); $i++)
                <button class="mobile-dot" data-index="{{ $i }}"
                    aria-label="Slide {{ $i + 1 }}"></button>
            @endfor
        </div>

    </div>
</section>

<script>
    document.addEventListener('DOMContentLoaded', function() {

        const totalSlides = {{ count($sliders) }};

        if (totalSlides === 0) return;

        // Inisialisasi Swiper TANPA LOOP MODE (ini kunci utamanya!)
        const heroSwiper = new Swiper('.hero-swiper', {
            slidesPerView: 1,
            spaceBetween: 0,
            loop: false, // MATIKAN LOOP untuk menghindari bug index
            autoplay: totalSlides > 1 ? {
                delay: 5000,
                disableOnInteraction: false,
                pauseOnMouseEnter: true,
                stopOnLastSlide: false, // Kembali ke slide pertama setelah slide terakhir
            } : false,
            speed: 600,
            keyboard: {
                enabled: true,
                onlyInViewport: true
            },
            grabCursor: true,
            watchSlidesProgress: true,
            rewind: true, // Ini akan membuat slider kembali ke awal setelah slide terakhir (seperti loop tapi tanpa duplikat)

            pagination: {
                el: ".swiper-pagination-hero",
                clickable: true,
                dynamicBullets: true,
            },

            navigation: {
                nextEl: ".swiper-button-next-hero",
                prevEl: ".swiper-button-prev-hero",
            },

            on: {
                init: function() {
                    updateMobileDots(this);
                    startProgressBar(this);
                },

                slideChange: function() {
                    updateMobileDots(this);
                },

                slideChangeTransitionStart: function() {
                    resetProgressBar(this);
                },

                slideChangeTransitionEnd: function() {
                    startProgressBar(this);
                },

                autoplayTimeLeft: function(swiper, time, progress) {
                    updateProgressBar(swiper, progress);
                },

                // Restart autoplay setelah rewind ke slide pertama
                reachEnd: function() {
                    const swiper = this;
                    if (swiper.params.autoplay && swiper.params.autoplay.enabled) {
                        setTimeout(() => {
                            swiper.slideTo(0);
                        }, 5000);
                    }
                }
            }
        });

        // Fungsi update mobile dots - SEKARANG AKURAT!
        function updateMobileDots(swiper) {
            const dots = document.querySelectorAll('.mobile-dot');
            const activeIndex = swiper.activeIndex; // Tanpa loop, activeIndex selalu akurat!

            dots.forEach((dot, index) => {
                if (index === activeIndex) {
                    dot.classList.add('active');
                } else {
                    dot.classList.remove('active');
                }
            });
        }

        // Event listener untuk mobile dots
        const mobileDots = document.querySelectorAll('.mobile-dot');
        mobileDots.forEach((dot, index) => {
            dot.addEventListener('click', function() {
                heroSwiper.slideTo(index); // Langsung ke index yang tepat
            });
        });

        // Progress bar functions
        function resetProgressBar(swiper) {
            const allBars = document.querySelectorAll('.swiper-progress-bar');
            allBars.forEach(bar => {
                bar.style.transition = 'none';
                bar.style.width = '0%';
            });
        }

        function startProgressBar(swiper) {
            const activeSlide = swiper.slides[swiper.activeIndex];
            const progressBar = activeSlide?.querySelector('.swiper-progress-bar');

            if (progressBar && swiper.autoplay.running) {
                setTimeout(() => {
                    progressBar.style.transition = 'width 5000ms linear';
                    progressBar.style.width = '100%';
                }, 10);
            }
        }

        function updateProgressBar(swiper, progress) {
            const activeSlide = swiper.slides[swiper.activeIndex];
            const progressBar = activeSlide?.querySelector('.swiper-progress-bar');

            if (progressBar) {
                const width = (1 - progress) * 100;
                progressBar.style.transition = 'none';
                progressBar.style.width = width + '%';
            }
        }

        // Pause autoplay saat user interaksi
        heroSwiper.el.addEventListener('touchstart', function() {
            heroSwiper.autoplay.stop();
        });

        heroSwiper.el.addEventListener('touchend', function() {
            if (totalSlides > 1) {
                heroSwiper.autoplay.start();
            }
        });

    });
</script>
