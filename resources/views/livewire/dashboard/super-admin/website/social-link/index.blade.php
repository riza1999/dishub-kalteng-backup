@push('styles')
    <style>
        /* --- MOBILE COMPACT MODE --- */
        @media (max-width: 640px) {

            /* Card item jadi compact & rapi */
            #social-list li {
                flex-direction: column;
                align-items: flex-start;
                padding: 12px 14px;
                gap: 10px;
            }

            /* Handle + Icon ditata horizontal */
            #social-list li .handle {
                font-size: 18px;
                padding: 0 4px;
                margin-right: 8px;
            }

            #social-list li>.handle,
            #social-list li>div.w-10 {
                display: flex;
                flex-direction: row;
                align-items: center;
                gap: 12px;
            }

            /* Group atas: drag + icon + name */
            #social-list li>.flex-1 {
                width: 100%;
            }

            /* Grid menjadi layout simple */
            #social-list li .grid {
                grid-template-columns: 1fr !important;
                gap: 8px;
                width: 100%;
            }

            /* Name & order */
            #social-list li .col-span-3 {
                width: 100%;
            }

            /* Input link */
            #social-list li input[type="text"] {
                width: 100%;
                font-size: 14px;
                padding: 10px;
            }

            /* Checkbox + Default/Hapus jadi sebaris */
            #social-list li .col-span-1,
            #social-list li .col-span-2 {
                display: flex;
                align-items: center;
                gap: 10px;
                width: 100%;
            }

            #social-list li .col-span-2 {
                justify-content: flex-start !important;
                text-align: left !important;
            }

            /* Checkbox lebih kecil */
            #social-list li input[type="checkbox"] {
                width: 18px;
                height: 18px;
            }

        }
    </style>
@endpush


@section('title', 'Pengaturan Media Sosial')

<div wire:ignore.self>
    <x-card>
        <div class="flex items-center justify-between mb-4">
            <h1 class="text-2xl font-bold">Pengaturan Media Sosial</h1>
        </div>

        <p class="text-sm text-gray-500 mb-4">Seret (drag) ikon ☰ untuk mengubah urutan, urutan otomatis tersimpan.</p>

        {{-- CONTAINER SORTABLE --}}
        <ul id="social-list" class="space-y-3 p-0 m-0" style="list-style:none;">
            @foreach ($links as $id => $item)
                <li wire:key="social-{{ $id }}" data-id="{{ $id }}"
                    class="bg-white dark:bg-neutral-800 rounded-lg shadow p-4 flex items-center gap-4 border">

                    <div class="cursor-move px-2 text-gray-400 handle">☰</div>

                    <div
                        class="w-10 h-10 flex items-center justify-center rounded bg-gray-100 dark:bg-neutral-700 border">
                        {!! \App\Models\SocialLink::find($id)->display_icon !!}
                    </div>

                    <div class="flex-1 min-w-0 w-full">
                        <div class="grid grid-cols-12 items-center gap-4 w-full">

                            {{-- Name + Order --}}
                            <div class="col-span-3">
                                <div class="font-semibold text-gray-900 dark:text-white">{{ $item['name'] }}</div>
                                <div class="text-xs text-gray-500">Urutan: {{ $item['order'] }}</div>
                            </div>

                            {{-- Input Link --}}
                            <div class="col-span-6">
                                <input type="text" wire:model.live="links.{{ $id }}.url"
                                    class="w-full px-3 py-2 border rounded-lg text-sm" placeholder="https://...">
                            </div>

                            {{-- Active Checkbox --}}
                            <div class="col-span-1 flex justify-center">
                                <input type="checkbox" wire:model.live="links.{{ $id }}.is_active"
                                    @if (!$item['url']) disabled @endif class="h-5 w-5">
                            </div>

                            {{-- Action Default / Hapus --}}
                            <div class="col-span-2 text-right">
                                @if (!in_array($item['name'], $defaultNames))
                                    <button wire:click="deleteCustom({{ $id }})"
                                        class="text-red-600 hover:text-red-800">
                                        Hapus
                                    </button>
                                @else
                                    <span class="text-gray-500">Default</span>
                                @endif
                            </div>

                        </div>
                    </div>
                </li>
            @endforeach

            {{-- Custom rows (unsaved) --}}
            @foreach ($customLinks as $ck => $c)
                <li wire:key="custom-{{ $ck }}" data-id="{{ $ck }}"
                    class="bg-white dark:bg-neutral-800 rounded-lg shadow p-4 flex items-center gap-4 border">

                    <div class="cursor-move px-2 text-gray-400 handle">☰</div>

                    <div
                        class="w-10 h-10 flex items-center justify-center rounded bg-gray-100 dark:bg-neutral-700 border">
                        <svg class="w-5 h-5 text-gray-600" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 2a10 10 0 100 20 10 10 0 000-20zM11 7h2v6h-2V7zm0 8h2v2h-2v-2z" />
                        </svg>
                    </div>

                    <div class="flex-1 min-w-0 w-full">
                        <div class="grid grid-cols-12 items-center gap-4 w-full">

                            <input type="text" wire:model.live="customLinks.{{ $ck }}.name"
                                placeholder="Nama" class="col-span-3 px-2 py-2 border rounded-lg">

                            <input type="text" wire:model.live="customLinks.{{ $ck }}.url"
                                placeholder="https://..." class="col-span-7 px-3 py-2 border rounded-lg">

                            <div class="col-span-2 text-center">
                                <input type="checkbox" wire:model.live="customLinks.{{ $ck }}.is_active"
                                    @if (!$c['url']) disabled @endif class="h-5 w-5">
                            </div>

                        </div>
                    </div>

                </li>
            @endforeach
        </ul>
        <div class="flex gap-2 mt-3">
            <button wire:click="addCustom" class="px-3 py-1 rounded bg-green-600 text-white">+ Tambah</button>
            <button wire:click="saveCustom" class="px-3 py-1 rounded bg-blue-600 text-white">Simpan Custom</button>
        </div>
    </x-card>
</div>

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const list = document.getElementById('social-list');
            if (!list) return;

            const findLivewireId = () => {
                const el = list.closest('[wire\\:id], [wire\\:component]');
                return el ? (el.getAttribute('wire:id') || el.getAttribute('wire:component')) : null;
            }

            let componentId = findLivewireId();

            const sortable = Sortable.create(list, {
                animation: 160,
                handle: '.handle',
                ghostClass: 'opacity-40',
                onEnd: function() {
                    const ordered = Array.from(list.querySelectorAll('li')).map(li => li.dataset.id);

                    if (componentId && window.Livewire && Livewire.find(componentId)) {
                        Livewire.find(componentId).call('updateOrder', ordered);
                    } else {
                        console.error('Livewire component ID not found — cannot save order');
                    }
                }
            });

            document.addEventListener('livewire:update', () => {
                componentId = findLivewireId();
            });
        });
    </script>
@endpush
