<div>
    <x-card>
        <h2 class="font-semibold mb-4">Edit Dokumen Kinerja</h2>

        <form wire:submit.prevent="save" class="space-y-4">

            <div class="grid md:grid-cols-2 gap-4">

                <div>
                    <label class="text-sm font-medium">Judul</label>
                    <x-input wire:model.defer="judul" />
                </div>

                <div>
                    <label class="text-sm font-medium">Tahun</label>
                    <x-input type="number" wire:model.defer="tahun" />
                </div>

                <div>
                    <label class="text-sm font-medium">Tingkat</label>
                    <x-input wire:model.defer="tingkat" />
                </div>

                {{-- FILE LAMA --}}
                <div>
                    <label class="text-sm font-medium">File Saat Ini</label>
                    @if ($dokumen->file_pdf)
                        <a href="{{ asset('storage/' . $dokumen->file_pdf) }}" target="_blank"
                            class="text-blue-600 underline text-sm">
                            Lihat File
                        </a>
                    @else
                        <span class="text-gray-500 text-sm">-</span>
                    @endif
                </div>

                {{-- FILE BARU --}}
                <div class="md:col-span-2">
                    <label class="text-sm font-medium">
                        Ganti File (opsional)
                    </label>
                    <input type="file" wire:model="file_pdf" accept="application/pdf,image/*"
                        class="w-full rounded-lg border px-4 py-3 text-sm">
                    <p class="text-sm text-yellow-500 dark:text-red-500">File Berupa Foto/PDF</p>
                    @error('file_pdf')
                        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

            </div>

            <div class="flex justify-end">
                <x-button type="submit">
                    Simpan Perubahan
                </x-button>
            </div>
        </form>
    </x-card>
</div>
