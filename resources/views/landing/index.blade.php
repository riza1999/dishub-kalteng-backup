<x-layouts.landing>
    @section('title', 'Dinas Perhubungan Prov Kalteng')

    {{-- 🔹 Hero / Slider dari Blog --}}
    @include('landing.sections.blog')

    {{-- 🔹 Profil Pimpinan / Organisasi --}}
    @include('landing.sections.profile')

    {{-- 🔹 Data Dinas --}}
    @include('landing.sections.data-dinas')

    {{-- Visi & Misi --}}
    @include('landing.sections.visi-misi')

    {{-- 🔹 Struktur Organisasi --}}
    {{-- @include('landing.sections.structure') --}}

    {{-- 🔹 Publikasi (Berita, Foto, Video) --}}
    @include('landing.sections.announcement')

    {{-- 🔹 Informasi Publik --}}
    @include('landing.sections.gallery')

    {{-- 🔹 Kontak --}}
    @include('landing.sections.contact')

</x-layouts.landing>
