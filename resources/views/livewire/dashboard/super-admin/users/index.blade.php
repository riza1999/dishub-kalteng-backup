@section('title', 'Data Akun Users')
<div>
    <x-card>
        <h1 class="text-2xl text-center mb-4 font-bold hover:text-red-500">Data User</h1>

        <div class="flex flex-col mt-4">
            <div class="-m-1.5 overflow-x-auto">
                <div class="p-1.5 min-w-full inline-block align-middle px-6">
                    <div
                        class="border border-gray-200 dark:border-neutral-700 rounded-lg divide-y divide-gray-200 dark:divide-neutral-700 bg-white dark:bg-neutral-800">

                        {{-- 🔍 Search + ➕ Button --}}
                        <div class="flex items-center justify-between px-4 py-3">
                            {{-- Search --}}
                            <div class="relative max-w-xs w-full">
                                <input type="text" wire:model.live="search" placeholder="Cari user..."
                                    class="block w-full ps-9 pr-3 px-3 py-2 border-gray-200 dark:border-neutral-600 shadow-sm rounded-lg sm:text-sm
                                           focus:border-blue-500 focus:ring-blue-500
                                           bg-white dark:bg-neutral-700 text-gray-900 dark:text-neutral-200">

                                {{-- icon search kiri --}}
                                <div class="absolute inset-y-0 start-0 flex items-center ps-3 pointer-events-none">
                                    <svg class="size-4 text-gray-400 dark:text-neutral-300" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="2">
                                        <circle cx="11" cy="11" r="8" />
                                        <path d="m21 21-4.3-4.3" />
                                    </svg>
                                </div>
                            </div>

                            {{-- Button Tambah User --}}
                            <div class="ms-4 shrink-0">
                                <x-button variant="primary" as="a" href="{{ route('superadmin.users.create') }}"
                                    size="md">
                                    Tambah User
                                </x-button>
                            </div>
                        </div>

                        {{-- 📋 Table --}}
                        <div class="overflow-hidden rounded-lg">
                            <table class="min-w-full border-collapse">
                                <thead>
                                    <tr class="bg-gray-100 dark:bg-neutral-700">
                                        <th
                                            class="px-4 py-3 text-left text-xs font-semibold text-gray-600 dark:text-neutral-200 uppercase">
                                            Nama</th>
                                        <th
                                            class="px-4 py-3 text-left text-xs font-semibold text-gray-600 dark:text-neutral-200 uppercase">
                                            Email</th>
                                        <th
                                            class="px-4 py-3 text-left text-xs font-semibold text-gray-600 dark:text-neutral-200 uppercase">
                                            Role</th>

                                        <th
                                            class="px-4 py-3 text-left text-xs font-semibold text-gray-600 dark:text-neutral-200 uppercase">
                                            Akun Dibuat</th>

                                        <th
                                            class="px-4 py-3 text-left text-xs font-semibold text-gray-600 dark:text-neutral-200 uppercase">
                                            Akun Diubah</th>
                                        <th
                                            class="px-16 py-3 text-right text-xs font-semibold text-gray-600 dark:text-neutral-200 uppercase">
                                            Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php
                                        function highlight($text, $search)
                                        {
                                            if (!$search) {
                                                return e($text);
                                            }

                                            return \Illuminate\Support\Str::of($text)->replaceMatches(
                                                '/(' . preg_quote($search, '/') . ')/i',
                                                fn($match) => '<mark class="bg-yellow-200">' . $match[0] . '</mark>',
                                            );
                                        }
                                    @endphp


                                    @forelse ($users as $user)
                                        <tr wire:key="user-{{ $user->id }}"
                                            class="odd:bg-white even:bg-gray-50 dark:odd:bg-neutral-800 dark:even:bg-neutral-700 hover:bg-gray-100 dark:hover:bg-neutral-600 transition">
                                            <td class="px-4 py-3 text-sm text-gray-800 dark:text-neutral-200">
                                                {!! highlight($user->name, $search) !!}
                                            </td>
                                            <td class="px-4 py-3 text-sm text-gray-800 dark:text-neutral-200">
                                                {!! highlight($user->email, $search) !!}
                                            </td>
                                            <td class="px-4 py-3 text-sm text-gray-800 dark:text-neutral-200">
                                                {!! highlight($user->roles->pluck('name')->implode(', ') ?: '-', $search) !!}
                                            </td>
                                            <td class="px-4 py-3 text-sm text-gray-800 dark:text-neutral-200">
                                                {{ $user->created_at->format('d M Y') }}
                                            </td>
                                            <td class="px-4 py-3 text-sm text-gray-800 dark:text-neutral-200">
                                                {{ $user->updated_at->format('d M Y') }}
                                            </td>
                                            <td class="px-4 py-3 text-sm text-right">
                                                <div class="inline-flex space-x-2">
                                                    <x-button variant="warning" as="a"
                                                        href="{{ route('superadmin.users.edit', encrypt_id($user->id)) }}"
                                                        size="sm">Edit</x-button>
                                                    <x-button variant="danger" size="sm" class="btn-delete"
                                                        data-id="{{ $user->id }}">
                                                        Hapus
                                                    </x-button>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6"
                                                class="px-4 py-6 text-center text-sm text-gray-500 dark:text-neutral-400">
                                                Tidak ada data ditemukan.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            {{-- 📑 Pagination --}}
            <div class="mt-4">
                {{ $users->links('vendor.pagination.custom') }}
            </div>
        </div>
    </x-card>
</div>
