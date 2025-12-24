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
        class="scroll-mt-14 py-20 bg-gradient-to-br from-gray-50 to-indigo-50
    dark:from-neutral-900 dark:to-neutral-800">

        <div class="container mx-auto px-4 max-w-7xl">

            {{-- HEADER --}}
            <div class="text-center mb-16">
                <span
                    class="inline-block px-4 py-2 bg-indigo-100 dark:bg-indigo-900/30
                text-indigo-600 dark:text-indigo-400 rounded-full text-sm font-semibold mb-4">
                    📸 Galeri
                </span>

                <h2 class="text-4xl md:text-5xl font-bold text-gray-900 dark:text-neutral-100 mb-4">
                    Dokumentasi & Aktivitas
                </h2>

                <p class="text-gray-600 dark:text-neutral-400 max-w-2xl mx-auto text-lg">
                    Dokumentasi Kegiatan dan Aktivitas Resmi
                </p>
                <p class="text-gray-600 dark:text-neutral-400 max-w-2xl mx-auto text-lg">
                    Dinas Perhubungan Provinsi Kalimantan Tengah
                </p>
            </div>

            {{-- TABS --}}
            <div class="flex justify-center mb-12">
                <div
                    class="inline-flex bg-white dark:bg-neutral-800
                rounded-xl shadow-md border border-gray-100 dark:border-neutral-700
                p-2 gap-2">

                    <button onclick="showGalleryTab('photos')" id="photosTab"
                        class="tab-button active px-6 py-2.5 rounded-lg
                    font-semibold text-gray-700 dark:text-neutral-300
                    hover:bg-gray-50 dark:hover:bg-neutral-700 transition">
                        📷 Foto
                    </button>

                    <button onclick="showGalleryTab('videos')" id="videosTab"
                        class="tab-button px-6 py-2.5 rounded-lg
                    font-semibold text-gray-700 dark:text-neutral-300
                    hover:bg-gray-50 dark:hover:bg-neutral-700 transition">
                        🎥 Video
                    </button>
                </div>
            </div>

            {{-- ================= FOTO ================= --}}
            <div id="photosContent">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

                    @forelse ($photos as $photo)
                        @php $image = $photo->images->first(); @endphp
                        @if ($image)
                            <div
                                class="bg-white dark:bg-neutral-800
                            rounded-xl shadow-md border border-gray-100 dark:border-neutral-700
                            overflow-hidden hover:shadow-lg transition-shadow">

                                <div class="relative aspect-video bg-gray-100 dark:bg-neutral-700">
                                    <img src="{{ asset('storage/' . ltrim($image->file, '/')) }}"
                                        class="w-full h-full object-cover" alt="{{ $photo->title }}">
                                </div>

                                <div class="p-5">
                                    <h4 class="text-base font-semibold text-gray-900 dark:text-neutral-100 mb-1">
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
                        <p class="col-span-3 text-center text-gray-500 dark:text-neutral-400">
                            Belum ada dokumentasi foto.
                        </p>
                    @endforelse

                </div>

                <div class="text-center mt-12">
                    <a href="{{ route('gallery.foto') }}"
                        class="inline-flex items-center gap-2
                    px-6 py-3 rounded-xl
                    border border-indigo-600 text-indigo-600 dark:text-indigo-300
                    font-semibold hover:bg-indigo-50 dark:hover:bg-indigo-900/20
                    transition">
                        Lihat Semua Foto
                    </a>
                </div>
            </div>

            {{-- ================= VIDEO ================= --}}
            <div id="videosContent" class="hidden">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

                    @forelse ($videos as $video)
                        @php $file = $video->images->first(); @endphp
                        <div
                            class="bg-white dark:bg-neutral-800
                        rounded-xl shadow-md border border-gray-100 dark:border-neutral-700
                        overflow-hidden hover:shadow-lg transition-shadow">

                            <div class="relative aspect-video bg-black">
                                @if ($file && $file->embed_url)
                                    <iframe src="{{ $file->embed_url }}" class="absolute inset-0 w-full h-full"
                                        allowfullscreen></iframe>
                                @elseif ($file && $file->file)
                                    <video controls class="absolute inset-0 w-full h-full">
                                        <source src="{{ asset('storage/' . ltrim($file->file, '/')) }}">
                                    </video>
                                @else
                                    <div
                                        class="absolute inset-0 flex items-center justify-center
                                    text-gray-400 text-sm">
                                        Video tidak tersedia
                                    </div>
                                @endif
                            </div>

                            <div class="p-5">
                                <h4 class="text-base font-semibold text-gray-900 dark:text-neutral-100 mb-1">
                                    {{ $video->title }}
                                </h4>

                                <div
                                    class="flex items-center justify-between
                                text-sm text-gray-500 dark:text-neutral-400">
                                    <span>{{ $video->created_at->translatedFormat('d F Y') }}</span>
                                    <span class="text-indigo-600 dark:text-indigo-400 font-medium">
                                        Tonton
                                    </span>
                                </div>
                            </div>
                        </div>
                    @empty
                        <p class="col-span-3 text-center text-gray-500 dark:text-neutral-400">
                            Belum ada dokumentasi video.
                        </p>
                    @endforelse

                </div>

                <div class="text-center mt-12">
                    <a href="{{ route('gallery.video') }}"
                        class="inline-flex items-center gap-2
                    px-6 py-3 rounded-xl
                    border border-indigo-600 text-indigo-600 dark:text-indigo-300
                    font-semibold hover:bg-indigo-50 dark:hover:bg-indigo-900/20
                    transition">
                        Lihat Semua Video
                    </a>
                </div>
            </div>

        </div>

        {{-- SCRIPT TAB --}}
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

        {{-- TAB STYLE --}}
        <style>
            .tab-button.active {
                background: #eff6ff;
                color: #2563eb;
            }

            .dark .tab-button.active {
                background: rgba(37, 99, 235, .2);
                color: #93c5fd;
            }
        </style>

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
