<div>
    <style>
        .contact-card {
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .contact-card:hover {
            transform: translateY(-8px);
        }

        .phone-icon {
            animation: pulse-ring 2s ease-in-out infinite;
        }

        @keyframes pulse-ring {

            0%,
            100% {
                box-shadow: 0 0 0 0 rgba(59, 130, 246, 0.5);
            }

            50% {
                box-shadow: 0 0 0 15px rgba(59, 130, 246, 0);
            }
        }

        .diagonal-stripe {
            position: absolute;
            top: 0;
            left: -50px;
            width: 120%;
            height: 100%;
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.1) 0%, transparent 100%);
            transform: skewX(-20deg);
        }

        .gradient-bg-contact {
            background: linear-gradient(135deg, #4338ca 0%, #4244b1ff 50%, #4a54afff 100%);
        }

        .info-badge {
            backdrop-filter: blur(10px);
            background: rgba(255, 255, 255, 0.1);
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

        .float-animation {
            animation: float 3s ease-in-out infinite;
        }
    </style>

    <section id="contact"
        class="scroll-mt-14 py-20 bg-gradient-to-br from-gray-50 via-indigo-50 to-gray-100 dark:from-neutral-950 dark:via-neutral-900 dark:to-neutral-950">
        <div class="container mx-auto px-4 max-w-6xl">

            {{-- Header --}}
            <div class="text-center mb-12">
                <span
                    class="inline-block px-4 py-2 bg-indigo-100 dark:bg-indigo-900/30 text-indigo-600 dark:text-indigo-400 rounded-full text-sm font-semibold mb-4">
                    📞 Hubungi Kami
                </span>
                <h2 class="text-4xl md:text-5xl font-bold text-gray-900 dark:text-neutral-100 mb-4">
                    Layanan Respon Cepat
                </h2>
                <p class="text-gray-600 dark:text-neutral-400 text-lg">
                    Tim kami siap membantu Anda kapan saja
                </p>
            </div>

            {{-- Main Contact Card --}}
            <div class="contact-card bg-white dark:bg-neutral-900 shadow-2xl rounded-3xl overflow-hidden">
                <div class="grid md:grid-cols-2 gap-0">

                    {{-- Left Side - Info --}}
                    <div class="p-10 md:p-12 flex flex-col justify-center relative overflow-hidden">
                        {{-- Decorative Elements --}}
                        <div
                            class="absolute top-0 right-0 w-40 h-40 bg-indigo-100 dark:bg-indigo-900/20 rounded-full blur-3xl opacity-50">
                        </div>
                        <div
                            class="absolute bottom-0 left-0 w-32 h-32 bg-purple-100 dark:bg-purple-900/20 rounded-full blur-3xl opacity-50">
                        </div>

                        <div class="relative z-10">
                            <div
                                class="inline-flex items-center gap-2 mb-6 px-4 py-2 bg-indigo-50 dark:bg-indigo-900/30 rounded-full">
                                <div class="w-2 h-2 bg-green-500 rounded-full animate-pulse"></div>
                                <span class="text-sm font-semibold text-indigo-600 dark:text-indigo-400">Online
                                    24/7</span>
                            </div>

                            <h3 class="text-3xl md:text-4xl font-bold mb-4 text-gray-900 dark:text-white leading-tight">
                                Respon Cepat & Terpercaya
                            </h3>
                            <p class="text-gray-600 dark:text-gray-400 text-lg mb-8 leading-relaxed">
                                Dinas Perhubungan Provinsi Kalimantan Tengah siap melayani pertanyaan dan kebutuhan Anda
                            </p>

                            {{-- Features List --}}
                            <div class="space-y-4">
                                <div class="flex items-center gap-3">
                                    <div
                                        class="w-10 h-10 rounded-full bg-green-100 dark:bg-green-900/30 flex items-center justify-center flex-shrink-0">
                                        <svg class="w-5 h-5 text-green-600 dark:text-green-400" fill="none"
                                            stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M5 13l4 4L19 7"></path>
                                        </svg>
                                    </div>
                                    <span class="text-gray-700 dark:text-gray-300 font-medium">Layanan
                                        Profesional</span>
                                </div>
                                <div class="flex items-center gap-3">
                                    <div
                                        class="w-10 h-10 rounded-full bg-indigo-100 dark:bg-indigo-900/30 flex items-center justify-center flex-shrink-0">
                                        <svg class="w-5 h-5 text-indigo-600 dark:text-indigo-400" fill="none"
                                            stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                    </div>
                                    <span class="text-gray-700 dark:text-gray-300 font-medium">Respon Maksimal Selama
                                        Jam Kerja</span>
                                </div>
                                <div class="flex items-center gap-3">
                                    <div
                                        class="w-10 h-10 rounded-full bg-purple-100 dark:bg-purple-900/30 flex items-center justify-center flex-shrink-0">
                                        <svg class="w-5 h-5 text-purple-600 dark:text-purple-400" fill="none"
                                            stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z">
                                            </path>
                                        </svg>
                                    </div>
                                    <span class="text-gray-700 dark:text-gray-300 font-medium">Tim Berpengalaman</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Right Side - Contact Info ubah ke warna indigo --}}
                    <div
                        class="relative gradient-bg-contact text-white p-10 md:p-12 flex items-center justify-center overflow-hidden">
                        {{-- Diagonal Stripe Effect --}}
                        <div class="diagonal-stripe"></div>

                        {{-- Decorative Circles --}}
                        <div class="absolute top-10 right-10 w-20 h-20 border-4 border-white/20 rounded-full"></div>
                        <div class="absolute bottom-10 left-10 w-16 h-16 border-4 border-white/20 rounded-full"></div>

                        <div class="relative z-10 text-center">
                            {{-- Phone Icon --}}
                            <div
                                class="phone-icon inline-flex items-center justify-center w-24 h-24 bg-white dark:bg-neutral-100 rounded-full mb-6 float-animation">
                                <svg class="w-12 h-12 text-indigo-600" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z">
                                    </path>
                                </svg>
                            </div>

                            {{-- Contact Details --}}
                            <div class="info-badge inline-block px-6 py-2 rounded-full mb-4">
                                <p class="text-sm font-semibold text-white/90 uppercase tracking-wider">
                                    📅 {{ $contact->open_days ?? 'Senin - Jumat' }}
                                </p>
                            </div>

                            <p class="text-white/80 text-sm mb-6 font-medium">
                                Jam Operasional: {{ $contact->open_hours ?? '08:00 - 17:00' }}
                            </p>

                            {{-- Phone Number --}}
                            <a href="tel:+62811123123" class="group inline-block">
                                <div
                                    class="bg-white/10 backdrop-blur-md hover:bg-white/20 transition-all duration-300 rounded-2xl px-8 py-6 border-2 border-white/30">
                                    <p class="text-xs text-white/70 uppercase tracking-wider mb-2">Hubungi Kami</p>
                                    <p
                                        class="text-3xl md:text-4xl font-bold text-white group-hover:scale-105 transition-transform">
                                        {{ $contact->phone ?? '(0536) 322123' }}
                                    </p>
                                </div>
                            </a>
                        </div>
                    </div>

                </div>
            </div>

            {{-- Bottom Info Cards --}}
            <div class="grid md:grid-cols-3 gap-6 mt-8">
                <div class="bg-white dark:bg-neutral-900 p-6 rounded-2xl shadow-lg hover:shadow-xl transition-shadow">
                    <div class="flex items-center gap-4">
                        <div
                            class="w-12 h-12 bg-indigo-100 dark:bg-indigo-900/30 rounded-xl flex items-center justify-center flex-shrink-0">
                            <svg class="w-6 h-6 text-indigo-600 dark:text-indigo-400" fill="none"
                                stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z">
                                </path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500 dark:text-gray-400">Alamat Kantor</p>
                            <a href="{{ $contact->map ?? 'Jl. S. Parman No.1 Kota Palangka Raya' }}"
                                class="font-semibold text-gray-900 dark:text-white hover:text-indigo-400"
                                target="_blank">Palangka Raya</a>
                        </div>
                    </div>
                </div>

                <div class="bg-white dark:bg-neutral-900 p-6 rounded-2xl shadow-lg hover:shadow-xl transition-shadow">
                    <div class="flex items-center gap-4">
                        <div
                            class="w-12 h-12 bg-green-100 dark:bg-green-900/30 rounded-xl flex items-center justify-center flex-shrink-0">
                            <svg class="w-6 h-6 text-green-600 dark:text-green-400" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z">
                                </path>
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500 dark:text-gray-400">Email Resmi</p>
                            <p class="font-semibold text-gray-900 dark:text-white">
                                {{ $contact->email ?? 'dishub@kalteng.go.id' }}</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white dark:bg-neutral-900 p-6 rounded-2xl shadow-lg hover:shadow-xl transition-shadow">
                    <div class="flex items-center gap-4">
                        <div
                            class="w-12 h-12 bg-purple-100 dark:bg-purple-900/30 rounded-xl flex items-center justify-center flex-shrink-0">
                            <svg class="w-6 h-6 text-purple-600 dark:text-purple-400" fill="none"
                                stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9">
                                </path>
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500 dark:text-gray-400">Website</p>
                            <p class="font-semibold text-gray-900 dark:text-white">
                                {{ $contact->web ?? 'dishub.kalteng.go.id' }}</p>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>
</div>
