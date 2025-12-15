<div>
    @props([
    'variant' => 'primary',
    'size' => 'md', // ukuran: sm, md, lg
    'as' => 'button',
    'href' => null,
])

@php
    $base =
        'inline-flex items-center gap-x-2 text-sm font-medium rounded-lg focus:outline-hidden disabled:opacity-50 disabled:pointer-events-none';

    // Size variants
    $sizes = [
        'sm' => 'px-3 py-1.5 text-xs',
        'md' => 'px-4 py-2.5 text-sm',
        'lg' => 'px-6 py-3 text-base',
    ];

    // Color variants
    $variants = [
        'primary' => 'bg-blue-600 text-white hover:bg-blue-700',
        'success' => 'bg-green-600 text-white hover:bg-green-700',
        'danger' => 'bg-red-600 text-white hover:bg-red-700',
        'warning' => 'bg-yellow-600 text-white hover:bg-yellow-700',
        'outline' => "border border-gray-400 text-gray-700 hover:bg-gray-100 
              dark:border-neutral-500 dark:text-neutral-300 dark:hover:bg-neutral-700",
    ];

    $classes = "$base {$sizes[$size]} " . ($variants[$variant] ?? $variants['primary']);
@endphp

@if ($as === 'a')
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </a>
@else
    <button {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </button>
@endif

</div>