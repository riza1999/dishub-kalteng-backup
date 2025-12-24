<div>
    @section('title', 'Maklumat Pelayanan')

    <x-card>
        <h1 class="text-xl font-bold mb-6">
            Maklumat Pelayanan
        </h1>

        <form wire:submit.prevent="save" class="space-y-4">

            {{-- JUDUL --}}
            <div>
                <label class="text-sm font-medium">Judul</label>
                <x-input wire:model.defer="judul" placeholder="Maklumat Pelayanan" />
                @error('judul')
                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- ================= WYSIWYG MAKULAT ================= --}}
            <div wire:ignore>
                <label class="text-sm font-medium mb-2 block">Isi Maklumat</label>

                <div id="maklumat_quill"
                     style="height: 220px;"
                     class="bg-white dark:bg-neutral-800 border rounded-lg">
                </div>
            </div>

            {{-- hidden sync --}}
            <input type="hidden" id="maklumat_isi" wire:model.defer="isi">

            @error('isi')
                <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
            @enderror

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
let quill_maklumat;

function initMaklumatQuill() {
    const el = document.querySelector("#maklumat_quill");
    if (!el || quill_maklumat) return;

    console.log("INIT MAKLUMAT QUILL…");

    quill_maklumat = new Quill("#maklumat_quill", {
        theme: "snow",
        placeholder: "Dengan ini kami menyatakan sanggup menyelenggarakan pelayanan...",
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
    quill_maklumat.root.innerHTML = @json($isi ?? '');

    // sync ke Livewire
    quill_maklumat.on("text-change", () => {
        const input = document.getElementById("maklumat_isi");
        input.value = quill_maklumat.root.innerHTML;
        input.dispatchEvent(new Event("input"));
    });
}

// init pertama
document.addEventListener("DOMContentLoaded", initMaklumatQuill);

// init ulang untuk Livewire navigate
document.addEventListener("livewire:navigated", () => {
    setTimeout(() => initMaklumatQuill(), 50);
});
</script>
@endpush
