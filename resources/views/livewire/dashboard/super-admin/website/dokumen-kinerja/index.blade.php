<div>
    @section('title', 'Dokumen Kinerja')

    {{-- =======================
        LIST DATA
    ======================= --}}
    <x-card>
        <h1 class="text-xl font-bold mb-4">
            Dokumen Kinerja
        </h1>

        {{-- SEARCH --}}
        <input type="text" wire:model.live.debounce.500ms="search" placeholder="Cari judul..."
            class="mb-4 w-full md:w-1/3 rounded-lg border px-3 py-2 text-sm">

        {{-- TABLE --}}
        <div class="overflow-x-auto">
            <table class="w-full text-sm border rounded-lg">
                <thead class="bg-gray-100 dark:bg-neutral-800">
                    <tr>
                        <th class="px-3 py-2 text-left">Judul</th>
                        <th class="px-3 py-2 text-center">Tahun</th>
                        <th class="px-3 py-2 text-center">Jenis</th>
                        <th class="px-3 py-2 text-center">File</th>
                        <th class="px-3 py-2 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @forelse ($items as $item)
                        <tr>
                            <td class="px-3 py-2">
                                {{ $item->judul }}
                            </td>
                            <td class="px-3 py-2 text-center">
                                {{ $item->tahun }}
                            </td>
                            <td class="px-3 py-2 text-center">
                                {{ $item->jenis ?? '-' }}
                            </td>
                            <td class="px-3 py-2 text-center">
                                <a href="{{ asset('storage/' . $item->file_pdf) }}" target="_blank"
                                    class="text-blue-600 underline text-xs">
                                    PDF
                                </a>
                            </td>
                            <td class="px-3 py-2 text-center">
                                <div class="inline-flex gap-2">

                                    {{-- EDIT KE HALAMAN TERPISAH --}}
                                    <x-button size="sm" as="a" href="{{ route('superadmin.dokumenkinerja.edit', encrypt_id($item->id)) }}">
                                        Edit
                                    </x-button>

                                    <x-button variant="danger" size="sm" class="btn-delete"
                                        data-id="{{ $item->id }}">
                                        Hapus
                                    </x-button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-3 py-6 text-center text-gray-500">
                                Belum ada dokumen kinerja.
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

    {{-- =======================
        FORM CREATE
    ======================= --}}
    <x-card class="mt-6">
        <h2 class="font-semibold mb-4">
            Tambah Dokumen Kinerja
        </h2>

        <form wire:submit.prevent="save" class="space-y-4">

            <div wire:key="file-input-{{ $fileKey }}">
                <div class="grid md:grid-cols-2 gap-4">
                {{-- JUDUL --}}
                <div>
                    <label class="text-sm font-medium">Judul</label>
                    <x-input wire:model.defer="judul" name="judul" placeholder="Judul dokumen" />
                </div>

                {{-- TAHUN --}}
                <div>
                    <label class="text-sm font-medium">Tahun</label>
                    <x-input type="number" wire:model.defer="tahun" name="tahun" placeholder="Contoh: 2024" />
                </div>

                {{-- JENIS --}}
                <div>
                    <label class="text-sm font-medium">Jenis Dokumen</label>
                    <x-input wire:model.defer="jenis" name="jenis" placeholder="Contoh: LKjIP, SAKIP, RENSTRA" />
                </div>

                {{-- FILE --}}
                <div>
                    <label class="text-sm font-medium">File PDF</label>
                    <input type="file" wire:model="file_pdf" accept="application/pdf"
                        class="w-full rounded-lg border px-4 py-3 text-sm @error('file_pdf')
                        border-red-500
                    @enderror" />
                    @error('file_pdf')
                        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                    @enderror

                    <div wire:loading wire:target="file_pdf" class="text-xs text-blue-600 mt-1">
                        Mengunggah file...
                    </div>
                </div>
            </div>
            </div>

            <div class="flex justify-end">
                <x-button type="submit" wire:loading.attr="disabled">
                    Simpan
                </x-button>
            </div>
        </form>
    </x-card>
</div>
