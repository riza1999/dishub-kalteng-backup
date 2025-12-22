@section('title', 'Edit Profil Pejabat')

<div>
    <x-card>

        {{-- HEADER --}}
        <div class="text-center mb-10">
            <h1 class="text-3xl md:text-4xl font-bold text-gray-900 dark:text-white">
                Edit Profil Pejabat
            </h1>
        </div>

        <form wire:submit.prevent="update" class="space-y-10">

            {{-- GRID UTAMA --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                {{-- NAMA --}}
                <div>
                    <label class="block text-sm font-semibold mb-2">Nama Lengkap</label>
                    <x-input name="nama" wire:model.defer="nama" />
                </div>

                {{-- JABATAN --}}
                <div>
                    <label class="block text-sm font-semibold mb-2">Jabatan</label>
                    <x-input name="jabatan" wire:model.defer="jabatan" />
                </div>

                {{-- FOTO --}}
                <div class="md:col-span-2">
                    <label class="block text-sm font-semibold mb-2">Foto Pejabat</label>

                    <div class="flex flex-wrap items-start gap-4 mb-3">
                        @if ($old_foto && !$foto)
                            <img
                                src="{{ asset('storage/' . $old_foto) }}"
                                class="h-40 w-auto rounded-lg border object-contain bg-gray-100"
                            >
                        @endif

                        @if ($foto)
                            <img
                                src="{{ $foto->temporaryUrl() }}"
                                class="h-40 w-auto rounded-lg border object-contain bg-gray-100"
                            >
                        @endif
                    </div>

                    <x-input type="file" wire:model="foto" accept="image/*" />
                </div>

                {{-- URUTAN --}}
                <div>
                    <label class="block text-sm font-semibold mb-2">Urutan Tampilan</label>
                    <x-input
                        type="number"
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
                    <option value="" disabled>Pilih</option>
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
                    @if ($old_lhkpn_pdf && !$lhkpn_pdf_path)
                        <a
                            href="{{ asset('storage/' . $old_lhkpn_pdf) }}"
                            target="_blank"
                            class="text-sm text-blue-600 underline"
                        >
                            Lihat PDF Lama
                        </a>
                    @endif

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
                    <option value="" disabled>Pilih</option>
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
                    @if ($old_detail_pdf && !$detail_pdf_path)
                        <a
                            href="{{ asset('storage/' . $old_detail_pdf) }}"
                            target="_blank"
                            class="text-sm text-blue-600 underline"
                        >
                            Lihat PDF Lama
                        </a>
                    @endif

                    <x-input
                        wire:key="detail-pdf"
                        type="file"
                        wire:model="detail_pdf_path"
                        accept="application/pdf"
                    />
                @endif
            </div>

            {{-- STATUS --}}
            <div class="flex items-start gap-3 pt-4">
                <input
                    type="checkbox"
                    wire:model.defer="is_active"
                    class="mt-1 rounded border-gray-300"
                >
                <span class="text-sm">
                    Aktifkan Profil
                    <span class="block text-xs text-yellow-600 dark:text-yellow-400">
                        Centang untuk menampilkan ke halaman landing utama
                    </span>
                </span>
            </div>

            {{-- ACTION --}}
            <div class="flex justify-end gap-3 pt-6 border-t dark:border-neutral-700">
                <x-button
                    as="a"
                    variant="outline"
                    href="{{ route('superadmin.profiledinas.index') }}"
                >
                    ← Batal
                </x-button>

                <x-button type="submit" variant="success">
                    Update Profil
                </x-button>
            </div>

        </form>
    </x-card>
</div>
