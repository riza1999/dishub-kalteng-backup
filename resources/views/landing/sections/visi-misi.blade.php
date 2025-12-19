<div>
    <style>
        .vision-card,
        .mission-card {
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .vision-card:hover,
        .mission-card:hover {
            transform: translateY(-8px);
        }

        .mission-item {
            transition: all 0.3s ease;
        }

        .mission-item:hover {
            transform: translateX(8px);
            background: rgba(59, 130, 246, 0.05);
        }

        @keyframes float {

            0%,
            100% {
                transform: translateY(0px);
            }

            50% {
                transform: translateY(-10px);
            }
        }

        .float-icon {
            animation: float 3s ease-in-out infinite;
        }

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

        .animate-fade-in-up {
            animation: fadeInUp 0.8s ease-out;
        }
    </style>

    <section id="visi-misi"
        class="scroll-mt-14 py-20 bg-gradient-to-br from-indigo-50 via-white to-indigo-50
        dark:from-neutral-900 dark:via-neutral-950 dark:to-neutral-900 relative overflow-hidden">

        {{-- Decorative Background --}}
        <div class="absolute inset-0 opacity-5 dark:opacity-10">
            <div class="absolute top-20 left-20 w-72 h-72 bg-indigo-400 rounded-full blur-3xl"></div>
            <div class="absolute bottom-20 right-20 w-96 h-96 bg-indigo-400 rounded-full blur-3xl"></div>
        </div>

        <div class="container mx-auto max-w-6xl px-4 relative z-10">

            {{-- Header Section --}}
            <div class="text-center mb-16 animate-fade-in-up">
                <span
                    class="inline-block px-4 py-2 bg-indigo-100 dark:bg-indigo-900/30
                    text-indigo-600 dark:text-indigo-400 rounded-full text-sm font-semibold mb-4">
                    🎯 Visi & Misi Kami
                </span>
                <h2 class="text-4xl md:text-5xl font-bold text-gray-900 dark:text-white mb-4">
                    Visi & Misi
                </h2>
                <p class="text-gray-600 dark:text-neutral-400 text-lg max-w-2xl mx-auto">
                    Komitmen kami dalam memberikan layanan terbaik untuk masyarakat
                </p>
            </div>

            <div class="grid md:grid-cols-2 gap-8">

                {{-- VISI Card --}}
                <div
                    class="vision-card bg-white dark:bg-neutral-800 rounded-3xl shadow-2xl
                    overflow-hidden border border-indigo-100 dark:border-neutral-700 animate-fade-in-up">
                    {{-- Header with Gradient --}}
                    <div class="bg-gradient-to-r from-indigo-600 to-indigo-500 p-6">
                        <div class="flex items-center gap-4">
                            <div
                                class="float-icon w-16 h-16 bg-white/20 backdrop-blur-sm rounded-2xl
                                flex items-center justify-center border border-white/30">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-white" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5
                                         c4.478 0 8.268 2.943 9.542 7
                                         -1.274 4.057-5.064 7-9.542 7
                                         -4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-2xl font-bold text-white">VISI</h3>
                                <p class="text-indigo-100 text-sm">Pandangan Masa Depan</p>
                            </div>
                        </div>
                    </div>

                    {{-- Content --}}
                    <div class="p-8">
                        <div class="relative">
                            <div
                                class="absolute -left-2 top-0 bottom-0 w-1
                                bg-gradient-to-b from-indigo-600 to-indigo-600 rounded-full">
                            </div>

                            <p class="text-gray-700 dark:text-gray-300 leading-relaxed pl-6 text-lg">
                                {!! nl2br(e($visi?->description ?? 'Belum ada data visi yang diinputkan.')) !!}
                            </p>
                        </div>

                        {{-- Decorative Lines --}}
                        <div class="mt-6 flex gap-2">
                            <div class="flex-1 h-2 bg-gradient-to-r from-indigo-700 to-indigo-500 rounded-full"></div>
                            <div class="flex-1 h-2 bg-gradient-to-r from-indigo-700 to-indigo-500 rounded-full"></div>
                            <div class="flex-1 h-2 bg-gradient-to-r from-indigo-700 to-indigo-500 rounded-full"></div>
                        </div>
                    </div>
                </div>

                {{-- MISI Card --}}
                <div class="mission-card bg-white dark:bg-neutral-800 rounded-3xl shadow-2xl
                    overflow-hidden border border-indigo-100 dark:border-neutral-700 animate-fade-in-up"
                    style="animation-delay: 0.2s;">
                    {{-- Header with Gradient --}}
                    <div class="bg-gradient-to-r from-indigo-600 to-indigo-500 p-6">
                        <div class="flex items-center gap-4">
                            <div class="float-icon w-16 h-16 bg-white/20 backdrop-blur-sm rounded-2xl
                                flex items-center justify-center border border-white/30"
                                style="animation-delay: 0.5s;">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-white" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0
                                        11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-2xl font-bold text-white">MISI</h3>
                                <p class="text-indigo-100 text-sm">Langkah Strategis</p>
                            </div>
                        </div>
                    </div>

                    {{-- Content --}}
                    <div class="p-8">
                        <ul class="space-y-4">
                            @forelse ($misi as $index => $item)
                                <li class="mission-item flex items-start gap-4 p-4 rounded-xl transition-all">
                                    <div
                                        class="flex-shrink-0 w-10 h-10
                                        bg-gradient-to-br from-indigo-500 to-indigo-500
                                        rounded-xl flex items-center justify-center shadow-lg">
                                        <span class="text-white font-bold">{{ $index + 1 }}</span>
                                    </div>
                                    <p class="text-gray-700 dark:text-gray-300 leading-relaxed pt-1">
                                        {!! nl2br(e($item->description)) !!}
                                    </p>
                                </li>
                            @empty
                                <p class="text-gray-500 dark:text-gray-400 text-center">
                                    Belum ada data misi yang diinputkan.
                                </p>
                            @endforelse
                        </ul>
                    </div>
                </div>

            </div>

            {{-- Bottom CTA --}}
            <div class="mt-12 text-center animate-fade-in-up" style="animation-delay: 0.4s;">
                <a href="#contact"
                    class="inline-flex items-center gap-3 bg-gradient-to-r
                    from-indigo-600 to-indigo-600 hover:from-indigo-700 hover:to-indigo-700
                    text-white px-8 py-4 rounded-xl font-semibold text-lg shadow-xl
                    hover:shadow-2xl transition-all transform hover:scale-105">
                    <span>Hubungi Kami</span>
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17 8l4 4m0 0l-4 4m4-4H3" />
                    </svg>
                </a>
            </div>

        </div>
    </section>
</div>
