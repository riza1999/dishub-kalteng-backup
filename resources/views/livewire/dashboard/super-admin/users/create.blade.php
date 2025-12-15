@section('title', 'Tambah Data Akun Users')
<div>
    <x-card>
        <div>
            <h1 class="text-2xl text-center mb-4 font-bold hover:text-red-500">Tambah Data User</h1>
        </div>
        <form wire:submit.prevent="store" class="space-y-4">
            <x-input name="name" wire:model="name" placeholder="Masukkan Nama Anda" />
            <x-input name="email" wire:model="email" placeholder="Masukkan Email Anda" />
            <x-input name="password" wire:model="password" type="password" placeholder="Masukkan Password Anda" />
            <x-combobox name="role" wire:model="role" :roles="$roles" />

            <div class="flex space-x-2 justify-end mt-4">
                <x-button variant="outline" as="a" href="{{ route('superadmin.users.index') }}">&larr;
                    Kembali</x-button>
                <x-button variant="success" type="submit">Simpan</x-button>
            </div>
        </form>
    </x-card>
</div>
