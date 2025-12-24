@section('title', 'Produk Hukum')

<div>
    <x-card>
        {{-- HEADER --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
            <h1 class="text-2xl font-bold">
                Data Produk Hukum
            </h1>

            <x-button
                as="a"
                href="{{ route('superadmin.produkhukum.create') }}"
                variant="primary">
                + Tambah Produk Hukum
            </x-button>
        </div>

        {{-- SEARCH --}}
        <div class="mb-4">
            <input
                type="search"
                wire:model.live.debounce.500ms="search"
                placeholder="Cari judul / nomor produk hukum..."
                class="w-full sm:w-1/3 px-3 py-2 text-sm rounded-lg
                       border border-gray-200 dark:border-neutral-600
                       bg-white dark:bg-neutral-700
                       text-gray-900 dark:text-neutral-200">
        </div>

        {{-- TABLE --}}
        <div class="overflow-x-auto">
            <table class="w-full text-sm border border-gray-200 dark:border-neutral-700 rounded-lg">
                <thead class="bg-gray-50 dark:bg-neutral-800 text-gray-600 dark:text-neutral-300">
                    <tr>
                        <th class="px-4 py-3 text-left">Judul</th>
                        <th class="px-4 py-3 text-center">Nomor</th>
                        <th class="px-4 py-3 text-center">Tahun</th>
                        <th class="px-4 py-3 text-center">Bentuk</th>
                        <th class="px-4 py-3 text-center">File</th>
                        <th class="px-4 py-3 text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-200 dark:divide-neutral-700">
                    @forelse ($items as $item)
                        @php
                            $status = $item->statusBadge();
                        @endphp

                        <tr class="hover:bg-gray-50 dark:hover:bg-neutral-800">

                            {{-- JUDUL + STATUS --}}
                            <td class="px-4 py-3 max-w-md">
                                <div class="font-medium">
                                    {{ \Illuminate\Support\Str::limit($item->judul, 150) }}
                                </div>

                                {{-- BADGE STATUS --}}
                                <span
                                    class="inline-block mt-1 text-xs px-2 py-1 rounded
                                    @if($status['color'] === 'green') bg-green-100 text-green-700
                                    @elseif($status['color'] === 'yellow') bg-yellow-100 text-yellow-700
                                    @elseif($status['color'] === 'red') bg-red-100 text-red-700
                                    @else bg-gray-100 text-gray-700 @endif"
                                >
                                    {{ $status['label'] }}
                                </span>
                            </td>

                            {{-- NOMOR --}}
                            <td class="px-4 py-3 text-center">
                                {{ $item->nomor_peraturan ?? '-' }}
                            </td>

                            {{-- TAHUN --}}
                            <td class="px-4 py-3 text-center">
                                {{ $item->tahun_terbit ?? '-' }}
                            </td>

                            {{-- BENTUK --}}
                            <td class="px-4 py-3 text-center uppercase">
                                {{ $item->bentuk_peraturan }}
                            </td>

                            {{-- FILE --}}
                            <td class="px-4 py-3 text-center">
                                @if ($item->file_pdf)
                                    <a
                                        href="{{ asset('storage/' . $item->file_pdf) }}"
                                        target="_blank"
                                        class="text-blue-600 underline text-xs">
                                        {{ basename($item->file_pdf) }}
                                    </a>
                                @else
                                    -
                                @endif
                            </td>

                            {{-- AKSI --}}
                            <td class="px-4 py-3 text-center">
                                <div class="inline-flex gap-2">

                                    {{-- JIKA STATUS AKTIF --}}
                                    @if ($status['label'] === 'Aktif')
                                        <x-button
                                            as="a" variant="warning"
                                            href="{{ route('superadmin.produkhukum.edit', encrypt_id($item->id)) }}"
                                            size="sm">
                                            Edit
                                        </x-button>

                                        <x-button
                                            variant="danger"
                                            size="sm"
                                            class="btn-delete"
                                            data-id="{{ $item->id }}">
                                            Hapus
                                        </x-button>

                                        <x-button
                                            variant="outline"
                                            as="a"
                                            href="{{ route('superadmin.produkhukum.status', $item) }}"
                                            size="sm">
                                            Status
                                        </x-button>
                                    @endif

                                    {{-- DETAIL (SELALU ADA) --}}
                                    <x-button
                                        variant="success"
                                        as="a"
                                        href="{{ route('superadmin.produkhukum.detail', $item->slug) }}"
                                        size="sm">
                                        Detail
                                    </x-button>
                                </div>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-6 text-center text-gray-500">
                                Data produk hukum belum tersedia.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- PAGINATION --}}
        <div class="mt-6">
            {{ $items->links('vendor.pagination.custom') }}
        </div>
    </x-card>
</div>
