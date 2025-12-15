<div>
    <style>
        .gallery-card {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .gallery-card:hover {
            transform: translateY(-4px);
        }

        .gallery-item {
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .gallery-item:hover {
            transform: scale(1.02);
        }

        .gallery-item::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.5s;
        }

        .gallery-item:hover::before {
            left: 100%;
        }

        .tab-button {
            position: relative;
            transition: all 0.3s ease;
        }

        .tab-button.active::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(90deg, #3b82f6, #8b5cf6);
            border-radius: 2px 2px 0 0;
        }

        .video-container {
            position: relative;
            padding-bottom: 56.25%;
            height: 0;
            overflow: hidden;
        }

        .video-container iframe,
        .video-container video {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
        }




        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .fade-in {
            animation: fadeIn 0.6s ease-out;
        }

        .gradient-btn {
            background: linear-gradient(135deg, #3b82f6 0%, #8b5cf6 100%);
        }
    </style>

    <section id="gallery"
        class="scroll-mt-14 py-20 bg-gradient-to-br from-gray-50 to-blue-50 dark:from-neutral-900 dark:to-neutral-800">
        <div class="container mx-auto px-4 max-w-7xl">

            {{-- Header --}}
            <div class="text-center mb-16">
                <span
                    class="inline-block px-4 py-2 bg-blue-100 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400 rounded-full text-sm font-semibold mb-4">
                    📸 Galeri Kami
                </span>
                <h2 class="text-4xl md:text-5xl font-bold text-gray-900 dark:text-neutral-100 mb-4">
                    Dokumentasi & Aktivitas
                </h2>
                <p class="text-gray-600 dark:text-neutral-400 max-w-2xl mx-auto text-lg">
                    Lihat berbagai kegiatan dan momen penting dari Dinas Perhubungan
                </p>
            </div>

            {{-- Tabs --}}
            <div class="flex justify-center mb-12">
                <div class="inline-flex bg-white dark:bg-neutral-800 rounded-xl shadow-lg p-2 gap-2">
                    <button onclick="showGalleryTab('photos')" id="photosTab"
                        class="tab-button active px-8 py-3 rounded-lg font-semibold text-gray-700 dark:text-neutral-300 hover:bg-gray-50 dark:hover:bg-neutral-700 transition-all">
                        📷 Foto
                    </button>
                    <button onclick="showGalleryTab('videos')" id="videosTab"
                        class="tab-button px-8 py-3 rounded-lg font-semibold text-gray-700 dark:text-neutral-300 hover:bg-gray-50 dark:hover:bg-neutral-700 transition-all">
                        🎥 Video
                    </button>
                </div>
            </div>

            {{-- 📷 FOTO --}}
            <div id="photosContent" class="fade-in">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-2 gap-6">
                    @forelse ($photos as $photo)
                        @php $image = $photo->images->first(); @endphp
                        @if ($image)
                            <div
                                class="gallery-card bg-white dark:bg-neutral-800 rounded-2xl shadow-xl overflow-hidden hover:shadow-2xl">
                                <div class="relative w-full h-64 overflow-hidden rounded-lg">
                                    {{-- background blur --}}
                                    <img src="{{ asset('storage/' . ltrim($image->file, '/')) }}"
                                        class="absolute inset-0 w-full h-full object-cover blur-xl scale-110 opacity-60"
                                        alt="{{ $photo->title }}">

                                    {{-- foreground utama --}}
                                    <img src="{{ asset('storage/' . ltrim($image->file, '/')) }}"
                                        class="relative z-10 w-full h-full object-contain" alt="{{ $photo->title }}">
                                </div>


                                <div class="p-6">
                                    <h4
                                        class="text-xl font-bold text-gray-900 dark:text-neutral-100 mb-2 hover:text-blue-600 dark:hover:text-blue-400 transition">
                                        {{ $photo->title }}
                                    </h4>
                                    <div class="flex items-center text-gray-500 dark:text-neutral-400 text-sm">
                                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                        </svg>
                                        {{ $photo->created_at->translatedFormat('d F Y') }}
                                    </div>
                                </div>
                            </div>
                        @endif
                    @empty
                        <p class="text-gray-500 dark:text-neutral-400 col-span-2 text-center">Belum ada foto.</p>
                    @endforelse
                </div>

                <div class="text-center mt-12">
                    <a href="{{ route('gallery.foto') }}"
                        class="gradient-btn inline-flex items-center gap-2 text-white px-8 py-4 rounded-xl font-semibold text-lg hover:shadow-2xl transition-all transform hover:scale-105">
                        Lihat Semua Foto
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 8l4 4m0 0l-4 4m4-4H3" />
                        </svg>
                    </a>
                </div>
            </div>

            {{-- 🎥 VIDEO --}}
            <div id="videosContent" class="hidden">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    @forelse ($videos as $video)
                        @php $file = $video->images->first(); @endphp
                        <div
                            class="gallery-card bg-white dark:bg-neutral-800 rounded-2xl shadow-xl overflow-hidden hover:shadow-2xl">
                            <div class="video-container">
                                @if ($file && $file->embed_url)
                                    {{-- Video Embed --}}
                                    <iframe src="{{ $file->embed_url }}" title="{{ $video->title }}" frameborder="0"
                                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                        allowfullscreen></iframe>
                                @elseif ($file && $file->file)
                                    @php
                                        $url = asset('storage/' . ltrim($file->file, '/'));
                                        $ext = strtolower(pathinfo($file->file, PATHINFO_EXTENSION));
                                        $mime = match ($ext) {
                                            'mp4' => 'video/mp4',
                                            'mov' => 'video/quicktime',
                                            'webm' => 'video/webm',
                                            'avi' => 'video/x-msvideo',
                                            default => 'video/mp4',
                                        };
                                    @endphp
                                    {{-- Video Lokal --}}
                                    <video controls preload="metadata" playsinline class="w-full h-full bg-black">
                                        <source src="{{ $url }}" type="{{ $mime }}">
                                        Browser Anda tidak mendukung video tag.
                                    </video>
                                @else
                                    <div
                                        class="w-full h-full bg-gray-200 dark:bg-neutral-700 flex items-center justify-center text-sm text-gray-500 dark:text-neutral-300">
                                        Video tidak tersedia
                                    </div>
                                @endif
                            </div>

                            <div class="p-6">
                                <h4
                                    class="text-xl font-bold text-gray-900 dark:text-neutral-100 mb-2 hover:text-blue-600 dark:hover:text-blue-400 transition">
                                    {{ $video->title }}
                                </h4>
                                <div
                                    class="flex items-center justify-between text-sm text-gray-500 dark:text-neutral-400">
                                    <div class="flex items-center">
                                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                        </svg>
                                        {{ $video->created_at->translatedFormat('d F Y') }}
                                    </div>
                                    <span class="text-blue-600 dark:text-blue-400 font-semibold">▶ Tonton</span>
                                </div>
                            </div>
                        </div>
                    @empty
                        <p class="text-gray-500 dark:text-neutral-400 col-span-2 text-center">Belum ada video.</p>
                    @endforelse
                </div>

                <div class="text-center mt-12">
                    <a href="{{ route('gallery.video') }}"
                        class="gradient-btn inline-flex items-center gap-2 text-white px-8 py-4 rounded-xl font-semibold text-lg hover:shadow-2xl transition-all transform hover:scale-105">
                        Lihat Semua Video
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 8l4 4m0 0l-4 4m4-4H3" />
                        </svg>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <script>
        function showGalleryTab(tab) {
            const photosTab = document.getElementById('photosTab');
            const videosTab = document.getElementById('videosTab');
            const photosContent = document.getElementById('photosContent');
            const videosContent = document.getElementById('videosContent');
            if (tab === 'photos') {
                photosTab.classList.add('active');
                videosTab.classList.remove('active');
                photosContent.classList.remove('hidden');
                videosContent.classList.add('hidden');
            } else {
                videosTab.classList.add('active');
                photosTab.classList.remove('active');
                videosContent.classList.remove('hidden');
                photosContent.classList.add('hidden');
            }
        }
    </script>
</div>
