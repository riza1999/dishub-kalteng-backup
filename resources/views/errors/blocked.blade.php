<!DOCTYPE html>
<html lang="id" class="h-full bg-gray-900 text-gray-100">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Akses Diblokir</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@3.4.1/dist/tailwind.min.css" rel="stylesheet">
</head>

<body class="flex flex-col items-center justify-center h-screen text-center">
    <div class="space-y-4">
        <h1 class="text-6xl font-extrabold text-red-500">403</h1>
        <p class="text-xl font-semibold">Akses Diblokir Sementara</p>
        <p class="text-gray-400 max-w-md mx-auto">
            {{ $message ?? 'Kamu terlalu sering melakukan permintaan. Silakan coba lagi nanti.' }}
        </p>
        <a href="{{ route('landing') }}"
            class="mt-6 inline-block px-6 py-2 bg-blue-600 rounded-lg text-white hover:bg-blue-700">
            Kembali ke Beranda
        </a>
    </div>
    <footer class="mt-10 text-sm text-gray-500">&copy; {{ date('Y') }} Dinas Perhubungan Kalimantan Tengah</footer>
</body>

</html>
