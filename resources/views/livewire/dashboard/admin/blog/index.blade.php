@section('title', 'Blog (Berita/Artikel)')
<div>
    <x-card>
        {{-- Header --}}
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-xl font-bold text-gray-900 dark:text-gray-100">Berita Saya</h1>
            <a href="{{ route('admin.blog.create') }}"
                class="bg-blue-600 hover:bg-blue-700 text-white text-sm px-4 py-2 rounded-lg transition">
                + Tambah Berita
            </a>
        </div>

        {{-- Pencarian --}}
        <div class="mb-4">
            <x-input name="search" wire:model.live="search" placeholder="Cari judul berita..." />
        </div>

        {{-- Tabel --}}
        <div class="overflow-x-auto">
            <table
                class="min-w-full text-sm text-gray-700 dark:text-gray-300 border border-gray-200 dark:border-neutral-700 rounded-lg">
                <thead class="bg-gray-100 dark:bg-neutral-700">
                    <tr>
                        <th class="px-3 py-2 text-left">Judul</th>
                        <th class="px-3 py-2 text-left">Deskripsi</th>
                        <th class="px-3 py-2 text-left">Tag</th>
                        <th class="px-3 py-2 text-left">Gambar</th>
                        <th class="px-3 py-2 text-left">Status</th>
                        <th class="px-3 py-2 text-left">Tanggal</th>
                        <th class="px-3 py-2 text-right">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($blogs as $item)
                        <tr
                            class="border-b dark:border-neutral-700 hover:bg-gray-50 dark:hover:bg-neutral-800/50 transition">
                            {{-- Judul --}}
                            <td class="px-3 py-2 font-medium text-gray-900 dark:text-gray-100">
                                {{ $item->title ?? '-' }}
                            </td>

                            {{-- Deskripsi --}}
                            <td class="px-3 py-2 text-gray-600 dark:text-gray-400 max-w-[250px] truncate">
                                {{ Str::limit(strip_tags($item->description), 80, '...') }}
                            </td>

                            {{-- Tag --}}
                            <td class="px-3 py-2">
                                @if ($item->tags && count($item->tags) > 0)
                                    <div class="flex flex-wrap gap-1">
                                        @foreach ($item->tags as $tag)
                                            <span
                                                class="bg-blue-100 text-blue-700 dark:bg-blue-900 dark:text-blue-200 text-xs px-2 py-0.5 rounded">
                                                {{ $tag }}
                                            </span>
                                        @endforeach
                                    </div>
                                @else
                                    <span class="text-sm text-gray-500 dark:text-neutral-400">-</span>
                                @endif
                            </td>

                            {{-- Gambar --}}
                            <td class="px-3 py-2 align-top">
                                @php
                                    $images = is_array($item->images)
                                        ? $item->images
                                        : (is_string($item->images)
                                            ? json_decode($item->images, true)
                                            : []);
                                @endphp

                                @if (!empty($images))
                                    <div class="flex flex-wrap gap-2">
                                        @foreach ($images as $index => $img)
                                            <img src="{{ asset('storage/' . $img) }}" alt="gambar blog"
                                                class="h-12 w-12 object-cover rounded border border-gray-200 dark:border-neutral-700 cursor-pointer hover:scale-105 transition"
                                                @click="$dispatch('open-preview', { imgs: @js(array_map(fn($i) => asset('storage/' . $i), $images)), index: {{ $index }} })">
                                        @endforeach
                                    </div>
                                @else
                                    <span class="text-sm text-gray-400 italic">
                                        Tidak ada
                                    </span>
                                @endif
                            </td>

                            {{-- Status --}}
                            <td class="px-3 py-2">
                                <span
                                    class="font-semibold {{ $item->is_active ? 'text-green-600 dark:text-green-400' : 'text-red-600 dark:text-red-400' }}">
                                    {{ $item->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>

                            {{-- Tanggal --}}
                            <td class="px-3 py-2 whitespace-nowrap text-gray-600 dark:text-gray-400">
                                {{ $item->created_at->translatedFormat('d M Y') }}
                            </td>

                            {{-- Aksi --}}
                            <td class="px-3 py-2 text-right">
                                <div class="inline-flex space-x-2">
                                    <x-button variant="success" size="sm" as="a"
                                        href="{{ route('admin.blog.edit', encrypt_id($item->id)) }}">
                                        Edit
                                    </x-button>

                                    @if ($item->user_id === auth()->id())
                                        <x-button variant="danger" size="sm" class="btn-delete"
                                            data-id="{{ $item->id }}">
                                            Hapus
                                        </x-button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-6 text-gray-500 dark:text-gray-400">
                                Belum ada berita yang kamu buat.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        <div class="mt-6">
            {{ $blogs->links('vendor.pagination.custom') }}
        </div>
    </x-card>

    <!-- ======================= MODAL PREVIEW GAMBAR ======================= -->
    <div x-data x-show="$store.blogPreview.showModal" x-cloak @click.self="$store.blogPreview.close()"
        x-on:keydown.escape.window="$store.blogPreview.close()" x-on:keydown.right.window="$store.blogPreview.next()"
        x-on:keydown.left.window="$store.blogPreview.prev()"
        class="fixed inset-0 z-50 flex items-center justify-center bg-black/70 backdrop-blur-sm">

        <div class="relative max-w-3xl w-full p-4">
            <button @click="$store.blogPreview.close()" class="absolute top-2 right-2 text-white hover:text-gray-300">
                ✕
            </button>

            <template x-if="$store.blogPreview.images.length">
                <div class="flex flex-col items-center space-y-3">
                    <img :src="$store.blogPreview.images[$store.blogPreview.currentIndex]"
                        class="rounded-lg max-h-[80vh] object-contain" />
                    <div class="flex justify-between w-full text-white text-sm mt-2">
                        <button @click="$store.blogPreview.prev()" :disabled="$store.blogPreview.currentIndex === 0"
                            class="px-3 py-1 rounded bg-white/20 hover:bg-white/30 disabled:opacity-30">
                            ← Sebelumnya
                        </button>
                        <span
                            x-text="($store.blogPreview.currentIndex+1)+' / '+$store.blogPreview.images.length"></span>
                        <button @click="$store.blogPreview.next()"
                            :disabled="$store.blogPreview.currentIndex === $store.blogPreview.images.length - 1"
                            class="px-3 py-1 rounded bg-white/20 hover:bg-white/30 disabled:opacity-30">
                            Selanjutnya →
                        </button>
                    </div>
                </div>
            </template>
        </div>
    </div>

    @push('scripts')
        <script>
            document.addEventListener('alpine:init', () => {
                Alpine.store('blogPreview', {
                    showModal: false,
                    images: [],
                    currentIndex: 0,
                    open(imgs, index = 0) {
                        this.images = imgs
                        this.currentIndex = index
                        this.showModal = true
                        document.body.classList.add('overflow-hidden')
                    },
                    close() {
                        this.showModal = false
                        document.body.classList.remove('overflow-hidden')
                    },
                    next() {
                        if (this.currentIndex < this.images.length - 1) this.currentIndex++
                    },
                    prev() {
                        if (this.currentIndex > 0) this.currentIndex--
                    }
                })
            })

            document.addEventListener('open-preview', e => {
                Alpine.store('blogPreview').open(e.detail.imgs, e.detail.index)
            })
        </script>
    @endpush
</div>
