@section('title', 'Ubah Galeri Foto/Video')
<div>
    <x-card>
        <h1 class="text-2xl font-bold mb-6 text-center text-gray-800 dark:text-white">
            Edit Galeri
        </h1>

        {{-- Global Notification --}}
        @if (session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-2 rounded-lg mb-4">
                {{ session('error') }}
            </div>
        @endif
        @if (session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-2 rounded-lg mb-4">
                {{ session('success') }}
            </div>
        @endif

        <form wire:submit.prevent="update" class="space-y-5">

            {{-- Judul --}}
            <x-input wire:model="title" name="title" placeholder="Masukkan judul galeri" />
            @error('title')
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror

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
            </div>

            {{-- Jenis Input (Video only) --}}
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

            {{-- File Lama --}}
            <div>
                <label class="block mb-2 text-sm font-medium">File Saat Ini</label>

                @if (!empty($existingFiles))
                    <div class="flex flex-wrap gap-3 mt-3">
                        @foreach ($existingFiles as $file)
                            @php $ext = pathinfo($file['file'] ?? '', PATHINFO_EXTENSION); @endphp

                            <div class="rounded-lg overflow-hidden shadow bg-black"
                                style="width: 320px; aspect-ratio: 16/9;">
                                @if ($file['embed_url'])
                                    <iframe src="{{ $file['embed_url'] }}" class="w-full h-full border-0"></iframe>

                                @elseif (in_array($ext, ['jpg','jpeg','png','webp']))
                                    <img src="{{ asset('storage/' . $file['file']) }}"
                                        class="object-contain w-full h-full bg-black">

                                @elseif (in_array($ext, ['mp4','mov','webm','avi']))
                                    <video controls preload="metadata" playsinline class="w-full h-full">
                                        <source src="{{ asset('storage/' . $file['file']) }}" type="video/{{ $ext }}">
                                    </video>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-gray-500 text-sm">Belum ada file di galeri ini.</p>
                @endif
            </div>

            {{-- Upload atau Embed Baru --}}
            <div>
                {{-- Upload File --}}
                @if ($input_type === 'upload' || $type === 'image')
                    <div wire:key="upload-mode">
                        <label class="block mb-2 text-sm font-medium">Upload File Baru</label>

                        <p class="text-xs text-gray-500 mb-2">
                            @if ($type === 'image')
                                Maksimal 5 foto, total 1MB
                            @else
                                Upload 1 video per kali (≤10MB).
                                Kuota:
                                <span class="{{ $totalVideo >= 10 ? 'text-red-600' : 'text-green-600' }}">
                                    {{ $totalVideo }}/10 video aktif
                                </span>
                            @endif
                        </p>

                        <input type="file" wire:model="newFile"
                            @if ($type === 'video')
                                accept="video/mp4,video/3gp,video/mov,video/avi,video/wmv,video/flv,video/webm,video/ts"
                                @if ($totalVideo >= 10) disabled @endif
                            @else multiple accept="image/png,image/jpeg,image/jpg,image/webp"
                            @endif
                            class="block w-full text-sm border border-gray-300 rounded-lg cursor-pointer
                            dark:bg-neutral-800 dark:border-neutral-700">

                        <div wire:loading wire:target="newFile" class="text-blue-600 text-sm mt-2">Mengunggah...</div>
                        @error('newFile')<p class="text-red-500 text-sm">{{ $message }}</p>@enderror
                        @error('newFile.*')<p class="text-red-500 text-sm">{{ $message }}</p>@enderror

                        {{-- Preview Upload Baru --}}
                        @if ($newFile)
                            <div class="flex flex-wrap gap-3 mt-3">
                                @if (is_array($newFile))
                                    @foreach ($newFile as $index => $file)
                                        @php $mime = $file->getMimeType(); @endphp
                                        <div class="relative group">
                                            <div class="rounded-lg overflow-hidden shadow bg-black"
                                                style="width: 320px; aspect-ratio: 16/9;">
                                                <img src="{{ $file->temporaryUrl() }}"
                                                    class="w-full h-full object-contain bg-black">
                                            </div>

                                            <button type="button" wire:click="removeNewFile({{ $index }})"
                                                class="absolute top-1 right-1 bg-red-600 text-white rounded-full
                                                w-6 h-6 flex items-center justify-center text-xs opacity-0
                                                group-hover:opacity-100 transition">×</button>
                                        </div>
                                    @endforeach
                                @else
                                    @php $mime = $newFile->getMimeType(); @endphp
                                    <div class="relative group">
                                        <div class="rounded-lg overflow-hidden shadow bg-black"
                                            style="width: 320px; aspect-ratio: 16/9;">
                                            @if (str_starts_with($mime, 'video/'))
                                                <video controls preload="metadata" playsinline
                                                    class="w-full h-full object-contain bg-black">
                                                    <source src="{{ $newFile->temporaryUrl() }}" type="{{ $mime }}">
                                                </video>
                                            @endif
                                        </div>

                                        <button type="button" wire:click="removeNewFile"
                                            class="absolute top-1 right-1 bg-red-600 text-white rounded-full
                                            w-6 h-6 flex items-center justify-center text-xs opacity-0
                                            group-hover:opacity-100 transition">×</button>
                                    </div>
                                @endif
                            </div>
                        @endif
                    </div>
                @endif

                {{-- Embed Video --}}
                @if ($type === 'video' && $input_type === 'embed')
                    <div wire:key="embed-mode">
                        <label class="block mb-2 text-sm font-medium">Link Embed</label>

                        <x-input wire:model.live="embed_url" name="embed_url"
                            placeholder="Tempelkan link video (YouTube, TikTok, Vimeo, dll)" />

                        @error('embed_url')<p class="text-red-500 text-sm">{{ $message }}</p>@enderror

                        @if ($embed_url)
                            <div class="mt-3 flex justify-start">
                                <div class="rounded-lg overflow-hidden shadow"
                                    style="width: 280px; height: 160px;">
                                    <iframe src="{{ $embed_url }}" class="w-full h-full border-0"
                                        allowfullscreen></iframe>
                                </div>
                            </div>
                        @endif
                    </div>
                @endif
            </div>

            <div class="flex justify-end gap-2">
                <x-button variant="outline" as="a" href="{{ route('superadmin.gallery.index') }}">
                    &larr; Kembali
                </x-button>
                <x-button variant="success" type="submit" wire:loading.attr="disabled">
                    Update
                </x-button>
            </div>

        </form>
    </x-card>
</div>
