@props(['size' => 'md'])

@php
    $sizes = [
        'sm' => 'p-1.5 size-7',
        'md' => 'p-2 size-9',
        'lg' => 'p-3 size-11',
    ];
    $btnSize = $sizes[$size] ?? $sizes['md'];
@endphp

<div {{ $attributes->merge(['class' => 'flex items-center gap-2']) }}>
    {{-- 🌙 Tombol ke Dark --}}
    <button type="button"
        class="hs-dark-mode-active:hidden block hs-dark-mode rounded-full border border-gray-300
               bg-white text-gray-800 hover:bg-gray-100 focus:outline-hidden focus:ring-2
               focus:ring-gray-300 transition-all shadow-sm
               dark:border-neutral-700 dark:text-neutral-200 dark:bg-neutral-800 dark:hover:bg-neutral-700
               {{ $btnSize }}"
        data-hs-theme-click-value="dark"
        aria-label="Aktifkan Mode Gelap">
        <svg class="size-5" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor"
            stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
            <path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z" />
        </svg>
    </button>

    {{-- ☀️ Tombol ke Light --}}
    <button type="button"
        class="hs-dark-mode-active:block hidden hs-dark-mode rounded-full border border-gray-300
               bg-neutral-800 text-neutral-100 hover:bg-neutral-700 focus:outline-hidden focus:ring-2
               focus:ring-neutral-600 transition-all shadow-sm
               dark:border-neutral-700 dark:text-gray-200 dark:bg-white dark:hover:bg-gray-100
               {{ $btnSize }}"
        data-hs-theme-click-value="light"
        aria-label="Aktifkan Mode Terang">
        <svg class="size-5" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor"
            stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
            <circle cx="12" cy="12" r="4"></circle>
            <path
                d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41" />
        </svg>
    </button>
</div>
