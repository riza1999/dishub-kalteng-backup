<x-layouts.landing>
@section('title', 'Maklumat & Standar Pelayanan')

{{-- =========================
   WYSIWYG STYLE (INLINE)
   WAJIB agar isi Quill tampil benar
========================= --}}
<style>
/* ==== WYSIWYG CONTENT ==== */
.wysiwyg {
    font-size: 0.95rem;
    line-height: 1.75;
    color: #374151; /* gray-700 */
}
.dark .wysiwyg {
    color: #d4d4d8; /* neutral-300 */
}
.wysiwyg p {
    margin: 0.75rem 0;
}
.wysiwyg strong {
    font-weight: 600;
    color: #4338ca; /* indigo-700 */
}
.dark .wysiwyg strong {
    color: #a5b4fc; /* indigo-300 */
}
.wysiwyg ol {
    list-style: decimal;
    padding-left: 1.5rem;
    margin: 1rem 0;
}
.wysiwyg ul {
    list-style: disc;
    padding-left: 1.5rem;
    margin: 1rem 0;
}
.wysiwyg li {
    margin: 0.35rem 0;
}
.wysiwyg h1,
.wysiwyg h2,
.wysiwyg h3 {
    font-weight: 700;
    margin: 1.5rem 0 0.75rem;
    color: #1f2937; /* gray-800 */
}
.dark .wysiwyg h1,
.dark .wysiwyg h2,
.dark .wysiwyg h3 {
    color: #f9fafb; /* gray-50 */
}
.wysiwyg a {
    color: #4f46e5;
    text-decoration: underline;
}
</style>

<section
    class="py-20 bg-gradient-to-b from-gray-50 via-gray-50 to-indigo-50
           dark:from-neutral-900 dark:via-neutral-900 dark:to-neutral-950"
    x-data="{ tab: 'maklumat' }"
>

    <div class="max-w-7xl mx-auto px-4">

        {{-- ================= HEADER ================= --}}
        <div class="text-center mb-14">
            <h1 class="text-3xl md:text-4xl font-extrabold text-indigo-800 dark:text-white">
                Maklumat & Standar Pelayanan
            </h1>
            <p class="text-gray-500 dark:text-neutral-400 mt-4 max-w-2xl mx-auto">
                Informasi komitmen dan standar pelayanan publik yang menjadi pedoman layanan kami
            </p>
        </div>

        {{-- ================= TAB BUTTON ================= --}}
        <div class="flex justify-center mb-12">
            <div
                class="inline-flex rounded-2xl bg-white/90 dark:bg-neutral-800/90
                       backdrop-blur shadow-xl p-1 border border-gray-200 dark:border-neutral-700"
            >
                <button
                    @click="tab='maklumat'"
                    :class="tab==='maklumat'
                        ? 'bg-indigo-600 text-white shadow'
                        : 'text-gray-600 dark:text-neutral-300 hover:bg-gray-100 dark:hover:bg-neutral-700'"
                    class="px-6 py-2 rounded-xl text-sm font-semibold transition-all"
                >
                    Maklumat Pelayanan
                </button>

                <button
                    @click="tab='standar'"
                    :class="tab==='standar'
                        ? 'bg-indigo-600 text-white shadow'
                        : 'text-gray-600 dark:text-neutral-300 hover:bg-gray-100 dark:hover:bg-neutral-700'"
                    class="px-6 py-2 rounded-xl text-sm font-semibold transition-all"
                >
                    Standar Pelayanan
                </button>
            </div>
        </div>

        {{-- =====================================================
            TAB : MAKLUMAT
        ===================================================== --}}
        <div x-show="tab==='maklumat'" x-transition>
            <div
                class="max-w-3xl mx-auto bg-white dark:bg-neutral-900
                       rounded-3xl shadow-xl border border-indigo-100
                       dark:border-neutral-700 p-10"
            >

                {{-- TITLE --}}
                <div class="flex items-center gap-4 mb-8">
                    <div
                        class="w-12 h-12 rounded-full bg-indigo-600 text-white
                               flex items-center justify-center text-xl"
                    >
                        📜
                    </div>

                    <h2 class="text-xl md:text-2xl font-bold text-gray-800 dark:text-white">
                        {{ $maklumat->judul ?? 'Maklumat Pelayanan Dishub Prov. Kalimantan Tengah' }}
                    </h2>
                </div>

                {{-- CONTENT (WYSIWYG OUTPUT) --}}
                <div class="wysiwyg">
                    {!! $maklumat->isi !!}
                </div>

                {{-- PDF --}}
                @if($maklumat?->file_pdf)
                    <div class="mt-10">
                        <a
                            href="{{ asset('storage/'.$maklumat->file_pdf) }}"
                            target="_blank"
                            class="inline-flex items-center gap-3
                                   bg-indigo-600 text-white rounded-xl
                                   px-6 py-3 font-semibold text-sm
                                   hover:bg-indigo-700 transition shadow-lg"
                        >
                            📄 Unduh Maklumat Pelayanan (PDF)
                        </a>
                    </div>
                @endif
            </div>
        </div>

        {{-- =====================================================
            TAB : STANDAR
        ===================================================== --}}
        <div x-show="tab==='standar'" x-transition>
            <div class="max-w-3xl mx-auto grid gap-8">

                @forelse($standars as $item)
                    <div
                        class="bg-white dark:bg-neutral-900 rounded-3xl
                               p-8 shadow-lg border border-gray-200
                               dark:border-neutral-700 hover:shadow-2xl
                               hover:-translate-y-1 transition-all"
                    >

                        <div class="flex items-start gap-5">
                            <div
                                class="w-14 h-14 rounded-2xl bg-indigo-100
                                       text-indigo-600 dark:bg-indigo-950
                                       dark:text-indigo-400 flex items-center
                                       justify-center text-2xl"
                            >
                                📄
                            </div>

                            <div class="flex-1">
                                <h3 class="text-lg md:text-xl font-bold text-gray-800 dark:text-white">
                                    {{ $item->judul }}
                                </h3>

                                @if($item->konten)
                                    <div class="wysiwyg mt-3 line-clamp-4">
                                        {!! $item->konten !!}
                                    </div>
                                @endif
                            </div>
                        </div>

                        @if($item->file_pdf)
                            <div class="mt-8">
                                <a
                                    href="{{ asset('storage/'.$item->file_pdf) }}"
                                    target="_blank"
                                    class="inline-flex items-center gap-3
                                           text-sm font-semibold text-indigo-600
                                           border border-indigo-600 rounded-xl
                                           px-5 py-2.5 hover:bg-indigo-600
                                           hover:text-white transition"
                                >
                                    📥 Unduh Standar Pelayanan
                                </a>
                            </div>
                        @endif
                    </div>
                @empty
                    <p class="text-center text-gray-500 dark:text-neutral-400">
                        Belum ada standar pelayanan.
                    </p>
                @endforelse

            </div>
        </div>

    </div>
</section>
</x-layouts.landing>
