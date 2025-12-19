<div>
    <section id="profile"
        class="scroll-mt-14 py-20 bg-gradient-to-br from-gray-50 via-blue-50/30 to-gray-50
        dark:from-neutral-900 dark:via-blue-950/20 dark:to-neutral-900 relative overflow-hidden">

        {{-- Background Decoration --}}
        <div class="absolute inset-0 pointer-events-none">
            <div class="absolute top-20 left-10 w-72 h-72 bg-blue-400/10 rounded-full blur-3xl"></div>
            <div class="absolute bottom-20 right-10 w-96 h-96 bg-purple-400/10 rounded-full blur-3xl"></div>
        </div>

        <div class="container mx-auto px-4 relative z-10">

            {{-- Section Header --}}
            <div class="text-center mb-16 fade-up">
                <div class="inline-block">
                    <span class="text-indigo-600 dark:text-indigo-400 font-semibold text-sm uppercase tracking-wider">
                        Profil Pimpinan
                    </span>
                    <h2 class="text-4xl font-bold text-gray-900 dark:text-white mt-2 mb-3">
                        Sambutan Kepala Dinas
                    </h2>
                    <div class="h-1 w-20 bg-gradient-to-r from-indigo-600 to-indigo-400 mx-auto rounded-full"></div>
                </div>
                <p class="text-gray-600 dark:text-neutral-300 mt-4 max-w-2xl mx-auto">
                    Dinas Perhubungan Provinsi Kalimantan Tengah
                </p>
            </div>

            {{-- GRID FOTO & SAMBUTAN --}}
            <div class="grid lg:grid-cols-2 gap-12 max-w-6xl mx-auto items-start">

                {{-- FOTO PIMPINAN --}}
                <div class="relative fade-up" style="animation-delay:.1s;">
                    <div class="relative profile-card">

                        {{-- Glow Border --}}
                        <div
                            class="absolute -inset-4 bg-gradient-to-r from-blue-600 to-purple-600 rounded-3xl
                            opacity-20 group-hover:opacity-30 blur-xl transition-opacity duration-500">
                        </div>

                        {{-- Main Image --}}
                        <div
                            class="relative bg-white dark:bg-neutral-800 rounded-3xl overflow-hidden shadow-2xl h-[600px]">
                            @if ($sambutan?->image)
                                <img src="{{ asset('storage/' . $sambutan->image) }}"
                                    class="w-full h-full object-cover profile-photo" alt="{{ $sambutan->title }}">
                            @else
                                <img src="{{ asset('assets/images/placeholder-profile.svg') }}"
                                    class="w-full h-full object-cover opacity-90 profile-photo"
                                    alt="Belum ada foto kepala dinas">
                            @endif

                            {{-- Overlay --}}
                            <div
                                class="absolute inset-0 bg-gradient-to-t from-blue-900/60 via-transparent to-transparent pointer-events-none">
                            </div>

                            {{-- Info Badge --}}
                            <div class="absolute bottom-0 left-0 right-0 p-6 text-white">
                                <div class="bg-white/10 backdrop-blur-md rounded-2xl p-4 border border-white/20">
                                    <p class="text-sm font-medium opacity-90 mb-1">
                                        Kepala Dishub Provinsi Kalimantan Tengah
                                    </p>
                                    <h3 class="text-xl font-bold">
                                        {{ $sambutan?->title ?? 'Belum Diisi' }}
                                    </h3>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- SAMBUTAN TEXT --}}
                <div class="relative bg-white dark:bg-neutral-800 rounded-2xl p-8 shadow-lg
                    border border-gray-100 dark:border-neutral-700 h-[600px] fade-up sambutan-card"
                    style="animation-delay:.25s;">

                    <div id="sambutan-wrapper"
                        class="prose prose-slate dark:prose-invert max-w-none leading-relaxed text-justify
                        overflow-hidden transition-all duration-300 h-[520px] pr-3 sambutan-text">

                        {!! $sambutan?->description ?? '<p>Belum ada sambutan yang diinputkan.</p>' !!}

                        @if ($sambutan?->title)
                            <p class="mt-6 font-semibold text-gray-800 dark:text-neutral-200">
                                — {{ $sambutan->title }}
                            </p>
                        @endif
                    </div>

                    <button id="toggle-btn"
                        class="mt-4 text-indigo-600 dark:text-indigo-400 font-semibold hover:underline">
                        Baca Selengkapnya
                    </button>

                </div>

            </div>
        </div>
    </section>

    {{-- STYLES --}}
    @push('styles')
        <style>
            #profile {
                scroll-margin-top: 3.5rem;
            }

            /* Fade-up animation */
            .fade-up {
                opacity: 0;
                transform: translateY(20px);
                animation: fadeUp .9s ease forwards;
            }

            @keyframes fadeUp {
                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }

            /* Foto fade-in + motion */
            .profile-photo {
                opacity: 0;
                transform: translateY(15px);
                transition: transform .45s ease, filter .45s ease, opacity .8s ease;
                animation: fadePhoto .8s ease forwards;
            }

            @keyframes fadePhoto {
                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }

            /* Motion Card (Foto) */
            .profile-card {
                transform-style: preserve-3d;
                transition: transform .45s ease;
                will-change: transform;
            }

            /* Motion Card Sambutan */
            .sambutan-card {
                transform-style: preserve-3d;
                transition: box-shadow .45s ease, transform .45s ease;
                will-change: transform;
                background: rgba(248, 245, 245, 0.76);
                ;
            }

            .sambutan-card:hover {
                box-shadow: 0 25px 70px rgba(0, 0, 0, 0.16);
            }

            /* Spasi paragraf */
            #sambutan-wrapper p {
                margin-bottom: .35rem !important;
            }

            /* Mobile readability */
            @media (max-width: 640px) {
                .sambutan-text {
                    font-size: .95rem;
                    line-height: 1.65rem;
                }
            }
        </style>
    @endpush
</div>

{{-- SCRIPTS --}}
@push('scripts')
    <script>
        /* Readmore button */
        const wrap = document.getElementById("sambutan-wrapper");
        const btn = document.getElementById("toggle-btn");

        btn.addEventListener("click", () => {
            const expanded = wrap.style.overflowY === "auto";
            wrap.style.overflowY = expanded ? "hidden" : "auto";
            btn.textContent = expanded ? "Baca Selengkapnya" : "Tutup";
            if (!expanded) wrap.scrollTo({
                top: 0,
                behavior: "smooth"
            });
        });

        window.addEventListener("load", () => {
            if (wrap.scrollHeight <= wrap.clientHeight) btn.style.display = "none";
        });

        /* PREMIUM MOTION — FOTO */
        const card = document.querySelector('.profile-card');
        const photo = document.querySelector('.profile-photo');

        if (card && photo) {
            card.addEventListener("mousemove", e => {
                const r = card.getBoundingClientRect();
                const x = e.clientX - r.left,
                    y = e.clientY - r.top;

                const moveX = (x - r.width / 2) / 18;
                const moveY = (y - r.height / 2) / 18;

                const tiltX = -(y - r.height / 2) / 35;
                const tiltY = (x - r.width / 2) / 35;

                card.style.transform = `
                perspective(900px)
                rotateX(${tiltX}deg)
                rotateY(${tiltY}deg)
                scale(1.015)
            `;
                photo.style.transform = `translate(${moveX}px, ${moveY}px) scale(1.06)`;
            });

            card.addEventListener("mouseleave", () => {
                card.style.transform = "none";
                photo.style.transform = "translate(0,0) scale(1)";
            });
        }

        /* PREMIUM MOTION — CARD SAMBUTAN */
        const sCard = document.querySelector('.sambutan-card');

        if (sCard) {
            sCard.addEventListener("mousemove", e => {
                const r = sCard.getBoundingClientRect();
                const tiltX = -(e.clientY - (r.top + r.height / 2)) / 40;
                const tiltY = (e.clientX - (r.left + r.width / 2)) / 40;

                sCard.style.transform = `
                perspective(900px)
                rotateX(${tiltX}deg)
                rotateY(${tiltY}deg)
                scale(1.015)
            `;
            });

            sCard.addEventListener("mouseleave", () => {
                sCard.style.transform = "none";
            });
        }
    </script>
@endpush
