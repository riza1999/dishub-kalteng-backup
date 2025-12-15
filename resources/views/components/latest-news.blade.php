<div>
    <div class="bg-white dark:bg-neutral-800 shadow rounded-lg p-4">
        {{-- <h3 class="font-semibold text-gray-900 dark:text-white mb-3">Berita Terbaru</h3> --}}
        <ul class="space-y-4">
            @foreach ($blogs as $latest)
                <li class="flex items-start gap-3">
                    {{-- Gambar --}}
                    @if ($latest->images && count($latest->images) > 0)
                        <img src="{{ asset('storage/' . $latest->images[0]) }}"
                            class="h-14 w-20 object-cover rounded border">
                    @else
                        <div class="h-14 w-20 bg-gray-200 dark:bg-neutral-700 rounded"></div>
                    @endif

                    {{-- Info --}}
                    <div class="flex-1">
                        {{-- Tanggal --}}
                        <div class="flex items-center text-xs text-gray-500 dark:text-gray-400 mb-1">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 mr-1 text-gray-400" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            {{ $latest->created_at->format('d M, Y') }}
                        </div>

                        {{-- Judul --}}
                        <a href="{{ route('blog.show', $latest->slug) }}"
                            class="text-sm font-medium leading-tight text-gray-800 dark:text-gray-200 hover:text-blue-600">
                            {{ Str::limit($latest->title, 80) }}
                        </a>
                    </div>
                </li>
            @endforeach
        </ul>
    </div>

</div>
