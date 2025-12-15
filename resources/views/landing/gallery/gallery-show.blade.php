<x-layouts.landing>
    @section('title', $gallery->title)

    {{-- 🟣 HERO HEADER --}}
    <section class="relative py-20 bg-gradient-to-br from-blue-600 via-purple-600 to-pink-500 overflow-hidden">
        <div class="absolute inset-0 bg-black/20"></div>
        <div class="absolute inset-0 bg-grid-white/[0.05] bg-[size:20px_20px]"></div>

        <div class="relative max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <a href="{{ route('gallery.foto') }}"
                class="inline-flex items-center gap-2 text-sm text-white/80 hover:text-white transition-colors mb-6 group">
                <svg class="w-4 h-4 group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor"
                    viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                </svg>
                Kembali ke Galeri
            </a>

            <h1 class="text-4xl md:text-5xl font-bold mb-4 text-white drop-shadow-lg">
                {{ $gallery->title }}
            </h1>

            @if ($gallery->description)
                <p class="text-lg text-white/90 max-w-2xl mx-auto leading-relaxed">
                    {{ $gallery->description }}
                </p>
            @endif

            <div class="mt-6 flex items-center justify-center gap-4 text-sm text-white/80">
                <span class="flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                    {{ count($gallery->images) }} Media
                </span>
            </div>
        </div>
    </section>

    {{-- 🟢 GALLERY CONTENT --}}
    <section class="py-16 bg-gray-50 dark:bg-neutral-900">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($gallery->images as $index => $image)
                    <div class="group relative overflow-hidden rounded-2xl bg-white dark:bg-neutral-800 shadow-lg hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2"
                        style="animation: fadeInUp 0.6s ease-out {{ $index * 0.1 }}s backwards">
                        @if ($image->embed_url)
                            {{-- 🎥 Embedded Video --}}
                            <div class="relative aspect-video">
                                <iframe src="{{ $image->embed_url }}" class="absolute inset-0 w-full h-full"
                                    allowfullscreen></iframe>
                            </div>
                        @else
                            {{-- 🖼️ Clickable Image --}}
                            <div class="relative aspect-[4/3] overflow-hidden cursor-pointer image-item"
                                data-index="{{ $index }}" data-images='@json($gallery->images->pluck('file')->map(fn($f) => asset('storage/' . $f)))'>
                                <img src="{{ asset('storage/' . $image->file) }}" alt="{{ $gallery->title }}"
                                    class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110"
                                    loading="lazy">
                                <div
                                    class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                    <div class="absolute bottom-4 left-4 right-4 text-white">
                                        <div class="flex items-center gap-2">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7" />
                                            </svg>
                                            <span class="text-sm font-medium">Klik untuk memperbesar</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>

            {{-- Empty State --}}
            @if (count($gallery->images) === 0)
                <div class="text-center py-16">
                    <svg class="w-20 h-20 mx-auto text-gray-400 dark:text-neutral-600 mb-4" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                    <h3 class="text-xl font-semibold text-gray-700 dark:text-neutral-300 mb-2">Belum Ada Media</h3>
                    <p class="text-gray-500 dark:text-neutral-500">Galeri ini belum memiliki gambar atau video.</p>
                </div>
            @endif
        </div>
    </section>

    {{-- 🟣 MODAL PREVIEW (JS MURNI) --}}
    <div id="photoModal" class="fixed inset-0 hidden items-center justify-center bg-black/80 backdrop-blur-sm z-50">
        <div class="relative max-w-5xl w-full p-4 flex flex-col items-center">
            <button id="closeModal"
                class="absolute top-2 right-2 text-white bg-red-600 rounded-full w-8 h-8 flex items-center justify-center hover:bg-red-700">
                ✖
            </button>
            <img id="modalImage" src="" alt="Preview"
                class="rounded-lg max-h-[80vh] object-contain transition-all duration-300" />
            <div class="flex justify-between w-full text-white text-sm mt-4">
                <button id="prevBtn" class="px-3 py-1 rounded bg-white/20 hover:bg-white/30 disabled:opacity-30">←
                    Sebelumnya</button>
                <span id="imageCounter"></span>
                <button id="nextBtn"
                    class="px-3 py-1 rounded bg-white/20 hover:bg-white/30 disabled:opacity-30">Selanjutnya
                    →</button>
            </div>
        </div>
    </div>

    {{-- 🧠 SCRIPT HANDLER --}}
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const modal = document.getElementById('photoModal');
            const modalImg = document.getElementById('modalImage');
            const counter = document.getElementById('imageCounter');
            const prevBtn = document.getElementById('prevBtn');
            const nextBtn = document.getElementById('nextBtn');
            const closeBtn = document.getElementById('closeModal');
            const images = document.querySelectorAll('.image-item');

            let gallery = [];
            let current = 0;

            // buka modal
            images.forEach(item => {
                item.addEventListener('click', () => {
                    gallery = JSON.parse(item.dataset.images);
                    current = parseInt(item.dataset.index);
                    openModal();
                });
            });

            function openModal() {
                modal.classList.remove('hidden');
                modal.classList.add('flex');
                updateModal();
                document.body.classList.add('overflow-hidden');
            }

            function closeModal() {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
                document.body.classList.remove('overflow-hidden');
            }

            function updateModal() {
                modalImg.src = gallery[current];
                counter.textContent = `${current + 1} / ${gallery.length}`;
                prevBtn.disabled = current === 0;
                nextBtn.disabled = current === gallery.length - 1;
            }

            prevBtn.addEventListener('click', () => {
                if (current > 0) {
                    current--;
                    updateModal();
                }
            });
            nextBtn.addEventListener('click', () => {
                if (current < gallery.length - 1) {
                    current++;
                    updateModal();
                }
            });
            closeBtn.addEventListener('click', closeModal);
            modal.addEventListener('click', e => {
                if (e.target === modal) closeModal();
            });

            // keyboard control
            document.addEventListener('keydown', e => {
                if (modal.classList.contains('hidden')) return;
                if (e.key === 'Escape') closeModal();
                if (e.key === 'ArrowRight') nextBtn.click();
                if (e.key === 'ArrowLeft') prevBtn.click();
            });
        });
    </script>

    <style>
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .bg-grid-white\/\[0\.05\] {
            background-image: linear-gradient(to right, rgba(255, 255, 255, 0.05) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(255, 255, 255, 0.05) 1px, transparent 1px);
        }
    </style>
</x-layouts.landing>
