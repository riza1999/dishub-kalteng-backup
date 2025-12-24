@section('title', 'Status Perubahan Produk Hukum')

<div>
    <x-card>

        {{-- HEADER --}}
        <div class="mb-6">
            <h2 class="text-lg font-bold">
                Status Perubahan Produk Hukum
            </h2>
            <p class="text-sm text-gray-500 dark:text-neutral-400">
                Catat riwayat perubahan, pencabutan, atau penggantian produk hukum ini.
            </p>
        </div>

        {{-- LIST STATUS --}}
        {{-- LIST STATUS --}}
<div class="space-y-4 mb-8">
    @forelse ($relasi as $item)
        <a
            href="{{ route('superadmin.produkhukum.detail', $item->dokumenRujukan->slug) }}"
            class="block p-4 rounded-lg
                   bg-gray-50 dark:bg-neutral-800 border
                   border-gray-200 dark:border-neutral-700
                   hover:bg-gray-100 dark:hover:bg-neutral-700
                   transition space-y-2"
        >

            {{-- BARIS STATUS --}}
            <div class="flex items-start justify-between gap-4">
                <div class="text-sm leading-relaxed">
                    <span class="font-semibold text-red-600">
                        {{ $item->labelMasuk() }}
                    </span>
                    <span class="mx-1">→</span>

                    <span class="text-blue-600 dark:text-blue-400 font-medium underline">
                        {{ $item->dokumenRujukan->judul }}
                    </span>

                    <span class="text-gray-500 dark:text-neutral-400">
                        ({{ $item->dokumenRujukan->tahun_terbit }})
                    </span>
                </div>

                {{-- HAPUS (JANGAN IKUT LINK) --}}
                <button
                    type="button"
                    wire:click.prevent="deleteStatus({{ $item->id }})"
                    onclick="event.stopPropagation()"
                    class="text-red-600 text-xs hover:underline shrink-0"
                >
                    Hapus
                </button>
            </div>

            {{-- CATATAN --}}
            @if ($item->catatan)
                <div class="text-xs text-gray-600 dark:text-neutral-400
                            pl-3 border-l border-gray-300 dark:border-neutral-600">
                    <strong>Catatan:</strong>
                    {{ $item->catatan }}
                </div>
            @endif
        </a>
    @empty
        <p class="text-sm text-gray-500">
            Belum ada status perubahan untuk produk hukum ini.
        </p>
    @endforelse
</div>


        {{-- FORM TAMBAH STATUS --}}
        <div class="border-t pt-6 dark:border-neutral-700"  wire:key="form-status-{{ $formKey }}">
            <h1 class="text-sm font-semibold mb-4">
                Tambah Status Perubahan
            </h1>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

                {{-- JENIS STATUS --}}
                <div>
                    <label class="text-sm font-semibold">Jenis Status</label>
                    <select
                        wire:model="jenis_relasi"
                        class="w-full rounded-lg border px-3 py-2 text-sm
                               border-gray-300 dark:border-neutral-600
                               bg-white dark:bg-neutral-800 @error('jenis_relasi')
                        border border-red-500
                    @enderror">
                        <option value="">-- Pilih --</option>
                        <option value="diubah_oleh">Dirubah</option>
                        <option value="dicabut_oleh">Dicabut</option>
                    </select>
                    @error('jenis_relasi')
                        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- PRODUK RUJUKAN --}}
                <div class="md:col-span-2">
                    <label class="text-sm font-semibold">Produk Hukum Rujukan</label>
                    <select
                        wire:model="produk_hukum_ref_id"
                        class="w-full rounded-lg border px-3 py-2 text-sm
                               border-gray-300 dark:border-neutral-600
                               bg-white dark:bg-neutral-800  @error('produk_hukum_ref_id')
                        border border-red-500
                    @enderror">
                        <option value="">-- Pilih Produk --</option>
                        @foreach ($listProduk as $p)
                            <option value="{{ $p->id }}">
                                {{ strtoupper($p->bentuk_peraturan) }}
                                {{ $p->nomor_peraturan }} /
                                {{ $p->tahun_terbit }} —
                                {{ \Illuminate\Support\Str::limit($p->judul, 70) }}
                            </option>
                        @endforeach
                    </select>
                    @error('produk_hukum_ref_id')
                        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- CATATAN --}}
                <div class="md:col-span-3">
                    <label class="text-sm font-semibold">
                        Catatan Status <span class="text-gray-400"></span>
                    </label>
                    <textarea
                        wire:model.defer="catatan"
                        rows="3"
                        class="w-full rounded-lg border px-3 py-2 text-sm
                               border-gray-300 dark:border-neutral-600
                               bg-white dark:bg-neutral-800 @error('catatan')
                        border border-red-500
                    @enderror"
                        placeholder="Contoh: Dicabut karena bertentangan dengan peraturan yang lebih tinggi..."></textarea>
                    @error('catatan')
                        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="mt-4 flex justify-end">
                <x-button wire:click="addStatus" variant="primary">
                    + Tambah Status
                </x-button>
            </div>
        </div>

    </x-card>
</div>
