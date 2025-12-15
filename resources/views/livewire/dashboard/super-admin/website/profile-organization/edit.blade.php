@section('title', 'Ubah Profil Organisasi')
<div>
    <x-card>
        <h1 class="text-2xl text-center mb-6 font-bold text-gray-800 dark:text-neutral-100">
            Edit Profil Organisasi
        </h1>

        <form wire:submit.prevent="update" class="space-y-5">

            {{-- Section --}}
            <div>
                <label for="section" class="block text-sm font-medium text-gray-700 dark:text-neutral-300 mb-1">
                    Bagian Profil
                </label>
                <select id="section" wire:model.live="section"
                    class="w-full border border-gray-300 dark:border-neutral-700 rounded-lg text-sm
                           dark:bg-neutral-800 dark:text-neutral-200 focus:ring-blue-500 focus:border-blue-500
                           px-3 py-2">
                    <option value="">-- Pilih Bagian --</option>
                    <option value="sambutan">Sambutan Kepala Dinas</option>
                    <option value="visi">Visi</option>
                    <option value="misi">Misi</option>
                    <option value="sejarah">Sejarah</option>
                    <option value="struktur">Struktur Organisasi</option>
                    <option value="pimpinan">Pimpinan</option>
                </select>
                @error('section')
                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- ===== STRUKTUR: hanya upload gambar ===== --}}
            @if ($section === 'struktur')
                <div>
                    <label for="newImage" class="block text-sm font-medium text-gray-700 dark:text-neutral-300 mb-1">
                        Upload Gambar Struktur Organisasi
                    </label>
                    <x-input type="file" name="newImage" id="newImage" wire:model="newImage" />
                    <span class="text-xs text-gray-500 dark:text-neutral-400 mt-1 block">
                        Format: JPG, JPEG, PNG — Maksimal 2MB
                    </span>
                    <div wire:loading wire:target="newImage" class="text-xs text-gray-500 mt-1">
                        Mengunggah gambar...
                    </div>
                </div>
            @endif

            {{-- ===== SAMBUTAN ===== --}}
            @if ($section === 'sambutan')
                <x-input name="title" wire:model="title" placeholder="Masukkan Nama Kepala Dinas" />

                <div>
                    <label for="newImage" class="block text-sm font-medium text-gray-700 dark:text-neutral-300 mb-1">
                        Upload Foto Kepala Dinas (Opsional)
                    </label>
                    <x-input type="file" name="newImage" id="newImage" wire:model="newImage" />
                    <span class="text-xs text-gray-500 dark:text-neutral-400 mt-1 block">
                        Format: JPG, JPEG, PNG — Maksimal 2MB
                    </span>
                    <div wire:loading wire:target="newImage" class="text-xs text-gray-500 mt-1">
                        Mengunggah gambar...
                    </div>
                </div>
            @endif

            {{-- ===== DESKRIPSI (dinamis, hilang untuk struktur) ===== --}}
            @if ($section !== 'struktur')
                @php
                    $placeholder = match ($section) {
                        'sambutan' => 'Masukkan sambutan Kepala Dinas',
                        'visi' => 'Masukkan visi organisasi',
                        'misi' => 'Masukkan misi organisasi',
                        'sejarah' => 'Masukkan sejarah organisasi',
                        'pimpinan' => 'Masukkan profil pimpinan',
                        default => 'Masukkan deskripsi / konten profil',
                    };
                @endphp

                <x-textarea name="description" wire:model="description" :placeholder="$placeholder" rows="6" />
                @error('description')
                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                @enderror
            @endif

            {{-- Urutan & Status (kecuali struktur) --}}
            @if ($section !== 'struktur')
                <div>
                    <x-input type="number" name="order" wire:model="order" min="0"
                        placeholder="Urutan tampilan" />
                    <small class="text-gray-500 dark:text-neutral-400 text-xs">
                        Urutan digunakan untuk mengatur posisi tampil di halaman publik
                    </small>
                    @error('order')
                        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center gap-2">
                    <input type="checkbox" id="is_active" wire:model="is_active"
                        class="h-4 w-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                    <label for="is_active" class="text-sm text-gray-700 dark:text-neutral-300">
                        Aktif
                    </label>
                </div>
            @endif

            {{-- ===== Gambar Lama & Baru ===== --}}
            <div class="flex flex-wrap gap-6 mt-3">
                @if ($image)
                    <div>
                        <p class="text-sm text-gray-600 dark:text-neutral-400 mb-1">Gambar Saat Ini:</p>
                        <img src="{{ asset('storage/' . $image) }}"
                            class="h-24 w-40 object-cover rounded-lg border shadow" alt="Gambar Lama">
                    </div>
                @endif

                @if ($newImage)
                    <div class="relative inline-block">
                        <p class="text-sm text-gray-600 dark:text-neutral-400 mb-1">Gambar Baru:</p>
                        <img src="{{ $newImage->temporaryUrl() }}"
                            class="h-24 w-40 object-cover rounded-lg border shadow" alt="Gambar Baru">
                        <button type="button" wire:click="$set('newImage', null)"
                            class="absolute -top-2 -right-2 bg-red-600 text-white rounded-full w-6 h-6
                                   flex items-center justify-center text-xs hover:bg-red-700 shadow">
                            ✕
                        </button>
                    </div>
                @endif
            </div>

            {{-- Actions --}}
            <div class="flex justify-end gap-3 pt-4">
                <x-button variant="outline" as="a" href="{{ route('superadmin.profileorganization.index') }}">
                    &larr; Kembali
                </x-button>
                <x-button variant="success" type="submit" wire:loading.attr="disabled">
                    <span wire:loading.remove wire:target="update">Simpan</span>
                    <span wire:loading wire:target="update">Menyimpan...</span>
                </x-button>
            </div>
        </form>
    </x-card>
</div>
