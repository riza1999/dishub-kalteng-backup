@section('title', 'Ubah Data Blog (Berita/Artikel)')
<div>
    <x-card>
        <h1 class="text-2xl text-center mb-4 font-bold hover:text-red-500">Ubah Blog (Berita/Artikel)</h1>

        <form wire:submit.prevent="update" class="space-y-4">

            {{-- Title --}}
            <x-input name="title" wire:model="title" placeholder="Masukkan Judul Blog" />

            {{-- ================= WYSIWYG QUILL ================= --}}
            <div>
                <label class="block text-sm font-medium mb-2">Konten Blog</label>

                <div wire:ignore>
                    <div id="blog_quill_edit" style="height: 250px;" class="bg-white dark:bg-neutral-800 border rounded">
                    </div>
                </div>

                <input type="hidden" id="blog_description_edit" wire:model="description">

                @error('description')
                    <p class="text-red-500 text-sm">{{ $message }}</p>
                @enderror
            </div>

            {{-- Tags (WAJIB input biasa) --}}
            <div>
                <label class="block text-sm font-medium mb-1">Tags</label>
                <input type="text" wire:model="tags"
                    class="mb-2 py-2.5 px-4 block w-full rounded-lg border sm:text-sm
                        border-gray-300 dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-200"
                    placeholder="Pisahkan tag dengan koma, contoh: news,info" />
                <small class="text-sm text-gray-500">Pisahkan dengan koma untuk banyak tag</small>
            </div>

            {{-- Urutan --}}
            <div>
                <x-input type="number" name="order" wire:model="order" min="0"
                    placeholder="Urutan Tampilan (opsional)" />
                <small class="text-sm text-gray-500">Angka kecil = tampil lebih dulu</small>
            </div>

            {{-- Status --}}
            <div class="flex items-center gap-6">
                <label class="flex items-center gap-2">
                    <input type="checkbox" wire:model="is_active"
                        class="rounded border-gray-300 text-blue-600 shadow-sm">
                    <span>Aktif</span>
                </label>

                <label class="flex items-center gap-2">
                    <input type="checkbox" wire:model="is_slider"
                        class="rounded border-gray-300 text-blue-600 shadow-sm">
                    <span>Tampilkan di Slider</span>
                </label>

                <label class="flex items-center gap-2">
                    <input type="checkbox" wire:model="is_pinned"
                        class="rounded border-gray-300 text-blue-600 shadow-sm">
                    <span>Pin di Halaman Depan</span>
                </label>
            </div>

            {{-- OLD IMAGES --}}
            <div class="mt-4">
                <p class="text-sm font-medium mb-2">Gambar Lama</p>
                <div class="flex flex-wrap gap-3">
                    @foreach ($oldImages as $index => $img)
                        <div class="relative">
                            <img src="{{ asset('storage/' . $img) }}" class="h-20 w-20 rounded object-cover border" />

                            <button type="button" wire:click="removeImagesUp({{ $index }})"
                                class="absolute top-0 right-0 bg-red-600 text-white rounded-full px-1 text-xs">
                                ✕
                            </button>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- NEW IMAGES --}}
            <div>
                <p class="text-sm font-medium mb-2">Tambah / Ganti Gambar</p>

                <input type="file" wire:model="newImages" multiple id="file-input-{{ $iteration }}"
                    key="{{ $iteration }}" class="hidden" />

                <label for="file-input-{{ $iteration }}"
                    class="cursor-pointer px-4 py-2 bg-yellow-500 text-white text-sm rounded shadow hover:bg-yellow-700">
                    Pilih Gambar
                </label>

                @error('newImages')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
                @error('newImages.*')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror

                {{-- Loading --}}
                <div wire:loading wire:target="newImages" class="flex items-center gap-2 mt-2 text-sm text-gray-600">
                    <svg class="animate-spin h-4 w-4 text-blue-600" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                            stroke-width="4" />
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z" />
                    </svg>
                    <span>Mengunggah...</span>
                </div>

                {{-- Preview --}}
                <div class="flex flex-wrap gap-3 mt-3">
                    @foreach ($newImages as $index => $image)
                        <div class="relative">
                            <img src="{{ $image->temporaryUrl() }}" class="h-20 w-20 rounded object-cover border" />
                            <button type="button" wire:click="removeImages({{ $index }})"
                                class="absolute top-0 right-0 bg-red-600 text-white rounded-full px-1 text-xs">✕</button>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Actions --}}
            <div class="flex justify-end gap-2 mt-4">
                <x-button variant="outline" as="a" href="{{ route('superadmin.blog.index') }}">
                    &larr; Kembali
                </x-button>
                <x-button type="submit" variant="success">Simpan</x-button>
            </div>
        </form>
    </x-card>
</div>

@push('scripts')
    <script>
        let quill_blog;

        function initBlogQuill() {
            const el = document.querySelector("#blog_quill_edit");
            if (!el || quill_blog) return; // anti double init

            console.log("INIT BLOG QUILL…");

            quill_blog = new Quill("#blog_quill_edit", {
                theme: "snow",
                placeholder: "Tulis konten blog...",
                modules: {
                    toolbar: [
                        [{
                            header: [1, 2, false]
                        }],
                        ["bold", "italic", "underline"],
                        [{
                            list: "ordered"
                        }, {
                            list: "bullet"
                        }],
                        ["link"],
                        ["clean"]
                    ]
                }
            });

            // set value awal
            quill_blog.root.innerHTML = @json($description ?? '');

            // sync ke Livewire
            quill_blog.on("text-change", () => {
                document.getElementById("blog_description_edit").value =
                    quill_blog.root.innerHTML;

                document.getElementById("blog_description_edit")
                    .dispatchEvent(new Event("input"));
            });
        }

        document.addEventListener("DOMContentLoaded", initBlogQuill);
        document.addEventListener("livewire:navigated", () => {
            setTimeout(() => initBlogQuill(), 50);
        });
    </script>
@endpush
