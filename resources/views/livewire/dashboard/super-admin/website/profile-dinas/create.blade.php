@section('title', 'Tambah Profile Dinas')

<div>
    <x-card>

        {{-- HEADER --}}
        <div class="text-center mb-10">
            <h1 class="text-3xl md:text-4xl font-bold text-gray-900 dark:text-white">
                Tambah Profil Pejabat
            </h1>
            <p class="mt-2 text-gray-600 dark:text-neutral-400">
                Dinas Perhubungan Provinsi Kalimantan Tengah
            </p>
        </div>

        <form wire:submit.prevent="store" class="space-y-10">

            {{-- GRID UTAMA --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                {{-- NAMA --}}
                <div>
                    <label class="block text-sm font-semibold mb-2">Nama Lengkap</label>
                    <x-input
                        name="nama"
                        placeholder="Contoh: Donny Yesgiantoro"
                        wire:model.defer="nama"
                    />
                </div>

                {{-- JABATAN --}}
                <div>
                    <label class="block text-sm font-semibold mb-2">Jabatan</label>
                    <x-input
                        name="jabatan"
                        placeholder="Contoh: Kepala Dinas"
                        wire:model.defer="jabatan"
                    />
                </div>

                {{-- FOTO --}}
                <div>
                    <label class="block text-sm font-semibold mb-2">Foto (Opsional)</label>
                    <x-input
                        type="file"
                        name="foto"
                        wire:model="foto"
                        accept="image/*"
                    />
                </div>

                {{-- URUTAN --}}
                <div>
                    <label class="block text-sm font-semibold mb-2">Urutan Tampilan</label>
                    <x-input
                        type="number"
                        name="urutan"
                        min="0"
                        wire:model="urutan"
                        placeholder="Urutan tampilan"
                    />
                    <p class="text-xs text-yellow-600 dark:text-yellow-400 mt-1">
                        Angka lebih kecil tampil lebih dulu
                    </p>
                </div>
            </div>

            {{-- LHKPN --}}
            <div class="space-y-4">
                <label class="block text-sm font-semibold">
                    Sumber Data LHKPN Pegawai
                </label>

                <select
                    wire:model.live="lhkpn_type"
                    class="w-full md:w-1/2 border rounded-lg px-3 py-2
                    dark:bg-neutral-800 dark:border-neutral-700
                    @error('lhkpn_type') border-red-500 @enderror"
                >
                    <option value="" disabled selected>Pilih Tipe Data</option>
                    <option value="embed">Link Embed</option>
                    <option value="pdf">Upload PDF</option>
                </select>

                @if ($lhkpn_type === 'embed')
                    <x-input
                        wire:key="lhkpn-embed"
                        wire:model.defer="lhkpn_embed_url"
                        placeholder="https://drive.google.com/..."
                    />
                @endif

                @if ($lhkpn_type === 'pdf')
                    <x-input
                        wire:key="lhkpn-pdf"
                        type="file"
                        wire:model="lhkpn_pdf_path"
                        accept="application/pdf"
                    />
                @endif
            </div>

            {{-- DETAIL PEGAWAI --}}
            <div class="space-y-4">
                <label class="block text-sm font-semibold">
                    Sumber Data Profil Pegawai
                </label>

                <select
                    wire:model.live="detail_type"
                    class="w-full md:w-1/2 border rounded-lg px-3 py-2
                    dark:bg-neutral-800 dark:border-neutral-700
                    @error('detail_type') border-red-500 @enderror"
                >
                    <option value="" disabled selected>Pilih Tipe Data</option>
                    <option value="embed">Link Embed</option>
                    <option value="pdf">Upload PDF</option>
                </select>

                @if ($detail_type === 'embed')
                    <x-input
                        wire:key="detail-embed"
                        wire:model.defer="detail_embed_url"
                        placeholder="https://drive.google.com/..."
                    />
                @endif

                @if ($detail_type === 'pdf')
                    <x-input
                        wire:key="detail-pdf"
                        type="file"
                        wire:model="detail_pdf_path"
                        accept="application/pdf"
                    />
                @endif
            </div>

            {{-- STATUS --}}
            <div class="flex items-center gap-3 pt-4">
                <input
                    type="checkbox"
                    wire:model.defer="is_active"
                    class="rounded border-gray-300"
                >
                <span class="text-sm font-medium">Aktifkan Profil <span class="text-yellow-500 dark:text-red-500">(Centang untuk menampilkan ke halaman landing Utama)</span></span>
            </div>

            {{-- ACTION --}}
            <div class="flex justify-end gap-3 pt-6 border-t dark:border-neutral-700">
                <x-button as="a" variant="outline" href="{{ route('superadmin.profiledinas.index') }}">
                    ← Batal
                </x-button>

                <x-button type="submit" variant="success">
                    Simpan Profil
                </x-button>
            </div>

        </form>
    </x-card>
</div>
