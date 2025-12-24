<div>
    @section('title', 'Standar Pelayanan')

    <x-card>
        <h1 class="text-xl font-bold mb-6">
            Standar Pelayanan
        </h1>

        <form wire:submit.prevent="save" class="space-y-6">

            {{-- JUDUL --}}
            <div>
                <label class="text-sm font-medium">Judul (opsional)</label>
                <x-input wire:model.defer="judul"
                         placeholder="Contoh: Standar Pelayanan Dishub" />
            </div>

            {{-- ================= WYSIWYG KONTEN ================= --}}
            <div wire:ignore>
                <label class="text-sm font-medium mb-2 block">
                    Isi Standar Pelayanan
                </label>

                <div id="standar_quill"
                     style="height: 240px;"
                     class="bg-white dark:bg-neutral-800 border rounded-lg">
                </div>
            </div>

            {{-- hidden sync --}}
            <input type="hidden" id="standar_konten" wire:model.defer="konten">

            @error('konten')
                <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
            @enderror

            {{-- FILE PDF --}}
            <div wire:key="file-{{ $fileKey }}">
                <label class="text-sm font-medium">File PDF (opsional)</label>

                @if($standar?->file_pdf)
                    <p class="text-xs mb-2">
                        File saat ini:
                        <a href="{{ asset('storage/'.$standar->file_pdf) }}"
                           target="_blank"
                           class="text-indigo-600 underline">
                            Lihat PDF
                        </a>
                    </p>
                @endif

                <input type="file"
                       wire:model="file_pdf"
                       accept="application/pdf"
                       class="w-full rounded-lg border px-4 py-3 text-sm">

                @error('file_pdf')
                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                @enderror

                <div wire:loading wire:target="file_pdf"
                     class="text-xs text-blue-600 mt-1">
                    Mengunggah file...
                </div>
            </div>

            <div class="flex justify-end">
                <x-button type="submit">
                    Simpan
                </x-button>
            </div>

        </form>
    </x-card>
</div>
@push('scripts')
<script>
let quill_standar;

function initStandarQuill() {
    const el = document.querySelector("#standar_quill");
    if (!el || quill_standar) return;

    console.log("INIT STANDAR QUILL…");

    quill_standar = new Quill("#standar_quill", {
        theme: "snow",
        placeholder: "Isi standar pelayanan...",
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

    // set value awal dari database
    quill_standar.root.innerHTML = @json($konten ?? '');

    // sync ke Livewire
    quill_standar.on("text-change", () => {
        const input = document.getElementById("standar_konten");
        input.value = quill_standar.root.innerHTML;
        input.dispatchEvent(new Event("input"));
    });
}

document.addEventListener("DOMContentLoaded", initStandarQuill);
document.addEventListener("livewire:navigated", () => {
    setTimeout(() => initStandarQuill(), 50);
});
</script>
@endpush
