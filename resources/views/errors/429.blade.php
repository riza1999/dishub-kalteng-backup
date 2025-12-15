<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>429 | Terlalu Banyak Permintaan</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-neutral-950 text-gray-300 flex flex-col items-center justify-center h-full text-center px-4">
    <div class="animate-fade-in">
        <h1 class="text-7xl font-extrabold text-blue-400 mb-4 drop-shadow-lg">429</h1>
        <h2 class="text-2xl font-semibold mb-3 text-white">Terlalu Banyak Permintaan</h2>
        <p class="max-w-lg mx-auto text-gray-400 mb-6 leading-relaxed">
            Anda telah mengirim terlalu banyak permintaan dalam waktu singkat.<br>
            Silakan tunggu beberapa menit sebelum mencoba lagi.
        </p>
        <a href="{{ route('landing') }}"
           class="inline-block bg-blue-600 hover:bg-blue-700 text-white font-medium px-5 py-2 rounded-lg transition duration-300 ease-in-out">
            Kembali ke Beranda
        </a>
    </div>

    <style>
        @keyframes fade-in {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-fade-in {
            animation: fade-in 0.6s ease-out;
        }
    </style>
</body>
</html>
