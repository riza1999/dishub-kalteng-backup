@section('title', 'Ubah Blog (Berita/Artikel)')
<div>
    <x-card>

        {{-- Judul Halaman --}}
        <h1 class="text-2xl font-bold text-center mb-6 text-gray-800 dark:text-gray-100 hover:text-red-500">
            Edit Berita
        </h1>

        {{-- FORM --}}
        <form wire:submit.prevent="update" class="space-y-6">

            {{-- ================= TITLE ================= --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                    Judul Berita
                </label>
                <x-input name="title" wire:model="title" placeholder="Masukkan Judul Blog" />
                @error('title') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- ================= QUILL ================= --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                    Isi Berita
                </label>

                <div wire:ignore>
                    <div id="blog_quill_edit"
                         class="bg-white dark:bg-neutral-800 border rounded min-h-[250px]"
                         style="height:260px;"></div>
                </div>

                {{-- Sync ke Livewire --}}
                <input type="hidden" id="blog_description_edit" wire:model="description">

                @error('description')
                    <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- ================= TAGS ================= --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Tags</label>
                <x-input name="tags" wire:model="tags" placeholder="Pisahkan tag dengan koma, contoh: berita, info" />
                <p class="text-xs text-gray-500 mt-1">Pisahkan dengan koma untuk banyak tag.</p>
                @error('tags') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- ================= EXISTING IMAGES ================= --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Gambar Lama</label>

                @if ($existingImages && count($existingImages) > 0)
                    <div class="flex flex-wrap gap-3">
                        @foreach ($existingImages as $index => $img)
                            <div class="relative group">
                                <img src="{{ asset('storage/' . $img) }}"
                                     class="h-20 w-20 object-cover rounded-lg border border-gray-300 dark:border-neutral-700">

                                <button type="button" wire:click="removeExistingImage({{ $index }})"
                                        class="absolute -top-2 -right-2 bg-red-600 text-white rounded-full px-1
                                               text-xs opacity-0 group-hover:opacity-100 transition-opacity">
                                    ✕
                                </button>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-sm text-gray-400 italic">Tidak ada gambar lama.</p>
                @endif
            </div>

            {{-- ================= NEW IMAGES ================= --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                    Upload Gambar Baru
                </label>

                <div class="flex items-center flex-wrap gap-3">
                    <input type="file" wire:model="newImages" multiple id="file-input-{{ $iteration }}" class="hidden">

                    <label for="file-input-{{ $iteration }}"
                           class="cursor-pointer px-4 py-2 bg-yellow-500 text-white text-sm rounded-lg
                                  shadow hover:bg-yellow-600 transition">
                        Pilih Gambar
                    </label>

                    @if ($newImages && count($newImages) > 0)
                        <p class="text-sm text-gray-600">{{ count($newImages) }} file dipilih</p>
                    @endif

                    <div wire:loading wire:target="newImages"
                         class="flex items-center gap-2 text-sm text-gray-600">
                        <svg class="animate-spin h-4 w-4 text-blue-600" xmlns="http://www.w3.org/2000/svg"
                             fill="none" viewBox="0 0 24 24">
                             <circle class="opacity-25" cx="12" cy="12" r="10"
                                     stroke="currentColor" stroke-width="4"></circle>
                             <path class="opacity-75" fill="currentColor"
                                   d="M4 12a8 8 0 018-8v8H4z"></path>
                        </svg>
                        <span>Mengunggah...</span>
                    </div>
                </div>

                @error('newImages') <p class="text-xs text-red-500 mt-2">{{ $message }}</p> @enderror
                @error('newImages.*') <p class="text-xs text-red-500 mt-2">{{ $message }}</p> @enderror

                {{-- Preview --}}
                @if ($newImages)
                    <div class="flex flex-wrap gap-3 mt-4">
                        @foreach ($newImages as $index => $img)
                            <div class="relative group">
                                <img src="{{ $img->temporaryUrl() }}"
                                     class="h-20 w-20 rounded-lg object-cover border">
                                <button type="button" wire:click="removeNewImage({{ $index }})"
                                        class="absolute -top-2 -right-2 bg-red-600 text-white rounded-full px-1 text-xs opacity-0 group-hover:opacity-100 transition-opacity">
                                    ✕
                                </button>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- ================= STATUS ================= --}}
            <div>
                <label class="flex items-center space-x-2">
                    <input type="checkbox" wire:model="is_active"
                           class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                    <span class="text-sm text-gray-700 dark:text-neutral-200">Aktif</span>
                </label>
            </div>

            {{-- ================= ACTION ================= --}}
            <div class="flex justify-end gap-3 pt-6">
                <x-button variant="outline" as="a" href="{{ route('admin.blog.index') }}">
                    &larr; Kembali
                </x-button>

                <x-button type="submit" variant="success" wire:loading.attr="disabled">
                    <span wire:loading.remove>Perbarui</span>
                    <span wire:loading>Memproses...</span>
                </x-button>
            </div>

        </form>

    </x-card>
</div>

{{-- ============== QUILL INIT KHUSUS EDIT ============== --}}
@push('scripts')
<script>
document.addEventListener("DOMContentLoaded", function () {

    console.log("INIT QUILL ADMIN EDIT");

    let quill = new Quill("#blog_quill_edit", {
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

    // SET Awal untuk EDIT
    quill.root.innerHTML = @json($description ?? '');

    // Sinkron ke Livewire
    quill.on("text-change", function () {
        document.getElementById("blog_description_edit").value = quill.root.innerHTML;
        document.getElementById("blog_description_edit").dispatchEvent(new Event("input"));
    });

});
</script>
@endpush
