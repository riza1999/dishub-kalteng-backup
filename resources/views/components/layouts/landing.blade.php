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

        @supports(padding: env(safe - area - inset - bottom)) {
            .mobile - safe {
                padding - bottom: env(safe - area - inset - bottom);
            }
        }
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

        body.menu-open #scrollTopBtn,
        body.menu-open div.fixed.bottom-6.left-6 {
            display: none !important;
        }
    </style>


    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>

<body class="bg-gray-50 dark:bg-neutral-900 text-gray-800 dark:text-neutral-200 scroll-smooth">

    <!-- ========== HEADER FIXED ========== -->
    <!-- ========== HEADER FIXED ========== -->
    <header id="mainHeader" class="sticky top-0 inset-x-0 z-50 w-full header-solid transition-all duration-300"
        x-data="{ open: false }" x-effect="document.body.classList.toggle('menu-open', open)">

        <div class="container mx-auto px-4 md:px-6 lg:px-8">
            <div class="flex items-center justify-between h-20">

                {{-- LOGO --}}
                <a href="{{ route('landing') }}" class="flex items-center gap-3 font-bold text-white">
                    @if (setting('logo_main'))
                        <img src="{{ asset('storage/' . setting('logo_main')) }}"
                            class="h-14 w-auto object-contain bg-white p-2 rounded-xl shadow-sm">
                    @else
                        <img src="{{ asset('images/logo-dishub.png') }}" alt="Dishub Logo"
                            class="h-14 w-auto object-contain bg-white p-2 rounded-xl">
                    @endif
                </a>

                {{-- DESKTOP NAV --}}
                <nav
                    class="hidden lg:flex items-center
           flex-nowrap
           gap-x-4 lg:gap-x-8
           uppercase
           text-xs lg:text-sm
           font-semibold
           text-gray-200
           whitespace-nowrap">

                    <a href="{{ route('landing') }}" class="hover:text-indigo-300">Beranda</a>

                    {{-- PROFILE --}}
                    <div class="hs-dropdown relative">
                        <button type="button"
                            class="hs-dropdown-toggle flex items-center gap-x-2 hover:text-indigo-300">
                            PROFILE
                            <svg class="hs-dropdown-open:rotate-180 w-4 h-4 transition-transform" fill="none"
                                stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>
                        <div
                            class="hs-dropdown-menu hidden z-10 mt-2
         min-w-[14rem] max-w-[90vw]
         right-0 left-auto
         bg-white text-gray-700 shadow-md rounded-lg p-2
         dark:bg-neutral-800 dark:text-white
         overflow-hidden">
                            <a href="/#profile"
                                class="block px-3 py-2 text-sm rounded-md hover:bg-gray-100 dark:hover:bg-neutral-700">
                                SAMBUTAN
                            </a>
                            <a href="/#dinas"
                                class="block px-3 py-2 text-sm rounded-md hover:bg-gray-100 dark:hover:bg-neutral-700">
                                Profil Dinas
                            </a>
                            <a href="{{ route('standar.maklumat.pelayanan.index') }}"
                                class="block px-3 py-2 text-sm rounded-md hover:bg-gray-100 dark:hover:bg-neutral-700">
                                MAKLUMAT & STANDAR PELAYANAN
                            </a>
                        </div>
                    </div>

                    <a href="/#visi-misi" class="hover:text-indigo-300">Visi-Misi</a>

                    {{-- PUBLIKASI --}}
                    <div class="hs-dropdown relative">
                        <button type="button"
                            class="hs-dropdown-toggle flex items-center gap-x-2 hover:text-indigo-300">
                            PUBLIKASI
                            <svg class="hs-dropdown-open:rotate-180 w-4 h-4 transition-transform" fill="none"
                                stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>
                        <div
                            class="hs-dropdown-menu hidden z-10 mt-2 w-48 bg-white text-gray-700 shadow-md rounded-lg p-2 dark:bg-neutral-800 dark:text-white">
                            <a href="/#announcement"
                                class="block px-3 py-2 text-sm rounded-md hover:bg-gray-100 dark:hover:bg-neutral-700">
                                Berita
                            </a>
                            <a href="/#gallery"
                                class="block px-3 py-2 text-sm rounded-md hover:bg-gray-100 dark:hover:bg-neutral-700">
                                Galeri
                            </a>
                            <a href="{{ route('produk.hukum.index') }}"
                                class="block px-3 py-2 text-sm rounded-md hover:bg-gray-100 dark:hover:bg-neutral-700">
                                PRODUK HUKUM
                            </a>
                            <a href="{{ route('kinerja.prestasi.index') }}"
                                class="block px-3 py-2 text-sm rounded-md hover:bg-gray-100 dark:hover:bg-neutral-700">
                                KINERJA & PRESTASI
                            </a>
                        </div>
                    </div>

                    <a href="{{ route('dashboard.transportasi') }}" class="hover:text-indigo-300">Dashboard&nbsp;Transportasi</a>
                    <a href="/#contact" class="hover:text-indigo-300">Kontak</a>
                    <a href="https://ppid.dishub.kalteng.go.id/posting/ppid/full/2" target="_blank"
                        class="hover:text-indigo-300">PPID</a>
                    <a href="https://ppid.dishub.kalteng.go.id/posting/formulir/mohon" target="_blank"
                        class="hover:text-indigo-300 whitespace-nowrap">
                        FORMULIR&nbsp;PERMOHONAN
                    </a>
                </nav>

                {{-- MOBILE TOGGLE --}}
                <button @click="open = !open"
                    class="lg:hidden text-white border border-white/30 rounded-md p-2 focus:outline-none">
                    <svg x-show="!open" class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2"
                        viewBox="0 0 24 24">
                        <path d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                    <svg x-show="open" x-cloak class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2"
                        viewBox="0 0 24 24">
                        <path d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>

        {{-- MOBILE MENU --}}
        <div x-show="open" x-transition
            class="md:hidden bg-white dark:bg-neutral-900 border-t border-gray-200 dark:border-neutral-700
           max-h-[calc(100vh-80px)]
           overflow-y-auto
           overscroll-contain">

            <div class="px-6 py-4 space-y-4 text-sm font-medium mobile-safe text-gray-800 dark:text-neutral-200">

                <a href="{{ route('landing') }}" @click="open=false" class="block">Beranda</a>
                {{-- PUBLIKASI --}}
                <div x-data="{ sub: false }">
                    <button @click="sub = !sub" class="w-full flex justify-between items-center">
                        Profile
                        <span :class="{ 'rotate-180': sub }" class="transition-transform">⌄</span>
                    </button>
                    <div x-show="sub" x-transition class="pl-4 mt-2 space-y-2">
                        <a href="/#profile" @click="open=false" class="block text-sm">Sambutan</a>
                        <a href="/#dinas" @click="open=false" class="block text-sm">Profile Dinas</a>
                        <a href="{{ route('standar.maklumat.pelayanan.index') }}" @click="open=false" class="block text-sm">Maklumat & Standar Pelayanan</a>
                    </div>
                </div>
                <a href="/#visi-misi" @click="open=false" class="block">Visi & Misi</a>

                {{-- PUBLIKASI --}}
                <div x-data="{ sub: false }">
                    <button @click="sub = !sub" class="w-full flex justify-between items-center">
                        Publikasi
                        <span :class="{ 'rotate-180': sub }" class="transition-transform">⌄</span>
                    </button>
                    <div x-show="sub" x-transition class="pl-4 mt-2 space-y-2">
                        <a href="/#announcement" @click="open=false" class="block text-sm">Berita</a>
                        <a href="/#gallery" @click="open=false" class="block text-sm">Galeri</a>
                        <a href="{{ route('produk.hukum.index') }}" @click="open=false" class="block text-sm">Produk Hukum</a>
                        <a href="{{ route('kinerja.prestasi.index') }}" @click="open=false" class="block text-sm">Prestasi & Kinerja</a>
                    </div>
                </div>

                <a href="{{ route('dashboard.transportasi') }}" @click="open=false" class="block">Dashboard Transportasi</a>

                <a href="/#contact" @click="open=false" class="block">Kontak</a>

                <a href="https://ppid.dishub.kalteng.go.id/posting/ppid/full/2" target="_blank"
                    class="block">PPID</a>

                <a href="https://ppid.dishub.kalteng.go.id/posting/formulir/mohon" target="_blank"
                    class="block font-semibold text-indigo-600 dark:text-indigo-400">
                    Formulir Permohonan
                </a>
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
