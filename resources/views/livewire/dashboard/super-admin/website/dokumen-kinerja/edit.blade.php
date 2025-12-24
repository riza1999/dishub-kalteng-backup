<div>
    @section('title', 'Edit Dokumen Kinerja')

    <x-card class="max-w-3xl mx-auto">

        {{-- HEADER --}}
        <div class="mb-6">
            <h2 class="text-lg font-bold">
                Edit Dokumen Kinerja
            </h2>
            <p class="text-sm text-gray-500">
                Perbarui informasi dokumen kinerja
            </p>
        </div>

        <form wire:submit.prevent="save" class="space-y-4">

            {{-- JUDUL --}}
            <div>
                <label class="text-sm font-medium">Judul</label>
                <x-input wire:model.defer="judul" />
                @error('judul')
                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- TAHUN --}}
            <div>
                <label class="text-sm font-medium">Tahun</label>
                <x-input type="number" wire:model.defer="tahun" />
                @error('tahun')
                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- JENIS --}}
            <div>
                <label class="text-sm font-medium">Jenis Dokumen</label>
                <x-input wire:model.defer="jenis"
                    placeholder="Contoh: LKjIP, SAKIP, RENSTRA" />
                @error('jenis')
                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- FILE LAMA --}}
            @if ($dokumen->file_pdf)
                <div class="text-sm">
                    <label class="font-medium">File PDF Saat Ini</label>
                    <div class="mt-1">
                        <a href="{{ asset('storage/'.$dokumen->file_pdf) }}"
                           target="_blank"
                           class="text-blue-600 underline">
                            PDF Lama
                        </a>
                    </div>
                    <p class="text-xs text-gray-500 mt-1">
                        Upload file baru jika ingin mengganti
                    </p>
                </div>
            @endif

            {{-- FILE BARU --}}
            <div wire:key="file-input-{{ $fileKey }}">
                <label class="text-sm font-medium">Ganti File PDF (Opsional)</label>
                <input type="file"
                    wire:model="file_pdf"
                    accept="application/pdf"
                    class="w-full rounded-lg border px-4 py-3 text-sm
                    @error('file_pdf') border-red-500 @enderror">

                @error('file_pdf')
                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                @enderror

                <div wire:loading wire:target="file_pdf"
                    class="text-xs text-blue-600 mt-1">
                    Mengunggah file...
                </div>
            </div>

            {{-- ACTION --}}
            <div class="flex justify-between pt-4">
                <x-button variant="outline" as="a"
                    href="{{ route('superadmin.dokumenkinerja.index') }}">
                    Kembali
                </x-button>

                <x-button type="submit">
                    Simpan Perubahan
                </x-button>
            </div>

        </form>
    </x-card>
</div>
