@section('title', 'Halaman Struktur Organisasi')

<div class="space-y-6">

    {{-- FORM --}}
    <x-card>
        <div wire:key="struktur-form-{{ $formKey }}">
            <form wire:submit.prevent="{{ $isEdit ? 'update' : 'store' }}">

                <h2 class="text-lg font-bold mb-4">
                    {{ $isEdit ? 'Edit Struktur Pejabat' : 'Tambah Struktur Pejabat' }}
                </h2>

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

                    <div class="md:col-span-2 space-y-1">
                        <x-input type="file" name="foto" wire:model="foto" />
                        <p class="text-xs text-gray-500 dark:text-yellow-500">
                            Foto Maksimal 700KB (Format : JPG, JPEG, PNG)
                        </p>
                    </div>
                    <div class="md:col-span-2 space-y-2">

                        {{-- FOTO LAMA --}}
                        @if ($isEdit && !$foto && isset($strukturId))
                            @php
                                $item = $items->firstWhere('id', $strukturId);
                            @endphp

                            @if ($item && $item->foto)
                                <div class="w-40 h-60 border rounded overflow-hidden">
                                    <img src="{{ asset('storage/' . $item->foto) }}" class="w-full h-full object-cover">
                                </div>
                            @endif
                        @endif

                        {{-- PREVIEW FOTO BARU --}}
                        @if ($foto)
                            <div class="w-40 h-60 border rounded overflow-hidden">
                                <img src="{{ $foto->temporaryUrl() }}" class="w-full h-full object-cover">
                            </div>
                        @endif
                    </div>

                </div>

                <div class="flex gap-2 mt-4">
                    <x-button primary type="submit">
                        {{ $isEdit ? 'Update' : 'Simpan' }}
                    </x-button>

                    @if ($isEdit)
                        <x-button secondary type="button" wire:click="resetForm">
                            Batal
                        </x-button>
                    @endif
                </div>

            </form>
        </div>
    </x-card>

    {{-- TABLE --}}
    <x-card>
    <h2 class="text-lg font-bold mb-4">Daftar Struktur Pejabat</h2>

    <div class="overflow-x-auto">
        <table class="min-w-full text-sm border border-gray-200 rounded-lg overflow-hidden">
            <thead class="bg-gray-50">
                <tr class="text-left text-gray-600 uppercase text-xs tracking-wider">
                    <th class="px-4 py-3 text-center w-16">Foto</th>
                    <th class="px-4 py-3">Nama</th>
                    <th class="px-4 py-3">Jabatan</th>
                    <th class="px-4 py-3 text-center w-28">Baris</th>
                    <th class="px-4 py-3 text-center w-24">Urutan</th>
                    <th class="px-4 py-3 text-right w-36">Aksi</th>
                </tr>
            </thead>

            <tbody class="divide-y">
                @foreach ($items as $item)
                    <tr class="hover:bg-gray-50 transition">
                        {{-- FOTO --}}
                        <td class="px-4 py-3 text-center">
                            @if ($item->foto)
                                <img
                                    src="{{ asset('storage/' . $item->foto) }}"
                                    class="w-10 h-10 rounded-full object-cover mx-auto"
                                >
                            @else
                                <div class="w-10 h-10 rounded-full bg-gray-200 mx-auto"></div>
                            @endif
                        </td>

                        {{-- NAMA --}}
                        <td class="px-4 py-3 font-medium text-gray-900">
                            {{ $item->nama }}
                        </td>

                        {{-- JABATAN --}}
                        <td class="px-4 py-3 text-gray-700">
                            {{ $item->jabatan }}
                        </td>

                        {{-- BARIS --}}
                        <td class="px-4 py-3 text-center">
                            <span class="inline-flex items-center px-2 py-1 text-xs rounded-full bg-indigo-100 text-indigo-700">
                                Baris {{ $item->level }}
                            </span>
                        </td>

                        {{-- URUTAN --}}
                        <td class="px-4 py-3 text-center font-semibold">
                            {{ $item->urutan }}
                        </td>

                        {{-- AKSI --}}
                        <td class="px-4 py-3 text-right">
                            <div class="inline-flex gap-2">
                                <x-button
                                    variant="warning"
                                    size="sm"
                                    as="a"
                                    href="{{ route('superadmin.strukturorganisasi.edit', encrypt_id($item->id)) }}"
                                >
                                    Edit
                                </x-button>

                                <x-button
                                    variant="danger"
                                    size="sm"
                                    class="btn-delete"
                                    data-id="{{ $item->id }}"
                                >
                                    Hapus
                                </x-button>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</x-card>


</div>
