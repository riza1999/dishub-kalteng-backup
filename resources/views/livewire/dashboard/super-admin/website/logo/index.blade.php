@section('title', 'Pengaturan Logo & Icon')
<div>
    <x-card>
        <h1 class="text-2xl text-center mb-6 font-bold hover:text-red-500">Pengaturan Logo & Icon</h1>

        {{-- Notifikasi sukses --}}
        @if (session()->has('success'))
            <div class="p-2 mb-4 text-sm text-green-700 bg-green-100 rounded-lg">
                {{ session('success') }}
            </div>
        @endif

        <form wire:submit.prevent="updateLogos" class="space-y-8">

            {{-- Logo Utama --}}
            <div>
                <label for="logoMainFile" class="block text-sm font-medium mb-2">
                    Logo Utama (120x120)
                    <p class="text-xs text-gray-400">Format File Image : png, jpeg, jpg | Maksimal 2MB</p>
                </label>
                <div class="flex items-center gap-4">
                    {{-- Logo lama --}}
                    @if ($logoMain)
                        <img src="{{ asset('storage/'.$logoMain) }}" class="h-30 w-30 rounded border object-contain bg-white p-1">
                    @else
                        <span class="text-gray-400 text-sm">Belum ada</span>
                    @endif

                    {{-- Preview baru --}}
                    @if ($logoMainFile)
                        <div class="relative inline-block">
                            <img src="{{ $logoMainFile->temporaryUrl() }}" class="h-30 w-30 rounded border object-contain bg-white p-1">
                            <button type="button" wire:click="$set('logoMainFile', null)"
                                class="absolute top-0 right-0 -mt-1 -mr-1 bg-red-600 text-white rounded-full w-5 h-5 flex items-center justify-center text-xs hover:bg-red-700 shadow">
                                ✕
                            </button>
                        </div>
                    @endif
                </div>
                <x-input type="file" id="logoMainFile" wire:model="logoMainFile" class="mt-2" />

            </div>

            {{-- Logo Kecil --}}
            <div>
                <label for="logoSmallFile" class="block text-sm font-medium mb-2">
                    Logo Kecil (Navbar/Sidebar)
                    <p class="text-xs text-gray-400">Format File Image : png, jpeg, jpg | Maksimal 2MB</p>
                </label>
                <div class="flex items-center gap-4">
                    @if ($logoSmall)
                        <img src="{{ asset('storage/'.$logoSmall) }}" class="h-20 w-20 rounded border object-contain bg-white p-1">
                    @else
                        <span class="text-gray-400 text-sm">Belum ada</span>
                    @endif

                    @if ($logoSmallFile)
                        <div class="relative inline-block">
                            <img src="{{ $logoSmallFile->temporaryUrl() }}" class="h-20 w-20 rounded border object-contain bg-white p-1">
                            <button type="button" wire:click="$set('logoSmallFile', null)"
                                class="absolute top-0 right-0 -mt-1 -mr-1 bg-red-600 text-white rounded-full w-5 h-5 flex items-center justify-center text-xs hover:bg-red-700 shadow">
                                ✕
                            </button>
                        </div>
                    @endif
                </div>
                <x-input type="file" id="logoSmallFile" wire:model="logoSmallFile" class="mt-2" />
            </div>

            {{-- Favicon --}}
            <div>
                <label for="faviconFile" class="block text-sm font-medium mb-2">
                    Favicon (32x32 / 48x48)
                    <p class="text-xs text-gray-400">Format File Image : png, jpeg, jpg | Maksimal 2MB</p>
                </label>
                <div class="flex items-center gap-4">
                    @if ($favicon)
                        <img src="{{ asset('storage/'.$favicon) }}" class="h-8 w-8 border object-contain bg-white p-1">
                    @else
                        <span class="text-gray-400 text-sm">Belum ada</span>
                    @endif

                    @if ($faviconFile)
                        <div class="relative inline-block">
                            <img src="{{ $faviconFile->temporaryUrl() }}" class="h-8 w-8 border object-contain bg-white p-1">
                            <button type="button" wire:click="$set('faviconFile', null)"
                                class="absolute top-0 right-0 -mt-1 -mr-1 bg-red-600 text-white rounded-full w-4 h-4 flex items-center justify-center text-xs hover:bg-red-700 shadow">
                                ✕
                            </button>
                        </div>
                    @endif
                </div>
                <x-input type="file" id="faviconFile" wire:model="faviconFile" class="mt-2" accept=".png,.ico" />

            </div>

            {{-- Tombol Simpan --}}
            <div class="flex justify-end">
                <x-button variant="success" type="submit" wire:loading.attr="disabled">
                    <span wire:loading.remove wire:target="updateLogos">Simpan Perubahan</span>
                    <span wire:loading wire:target="updateLogos">Menyimpan...</span>
                </x-button>
            </div>
        </form>
    </x-card>
</div>
