@section('title', 'Edit Struktur Organisasi')

<x-card>
    <form wire:submit.prevent="update">

        <h2 class="text-lg font-bold mb-4">Edit Struktur Pejabat</h2>

        <div class="grid md:grid-cols-2 gap-4">

            <x-input name="nama" wire:model.defer="nama" placeholder="Nama Pejabat" />
            <x-input name="jabatan" wire:model.defer="jabatan" placeholder="Jabatan" />
            <div>
                        <select name="level" wire:model.defer="level"
                            class="w-full rounded-lg border px-4 py-3 text-sm
               border-gray-300 focus:border-indigo-500 focus:ring-indigo-500
               dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-200 @error('level')
                        border-red-600 focus:border-red-600 focus:ring-red-600
               @enderror">
                            <option value="">Pilih Baris</option>
                            <option value="1">Baris 1</option>
                            <option value="2">Baris 2</option>
                            <option value="3">Baris 3</option>
                            <option value="4">Baris 4</option>
                            <option value="5">Baris 5</option>
                        </select>

                        @error('level')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
            <x-input type="number" name="urutan" wire:model.defer="urutan" placeholder="Urutan" />

            <div class="md:col-span-2 space-y-3">

                {{-- FOTO LAMA --}}
                @if ($fotoLama)
                    <div>
                        <p class="text-sm font-medium mb-1">Foto Saat Ini</p>
                        <div class="w-40 h-60 border rounded overflow-hidden">
                            <img src="{{ asset('storage/' . $fotoLama) }}" class="w-full h-full object-cover"
                                alt="Foto Lama">
                        </div>
                    </div>
                @endif

                {{-- INPUT FOTO BARU --}}
                <div>
                    <x-input type="file" name="foto" wire:model="foto" />
                    <p class="text-xs text-gray-500 dark:text-yellow-500">
                        Foto Maksimal 700KB (JPG, JPEG, PNG) – Rasio 4x6
                    </p>
                </div>

                {{-- PREVIEW FOTO BARU --}}
                @if ($foto)
                    <div>
                        <p class="text-sm font-medium mb-1">Preview Foto Baru</p>
                        <div class="w-40 h-60 border rounded overflow-hidden">
                            <img src="{{ $foto->temporaryUrl() }}" class="w-full h-full object-cover"
                                alt="Preview Foto Baru">
                        </div>
                    </div>
                @endif

            </div>

        </div>

        <div class="flex justify-end gap-3 pt-4">
            <x-button variant="outline" as="a" href="{{ route('superadmin.strukturorganisasi.index') }}">
                &larr; Kembali
            </x-button>

            <x-button variant="success" type="submit" wire:loading.attr="disabled">
                <span wire:loading.remove wire:target="update">Ubah</span>
                <span wire:loading wire:target="update">Menyimpan...</span>
            </x-button>
        </div>

    </form>
</x-card>
