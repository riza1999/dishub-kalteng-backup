<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="light">
    <link rel="icon" type="image/png"
        href="{{ setting('favicon') ? asset('storage/' . setting('favicon')) : asset('images/favicon.png') }}">
    @if (setting('logo_small'))
        <link rel="preload" as="image" href="{{ asset('storage/' . setting('logo_small')) }}">
    @else
        <link rel="preload" as="image" href="{{ asset('assets/images/logo-dishub.png') }}">
    @endif
    <title>@yield('title')</title>


    {{-- Anti Flicker --}}
    <style>
        html {
            visibility: hidden;
            opacity: 0;
            transition: opacity .25s ease-in-out;
        }
    </style>
    <script>
        (() => {
            const html = document.documentElement;
            const saved = localStorage.getItem('hs_theme');
            const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
            const theme = saved || (prefersDark ? 'dark' : 'light');
            html.setAttribute('data-hs-theme', theme);
            html.classList.toggle('dark', theme === 'dark');
            html.style.visibility = 'visible';
            html.style.opacity = '1';
        })();
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://cdn.quilljs.com/1.3.7/quill.snow.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    @stack('styles')
    @livewireStyles
</head>

<body class="flex flex-col min-h-screen bg-gray-50 dark:bg-neutral-900">

    {{-- HEADER --}}
    <livewire:layouts.header />

    {{-- BREADCRUMB --}}
    <livewire:layouts.breadcrumb />

    {{-- SIDEBAR --}}
    <livewire:layouts.sidebar />

    {{-- CONTENT --}}
    <div class="flex flex-1">
        {{-- MAIN CONTENT --}}
        <main class="flex-1 w-full lg:ps-[260px] pt-[64px] transition-colors duration-300">
            {{ $slot }}
        </main>
    </div>

    {{-- FOOTER --}}
    <footer class="mt-auto">
        <livewire:layouts.footer />
    </footer>

    <div
        class="fixed bottom-3 right-3 z-50
           flex items-center justify-center
           w-8 h-8 md:w-9 md:h-9
           rounded-full border border-gray-300 dark:border-neutral-600
           bg-white/30 dark:bg-neutral-800/50
           backdrop-blur-sm shadow-sm
           hover:scale-105 transition-all duration-300">
        <x-toggle-dark-mode size="xs" />
    </div>


    <!-- QUILL JS -->
    <script src="https://cdn.quilljs.com/1.3.6/quill.js"></script>
    @stack('scripts')
    @livewireScripts
    <x-layouts.sweetalert />
    <script src="{{ asset('assets/vendor/preline/dist/preline.js') }}"></script>

    <script>
        document.addEventListener("DOMContentLoaded", () => {
            // Pastikan HSThemeAppearance selalu aktif
            if (window.HSThemeAppearance) {
                window.HSThemeAppearance.init();
            }

            // Reinit setiap kali Livewire berpindah halaman / render ulang
            document.addEventListener("livewire:navigated", () => {
                if (window.HSThemeAppearance) {
                    window.HSThemeAppearance.init();
                }
            });

            // Tangani toggle manual (agar langsung ubah tanpa refresh)
            document.addEventListener("click", (e) => {
                const btn = e.target.closest("[data-hs-theme-click-value]");
                if (!btn) return;

                const theme = btn.getAttribute("data-hs-theme-click-value");
                const html = document.documentElement;

                // Ganti data theme & simpan di localStorage
                html.setAttribute("data-hs-theme", theme);
                html.classList.toggle("dark", theme === "dark");
                localStorage.setItem("hs_theme", theme);
            });
        });
    </script>
</body>

</html>
