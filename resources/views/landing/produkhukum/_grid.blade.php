@if ($items->count())
<div class="grid sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
    @foreach ($items as $item)
        @php $status = $item->statusBadge(); @endphp

        <a href="{{ route('produk.hukum.detail', $item->slug) }}"
           class="group block rounded-2xl overflow-hidden
                  bg-white dark:bg-neutral-800
                  shadow hover:shadow-2xl transition-all
                  transform hover:-translate-y-2">

            <div class="p-4 border-b dark:border-neutral-700">
                <span class="inline-block text-xs font-semibold px-2 py-1 rounded
                    @if($status['color'] === 'green') bg-green-100 text-green-700
                    @elseif($status['color'] === 'yellow') bg-yellow-100 text-yellow-700
                    @elseif($status['color'] === 'red') bg-red-100 text-red-700
                    @else bg-gray-100 text-gray-700 @endif">
                    {{ $status['label'] }}
                </span>
            </div>

            <div class="p-4 space-y-3">
                <h3 class="font-semibold text-sm md:text-base line-clamp-3 text-gray-800 dark:text-white">
                    {{ $item->judul }}
                </h3>

                <div class="text-xs text-gray-500 dark:text-neutral-400 space-y-1">
                    <div>Nomor: {{ $item->nomor_peraturan ?? '-' }}</div>
                    <div>Tahun: {{ $item->tahun_terbit ?? '-' }}</div>
                    <div>Bentuk: {{ strtoupper($item->bentuk_peraturan) }}</div>
                </div>
            </div>

            <div class="px-4 pb-4 text-xs text-indigo-600 dark:text-indigo-300 font-semibold">
                Lihat Detail →
            </div>
        </a>
    @endforeach
</div>

<div class="mt-12">
    {!! $items->links('vendor.pagination.tailwind') !!}
</div>
@else
<div class="text-center py-20 text-gray-500">
    Tidak ada produk hukum ditemukan.
</div>
@endif
