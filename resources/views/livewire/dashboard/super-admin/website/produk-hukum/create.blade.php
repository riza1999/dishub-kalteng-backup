<div>
    @section('title', 'Tambah Produk Hukum')

    <x-card>
        {{-- HEADER --}}
        <div class="mb-6">
            <h1 class="text-2xl font-bold">
                Tambah Produk Hukum
            </h1>
            <p class="text-sm text-gray-500 dark:text-neutral-400">
                Lengkapi data produk hukum dan unggah file PDF resmi.
            </p>
        </div>

        {{-- FORM --}}
        <form wire:submit.prevent="save" class="space-y-6">

            {{-- JUDUL --}}
            <div>
                <label class="block text-sm font-semibold mb-1">
                    Judul Produk Hukum
                </label>
                <x-input wire:model="judul" name="judul"
                    placeholder="Contoh: Peraturan Daerah Provinsi Kalimantan Tengah ..." />
            </div>

            {{-- GRID --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                {{-- NOMOR --}}
                <div>
                    <label class="block text-sm font-semibold mb-1">
                        Nomor Peraturan
                    </label>
                    <x-input type="number" wire:model="nomor_peraturan" name="nomor_peraturan" placeholder="Contoh: 2" />
                </div>

                {{-- TAHUN --}}
                <div>
                    <label class="block text-sm font-semibold mb-1">
                        Tahun Terbit
                    </label>
                    <x-input type="number" wire:model.defer="tahun_terbit" name="tahun_terbit"
                        placeholder="Misal : 2023" />
                </div>

                {{-- TANGGAL --}}
                <div>
                    <label class="block text-sm font-semibold mb-1">
                        Tanggal Penetapan
                    </label>
                    <input type="date" wire:model.defer="tanggal_penetapan"
                        class="w-full px-4 py-2 rounded-lg border
                               border-gray-200 dark:border-neutral-600
                               bg-white dark:bg-neutral-800
                               text-gray-900 dark:text-neutral-200  @error('tanggal_penetapan')
                        bprder border-red-500
                    @enderror">
                    @error('tanggal_penetapan')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- BENTUK --}}
                <div>
                    <label class="block text-sm font-semibold mb-1">
                        Bentuk Peraturan <span class="text-red-500">*</span>
                    </label>
                    <select wire:model.defer="bentuk_peraturan"
                        class="w-full px-4 py-2 rounded-lg border
                               border-gray-200 dark:border-neutral-600
                               bg-white dark:bg-neutral-800
                               text-gray-900 dark:text-neutral-200 @error('bentuk_peraturan')
                        border border-red-500
                    @enderror">
                        <option value="">-- Pilih Bentuk --</option>
                        <option value="perda">Peraturan Daerah (Perda)</option>
                        <option value="pergub">Peraturan Gubernur (Pergub)</option>
                        <option value="peraturandprd">Peraturan DPRD</option>
                    </select>
                    @error('bentuk_peraturan')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- FILE PDF --}}
            <div>
                <label class="block text-sm font-semibold mb-1">
                    File Produk Hukum (PDF) <span class="text-red-500">*</span>
                </label>
                <input type="file" wire:model="file_pdf" accept="application/pdf"
                    class="w-full px-4 py-2 rounded-lg border
                           border-gray-200 dark:border-neutral-600
                           bg-white dark:bg-neutral-800
                           text-gray-900 dark:text-neutral-200 @error('file_pdf')
                    border border-red-500
                @enderror">
                <p class="text-xs text-gray-500 mt-1">
                    Format PDF, maksimal 1MB.
                </p>
                @error('file_pdf')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror

                {{-- LOADING --}}
                <div wire:loading wire:target="file_pdf" class="text-sm text-blue-600 mt-2">
                    Mengunggah file...
                </div>
            </div>

            {{-- ACTION --}}
            <div class="flex justify-end gap-3 pt-4 border-t dark:border-neutral-700">
                <x-button as="a" href="{{ route('superadmin.produkhukum.index') }}" variant="outline">
                    &larr; Batal
                </x-button>

                <x-button type="submit" variant="primary" wire:loading.attr="disabled">
                    Simpan
                </x-button>
            </div>

        </form>
    </x-card>
</div>
