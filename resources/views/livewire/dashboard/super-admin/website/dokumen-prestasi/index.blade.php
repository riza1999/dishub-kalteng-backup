<div>
    @section('title', 'Dokumen Prestasi')

    {{-- LIST --}}
    <x-card>
        <h1 class="text-xl font-bold mb-4">Dokumen Prestasi</h1>

        <input type="text" wire:model.live.debounce.500ms="search" placeholder="Cari judul..."
            class="mb-4 w-full md:w-1/3 rounded-lg border px-3 py-2 text-sm">

        <div class="overflow-x-auto">
            <table class="w-full text-sm border rounded-lg">
                <thead class="bg-gray-100 dark:bg-neutral-800">
                    <tr>
                        <th class="px-3 py-2 text-left">Judul</th>
                        <th class="px-3 py-2 text-center">Tahun</th>
                        <th class="px-3 py-2 text-center">Tingkat</th>
                        <th class="px-3 py-2 text-center">File</th>
                        <th class="px-3 py-2 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @forelse ($items as $item)
                        <tr>
                            <td class="px-3 py-2">{{ $item->judul }}</td>
                            <td class="px-3 py-2 text-center">{{ $item->tahun }}</td>
                            <td class="px-3 py-2 text-center">{{ $item->tingkat ?? '-' }}</td>
                            <td class="px-3 py-2 text-center">
                                <a href="{{ asset('storage/' . $item->file_pdf) }}" target="_blank"
                                    class="text-blue-600 underline text-xs">
                                    Dokumen
                                </a>
                            </td>
                            <td class="px-3 py-2 text-center">
                                <div class="inline-flex gap-2">
                                    <x-button size="sm" as="a"
                                        href="{{ route('superadmin.dokumenprestasi.edit', encrypt_id($item->id)) }}">
                                        Edit
                                    </x-button>

                                    <x-button size="sm" variant="danger" class="btn-delete" data-id="{{ $item->id }}">
                                        Hapus
                                    </x-button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-3 py-6 text-center text-gray-500">
                                Belum ada dokumen prestasi
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $items->links('vendor.pagination.custom') }}
        </div>
    </x-card>

    {{-- FORM CREATE --}}
    <x-card class="mt-6">
        <h2 class="font-semibold mb-4">Tambah Dokumen Prestasi</h2>

        <form wire:submit.prevent="save" class="space-y-4">
            <div wire:key="file-prestasi-{{ $fileKey }}" class="grid md:grid-cols-2 gap-4">

                <div>
                    <label class="text-sm font-medium">Judul</label>
                    <x-input wire:model.defer="judul" name="judul" />
                </div>

                <div>
                    <label class="text-sm font-medium">Tahun</label>
                    <x-input type="number" wire:model.defer="tahun" name="tahun" placeholder="Misal:2025" />
                </div>

                <div>
                    <label class="text-sm font-medium">Tingkat (Optional)</label>
                    <x-input wire:model.defer="tingkat" name="tingkat" placeholder="Nasional / Provinsi / Kabupaten" />
                </div>

                <div>
                    <label class="text-sm font-medium">File PDF/Foto</label>
                    <input type="file" wire:model="file_pdf" name="file_pdf"
                        class="w-full rounded-lg border px-4 py-3 text-sm  @error('file_pdf')
                        border border-red-500
                    @enderror">

                    @error('file_pdf')
                        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="flex justify-end">
                <x-button type="submit">Simpan</x-button>
            </div>
        </form>
    </x-card>
</div>
