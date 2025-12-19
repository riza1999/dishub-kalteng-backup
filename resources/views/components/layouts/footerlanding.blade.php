<footer
    class="bg-blue-900 dark:bg-gradient-to-br dark:from-neutral-900 dark:via-neutral-800 dark:to-neutral-900 text-white relative overflow-hidden">

    {{-- Decorative Background --}}
    <div class="absolute inset-0 opacity-5 dark:opacity-10">
        <div class="absolute top-0 left-0 w-96 h-96 bg-blue-300 dark:bg-blue-400 rounded-full blur-3xl"></div>
        <div class="absolute bottom-0 right-0 w-96 h-96 bg-blue-300 dark:bg-purple-400 rounded-full blur-3xl"></div>
    </div>

    {{-- Header --}}
    <div class="relative border-b border-white/10">
        <div class="container mx-auto px-6 py-8">
            <div class="flex flex-col md:flex-row items-center justify-between gap-6">
                <div class="bg-white p-2 rounded-xl">
                    <img src="{{ asset('storage/' . setting('logo_main')) }}" alt="Dishub Logo"
                        class="h-14 w-auto object-contain">
                </div>
            </div>
        </div>
    </div>

    {{-- Main --}}
    <div class="relative container mx-auto px-6 py-12">
        <div class="grid md:grid-cols-4 gap-10">

            {{-- Tentang Kami --}}
            <div class="space-y-5">
                <div>
                    <h4 class="font-bold text-lg mb-4 flex items-center gap-2">
                        <div class="w-1 h-6 bg-gradient-to-b from-blue-400 to-purple-400 rounded-full"></div>
                        Tentang Kami
                    </h4>
                    <p class="text-blue-100 text-sm leading-relaxed mb-4">
                        <strong class="text-white">Dinas Perhubungan Provinsi Kalimantan Tengah</strong> melakukan
                        pengawasan angkutan umum, pengaturan lalu lintas, perencanaan infrastruktur transportasi,
                        dan penegakan hukum terkait transportasi.
                    </p>
                </div>

                {{-- Ikuti Kami --}}
                <div>
                    <p class="text-blue-200 text-sm font-semibold mb-3">Ikuti Kami:</p>
                    <div class="grid grid-cols-5 gap-3 max-w-[300px] sm:max-w-none">
                        @foreach ($socials->take(15) as $item)
                            <a href="{{ $item->url }}" target="_blank"
                                class="social-icon bg-white/10 border border-white/20 backdrop-blur-sm p-3 rounded-xl hover:bg-white/20 transition flex justify-center items-center">
                                {!! $item->display_icon !!}
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- Kontak Kami --}}
            <div>
                <h4 class="font-bold text-lg mb-4 flex items-center gap-2">
                    <div class="w-1 h-6 bg-gradient-to-b from-blue-400 to-purple-400 rounded-full"></div>
                    Kontak Kami
                </h4>
                <ul class="space-y-3">

                    <li class="contact-item flex gap-3 group">
                        <div
                            class="w-10 h-10 bg-white/10 border border-white/20 rounded-lg flex justify-center items-center group-hover:bg-white/20 transition">
                            📞</div>
                        <div>
                            <p class="text-xs text-blue-200">Telepon</p>
                            <a href="tel:0536123213"
                                class="text-white font-semibold hover:text-blue-200">{{ $contact->phone ?? '(0536) 322123' }}</a>
                        </div>
                    </li>

                    <li class="contact-item flex gap-3 group">
                        <div
                            class="w-10 h-10 bg-white/10 border border-white/20 rounded-lg flex justify-center items-center group-hover:bg-white/20 transition">
                            ✉️</div>
                        <div>
                            <p class="text-xs text-blue-200">Email</p>
                            <a href="mailto:dishub@kalteng.go.id"
                                class="text-white font-semibold hover:text-blue-200">{{ $contact->email ?? 'dishub@kalteng.com' }}</a>
                        </div>
                    </li>

                    <li class="contact-item flex gap-3 group">
                        <div
                            class="w-10 h-10 bg-white/10 border border-white/20 rounded-lg flex justify-center items-center group-hover:bg-white/20 transition">
                            📍</div>
                        <div>
                            <p class="text-xs text-blue-200">Alamat</p>
                            <a href="{{ $contact->map ?? '#' }}" target="_blank"
                                class="text-white font-semibold">{{ $contact->address ?? 'Jl. S. Parman No.1 Kota Palangka Raya' }}</a>
                        </div>
                    </li>

                </ul>
            </div>

            {{-- Tautan Terkait --}}
            <div>
                <h4 class="font-bold text-lg mb-4 flex items-center gap-2">
                    <div class="w-1 h-6 bg-gradient-to-b from-blue-400 to-purple-400 rounded-full"></div>
                    Tautan Terkait
                </h4>

                <ul class="space-y-2 pl-3 border-l-2 border-blue-500/40">
                    <li class="flex items-center gap-2"><span class="text-blue-300">›</span><a
                            href="https://www.kemendagri.go.id/" target="_blank"
                            class="footer-link text-blue-100 hover:text-white">Kemendagri</a></li>
                    <li class="flex items-center gap-2"><span class="text-blue-300">›</span><a
                            href="https://www.dephub.go.id/" target="_blank"
                            class="footer-link text-blue-100 hover:text-white">Kemenhub RI</a></li>
                    <li class="flex items-center gap-2"><span class="text-blue-300">›</span><a
                            href="https://menpan.go.id/site/" target="_blank"
                            class="footer-link text-blue-100 hover:text-white">KemenpanRB</a></li>
                    <li class="flex items-center gap-2"><span class="text-blue-300">›</span><a
                            href="https://komisiinformasi.go.id/" target="_blank"
                            class="footer-link text-blue-100 hover:text-white">KI Pusat</a></li>
                    <li class="flex items-center gap-2"><span class="text-blue-300">›</span><a
                            href="https://diskominfo.kalteng.go.id/" target="_blank"
                            class="footer-link text-blue-100 hover:text-white">KI Kalteng</a></li>
                    <li class="flex items-center gap-2"><span class="text-blue-300">›</span><a
                            href="https://kalteng.go.id/" target="_blank"
                            class="footer-link text-blue-100 hover:text-white">Pemprov Kalteng</a></li>
                </ul>
            </div>

            {{-- Layanan Publik --}}
            <div>
                <h4 class="font-bold text-lg mb-4 flex items-center gap-2">
                    <div class="w-1 h-6 bg-gradient-to-b from-purple-400 to-blue-400 rounded-full"></div>
                    Layanan Publik
                </h4>

                <ul class="space-y-2 pl-3 border-l-2 border-purple-500/40">
                    <li class="flex items-center gap-2"><span class="text-purple-300">›</span>
                        <a href="{{ Route('landing') }}" class="footer-link text-blue-100 hover:text-white">PPID Dishub
                            Kalteng</a>
                    </li>
                    <li class="flex items-center gap-2"><span class="text-purple-300">›</span>
                        <a href="https://kalteng.go.id/page/54/dinas-perhubungan-provinsi-kalimantan-tengah"
                            target="_blank" class="footer-link text-blue-100 hover:text-white">Website Dishub
                            Kalteng</a>
                    </li>
                </ul>
            </div>

        </div>
    </div>

    {{-- Bottom --}}
    <div class="relative border-t border-white/10">
        <div class="container mx-auto px-6 py-6 text-center text-sm">
            <p class="text-blue-200">
                © {{ date('Y') }} <strong class="text-white">Dishub Prov. Kalteng</strong>. All Rights Reserved.
            </p>
        </div>
    </div>
</footer>

{{-- Tombol Dark Mode + Scroll Top --}}
<div class="fixed bottom-6 left-6 z-50 flex gap-4">
    <div
        class="p-[2px] rounded-full bg-gradient-to-br from-blue-500 to-purple-500 shadow-lg hover:scale-110 transition">
        <x-toggle-dark-mode size="lg" class="bg-white dark:bg-neutral-800 rounded-full" />
    </div>
</div>

<button id="scrollTopBtn" onclick="window.scrollTo({ top: 0, behavior: 'smooth' })"
    class="fixed bottom-6 right-6 w-12 h-12 bg-gradient-to-br from-blue-500 to-purple-500 rounded-full shadow-lg flex items-center justify-center hover:scale-110 transition-all duration-300 opacity-0 invisible group z-50">
    <svg class="w-6 h-6 text-white group-hover:animate-bounce" fill="none" stroke="currentColor"
        viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18" />
    </svg>
</button>

<script>
    window.addEventListener('scroll', () => {
        const btn = document.getElementById('scrollTopBtn');
        if (window.scrollY > 200) {
            btn.classList.remove('opacity-0', 'invisible');
            btn.classList.add('opacity-100', 'visible');
        } else {
            btn.classList.add('opacity-0', 'invisible');
            btn.classList.remove('opacity-100', 'visible');
        }
    });
</script>
