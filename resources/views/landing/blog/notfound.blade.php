<x-layouts.landing>
    @section('title', 'Berita Tidak Ditemukan')

    <div class="min-h-screen flex items-center justify-center px-4 py-16">
        <div class="max-w-lg w-full text-center">
            <!-- Icon -->
            <div class="mb-8 flex justify-center">
                <div class="w-24 h-24 rounded-full bg-gray-100 dark:bg-gray-800 flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-12 h-12 text-gray-400 dark:text-gray-500"
                        fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z" />
                    </svg>
                </div>
            </div>

            <!-- Heading -->
            <h1 class="text-3xl md:text-4xl font-bold text-gray-900 dark:text-gray-100 mb-4">
                Berita Tidak Ditemukan
            </h1>

            <!-- Description -->
            <p class="text-base md:text-lg text-gray-600 dark:text-gray-400 mb-8 leading-relaxed">
                Maaf, berita yang Anda cari mungkin sudah dihapus atau belum dipublikasikan. Silakan kembali ke halaman
                berita untuk melihat artikel lainnya.
            </p>

            <!-- CTA Button -->
            <a href="{{ route('blog.index') }}"
                class="inline-flex items-center justify-center gap-2 px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg shadow-sm hover:shadow-md transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 dark:focus:ring-offset-gray-900">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                </svg>
                Kembali ke Halaman Berita
            </a>

            <!-- Alternative Link -->
            <div class="mt-6">
                <a href="{{ route('landing') }}"
                    class="text-sm text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-300 transition-colors">
                    Atau kembali ke beranda
                </a>
            </div>
        </div>
    </div>
</x-layouts.landing>
