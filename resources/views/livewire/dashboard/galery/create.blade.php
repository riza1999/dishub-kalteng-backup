@section('title', 'Tambah Galeri Foto/Video')
<div>
    <x-card>
        <h1 class="text-2xl font-bold mb-6 text-center text-gray-800 dark:text-white">
            Tambah Galeri
        </h1>

        <form wire:submit.prevent="store" class="space-y-5">

            {{-- Judul --}}
            <x-input wire:model="title" name="title" placeholder="Masukkan judul galeri" />

            {{-- Deskripsi --}}
            <x-textarea wire:model="description" name="description" placeholder="Tuliskan deskripsi (opsional)" />
            @error('description')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror

            {{-- Jenis Galeri --}}
            <div>
                <label class="block mb-2 text-sm font-medium">Tipe Galeri</label>
                <select wire:model.live="type"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2
                    dark:bg-neutral-800 dark:border-neutral-700">
                    <option value="image">Gambar</option>
                    <option value="video">Video</option>
                </select>
                @error('type')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- 🟢 Jenis Input (hanya muncul jika Video) --}}
            @if ($type === 'video')
                <div class="transition-all duration-200 ease-in-out">
                    <label class="block mb-2 text-sm font-medium">Jenis Input</label>
                    <div class="flex gap-4">
                        <label class="flex items-center gap-2">
                            <input type="radio" name="input_type" value="upload" wire:model.live="input_type"
                                class="text-blue-600 border-gray-300 focus:ring-blue-500">
                            Upload File
                        </label>

                        <label class="flex items-center gap-2">
                            <input type="radio" name="input_type" value="embed" wire:model.live="input_type"
                                class="text-blue-600 border-gray-300 focus:ring-blue-500">
                            Link Embed
                        </label>
                    </div>
                    <p class="text-xs text-gray-400 mt-1">Mode aktif: {{ $input_type }}</p>
                </div>
            @endif

            {{-- Status --}}
            <div class="flex items-center gap-2">
                <input type="checkbox" wire:model="is_active"
                    class="h-4 w-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                <label class="text-sm">Tampilkan di Website</label>
            </div>

            {{-- 🟣 Input Upload / Embed --}}
            <div>
                {{-- Untuk Upload File (image/video) --}}
                @if ($input_type === 'upload' || $type === 'image')
                    <div wire:key="upload-mode">
                        <label class="block mb-2 text-sm font-medium">Upload File</label>

                        {{-- ⚠️ Info aturan upload --}}
                        <p class="text-xs text-gray-500 mb-2">
                            @if ($type === 'image')
                                Maksimal <strong>5 foto</strong> dan total ukuran <strong>≤ 1 MB</strong>.
                            @elseif ($type === 'video')
                                Upload <strong>1 video per kali</strong> dengan ukuran maksimal
                                <strong>10 MB</strong>.<br>
                                Batas total <strong>10 video</strong> untuk semua galeri.
                            @endif
                        </p>

                        {{-- Upload Input --}}
                        <input type="file" wire:model="files"
                            @if ($type === 'video') {{-- tidak multiple dan disable jika sudah 10 video total --}}
                                accept="video/mp4,video/3gp,video/mov,video/avi,video/wmv,video/flv,video/webm,video/ts"
                                @if ($totalVideoCount >= 10) disabled @endif
                        @else multiple accept="image/png,image/jpeg,image/jpg,image/webp" @endif
                        class="block w-full text-sm border border-gray-300 rounded-lg cursor-pointer
                            bg-white dark:bg-neutral-800 dark:border-neutral-700
                            disabled:opacity-60 disabled:cursor-not-allowed">

                        {{-- Jika kuota video penuh --}}
                        @if ($type === 'video' && $totalVideoCount >= 10)
                            <p class="text-red-500 text-sm mt-2">
                                Kuota upload video sudah penuh (maksimal 10 video). Hapus salah satu untuk menambah
                                baru.
                            </p>
                        @endif

                        {{-- Loading Indicator --}}
                        <div wire:loading wire:target="files" class="text-blue-600 text-sm mt-2">Mengunggah...</div>

                        {{-- Error --}}
                        @error('files')
                            <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                        @enderror
                        @error('files.*')
                            <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                        @enderror

                        {{-- Preview --}}
                        @if ($files)
                            <div class="flex flex-wrap gap-3 mt-3">
                                @foreach ($files as $index => $file)
                                    <div class="relative group">
                                        @php $mime = $file->getMimeType(); @endphp
                                        @if (str_starts_with($mime, 'image/'))
                                            <div class="rounded-lg overflow-hidden shadow bg-black"
                                                style="width: 320px; aspect-ratio: 16/9;">
                                                <img src="{{ $file->temporaryUrl() }}"
                                                    class="w-full h-full object-contain bg-black">
                                            </div>
                                        @elseif (str_starts_with($mime, 'video/'))
                                            <div class="rounded-lg overflow-hidden shadow bg-black"
                                                style="width: 320px; aspect-ratio: 16/9;">
                                                <video controls preload="metadata" playsinline
                                                    class="w-full h-full object-contain bg-black">
                                                    <source src="{{ $file->temporaryUrl() }}"
                                                        type="{{ $mime }}">
                                                </video>
                                            </div>
                                        @endif
                                        <button type="button" wire:click="removeFile({{ $index }})"
                                            class="absolute top-1 right-1 bg-red-600 text-white rounded-full
                                            w-6 h-6 flex items-center justify-center text-xs opacity-0
                                            group-hover:opacity-100 transition hover:bg-red-700">×</button>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                @endif

                {{-- Untuk Link Embed --}}
                @if ($type === 'video' && $input_type === 'embed')
                    <div wire:key="embed-mode">
                        <label class="block mb-2 text-sm font-medium">Link Embed</label>
                        <x-input wire:model.live="embed_url" name="embed_url"
                            placeholder="Tempelkan link video (YouTube, TikTok, Vimeo, dll)" />

                        <p class="text-xs text-gray-500 dark:text-neutral-400 mt-1">
                            Cukup tempel link biasa (contoh:
                            <span class="italic">https://www.youtube.com/watch?v=abc123</span>),
                            sistem akan otomatis mengubahnya menjadi link embed.
                        </p>

                        @error('embed_url')
                            <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                        @enderror

                        {{-- Preview Embed --}}
                        @if ($embed_url)
                            <div class="mt-3 flex justify-start">
                                <div class="rounded-lg overflow-hidden shadow"
                                    style="width: 280px; height: 160px; background: #000;">
                                    <iframe src="{{ $embed_url }}" style="width:100%; height:100%; border:0;"
                                        allowfullscreen>
                                    </iframe>
                                </div>
                            </div>
                        @endif
                    </div>
                @endif
            </div>

            {{-- Tombol --}}
            <div class="flex justify-end gap-2">
                <x-button variant="outline" as="a" href="{{ route('superadmin.gallery.index') }}">
                    &larr; Kembali
                </x-button>
                <x-button variant="success" type="submit" wire:loading.attr="disabled">
                    Simpan
                </x-button>
            </div>
        </form>
    </x-card>
</div>
