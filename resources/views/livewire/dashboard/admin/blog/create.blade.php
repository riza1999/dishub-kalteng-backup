@section('title', 'Tambah Blog (Berita/Artikel)')
<div>
    <x-card>

        {{-- Judul Halaman --}}
        <h1 class="text-2xl font-bold text-center mb-6 text-gray-800 dark:text-gray-500 hover:text-red-500">
            Buat Blog
        </h1>

        {{-- FORM --}}
        <form wire:submit.prevent="store" class="space-y-6">

            {{-- ================= TITLE ================= --}}
            <div>
                <x-input name="title" wire:model="title" placeholder="Masukkan Judul Blog" />
            </div>

            {{-- ================= QUILL ================= --}}
            <div>
                <label class="block text-sm font-medium mb-2">Konten Blog</label>

                <div wire:ignore>
                    <div id="blog_quill"
                         class="bg-white dark:bg-neutral-800 border rounded min-h-[250px]"
                         style="height: 260px;"></div>
                </div>

                {{-- Sync to Livewire --}}
                <input type="hidden" id="blog_description" wire:model="description">

                @error('description')
                    <p class="text-xs text-red-500">{{ $message }}</p>
                @enderror
            </div>

            {{-- ================= TAGS ================= --}}
            <div>
                <x-input name="tags" wire:model="tags"
                         placeholder="Pisahkan tag dengan koma, contoh: news, info" />
                <p class="text-xs text-gray-500 mt-1">Pisahkan dengan koma untuk banyak tag.</p>
            </div>

            {{-- ================= IMAGES ================= --}}
            <div>
                <label class="block text-sm font-medium mb-1">Upload Gambar</label>

                <input type="file" wire:model="images" multiple
                       id="file-input-{{ $iteration }}" key="{{ $iteration }}" class="hidden">

                <label for="file-input-{{ $iteration }}"
                       class="cursor-pointer px-4 py-2 bg-yellow-500 text-white text-sm rounded shadow hover:bg-yellow-600">
                    Pilih Gambar
                </label>

                @if ($images && count($images) > 0)
                    <p class="text-sm text-gray-600 mt-2">{{ count($images) }} file dipilih</p>
                @endif

                {{-- Loading --}}
                <div wire:loading wire:target="images"
                     class="flex items-center gap-2 text-sm text-gray-600 mt-1">
                    <svg class="animate-spin h-4 w-4 text-blue-600" xmlns="http://www.w3.org/2000/svg"
                         fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10"
                                stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor"
                              d="M4 12a8 8 0 018-8v8H4z"></path>
                    </svg>
                    <span>Mengunggah...</span>
                </div>

                @error('images') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                @error('images.*') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror

                {{-- PREVIEW --}}
                <div class="flex flex-wrap gap-3 mt-4">
                    @foreach ($images as $index => $image)
                        <div class="relative">
                            <img src="{{ $image->temporaryUrl() }}"
                                 class="h-20 w-20 rounded-lg object-cover border">
                            <button type="button" wire:click="removeImage({{ $index }})"
                                    class="absolute -top-2 -right-2 bg-red-600 text-white
                                           rounded-full px-1 text-xs shadow">
                                ✕
                            </button>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- ================= STATUS ================= --}}
            <label class="flex items-center gap-2 mt-2">
                <input type="checkbox" wire:model="is_active"
                       class="rounded border-gray-300 text-blue-600 shadow-sm">
                <span class="text-sm text-gray-800 dark:text-neutral-200">Aktif</span>
            </label>

            {{-- ================= ACTION ================= --}}
            <div class="flex justify-end gap-3 pt-6">
                <x-button variant="outline" as="a" href="{{ route('admin.blog.index') }}">
                    &larr; Kembali
                </x-button>

                <x-button type="submit" variant="success">
                    <span wire:loading.remove>Simpan</span>
                    <span wire:loading>Memproses...</span>
                </x-button>
            </div>

        </form>

    </x-card>
</div>

{{-- ================= QUILL INIT ================= --}}
@push('scripts')
<script>
document.addEventListener("DOMContentLoaded", function () {

    console.log("INIT QUILL ADMIN CREATE");

    let quill = new Quill("#blog_quill", {
        theme: "snow",
        placeholder: "Tulis konten blog...",
        modules: {
            toolbar: [
                [{ header: [1, 2, false] }],
                ["bold", "italic", "underline"],
                [{ list: "ordered" }, { list: "bullet" }],
                ["link"],
                ["clean"],
            ],
        },
    });

    // SET INITIAL VALUE (Kosong di Create)
    quill.root.innerHTML = @json($description ?? '');

    // Sync Ke Livewire
    quill.on("text-change", function () {
        document.getElementById("blog_description").value = quill.root.innerHTML;
        document.getElementById("blog_description").dispatchEvent(new Event("input"));
    });

});
</script>
@endpush
