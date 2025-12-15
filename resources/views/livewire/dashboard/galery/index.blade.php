@section('title', 'Galeri Foto/Video')
<div>
    {{-- ✅ Kontainer utama (Livewire) --}}
    <x-card>
        <h1 class="text-2xl font-bold text-center mb-4 hover:text-red-500">Galeri Foto/Video</h1>

        {{-- 🔍 Search & Tambah --}}
        <div class="flex items-center justify-between px-4 py-3 mb-4">
            <input type="search" wire:model.live="search" placeholder="Cari Galeri..."
                class="w-1/3 px-3 py-2 text-sm rounded-lg border border-gray-200 dark:border-neutral-600
                       bg-white dark:bg-neutral-700 text-gray-900 dark:text-neutral-200
                       placeholder-gray-400 dark:placeholder-neutral-500
                       focus:border-blue-500 focus:ring focus:ring-blue-500 dark:focus:ring-blue-400" />

            <x-button as="a" href="{{ route('superadmin.gallery.create') }}" variant="primary">
                Tambah Galeri
            </x-button>
        </div>

        {{-- 📸 Tabel Data --}}
        <div class="overflow-x-auto">
            <table class="min-w-full border-collapse">
                <thead>
                    <tr class="bg-gray-100 dark:bg-neutral-800 text-left">
                        <th class="px-4 py-2">#</th>
                        <th class="px-4 py-2">Judul</th>
                        <th class="px-4 py-2">Deskripsi</th>
                        <th class="px-4 py-2">Tipe Gallery</th>
                        <th class="px-4 py-2">File</th>
                        <th class="px-4 py-2">Status</th>
                        <th class="px-4 py-2">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($galleries as $index => $galery)
                        <tr class="border-b dark:border-neutral-700 hover:bg-gray-50 dark:hover:bg-neutral-800">
                            <td class="px-4 py-2">{{ $galleries->firstItem() + $index }}</td>
                            <td class="px-4 py-2 font-medium">{{ $galery->title ?? '-' }}</td>
                            <td class="px-4 py-2">{{ $galery->description ?? '-' }}</td>
                            <td class="px-4 py-2 capitalize">{{ $galery->type ?? '-' }}</td>

                            {{-- 🟢 File Preview --}}
                            <td class="px-4 py-2">
                                @php $files = $galery->images; @endphp

                                @if ($files->count())
                                    <div class="flex flex-wrap gap-1">
                                        @foreach ($files as $file)
                                            @php
                                                $ext = strtolower(pathinfo($file->file, PATHINFO_EXTENSION));
                                                $images = $files
                                                    ->pluck('file')
                                                    ->map(fn($f) => asset('storage/' . $f))
                                                    ->toArray();
                                            @endphp

                                            {{-- 🖼️ Gambar --}}
                                            @if (in_array($ext, ['jpg', 'jpeg', 'png', 'webp']))
                                                <img src="{{ asset('storage/' . $file->file) }}"
                                                    class="h-10 w-10 object-cover rounded border border-gray-200 dark:border-neutral-700 shadow-sm cursor-pointer hover:opacity-80 transition"
                                                    alt="Preview"
                                                    @click="$dispatch('open-photo', { imgs: @js($images), index: {{ $loop->index }} })">

                                                {{-- 🎥 Video Lokal --}}
                                            @elseif (in_array($ext, ['mp4', 'mov', 'webm', 'avi']))
                                                <div class="relative h-10 w-10 cursor-pointer group" x-data
                                                    x-on:click="$dispatch('open-video', { src: '{{ asset('storage/' . $file->file) }}', type: 'local' })">
                                                    <video
                                                        class="h-10 w-10 object-cover rounded border border-gray-200 dark:border-neutral-700 shadow-sm"
                                                        muted preload="metadata">
                                                        <source src="{{ asset('storage/' . $file->file) }}"
                                                            type="video/{{ $ext }}">
                                                    </video>
                                                    <div
                                                        class="absolute inset-0 bg-black/50 flex items-center justify-center rounded opacity-0 group-hover:opacity-100 transition">
                                                        <svg xmlns="http://www.w3.org/2000/svg" fill="white"
                                                            viewBox="0 0 24 24" class="w-4 h-4">
                                                            <path d="M8 5v14l11-7z" />
                                                        </svg>
                                                    </div>
                                                </div>

                                                {{-- 🔗 Link Embed (YouTube/Vimeo/dsb) --}}
                                            @elseif (!empty($file->embed_url))
                                                <div class="relative h-10 w-16 cursor-pointer group" x-data
                                                    x-on:click="$dispatch('open-video', { src: '{{ $file->embed_url }}', type: 'embed' })">
                                                    <iframe src="{{ $file->embed_url }}"
                                                        class="h-10 w-16 rounded border border-gray-200 dark:border-neutral-700 shadow-sm pointer-events-none"></iframe>
                                                    <div
                                                        class="absolute inset-0 bg-black/50 flex items-center justify-center rounded opacity-0 group-hover:opacity-100 transition">
                                                        <svg xmlns="http://www.w3.org/2000/svg" fill="white"
                                                            viewBox="0 0 24 24" class="w-4 h-4">
                                                            <path d="M8 5v14l11-7z" />
                                                        </svg>
                                                    </div>
                                                </div>
                                            @endif
                                        @endforeach
                                    </div>
                                @else
                                    <span class="text-xs text-gray-400">Belum ada file</span>
                                @endif
                            </td>

                            {{-- 🟢 Status --}}
                            <td class="px-4 py-2">
                                @if ($galery->is_active)
                                    <span
                                        class="bg-green-100 text-green-700 dark:bg-green-900 dark:text-green-200 text-xs px-2 py-1 rounded">
                                        Aktif
                                    </span>
                                @else
                                    <span
                                        class="bg-red-100 text-red-700 dark:bg-red-900 dark:text-red-200 text-xs px-2 py-1 rounded">
                                        Tidak Aktif
                                    </span>
                                @endif
                            </td>

                            {{-- 🟢 Aksi --}}
                            <td class="px-4 py-2">
                                <div class="inline-flex space-x-2">
                                    <x-button variant="warning" as="a"
                                        href="{{ route('superadmin.gallery.edit', encrypt_id($galery->id)) }}"
                                        size="sm">
                                        Edit
                                    </x-button>
                                    <x-button variant="danger" size="sm" class="btn-delete"
                                        data-id="{{ $galery->id }}">
                                        Hapus
                                    </x-button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7"
                                class="px-4 py-6 text-center text-sm text-gray-500 dark:text-neutral-400">
                                Galeri Kosong
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            {{-- ✅ Pagination --}}
            <div class="mt-4 px-4">
                {{ $galleries->links('vendor.pagination.custom') }}
            </div>
        </div>
    </x-card>

    {{-- 🟣 MODAL VIDEO --}}
    <div x-data="{
        show: false,
        src: '',
        type: '',
        open(e) {
            this.src = e.detail.src;
            this.type = e.detail.type;
            this.show = true;
            if (this.type === 'local') {
                this.$nextTick(() => this.$refs.player.play());
            }
        },
        close() {
            if (this.type === 'local' && this.$refs.player) this.$refs.player.pause();
            this.show = false;
            this.src = '';
            this.type = '';
        }
    }" x-on:open-video.window="open($event)" x-show="show" x-cloak x-transition
        class="fixed inset-0 flex items-center justify-center bg-black/70 z-50" x-on:click.self="close()">
        <div class="relative max-w-3xl w-full mx-4 bg-neutral-900 rounded-lg shadow-lg overflow-hidden">
            <button type="button"
                class="absolute top-2 right-2 text-white bg-red-600 rounded-full w-8 h-8 flex items-center justify-center hover:bg-red-700 z-50"
                x-on:click="close()">
                ✖
            </button>

            <div class="relative">
                <template x-if="type === 'local'">
                    <video x-ref="player" x-bind:src="src" controls autoplay playsinline preload="auto"
                        controlslist="nodownload" class="w-full h-[70vh] object-contain bg-black"></video>
                </template>

                <template x-if="type === 'embed'">
                    <iframe :src="src" class="w-full h-[70vh] object-contain bg-black"
                        allowfullscreen></iframe>
                </template>
            </div>
        </div>
    </div>

    {{-- 🟢 MODAL FOTO --}}
    <div x-data="{
        show: false,
        imgs: [],
        index: 0,
        open(e) {
            this.imgs = e.detail.imgs;
            this.index = e.detail.index;
            this.show = true;
        },
        close() { this.show = false; },
        next() { if (this.index < this.imgs.length - 1) this.index++; },
        prev() { if (this.index > 0) this.index--; }
    }" x-on:open-photo.window="open($event)" x-show="show" x-cloak x-transition
        x-on:keydown.right.window="next()" x-on:keydown.left.window="prev()" x-on:keydown.escape.window="close()"
        class="fixed inset-0 flex items-center justify-center bg-black/70 z-50" x-on:click.self="close()">

        <div class="relative max-w-4xl w-full p-4">
            <button type="button"
                class="absolute top-2 right-2 text-white bg-red-600 rounded-full w-8 h-8 flex items-center justify-center hover:bg-red-700 z-50"
                x-on:click="close()">✖</button>

            <template x-if="imgs.length">
                <div class="flex flex-col items-center space-y-3">
                    <img :src="imgs[index]"
                        class="rounded-lg max-h-[80vh] object-contain transition-all duration-300" />
                    <div class="flex justify-between w-full text-white text-sm mt-2">
                        <button @click="prev" :disabled="index === 0"
                            class="px-3 py-1 rounded bg-white/20 hover:bg-white/30 disabled:opacity-30">
                            ← Sebelumnya
                        </button>
                        <span x-text="(index+1)+' / '+imgs.length"></span>
                        <button @click="next" :disabled="index === imgs.length - 1"
                            class="px-3 py-1 rounded bg-white/20 hover:bg-white/30 disabled:opacity-30">
                            Selanjutnya →
                        </button>
                    </div>
                </div>
            </template>
        </div>
    </div>
</div>
