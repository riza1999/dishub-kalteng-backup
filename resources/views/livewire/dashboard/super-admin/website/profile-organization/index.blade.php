@section('title', 'Profil Organisasi')

<div>
    <x-card>
        <h1 class="text-2xl font-bold text-center mb-6">Pengaturan Sambutan dan Visi Misi</h1>

        {{-- NOTIF --}}
        @if (session()->has('success'))
            <div class="p-2 mb-4 text-sm text-green-700 bg-green-100 rounded">
                {{ session('success') }}
            </div>
        @endif

        {{-- ================= SAMBUTAN ================= --}}
        <div class="mb-6">
            <div class="flex items-center justify-between mb-3">
                <h2 class="text-lg font-semibold">Sambutan Kepala Dinas</h2>
                <div class="text-sm text-gray-500">
                    Tampilkan:
                    <input type="checkbox" wire:model.defer="sambutan.is_active" class="ml-2 h-4 w-4">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

                {{-- FOTO --}}
                <div class="col-span-1">
                    <label class="block text-sm font-medium mb-2">Foto Kepala Dinas</label>

                    <div class="photo-box bg-white dark:bg-neutral-800 rounded-lg p-3 border">
                        @if ($newSambutanImage)
                            <img src="{{ $newSambutanImage->temporaryUrl() }}"
                                class="w-full h-64 object-contain rounded mb-3">

                            <div class="flex gap-2">
                                <button type="button" wire:click="$set('newSambutanImage', null)"
                                    class="btn-light px-3 py-2 rounded">Batal</button>

                                <button type="button" wire:click="removeSambutanImage"
                                    class="px-3 py-2 bg-red-600 text-white rounded">Hapus</button>
                            </div>
                        @elseif ($sambutan['image'])
                            <img src="{{ asset('storage/' . $sambutan['image']) }}"
                                class="w-full h-64 object-contain rounded mb-3">

                            <button type="button" wire:click="removeSambutanImage"
                                class="px-3 py-2 bg-red-600 text-white rounded">
                                Hapus
                            </button>
                        @else
                            <div
                                class="w-full h-64 flex items-center justify-center dark:bg-neutral-800 bg-gray-100 rounded mb-3 text-gray-400">
                                Belum ada foto
                            </div>
                        @endif

                        <input type="file" wire:model="newSambutanImage" accept="image/*" class="mt-2">
                        @error('newSambutanImage')
                            <div class="text-sm text-red-600">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                {{-- ================= QUILL ================= --}}
                <div class="col-span-2">

                    {{-- Nama Kadis --}}
                    <label class="block text-sm font-medium mb-2">Nama Kepala Dinas</label>

                    <input type="text" wire:model.defer="sambutan.title"
                        class="w-full px-3 py-2 border rounded mb-3 @error('sambutan.title')
                        border-red-600
                    @enderror"
                        placeholder="Nama Kepala Dinas">

                    @error('sambutan.title')
                        <div class="text-sm text-red-600 mb-2">{{ $message }}</div>
                    @enderror

                    {{-- QUILL --}}
                    <label class="block text-sm font-medium mb-2">Kata Sambutan</label>

                    <div wire:ignore>
                        <div id="quill_sambutan" class="border rounded bg-white min-h-[200px]" style="height: 250px;">
                        </div>
                    </div>

                    {{-- Hidden input sinkron Livewire --}}
                    <input type="hidden" id="sambutan_hidden" wire:model="sambutan.description">

                    @error('sambutan.description')
                        <div class="text-sm text-red-600">{{ $message }}</div>
                    @enderror

                    <div class="flex justify-end mt-4">
                        <button wire:click="saveSambutan" class="px-5 py-2 bg-blue-600 text-white rounded">
                            Simpan Sambutan
                        </button>
                    </div>
                </div>

            </div>
        </div>

        {{-- ================= VISI ================= --}}
        <div class="mb-6">
            <div class="flex items-center justify-between mb-3">
                <h2 class="text-lg font-semibold">Visi</h2>
                <div class="text-sm text-gray-500">
                    Tampilkan:
                    <input type="checkbox" wire:model.defer="vision.is_active" class="ml-2 h-4 w-4">
                </div>
            </div>

            <div class="bg-white dark:bg-neutral-800 p-4 border rounded">
                <textarea wire:model.defer="vision.description" rows="5" class="w-full px-3 py-2 border rounded"
                    placeholder="Tulis visi organisasi..."></textarea>

                <div class="flex justify-end mt-3">
                    <button wire:click="saveVision" class="px-5 py-2 bg-blue-600 text-white rounded">
                        Simpan Visi
                    </button>
                </div>
            </div>
        </div>

        {{-- ================= MISI ================= --}}
        <div class="mb-6">
            <div class="flex items-center justify-between mb-3">
                <h2 class="text-lg font-semibold">Misi</h2>

                <div class="flex items-center gap-3">
                    <span class="text-sm text-gray-500">Tambah / Urutkan misi</span>
                    <button wire:click="addMission" class="px-3 py-1 bg-green-600 text-white rounded">
                        + Tambah
                    </button>
                </div>
            </div>

            <div class="bg-white dark:bg-neutral-800 rounded-lg p-3 border">
                <p class="text-xs text-gray-500 mb-3">Seret ikon ☰ untuk mengubah urutan.</p>

                <ul id="missions-list" class="space-y-2 p-0 m-0" style="list-style:none;">
                    @foreach ($this->getSortedMissionsProperty() as $m)
                        @php($key = $m['id'])
                        <li wire:key="mission-{{ $key }}" data-id="{{ $key }}"
                            class="flex items-start gap-3 p-3 border rounded">

                            <div class="cursor-move handle px-2 text-gray-400">☰</div>

                            <div class="flex-1">
                                <textarea wire:model.defer="missions.{{ $key }}.description" rows="2"
                                    class="w-full px-2 py-2 border rounded" placeholder="Tulis misi..."></textarea>

                                <div class="flex items-center justify-between mt-2">
                                    <div class="text-xs text-gray-500">Order: {{ $m['order'] }}</div>

                                    <div class="flex items-center gap-2">
                                        <label class="text-xs text-gray-600">
                                            Tampil
                                            <input type="checkbox"
                                                wire:model.defer="missions.{{ $key }}.is_active"
                                                class="ml-1 h-4 w-4">
                                        </label>

                                        <button wire:click="deleteMission('{{ $key }}')"
                                            class="text-sm text-red-600 ml-3">
                                            Hapus
                                        </button>
                                    </div>
                                </div>

                            </div>

                        </li>
                    @endforeach
                </ul>

                <div class="flex justify-end mt-4">
                    <button wire:click="saveMissions" class="px-5 py-2 bg-blue-600 text-white rounded">
                        Simpan Misi
                    </button>
                </div>
            </div>
        </div>

    </x-card>
</div>
@push('styles')
    <style>
        /* ========================= */
        /* DARK MODE FOTO CONTAINER  */
        /* ========================= */
        html.dark .photo-box {
            background: #111827 !important;
            /* bg-gray-900 */
            border-color: #374151 !important;
            /* gray-700 */
        }

        html.dark .photo-box img {
            background: #1f2937 !important;
            /* gray-800 */
        }

        /* ========================= */
        /* DARK MODE BUTTONS         */
        /* ========================= */

        html.dark .btn-light {
            background: #374151 !important;
            /* gray-700 */
            color: #e5e7eb !important;
            /* gray-200 */
            border: 1px solid #4b5563 !important;
        }

        html.dark .btn-light:hover {
            background: #4b5563 !important;
        }

        html.dark .btn-danger {
            background: #b91c1c !important;
            /* red-700 */
            color: white !important;
        }

        html.dark .btn-danger:hover {
            background: #dc2626 !important;
            /* red-600 */
        }

        /* ========================= */
        /* DARK MODE INPUT FILE      */
        /* ========================= */

        html.dark input[type="file"] {
            background: #1f2937 !important;
            /* gray-800 */
            color: #e5e7eb !important;
            border: 1px solid #374151 !important;
            padding: 6px;
            border-radius: 6px;
        }

        html.dark input[type="file"]::file-selector-button {
            background: #374151 !important;
            color: #e5e7eb !important;
            border: none;
            padding: 6px 12px;
            border-radius: 6px;
        }

        html.dark input[type="file"]::file-selector-button:hover {
            background: #4b5563 !important;
        }

        /* placeholder text */
        html.dark .photo-placeholder {
            color: #6b7280 !important;
            /* gray-500 */
        }

        /* DARK MODE OVERRIDE UNTUK QUILL */
        html.dark .ql-toolbar {
            background: #1f2937 !important;
            /* bg-gray-800 */
            border-color: #374151 !important;
            /* border-gray-700 */
            color: #e5e7eb !important;
            /* text-gray-200 */
        }

        html.dark .ql-toolbar button svg {
            filter: invert(80%);
        }

        html.dark .ql-container {
            background: #111827 !important;
            /* bg-gray-900 */
            color: #f3f4f6 !important;
            /* text-gray-100 */
            border-color: #374151 !important;
        }

        html.dark .ql-editor {
            color: #f3f4f6 !important;
            /* text-gray-100 */
        }

        html.dark .ql-editor.ql-blank::before {
            color: #9ca3af !important;
            /* placeholder gray-400 */
        }
    </style>
@endpush

{{-- QUILL + SORTABLE --}}
<script>
    document.addEventListener("DOMContentLoaded", function() {

        console.log("INIT QUILL…");

        let quill = new Quill("#quill_sambutan", {
            theme: "snow",
            placeholder: "Tulis kata sambutan...",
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

        // Set nilai awal
        quill.root.innerHTML = @json($sambutan['description']);

        // Sinkron ke Livewire
        quill.on("text-change", function() {
            let html = quill.root.innerHTML;
            let input = document.getElementById("sambutan_hidden");
            input.value = html;
            input.dispatchEvent(new Event("input"));
        });

        // SORTABLE MISI
        let el = document.getElementById("missions-list");
        if (el) {
            Sortable.create(el, {
                handle: ".handle",
                animation: 150,
                onEnd: () => {
                    const order = [...el.children].map(li => li.dataset.id);
                    Livewire.dispatch("updateMissionOrder", {
                        ordered: order
                    });
                }
            });
        }

    });
</script>
@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>

    <script>
        document.addEventListener('livewire:load', () => {

            let sortable = null;

            function initSortable() {
                const el = document.getElementById('missions-list');
                if (!el) return;

                // Destroy old instance
                if (sortable) {
                    sortable.destroy();
                }

                // Create new sortable
                sortable = Sortable.create(el, {
                    animation: 150,
                    handle: '.handle',
                    ghostClass: 'opacity-40',
                    onEnd: function(evt) {
                        const ordered = Array.from(el.children).map(li => li.dataset.id);

                        // SEND TO LIVEWIRE
                        Livewire.dispatch('updateMissionOrder', {
                            ordered
                        });
                    }
                });
            }

            // Init awal
            initSortable();

            // Reinit setiap Livewire merefresh DOM
            Livewire.hook('morph.updated', () => {
                initSortable();
            });

        });
    </script>
@endpush
