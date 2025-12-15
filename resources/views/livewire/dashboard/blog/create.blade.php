@section('title', 'Tambah Blog (Berita/Artikel)')

<div>
    <x-card>
        <h1 class="text-2xl text-center mb-4 font-bold hover:text-red-500">
            Buat Blog (Berita/Artikel)
        </h1>

        <form wire:submit.prevent="store" class="space-y-6">

            {{-- JUDUL --}}
            <div>
                <label class="block text-sm font-medium mb-1">Judul</label>
                <x-input name="title" wire:model="title" placeholder="Masukkan judul blog" />
            </div>

            {{-- ================= WYSIWYG QUILL ================= --}}
            <div wire:ignore>
                <label class="block text-sm font-medium mb-2">Konten Blog</label>
                <div id="blog_quill"
                    style="height: 280px;"
                    class="bg-white dark:bg-neutral-800 border rounded">
                </div>
            </div>

            {{-- hidden sync --}}
            <input type="hidden" id="blog_description" wire:model="description">

            @error('description')
            <p class="text-red-500 text-sm">{{ $message }}</p>
            @enderror

            {{-- TAGS --}}
           <div class="mb-4">
                <x-input name="tags" wire:model="tags" placeholder="Pisahkan tag dengan koma, contoh: news,info" />
                <small class="text-sm text-gray-500">Pisahkan dengan koma untuk banyak tag</small>
            </div>

            {{-- ORDER --}}
            <div>
                <label class="block text-sm font-medium mb-1">Urutan</label>
                <x-input type="number" wire:model="order" min="0" placeholder="0" />
                <p class="text-xs text-gray-500 mt-1">
                    Angka kecil akan ditampilkan lebih atas.
                </p>
            </div>

            {{-- GAMBAR --}}
            <div>
                <label class="block text-sm font-medium mb-2">Upload Gambar (maks 5)</label>

                <input type="file" class="hidden"
                       id="file-input-{{ $iteration }}"
                       wire:model="images" multiple>

                <label for="file-input-{{ $iteration }}"
                       class="cursor-pointer px-4 py-2 bg-yellow-500 text-white rounded shadow hover:bg-yellow-600">
                    Pilih Gambar
                </label>

                @error('images')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
                @error('images.*')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror

                {{-- PREVIEW --}}
                <div class="flex flex-wrap gap-3 mt-3">
                    @foreach ($images as $index => $image)
                        <div class="relative">
                            <img src="{{ $image->temporaryUrl() }}"
                                 class="w-20 h-20 rounded object-cover border">

                            <button type="button"
                                    wire:click="removeImage({{ $index }})"
                                    class="absolute top-0 right-0 bg-red-600 text-white rounded-full px-1 text-xs">
                                ✕
                            </button>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- STATUS --}}
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <label class="flex items-center space-x-2">
                    <input type="checkbox" wire:model="is_active"
                        class="rounded border-gray-300 text-blue-600">
                    <span>Aktif</span>
                </label>

                <label class="flex items-center space-x-2">
                    <input type="checkbox" wire:model="is_slider"
                        class="rounded border-gray-300 text-blue-600">
                    <span>Tampilkan di Slider</span>
                </label>

                <label class="flex items-center space-x-2">
                    <input type="checkbox" wire:model="is_pinned"
                        class="rounded border-gray-300 text-blue-600">
                    <span>Pin di Halaman Depan</span>
                </label>
            </div>

            {{-- AKSI --}}
            <div class="flex justify-end space-x-2 mt-6">
                <x-button as="a" href="{{ route('superadmin.blog.index') }}" variant="outline">
                    &larr; Kembali
                </x-button>

                <x-button type="submit" variant="success">
                    Simpan
                </x-button>
            </div>

        </form>
    </x-card>
</div>


@push('scripts')
<script>
let quill_blog;

function initBlogQuill() {
    const el = document.querySelector("#blog_quill");
    if (!el || quill_blog) return; // anti double init

    console.log("INIT BLOG QUILL…");

    quill_blog = new Quill("#blog_quill", {
        theme: "snow",
        placeholder: "Tulis konten blog...",
        modules: {
            toolbar: [
                [{ header: [1, 2, false] }],
                ["bold", "italic", "underline"],
                [{ list: "ordered" }, { list: "bullet" }],
                ["link"],
                ["clean"]
            ]
        }
    });

    // set value awal
    quill_blog.root.innerHTML = @json($description ?? '');

    // sync ke Livewire
    quill_blog.on("text-change", () => {
        document.getElementById("blog_description").value =
            quill_blog.root.innerHTML;

        document.getElementById("blog_description")
            .dispatchEvent(new Event("input"));
    });
}

document.addEventListener("DOMContentLoaded", initBlogQuill);
document.addEventListener("livewire:navigated", () => {
    setTimeout(() => initBlogQuill(), 50);
});
</script>
@endpush
