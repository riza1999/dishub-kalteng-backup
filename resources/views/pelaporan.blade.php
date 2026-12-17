<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title inertia>Dashboard Pelaporan Transportasi Kalteng</title>
    <link rel="icon" href="{{ setting('favicon') ? asset('storage/' . setting('favicon')) : asset('assets/images/logo-dishub.png') }}">
    @viteReactRefresh
    @vite(['resources/css/pelaporan.css', 'resources/js/pelaporan/app.jsx'])
    <x-inertia::head />
</head>
<body class="min-h-screen bg-background font-sans text-foreground antialiased">
    <x-inertia::app />
</body>
</html>
