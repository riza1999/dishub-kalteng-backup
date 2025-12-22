@props(['title' => config('app.name', 'Dishub Kalteng'), 'contact' => \App\Models\ContactInfo::where('is_active', true)->first(), 'socials' => \App\Models\SocialLink::where('is_active', true)->orderBy('order')->take(10)->get()])
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta name="color-scheme" content="dark light">
    <meta name="theme-color" content="#0a0a0a" />

    <link rel="icon" type="image/png"
        href="{{ setting('favicon') ? asset('storage/' . setting('favicon')) : asset('images/favicon.png') }}">
    <title>@yield('title')</title>

    <script>
        (function() {
            const html = document.documentElement;
            const saved = localStorage.getItem('hs_theme');
            const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
            const theme = saved || (prefersDark ? 'dark' : 'light');
            if (theme === 'dark') {
                html.classList.add('dark');
                html.setAttribute('data-hs-theme', 'dark');
                document.querySelector('meta[name="theme-color"]').setAttribute('content', '#0a0a0a');
            } else {
                html.classList.remove('dark');
                html.setAttribute('data-hs-theme', 'light');
                document.querySelector('meta[name="theme-color"]').setAttribute('content', '#ffffff');
            }
        })();
    </script>
    <style>
        /* ======================================================
   HEADER TRANSPARAN (SAAT DI HERO)
   – hidup, blur, tapi tetap aman
====================================================== */
        .header-transparent {
            background: rgba(49, 46, 129, 0.55) !important;
            /* indigo-900 */
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.15);
        }

        /* Dark mode transparan */
        .dark .header-transparent {
            background: rgba(17, 24, 39, 0.65) !important;
        }

        /* ======================================================
   HEADER SOLID (SETELAH SCROLL)
   – tegas & instansi
====================================================== */
        .header-solid {
            background: #312e81 !important;
            /* indigo-900 solid */
            backdrop-filter: none !important;
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
        }

        .dark .header-solid {
            background: #020617 !important;
            /* slate-950 */
        }

        /* ======================================================
   TEXT & LINK – TRANSPARAN
====================================================== */
        .header-transparent #mainNav a,
        .header-transparent .topbar-item,
        .header-transparent .topbar-item a {
            color: #ffffff !important;
        }

        .header-transparent #mainNav a:hover {
            color: #c7d2fe !important;
            /* indigo-200 */
        }

        /* ======================================================
   TEXT & LINK – SOLID
====================================================== */
        .header-solid #mainNav a,
        .header-solid .topbar-item,
        .header-solid .topbar-item a {
            color: #e5e7eb !important;
            /* gray-200 */
        }

        .header-solid #mainNav a:hover {
            color: #c7d2fe !important;
        }

        /* ======================================================
   LOGO WRAPPER (AMAN INSTANSI)
====================================================== */
        .logo-wrapper {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 12px;
            padding: 6px 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.12);
        }

        /* ======================================================
   HEADER BASE
====================================================== */
        header {
            transition: background-color 0.3s ease,
                backdrop-filter 0.3s ease,
                border-color 0.3s ease;
        }
    </style>


    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>

<body class="bg-gray-50 dark:bg-neutral-900 text-gray-800 dark:text-neutral-200 scroll-smooth">

    <!-- ========== HEADER FIXED ========== -->
    <header id="mainHeader"
        class="sticky top-0 inset-x-0 z-50 w-full header-solid border-b border-gray-200 dark:border-neutral-700 transition-all duration-300">


        <!-- FIX: gunakan container agar sama lebar dengan FOOTER -->
        <div class="container mx-auto px-6 md:grid md:grid-cols-3">

            <!-- Logo -->
            <div
                class="flex items-center justify-between md:justify-start px-6 py-4 border-b md:border-b-0 md:border-r border-gray-200 dark:border-neutral-700">
                <a href="{{ route('landing') }}"
                    class="flex items-center gap-3 font-bold text-lg text-gray-900 dark:text-white">
                    @if (setting('logo_main'))
                        <img src="{{ asset('storage/' . setting('logo_main')) }}"
                            class="max-h-19 w-auto object-contain -my-2 -ml-6 bg-white p-2 rounded-xl shadow-sm">
                    @else
                        <div class="relative border-b border-white/10">
                            <div class="container mx-auto">
                                <div class="flex flex-col md:flex-row items-center justify-between gap-6">
                                    <div class="bg-white p-2 rounded-xl -ml-6">
                                        <img src="{{ asset('images/logo-dishub.png') }}" alt="Dishub Logo"
                                            class="h-14 w-auto object-contain">
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                </a>

                <!-- Mobile toggle -->
                <div class="md:hidden">
                    <button id="mobileToggle" type="button"
                        class="hs-collapse-toggle size-9 flex justify-center items-center rounded-md border border-gray-200 dark:border-white text-white dark:text-white hover:bg-gray-100 dark:hover:bg-neutral-700"
                        data-hs-collapse="#mobile-menu">
                        <svg class="hs-collapse-open:hidden w-6 h-6" fill="none" stroke="currentColor">
                            <path d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                        <svg class="hs-collapse-open:block hidden w-6 h-6" fill="none" stroke="currentColor">
                            <path d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Kanan -->
            <div class="col-span-2 flex flex-col">

                <!-- Topbar -->
                <div
                    class="hidden md:flex justify-end items-center gap-6 px-6 py-2 text-sm text-gray-600 dark:text-neutral-300 border-b border-gray-200 dark:border-neutral-700">
                    <div class="flex items-center gap-2 text-gray-300">
                        <svg class="w-4 h-4 text-indigo-300" fill="none" stroke="currentColor" stroke-width="2"
                            viewBox="0 0 24 24">
                            <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7z" />
                            <circle cx="12" cy="9" r="2.5" />
                        </svg>
                        <a href="{{ $contact->map ?? '#' }}"
                            target="_blank">{{ $contact->address ?? 'Jl. S. Parman No.1 Kota Palangka Raya' }}</a>
                    </div>

                    <div class="flex items-center gap-2 text-gray-300">
                        <svg class="w-4 h-4 text-indigo-300" fill="none" stroke="currentColor" stroke-width="2"
                            viewBox="0 0 24 24">
                            <path
                                d="M22 16.92v3a2 2 0 0 1-2.18 2 19.86 19.86 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6A19.86 19.86 0 0 1 2.08 4.18 2 2 0 0 1 4 2h3a2 2 0 0 1 2 1.72c.12.81.37 1.61.72 2.34l.5 1a2 2 0 0 1-.45 2.18l-1.27 1.27a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.18-.45l1 .5c.73.35 1.53.6 2.34.72A2 2 0 0 1 22 16.92z" />
                        </svg>
                        <span>{{ $contact->phone ?? '(0536) 322123' }}</span>
                    </div>

                    <div class="flex items-center gap-2 text-gray-300">
                        <svg class="w-4 h-4 text-indigo-300" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="12" cy="12" r="10"></circle>
                            <line x1="2" y1="12" x2="22" y2="12"></line>
                            <path d="M12 2a15.3 15.3 0 0 1 0 20"></path>
                            <path d="M12 2a15.3 15.3 0 0 0 0 20"></path>
                        </svg>
                        <span>{{ $contact->web ?? 'dishub@kalteng.go.id' }}</span>
                    </div>
                </div>

                <!-- Navbar -->
                <nav
                    class="hidden md:flex items-center justify-center gap-x-10 uppercase text-sm font-semibold px-6 lg:px-10 py-3">
                    <a href="{{ route('landing') }}"
                        class="hover:text-indigo-300 dark:text-neutral-200 dark:hover:text-blue-400 text-gray-300">Beranda</a>

                        <div class="hs-dropdown relative">
                        <button type="button"
                            class="hs-dropdown-toggle flex items-center gap-x-2 hover:text-indigo-300 dark:text-neutral-200 dark:hover:text-blue-400 text-gray-300">
                            PROFILE
                            <svg class="hs-dropdown-open:rotate-180 w-4 h-4 transition-transform"
                                xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>
                        <div
                            class="hs-dropdown-menu hidden z-10 mt-2 w-48 bg-white shadow-md rounded-lg p-2 dark:bg-neutral-800">
                            <a href="/#profile"
                                class="block px-3 py-2 text-sm rounded-md hover:bg-gray-100 dark:hover:bg-neutral-700 dark:text-neutral-200">
                                SAMBUTAN
                            </a>
                            <a href="/#dinas"
                                class="block px-3 py-2 text-sm rounded-md hover:bg-gray-100 dark:hover:bg-neutral-700 dark:text-neutral-200">
                                PROFILE DINAS
                            </a>
                        </div>
                    </div>
                    {{-- <div class="hs-dropdown relative">
                        <a href="/#profile"
                            class="hs-dropdown-toggle flex items-center hover:text-indigo-300 dark:text-neutral-200 dark:hover:text-blue-400 text-gray-300">
                            Profile
                        </a>
                    </div> --}}
                    {{-- <div class="hs-dropdown relative">
                        <a href="/#structure"
                            class="hs-dropdown-toggle flex items-center hover:text-indigo-300 dark:text-neutral-200 dark:hover:text-blue-400 text-gray-300">
                            Struktur Organisasi
                        </a>
                    </div> --}}
                    <div class="hs-dropdown relative">
                        <a href="/#visi-misi"
                            class="hs-dropdown-toggle flex items-center hover:text-indigo-300 dark:text-neutral-200 dark:hover:text-blue-400 text-gray-300">
                            VISI-MISI
                        </a>
                    </div>
                    <div class="hs-dropdown relative">
                        <button type="button"
                            class="hs-dropdown-toggle flex items-center gap-x-2 hover:text-indigo-300 dark:text-neutral-200 dark:hover:text-blue-400 text-gray-300">
                            PUBLIKASI
                            <svg class="hs-dropdown-open:rotate-180 w-4 h-4 transition-transform"
                                xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>
                        <div
                            class="hs-dropdown-menu hidden z-10 mt-2 w-48 bg-white shadow-md rounded-lg p-2 dark:bg-neutral-800">
                            <a href="/#announcement"
                                class="block px-3 py-2 text-sm rounded-md hover:bg-gray-100 dark:hover:bg-neutral-700 dark:text-neutral-200">
                                BERITA
                            </a>
                            <a href="/#gallery"
                                class="block px-3 py-2 text-sm rounded-md hover:bg-gray-100 dark:hover:bg-neutral-700 dark:text-neutral-200">
                                GALERI
                            </a>
                        </div>
                    </div>
                    <a href="/#contact"
                        class="hover:text-indigo-300 dark:text-neutral-200 dark:hover:text-blue-400 text-gray-300">Kontak</a>
                    <a href="https://ppid.dishub.kalteng.go.id/posting/ppid/full/2"
                        class="hover:text-indigo-300 dark:text-neutral-200 dark:hover:text-blue-400 text-gray-300"
                        target="_blank">PPID</a>
                    <a href="https://ppid.dishub.kalteng.go.id/posting/formulir/mohon"
                        class="hover:text-indigo-300 dark:text-neutral-200 dark:hover:text-blue-400 text-gray-300"
                        target="_blank">Formulir Permohonan</a>
                </nav>
            </div>
        </div>

        <!-- Mobile menu -->
        <div id="mobile-menu" class="hs-collapse hidden transition-all duration-300 md:hidden">
            <div
                class="mobile-card bg-white dark:bg-neutral-900 dark:border dark:border-neutral-700 shadow-md rounded-lg mx-4 mt-2 p-4 flex flex-col space-y-3">
                <!-- Beranda -->
                <a href="{{ route('landing') }}" class="text-indigo-300 dark:text-blue-400">Beranda</a>
                <!-- Profil Dropdown -->
                <div class="hs-collapse-group">
                    <a href="/#profile"
                        class="hs-collapse-toggle w-full flex justify-between items-center font-medium dark:text-neutral-200">
                        Profil
                    </a>
                </div>
                <!-- Visi Misi Dropdown -->
                <div class="hs-collapse-group">
                    <a href="/#visi-misi"
                        class="hs-collapse-toggle w-full flex justify-between items-center font-medium dark:text-neutral-200">
                        Visi & Misi
                    </a>
                </div>
                <!-- Publikasi Dropdown -->
                <div class="hs-collapse-group">
                    <button type="button"
                        class="hs-collapse-toggle w-full flex justify-between items-center font-medium dark:text-neutral-200"
                        data-hs-collapse="#mobile-publikasi">
                        Publikasi
                        <svg class="w-4 h-4 hs-collapse-open:rotate-180 transition-transform" fill="none"
                            stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m6 15 6 6 6-6" />
                        </svg>
                    </button>

                    <div id="mobile-publikasi" class="hs-collapse hidden pl-4 mt-2 space-y-2">
                        <a href="/#announcement"
                            class="block text-sm hover:text-indigo-300 dark:text-neutral-300 dark:hover:text-blue-400">Berita</a>
                        <a href="/#gallery"
                            class="block text-sm hover:text-indigo-300 dark:text-neutral-300 dark:hover:text-blue-400">Galeri</a>
                    </div>
                </div>

                <!-- Kontak -->
                <a href="/#contact"
                    class="hover:text-indigo-300 dark:text-neutral-200 dark:hover:text-blue-400">Kontak</a>
                {{-- PPID --}}
                <a href="https://ppid.dishub.kalteng.go.id/posting/ppid/full/2"
                    class="hover:text-indigo-300 dark:text-neutral-200 dark:hover:text-blue-400">PPID</a>
                {{-- PPID Pengaduan --}}
                <a href="https://ppid.dishub.kalteng.go.id/posting/formulir/mohon"
                    class="hover:text-indigo-300 dark:text-neutral-200 dark:hover:text-blue-400">Formulir Permohonan
                    Pengaduan</a>
            </div>
        </div>
    </header>
    <!-- ========== END HEADER ========== -->

    <!-- ========== MAIN (FIXED WIDTH) ========== -->
    <main>
        <div class="container mx-auto px-6">
            {{ $slot }}
        </div>
    </main>

    @include('components.layouts.footerlanding')

    <div x-data="{ loading: true }" x-init="window.addEventListener('beforeunload', () => loading = true);
    window.addEventListener('pageshow', () => loading = false);
    loading = false">
        <div x-show="loading" x-transition.opacity.duration.500ms
            class="fixed inset-0 z-50 flex flex-col items-center justify-center loading-bg-gradient">
            <div class="logo-container relative">
                <!-- Ring berputar -->
                <div class="loading-ring"></div>
                <div class="loading-ring-2"></div>

                <!-- Logo TIDAK berputar, hanya glow -->
                <img src="{{ asset('assets/images/load-dishub.png') }}" alt="loading"
                    class="relative z-10 w-24 h-24 logo-glow">
            </div>
            <p class="loading-text">Memuat</p>
        </div>
    </div>

    <style>
        /* Animasi OPEN (fade + slide-down) */
        .animate-fadeIn {
            animation: fadeInSlide .25s ease-out both;
        }

        @keyframes fadeInSlide {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const mobileMenu = document.getElementById('mobile-menu');
            const toggleBtn = document.getElementById('mobileToggle');

            // Fungsi scroll smooth
            const scrollToTarget = hash => {
                const target = document.querySelector(hash);
                if (target) {
                    const headerOffset = 80; // biar gak ketutup header sticky
                    const elementPosition = target.getBoundingClientRect().top + window.scrollY;
                    const offsetPosition = elementPosition - headerOffset;
                    window.scrollTo({
                        top: offsetPosition,
                        behavior: 'smooth'
                    });
                }
            };

            // Semua link hash atau /#section
            document.querySelectorAll('a[href^="#"], a[href^="/#"]').forEach(link => {
                link.addEventListener('click', e => {
                    const href = link.getAttribute('href');
                    if (!href || href === '#') return;

                    const isMobileOpen = mobileMenu && !mobileMenu.classList.contains('hidden');

                    // Kalau menu mobile terbuka -> tutup dulu
                    if (isMobileOpen && toggleBtn) {
                        toggleBtn.click();
                    }

                    // Kalau bukan di halaman utama
                    if (!window.location.pathname.endsWith('/')) {
                        if (href.startsWith('#')) {
                            e.preventDefault();
                            // kasih jeda dikit biar animasi close sempat jalan
                            setTimeout(() => {
                                window.location.href = '/' + href.replace(/^\//, '');
                            }, 120);
                        }
                    } else {
                        // Kalau di halaman utama
                        if (href.startsWith('#')) {
                            e.preventDefault();
                            history.pushState(null, '', href);
                            setTimeout(() => scrollToTarget(href), 100);
                        }
                    }
                });
            });
        });
    </script>


    {{-- ✅ Toggle Realtime Fix --}}
    <script>
        function applyTheme(theme) {
            const html = document.documentElement;
            const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
            let isDark = false;

            if (theme === 'dark') isDark = true;
            else if (theme === 'auto') isDark = prefersDark;

            html.classList.remove('dark');
            html.removeAttribute('data-hs-theme');

            html.setAttribute('data-hs-theme', isDark ? 'dark' : 'light');
            if (isDark) html.classList.add('dark');
        }

        document.addEventListener('click', e => {
            const btn = e.target.closest('[data-hs-theme-click-value]');
            if (!btn) return;
            const theme = btn.getAttribute('data-hs-theme-click-value');
            localStorage.setItem('hs_theme', theme);
            applyTheme(theme);
        });

        document.addEventListener('DOMContentLoaded', () => {
            const saved = localStorage.getItem('hs_theme');
            const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
            const theme = saved || (prefersDark ? 'dark' : 'light');
            applyTheme(theme);
        });
    </script>

    {{-- untuk URL SPA --}}
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            document.querySelectorAll('a[href^="#"], a[href^="/#"]').forEach(link => {
                link.addEventListener('click', e => {
                    const href = link.getAttribute('href');

                    // kalau lagi bukan di halaman utama
                    if (!window.location.pathname.endsWith('/')) {
                        if (href.startsWith('#')) {
                            e.preventDefault();
                            window.location.href = '/' + href; // redirect ke /
                        }
                    } else {
                        // di halaman utama -> smooth scroll
                        if (href.startsWith('#')) {
                            e.preventDefault();
                            const target = document.querySelector(href);
                            if (target) target.scrollIntoView({
                                behavior: 'smooth',
                                block: 'start'
                            });
                        }
                    }
                });
            });
        });
    </script>

    {{-- Untuk Dropdown mode mobile --}}
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // Target tombol Publikasi mobile
            const publikasiBtn = document.querySelector(
                '#mobile-menu button[data-hs-collapse="#mobile-publikasi"]');
            const arrow = publikasiBtn?.querySelector('svg');
            const target = document.getElementById('mobile-publikasi');

            if (publikasiBtn && arrow && target) {
                publikasiBtn.addEventListener('click', () => {
                    // toggle manual rotate 180
                    arrow.classList.toggle('rotate-180');
                });
            }
        });
    </script>

    <style>
        .rotate-180 {
            transform: rotate(180deg);
            transition: transform 0.3s ease;
        }
    </style>

    <script>
        document.addEventListener("DOMContentLoaded", function() {

            const header = document.getElementById("mainHeader");
            const hero = document.querySelector(".hero-swiper");

            if (!header || !hero) return;

            function setHeaderState() {
                const heroHeight = hero.offsetHeight;

                if (window.scrollY > heroHeight - 80) {
                    // keluar dari area hero
                    header.classList.remove("header-transparent");
                    header.classList.add("header-solid");
                } else {
                    // masih di atas hero
                    header.classList.add("header-transparent");
                    header.classList.remove("header-solid");
                }
            }

            // panggil awal
            setHeaderState();

            // panggil saat scroll
            window.addEventListener("scroll", setHeaderState);
        });
    </script>

    @stack('scripts')
</body>

</html>
