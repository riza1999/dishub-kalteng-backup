<!DOCTYPE html>
<html lang="en" class="h-full">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    {{-- Favicon --}}
    <link rel="icon" type="image/png"
        href="{{ setting('favicon') ? asset('storage/' . setting('favicon')) : asset('images/favicon.png') }}">
    <title>{{ $title ?? config('app.name', 'Dishub Kalteng') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>

<body class="bg-gray-100 flex h-full items-center py-16 dark:bg-neutral-900">
    <main class="w-full max-w-md mx-auto p-6">
        {{ $slot }}
    </main>

    @livewireScripts
    <script src="{{ asset('assets/vendor/preline/index.js') }}"></script>
</body>

</html>
