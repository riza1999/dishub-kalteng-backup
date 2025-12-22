@section('title', 'Profile Dinas')

<div>
    <x-card>

        {{-- HEADER --}}
        <div class="text-center mb-12">
            <h1 class="text-3xl md:text-4xl font-bold text-gray-900 dark:text-white">
                Profil Pejabat
            </h1>
            <p class="mt-2 text-gray-600 dark:text-neutral-400">
                Dinas Perhubungan Provinsi Kalimantan Tengah
            </p>
        </div>

        {{-- TOOLBAR --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-10">

            {{-- SEARCH --}}
            <div class="relative w-full sm:max-w-xs">
                <input type="text" wire:model.live="search" placeholder="Cari..."
                    class="block w-full ps-10 pr-3 py-2 border border-gray-300
                    dark:border-neutral-600 rounded-lg
                    bg-white dark:bg-neutral-800
                    text-gray-900 dark:text-neutral-200
                    focus:ring focus:ring-blue-200 focus:border-blue-500">

                <div class="absolute inset-y-0 start-0 flex items-center ps-3 pointer-events-none">
                    <svg class="w-4 h-4 text-gray-400" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2">
                        <circle cx="11" cy="11" r="8" />
                        <path d="m21 21-4.3-4.3" />
                    </svg>
                </div>
            </div>

            {{-- BUTTON --}}
            <x-button variant="primary" as="a" href="{{ route('superadmin.profiledinas.create') }}">
                + Tambah Profil
            </x-button>

        </div>

        {{-- GRID CARD --}}
        <div
            class="grid
    grid-cols-1
    md:grid-cols-3
    xl:grid-cols-5
    gap-x-6 gap-y-10
    justify-items-start">

            @forelse ($profiles as $profile)
                <div
                    class="w-full max-w-[280px]
                    bg-white dark:bg-neutral-800
                    border border-gray-200 dark:border-neutral-700
                    rounded-xl shadow-sm hover:shadow-md
                    transition overflow-hidden">

                    {{-- FOTO (PORTRAIT SERAGAM) --}}
                    <div class="aspect-[3/4] bg-rose-200 flex items-end justify-center">
                        @if ($profile->foto)
                            <img src="{{ asset('storage/' . $profile->foto) }}" alt="{{ $profile->nama }}"
                                class="h-full object-contain">
                        @else
                            <span class="text-gray-400 text-sm mb-4">
                                Tidak ada foto
                            </span>
                        @endif
                    </div>

                    {{-- CONTENT --}}
                    <div class="p-4">
                        <h3 class="text-base font-bold text-gray-900 dark:text-white">
                            {{ $profile->nama }}
                        </h3>

                        <p class="text-sm text-gray-600 dark:text-neutral-400">
                            {{ $profile->jabatan }}
                        </p>
                        <span class="text-sm font-bold text-gray-900 dark:text-white">Tampil Publik :
                            @if ($profile->is_active)
                                <span class="text-sm text-green-600 font-medium">
                                    Aktif
                                </span>
                            @else
                                <span class="text-sm text-red-600 font-medium">
                                    Tidak Aktif
                                </span>
                            @endif
                        </span>



                        {{-- ACTION --}}
                        <div class="mt-4 flex gap-2 justify-center ">

                            {{-- LHKPN --}}
                            <a href="{{ $profile->lhkpn_type === 'embed' ? $profile->lhkpn_embed_url : asset('storage/' . $profile->lhkpn_pdf_path) }}"
                                target="_blank"
                                class="flex items-center gap-1 px-3 py-2 rounded-full text-xs bg-red-500 hover:bg-red-600 text-white transition">
                                📄 LHKPN
                            </a>

                            {{-- SELENGKAPNYA --}}
                            <a href="{{ $profile->detail_type === 'embed'
                                ? $profile->detail_embed_url
                                : asset('storage/' . $profile->detail_pdf_path) }}"
                                target="_blank"
                                class="flex items-center gap-1 px-3 py-2 rounded-full text-xs bg-rose-500 hover:bg-rose-600 text-white transition">
                                👁 Selengkapnya
                            </a>
                        </div>

                        <div class="mt-2 flex gap-2 justify-center">
                            <x-button variant="warning" as="a" href="{{ route('superadmin.profiledinas.edit', encrypt_id($profile->id)) }}" size="sm">Edit</x-button>
                            <x-button variant="danger" size="sm" class="btn-delete" data-id="{{ $profile->id }}">
                                Hapus
                            </x-button>
                        </div>

                    </div>
                </div>
            @empty
                <div class="col-span-full text-center py-20">
                    <p class="text-gray-500 dark:text-neutral-400">
                        Data profil belum tersedia.
                    </p>
                </div>
            @endforelse

        </div>
        <div class="mt-3">
            {{ $profiles->links('vendor.pagination.custom') }}
        </div>
    </x-card>

    {{-- Card 2 --}}
   <div>
    {{-- ================= STRUKTUR ORGANISASI ================= --}}
    <x-card class="max-w-4xl mx-auto" id="struktur-card">

        <h1 class="text-2xl font-bold text-center mb-6">
            Struktur Organisasi
        </h1>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

            {{-- FOTO --}}
            <div>
                <label class="block text-sm font-medium mb-2">
                    Foto Struktur Organisasi
                </label>

                <div class="photo-box bg-white dark:bg-neutral-800 rounded-lg p-3 border">

                    {{-- PREVIEW BARU --}}
                    @if ($newStrukturImage)
                        <img
                            src="{{ $newStrukturImage->temporaryUrl() }}"
                            class="w-full h-80 object-contain rounded mb-3">

                        <div class="flex gap-2">
                            <x-button variant="outline"
                                wire:click="$set('newStrukturImage', null)">
                                Batal
                            </x-button>

                            <x-button variant="danger"
                                wire:click="removeStrukturImage">
                                Hapus
                            </x-button>
                        </div>

                    {{-- FOTO TERSIMPAN --}}
                    @elseif ($struktur['image'])
                        <img
                            src="{{ asset('storage/' . $struktur['image']) }}"
                            class="w-full h-80 object-contain rounded mb-3">

                        <x-button variant="danger"
                            wire:click="removeStrukturImage">
                            Hapus
                        </x-button>

                    {{-- PLACEHOLDER --}}
                    @else
                        <div
                            class="w-full h-80 flex items-center justify-center
                            bg-gray-100 dark:bg-neutral-800
                            rounded mb-3 text-gray-400">
                            Belum ada foto
                        </div>
                    @endif

                    {{-- INPUT FILE --}}
                    <input
                        type="file"
                        wire:model="newStrukturImage"
                        wire:key="struktur-file-{{ $fileInputKey }}"
                        accept="image/*"
                        class="mt-2">

                    @error('newStrukturImage')
                        <div class="text-sm text-red-600">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            {{-- KONTROL --}}
            <div class="flex flex-col justify-between">
                <label class="flex items-center gap-2 text-sm mb-4">
                    <input type="checkbox" wire:model.defer="struktur.is_active">
                    Tampilkan ke publik
                </label>

                <div class="flex justify-end mt-auto">
                    <button
                        wire:click="saveStruktur"
                        class="px-5 py-2 bg-blue-600 text-white rounded">
                        Simpan Struktur
                    </button>
                </div>
            </div>

        </div>

    </x-card>
</div>

</div>
<script>
    document.addEventListener('livewire:request', () => {
        const el = document.getElementById('struktur-card');
        if (el) {
            el.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }
    });
</script>
