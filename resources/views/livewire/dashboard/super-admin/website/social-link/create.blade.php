@section('title', 'Tambah Media Sosial')
<div>
    <x-card>
        <h1 class="text-2xl text-center mb-6 font-bold text-gray-800 dark:text-neutral-100">
            Tambah Media Sosial
        </h1>

        <form wire:submit.prevent="store" class="space-y-5">
            {{-- Nama Medsos --}}
            <div>
                <label for="name" class="block text-sm font-medium text-gray-700 dark:text-neutral-300 mb-2">
                    Pilih Platform
                </label>
                <select id="name" wire:model.live="name"
                    class="w-full px-3 py-2 rounded-lg border border-gray-300 bg-white dark:border-neutral-700 dark:bg-neutral-800 dark:text-neutral-100 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm transition-colors">
                    <option value="">-- Pilih Media Sosial --</option>
                    <option value="Facebook">Facebook</option>
                    <option value="Instagram">Instagram</option>
                    <option value="Threads">Threads</option>
                    <option value="Twitter">Twitter / X</option>
                    <option value="Telegram">Telegram</option>
                    <option value="WhatsApp">WhatsApp</option>
                    <option value="YouTube">YouTube</option>
                    <option value="TikTok">TikTok</option>
                    <option value="LinkedIn">LinkedIn</option>
                    <option value="Lainnya">Lainnya</option>
                </select>
                @error('name')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Input Nama Kustom Jika "Lainnya" --}}
            @if ($name === 'Lainnya')
                <x-input name="custom_name" id="custom_name" wire:model.live="custom_name"
                    placeholder="Masukkan nama media sosial lain" />
            @endif

            {{-- URL --}}
            <x-input name="url" wire:model="url" placeholder="Masukkan URL profil medsos" />

            {{-- Urutan --}}
            <span class="text-xs text-gray-500 block mb-1">Angka ini akan menentukan urutan tampil media sosial</span>
            <x-input type="number" name="order" wire:model="order" min="0" placeholder="Urutan Tampil"
                class="flex-1" />



            {{-- Status Aktif --}}
            <div class="flex items-center gap-2">
                <input type="checkbox" id="is_active" wire:model="is_active"
                    class="h-4 w-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                <label for="is_active" class="text-sm text-gray-700 dark:text-neutral-300">
                    Aktif
                </label>
                <span class="text-xs text-gray-500 block">(Centang Ini Jika Ingin Ditampilkan Pada Halaman
                    Public)</span>
            </div>

            {{-- Tombol Simpan --}}
            <div class="flex justify-end gap-2">
                <x-button variant="outline" as="a" href="{{ route('superadmin.sociallink.index') }}">
                    &larr; Kembali
                </x-button>
                <x-button type="submit" variant="success" wire:loading.attr="disabled">
                    <span wire:loading.remove wire:target="store">Simpan</span>
                    <span wire:loading wire:target="store">Menyimpan...</span>
                </x-button>
            </div>
        </form>
    </x-card>
</div>
