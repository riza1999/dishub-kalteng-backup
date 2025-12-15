@section('title', 'Blog (Berita/Artikel)')
<div>
    <!-- ======================= KONTEN UTAMA ======================= -->
    <x-card class="bg-white dark:bg-neutral-800 border border-gray-200 dark:border-neutral-700">
        <h1 class="text-2xl font-bold text-center mb-4 hover:text-red-500">Blog (Berita/Artikel)</h1>
        <div>
            {{-- Header --}}
            <div class="flex items-center justify-between px-4 py-3">
                <input type="text" wire:model.live="search" placeholder="Cari artikel..."
                    class="border border-gray-200 dark:border-neutral-600 rounded-lg
                           bg-white dark:bg-neutral-700
                           text-gray-900 dark:text-neutral-200
                           placeholder-gray-400 dark:placeholder-neutral-500
                           focus:border-blue-500 focus:ring-blue-500 dark:focus:ring-blue-400
                           px-3 py-2 text-sm w-1/3" />

                <x-button as="a" href="{{ route('superadmin.blog.create') }}" variant="primary">
                    + Tambah Blog
                </x-button>
            </div>

            {{-- Table --}}
            <div class="overflow-x-auto">
                <table class="min-w-full border-collapse">
                    <thead>
                        <tr class="bg-gray-100 dark:bg-neutral-700">
                            <th
                                class="px-4 py-2 text-left text-xs font-semibold text-gray-600 dark:text-neutral-200 uppercase">
                                Judul</th>
                            <th
                                class="px-4 py-2 text-left text-xs font-semibold text-gray-600 dark:text-neutral-200 uppercase">
                                Deskripsi</th>
                            <th
                                class="px-4 py-2 text-left text-xs font-semibold text-gray-600 dark:text-neutral-200 uppercase">
                                Author</th>
                            <th
                                class="px-4 py-2 text-left text-xs font-semibold text-gray-600 dark:text-neutral-200 uppercase">
                                Gambar</th>
                            <th
                                class="px-4 py-2 text-left text-xs font-semibold text-gray-600 dark:text-neutral-200 uppercase">
                                Tags</th>
                            <th
                                class="px-4 py-2 text-left text-xs font-semibold text-gray-600 dark:text-neutral-200 uppercase">
                                Urutan</th>
                            <th
                                class="px-4 py-2 text-center text-xs font-semibold text-gray-600 dark:text-neutral-200 uppercase">
                                Status</th>
                            <th
                                class="px-4 py-2 text-left text-xs font-semibold text-gray-600 dark:text-neutral-200 uppercase">
                                Tanggal Dibuat</th>
                            <th
                                class="px-4 py-2 text-left text-xs font-semibold text-gray-600 dark:text-neutral-200 uppercase">
                                Tanggal Diubah</th>
                            <th
                                class="px-4 py-2 text-right text-xs font-semibold text-gray-600 dark:text-neutral-200 uppercase">
                                Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($blogs as $blog)
                            <tr
                                class="odd:bg-white even:bg-gray-50 hover:bg-gray-100 dark:odd:bg-neutral-800 dark:even:bg-neutral-700 dark:hover:bg-neutral-600 transition">
                                <td class="px-4 py-2 text-sm font-medium text-gray-800 dark:text-neutral-200">
                                    {{ $blog->title ?? '-' }}</td>
                                <td class="px-4 py-2 text-sm text-gray-600 dark:text-neutral-300">
                                    {{ Str::limit(strip_tags($blog->description), 80, '....') }}
                                </td>
                                <td class="px-4 py-2 text-sm text-gray-800 dark:text-neutral-200">
                                    {{ $blog->user->name ?? '-' }}</td>

                                {{-- Gambar Preview --}}
                                <td class="px-4 py-2">
                                    @if ($blog->images && count($blog->images) > 0)
                                        <div class="flex gap-2">
                                            @foreach ($blog->images as $index => $img)
                                                <img src="{{ asset('storage/' . $img) }}" alt="Preview"
                                                    class="h-16 w-24 object-cover rounded border cursor-pointer hover:scale-105 transition"
                                                    @click="$dispatch('open-preview', { imgs: @js(array_map(fn($i) => asset('storage/' . $i), $blog->images)), index: {{ $index }} })">
                                            @endforeach
                                        </div>
                                    @else
                                        <span class="text-sm text-gray-500 dark:text-neutral-400">-</span>
                                    @endif
                                </td>

                                {{-- Tags --}}
                                <td class="px-4 py-2">
                                    @if ($blog->tags && count($blog->tags) > 0)
                                        <div class="flex flex-wrap gap-1">
                                            @foreach ($blog->tags as $tag)
                                                <span
                                                    class="bg-blue-100 text-blue-700 dark:bg-blue-900 dark:text-blue-200 text-xs px-2 py-0.5 rounded">{{ $tag }}</span>
                                            @endforeach
                                        </div>
                                    @else
                                        <span class="text-sm text-gray-500 dark:text-neutral-400">-</span>
                                    @endif
                                </td>

                                {{-- Urutan --}}
                                <td class="px-4 py-2 text-sm text-gray-600 dark:text-neutral-300">
                                    {{ $blog->order ?? 0 }}</td>

                                {{-- 🔹 STATUS --}}
                                <td class="px-4 py-2 text-center space-y-1">
                                    @if ($blog->is_active)
                                        <span
                                            class="bg-green-100 text-green-700 dark:bg-green-900 dark:text-green-200 text-xs px-2 py-0.5 rounded">Aktif</span>
                                    @else
                                        <span
                                            class="bg-red-100 text-red-700 dark:bg-red-900 dark:text-red-200 text-xs px-2 py-0.5 rounded">Nonaktif</span>
                                    @endif

                                    @if ($blog->is_slider)
                                        <span
                                            class="block bg-blue-100 text-blue-700 dark:bg-blue-900 dark:text-blue-200 text-xs px-2 py-0.5 rounded">Slider</span>
                                    @endif

                                    @if ($blog->is_pinned)
                                        <span
                                            class="block bg-yellow-100 text-yellow-700 dark:bg-yellow-900 dark:text-yellow-200 text-xs px-2 py-0.5 rounded">Pinned</span>
                                    @endif
                                </td>

                                {{-- Tanggal --}}
                                <td class="px-4 py-2 text-sm text-gray-600 dark:text-neutral-300">
                                    {{ $blog->created_at->format('d M Y') }}</td>
                                <td class="px-4 py-2 text-sm text-gray-600 dark:text-neutral-300">
                                    {{ $blog->updated_at->format('d M Y') }}</td>

                                {{-- Aksi --}}
                                <td class="px-4 py-2 text-right">
                                    <div class="inline-flex space-x-2">
                                        <x-button as="a"
                                            href="{{ route('superadmin.blog.edit', encrypt_id($blog->id)) }}"
                                            size="sm" variant="warning">Edit</x-button>
                                        <x-button variant="danger" size="sm" class="btn-delete"
                                            data-id="{{ $blog->id }}">Hapus</x-button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10"
                                    class="px-4 py-3 text-center text-sm text-gray-500 dark:text-neutral-400">
                                    Tidak ada artikel
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            <div class="mt-4 px-4">
                {{ $blogs->links('vendor.pagination.custom') }}
            </div>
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
                            class="px-3 py-1 rounded bg-white/20 hover:bg-white/30 disabled:opacity-30">←
                            Sebelumnya</button>
                        <span
                            x-text="($store.blogPreview.currentIndex+1)+' / '+$store.blogPreview.images.length"></span>
                        <button @click="$store.blogPreview.next()"
                            :disabled="$store.blogPreview.currentIndex === $store.blogPreview.images.length - 1"
                            class="px-3 py-1 rounded bg-white/20 hover:bg-white/30 disabled:opacity-30">Selanjutnya
                            →</button>
                    </div>
                </div>
            </template>
        </div>
    </div>

    @push('scripts')
        <!-- ======================= SCRIPT GLOBAL ======================= -->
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

            // event global untuk buka modal
            document.addEventListener('open-preview', e => {
                Alpine.store('blogPreview').open(e.detail.imgs, e.detail.index)
            })
        </script>
    @endpush
</div>
