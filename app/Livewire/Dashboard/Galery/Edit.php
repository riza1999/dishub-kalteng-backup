<?php

namespace App\Livewire\Dashboard\Galery;

use App\Models\Gallery;
use App\Models\GalleryImage;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\WithFileUploads;

class Edit extends Component
{
    use WithFileUploads;

    public $gallery;

    public $title;

    public $description;

    public $type = 'image';

    public $is_active = true;

    public $input_type = 'upload';

    public $existingFiles = [];

    public $newFile;

    public $embed_url = '';

    public $totalVideo = 0;

    protected $messages = [
        'title.required' => 'Judul harus diisi.',
        'description.string' => 'Deskripsi tidak valid.',
        'newFile.mimes' => 'Format file tidak sesuai tipe galeri.',
        'newFile.max' => 'Ukuran file terlalu besar.',
        'embed_url.required' => 'Link video harus diisi jika memilih embed.',
        'embed_url.url' => 'Link embed harus berupa URL yang valid.',
    ];

    public function mount($encrypted_id)
    {
        $id = decrypt_id($encrypted_id);
        $this->gallery = Gallery::with('images')->findOrFail($id);

        $this->title = $this->gallery->title;
        $this->description = $this->gallery->description;
        $this->type = $this->gallery->type;
        $this->is_active = $this->gallery->is_active;

        $this->existingFiles = $this->gallery->images->toArray();

        // 🔍 Deteksi otomatis mode input
        $first = collect($this->existingFiles)->first();
        if ($first && $first['embed_url']) {
            $this->input_type = 'embed';
            $this->embed_url = $first['embed_url'];
        } else {
            $this->input_type = 'upload';
        }

        // Hitung total video upload saja (exclude embed)
        $this->totalVideo = GalleryImage::whereHas('gallery', fn ($q) => $q->where('type', 'video'))
            ->whereNotNull('file')
            ->whereNull('embed_url')
            ->count();
    }

    public function rules()
    {
        $fileRules = ['nullable', 'file'];

        if ($this->type === 'image') {
    $fileRules = ['nullable', 'array']; // 👈 tambahkan ini
        } elseif ($this->type === 'video') {
            $fileRules[] = 'mimes:mp4,3gp,mov,avi,wmv,flv,webm,ts';
            $fileRules[] = 'max:10240'; // 10MB per video
        }

        $rules = [
            'title' => ['required', 'string'],
            'description' => ['nullable', 'string'],
            'type' => ['required', 'in:image,video'],
            'is_active' => ['boolean'],
        ];

         if ($this->input_type === 'upload') {
        $rules['newFile'] = $fileRules;

        if ($this->type === 'image') {
            $rules['newFile.*'] = ['file', 'mimes:jpg,jpeg,png,webp', 'max:1024'];
        }

    } else {
        $rules['embed_url'] = ['required', 'url'];
    }

        return $rules;
    }

    public function updatedEmbedUrl($value)
    {
        $this->embed_url = $this->convertToEmbed($value);
    }

    private function convertToEmbed($url)
    {
        if (preg_match('/youtube\.com\/watch\?v=([a-zA-Z0-9_-]+)/', $url, $m)) {
            return "https://www.youtube.com/embed/{$m[1]}";
        }
        if (preg_match('/youtu\.be\/([a-zA-Z0-9_-]+)/', $url, $m)) {
            return "https://www.youtube.com/embed/{$m[1]}";
        }
        if (str_contains($url, 'tiktok.com')) {
            return str_replace('www.tiktok.com', 'www.tiktok.com/embed', $url);
        }
        if (preg_match('/vimeo\.com\/(\d+)/', $url, $m)) {
            return "https://player.vimeo.com/video/{$m[1]}";
        }
        if (preg_match('/instagram\.com\/reel\/([^\/]+)/', $url, $m)) {
            return "https://www.instagram.com/reel/{$m[1]}/embed";
        }
        if (str_contains($url, 'facebook.com')) {
            return 'https://www.facebook.com/plugins/video.php?href='.urlencode($url);
        }

        return $url;
    }

    public function removeExistingFile($id)
    {
        $file = GalleryImage::find($id);
        if ($file) {
            if ($file->file && Storage::disk('public')->exists($file->file)) {
                Storage::disk('public')->delete($file->file);
            }
            $file->delete();
        }

        $this->existingFiles = $this->gallery->fresh()->images->toArray();
        $this->totalVideo = GalleryImage::whereHas('gallery', fn ($q) => $q->where('type', 'video'))
            ->whereNotNull('file')
            ->whereNull('embed_url')
            ->count();
    }

    public function removeNewFile()
    {
        if (is_array($this->newFile)) {
            unset($this->newFile[$index]);
            $this->newFile = array_values($this->newFile);
        } else {
            $this->newFile = null;
        }
    }

    public function update()
{
    $this->validate();

    $totalVideo = GalleryImage::whereHas('gallery', fn ($q) => $q->where('type', 'video'))
        ->whereNotNull('file')
        ->whereNull('embed_url')
        ->count();

    // Jika kuota penuh dan mau upload video baru
    if ($this->type === 'video' && $this->input_type === 'upload' && $this->newFile) {
        $isEmbedToUpload = isset($this->existingFiles[0]['embed_url']);
        if ($totalVideo >= 10 && (! $isEmbedToUpload || empty($this->existingFiles))) {
            session()->flash('error', 'Kuota upload video sudah penuh (maksimal 10 video). Hapus salah satu sebelum menambah baru.');
            return;
        }
    }

    $this->gallery->update([
        'title' => $this->title,
        'description' => $this->description,
        'type' => $this->type,
        'is_active' => $this->is_active,
    ]);

    // CASE: upload file baru
    if ($this->input_type === 'upload' && $this->newFile) {

        // Hapus semua file lama
        foreach ($this->gallery->images as $image) {
            if ($image->file && Storage::disk('public')->exists($image->file)) {
                Storage::disk('public')->delete($image->file);
            }
            $image->delete();
        }

        // Jika IMAGE → multiple upload
        if ($this->type === 'image' && is_array($this->newFile)) {
            foreach ($this->newFile as $file) {
                $path = $file->store('galleries', 'public');
                GalleryImage::create([
                    'gallery_id' => $this->gallery->id,
                    'file' => $path,
                    'order' => 0,
                ]);
            }
        }

        // Jika VIDEO → single upload
        if ($this->type === 'video' && !is_array($this->newFile)) {
            $path = $this->newFile->store('galleries', 'public');
            GalleryImage::create([
                'gallery_id' => $this->gallery->id,
                'file' => $path,
                'order' => 0,
            ]);
        }
    }

    // CASE: ubah ke embed
    if ($this->input_type === 'embed' && !empty($this->embed_url)) {
        foreach ($this->gallery->images as $image) {
            if ($image->file && Storage::disk('public')->exists($image->file)) {
                Storage::disk('public')->delete($image->file);
            }
            $image->delete();
        }

        GalleryImage::create([
            'gallery_id' => $this->gallery->id,
            'file' => 'embed_link',
            'embed_url' => $this->embed_url,
            'order' => 0,
        ]);
    }

    session()->flash('success', 'Galeri berhasil diperbarui.');
    return redirect()->route('superadmin.gallery.index');
}


    public function render()
    {
        return view('livewire.dashboard.galery.edit');
    }
}
