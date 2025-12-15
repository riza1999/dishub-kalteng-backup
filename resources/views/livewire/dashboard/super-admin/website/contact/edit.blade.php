@section('title', 'Informasi Kontak')
<div>
    <x-card>
        <h1 class="text-2xl text-center mb-6 font-bold text-gray-800 dark:text-neutral-100">
            Edit Informasi Kontak
        </h1>

        @if (session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        <form wire:submit.prevent="update" class="space-y-5">
            {{-- Alamat --}}
            <div>

                <span class="text-xs text-gray-500 block mb-1">Masukkan Alamat Lengkap Instansi</span>
                <x-textarea id="address" name="address" wire:model="address" placeholder="Masukkan alamat lengkap" />
            </div>

            {{-- Map Links Kalo Ada Saja --}}
            <div>

                <span class="text-xs text-gray-500 block mb-1">Masukkan Link Google Map Jika Diperlukan (Opsional)</span>
                <x-textarea id="map" name="map" wire:model="map" placeholder="Masukkan Map Link dari GMap (Opsional)" />

            </div>

            {{-- Telepon --}}
            <div>

                <span class="text-xs text-gray-500 block mb-1">Masukkan Nomor Telepon Instansi Misal (0536) 123456</span>
                <x-input id="phone" name="phone" wire:model="phone" placeholder="Masukkan Nomor Telepon Misal [(0536) 322123]" />

            </div>

            {{-- Email --}}
            <div>

                <span class="text-xs text-gray-500 block mb-1">Masukkan Email Resmi Instansi (Misal dishub@kalteng.go.id)</span>
                <x-input type="email" id="email" name="email" wire:model="email" placeholder="dishub@kalteng.go.id" />

            </div>

            {{-- Hari Operasional --}}
            <div>

                <span class="text-xs text-gray-500 block mb-1">Masukkan Hari Operasional Instansi Misal (Senin - Jumat)</span>
                <x-input id="open_days" name="open_days" wire:model="open_days" placeholder="Masukkan Hari Operasional Misal Senin - Jumat" />

            </div>

            {{-- Jam Operasional --}}
            <div>

                <span class="text-xs text-gray-500 block mb-1">Masukkan Jam Operasional Instansi Misal (08:00 - 17:00)</span>
                <x-input id="open_hours" name="open_hours" wire:model="open_hours" placeholder="Masukkan Jam Operasional Misal (08:00 - 17:00)" />

            </div>

            {{-- Masukkan Web Instansi --}}
            <div>

                <span class="text-xs text-gray-500 block mb-1">Masukkan Web Instansi Misal (dishub.kalteng.go.id)</span>
                <x-input id="web" name="web" wire:model="web" placeholder="Masukkan Web Instansi Misal (dishub.kalteng.go.id)" />

            </div>

            {{-- Status Aktif --}}
            <div class="flex items-center gap-2">
                <input type="checkbox" id="is_active" wire:model="is_active"
                    class="h-4 w-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                <label for="is_active" class="text-sm text-gray-700 dark:text-neutral-300">Aktif</label>
                <span class="text-xs text-gray-500 block">(Centang Ini Jika Ingin Perubahan Ditampilkan Pada Halaman Public Jika Tidak. Maka Tampilan Data Akan Balik Ke Data Awal)</span>
            </div>

            {{-- Tombol --}}
            <div class="flex justify-end">
                <x-button type="submit" wire:loading.attr="disabled">
                    <span wire:loading.remove wire:target="update">💾 Simpan Perubahan</span>
                    <span wire:loading wire:target="update">⏳ Menyimpan...</span>
                </x-button>
            </div>
        </form>
    </x-card>
</div>
