<div class="p-6 space-y-6">
    <h1 class="text-2xl font-bold mb-4">📊 Log & Kontrol Blokir IP</h1>

    @if (session()->has('success'))
        <div class="bg-green-600 text-white p-3 rounded">{{ session('success') }}</div>
    @endif

    <div class="grid sm:grid-cols-3 gap-3">
        <input wire:model="ip" type="text" placeholder="Masukkan IP" class="p-2 rounded bg-neutral-800 text-white">
        <input wire:model="duration" type="number" min="1" placeholder="Durasi (menit)" class="p-2 rounded bg-neutral-800 text-white">
        <input wire:model="note" type="text" placeholder="Keterangan (opsional)" class="p-2 rounded bg-neutral-800 text-white">
    </div>

    <button wire:click="manualBlock" class="bg-blue-600 hover:bg-blue-700 px-4 py-2 rounded text-white mt-3">
        Blokir Manual
    </button>

    <table class="w-full text-sm mt-8 border border-neutral-700 rounded-lg overflow-hidden">
        <thead class="bg-neutral-800 text-gray-300">
            <tr>
                <th class="px-3 py-2 text-left">IP</th>
                <th class="px-3 py-2">Status</th>
                <th class="px-3 py-2">Tipe</th>
                <th class="px-3 py-2">Catatan</th>
                <th class="px-3 py-2 text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="bg-neutral-900 divide-y divide-neutral-800 text-gray-400">
            @forelse ($logs as $log)
                <tr>
                    <td class="px-3 py-2">{{ $log->ip }}</td>
                    <td class="px-3 py-2">
                        @if ($log->blocked_until && $log->blocked_until->isFuture())
                            <span class="text-red-400">Diblokir s.d {{ $log->blocked_until->format('H:i:s') }}</span>
                        @else
                            <span class="text-green-400">Aktif</span>
                        @endif
                    </td>
                    <td class="px-3 py-2">{{ strtoupper($log->type ?? '-') }}</td>
                    <td class="px-3 py-2">{{ $log->note ?? '-' }}</td>
                    <td class="px-3 py-2 text-right space-x-2">
                        @if ($log->blocked_until && $log->blocked_until->isFuture())
                            <button wire:click="unblock({{ $log->id }})" class="bg-red-600 hover:bg-red-700 px-3 py-1 rounded text-white">
                                Buka Blokir
                            </button>
                        @else
                            <button wire:click="manualBlock({{ $log->ip }})" class="bg-blue-600 hover:bg-blue-700 px-3 py-1 rounded text-white">
                                Blokir Lagi
                            </button>
                        @endif
                        <button wire:click="delete({{ $log->id }})" class="bg-neutral-700 hover:bg-neutral-800 px-3 py-1 rounded text-white">
                            Hapus
                        </button>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center py-4 text-gray-500">Belum ada data log</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
