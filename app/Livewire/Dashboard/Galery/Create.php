<?php

namespace App\Livewire\Dashboard\Galery;

use App\Models\Gallery;
use App\Models\GalleryImage;
use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Str;

class Create extends Component
{
    use WithFileUploads;

    public $title;
    public $description;
    public $type = 'image';
    public $is_active = true;
    public $input_type = 'upload';
    public $files = [];
    public $embed_url = '';

    // 🔢 Kuota total video global
    public $totalVideoCount = 0;

    protected $messages = [
        'title.required' => 'Judul harus diisi.',
        'type.required' => 'Tipe galeri wajib dipilih.',
        'files.max' => 'Maksimal 10 file.',
        'files.*.mimes' => 'Format file tidak sesuai tipe galeri.',
        'files.*.max' => 'Ukuran file terlalu besar.',
        'embed_url.required' => 'Link video harus diisi jika memilih embed.',
        'embed_url.url' => 'Link embed harus berupa URL yang valid.',
    ];

    // 🚀 Dijalankan pertama kali
    public function mount()
    {
        $this->checkVideoQuota();
    }

    // 🔁 Hitung ulang kuota video setiap upload baru
    public function updatedFiles()
    {
        $this->checkVideoQuota();
    }

    // 🔁 Hitung ulang kuota video setiap kali ada perubahan
    public function checkVideoQuota()
    {
        $this->totalVideoCount = GalleryImage::whereHas('gallery', function ($q) {
            $q->where('type', 'video');
        })
        ->where(function ($query) {
            $query->whereNull('embed_url')
                  ->orWhere('embed_url', '=', '')
                  ->whereNotNull('file')
                  ->where('file', 'not like', '%embed_link%');
        })
        ->count();
    }

    // 🧹 Hapus file dari preview
    public function removeFile($index)
    {
        if (isset($this->files[$index])) {
            array_splice($this->files, $index, 1);
        }
        $this->checkVideoQuota();
    }

    // 🔄 Auto ubah URL embed
    public function updatedEmbedUrl($value)
    {
        $this->embed_url = $this->convertToEmbed($value);
    }

    private function convertToEmbed($url)
    {
        // YouTube
        if (preg_match('/youtube\.com\/watch\?v=([a-zA-Z0-9_-]+)/', $url, $matches)) {
            return "https://www.youtube.com/embed/" . $matches[1];
        }
        if (preg_match('/youtu\.be\/([a-zA-Z0-9_-]+)/', $url, $matches)) {
            return "https://www.youtube.com/embed/" . $matches[1];
        }

        // TikTok
        if (str_contains($url, 'tiktok.com')) {
            return str_replace('www.tiktok.com', 'www.tiktok.com/embed', $url);
        }

        // Vimeo
        if (preg_match('/vimeo\.com\/(\d+)/', $url, $matches)) {
            return "https://player.vimeo.com/video/" . $matches[1];
        }

        // Instagram Reels
        if (preg_match('/instagram\.com\/reel\/([^\/]+)/', $url, $matches)) {
            return "https://www.instagram.com/reel/{$matches[1]}/embed";
        }

        // Facebook
        if (str_contains($url, 'facebook.com')) {
            return "https://www.facebook.com/plugins/video.php?href=" . urlencode($url);
        }

        return $url;
    }

    // 🧩 Aturan Validasi Dinamis
    public function rules()
    {
        $filesRules = ['nullable', 'file'];

        if ($this->type === 'image') {
            $filesRules[] = 'mimes:jpg,jpeg,png,webp';
            $filesRules[] = 'max:1024'; // 1MB per gambar
        } elseif ($this->type === 'video') {
            $filesRules[] = 'mimes:mp4,3gp,mov,avi,wmv,flv,webm,ts';
            $filesRules[] = 'max:10240'; // 10MB per video
        }

        $rules = [
            'title' => ['required', 'string'],
            'description' => ['nullable', 'string'],
            'type' => ['required', 'in:image,video'],
            'is_active' => ['boolean'],
        ];

        if ($this->input_type === 'upload') {
            $rules['files'] = ['nullable', 'array'];
            $rules['files.*'] = $filesRules;
        } else {
            $rules['embed_url'] = ['required', 'url'];
        }

        return $rules;
    }

    // 💾 Simpan data
    public function store()
    {
        $this->validate();

        // 🚫 Cegah upload kalau kuota penuh
        if ($this->type === 'video' && $this->input_type === 'upload' && $this->totalVideoCount >= 10) {
            $this->addError('files', 'Kuota upload video sudah penuh (maksimal 10 video). Hapus salah satu untuk menambah baru.');
            return;
        }

        // Slug unik
        $slug = Str::slug($this->title);
        $originalSlug = $slug;
        $counter = 1;
        while (Gallery::where('slug', $slug)->exists()) {
            $slug = "{$originalSlug}-{$counter}";
            $counter++;
        }

        // Simpan galeri utama
        $gallery = Gallery::create([
            'title' => $this->title,
            'slug' => $slug,
            'description' => $this->description,
            'type' => $this->type,
            'is_active' => $this->is_active,
        ]);

        // Upload file lokal
        if ($this->input_type === 'upload' && !empty($this->files)) {
            foreach ($this->files as $index => $file) {
                $path = $file->store('galleries', 'public');
                GalleryImage::create([
                    'gallery_id' => $gallery->id,
                    'file' => $path,
                    'order' => $index,
                ]);
            }
        }

        // Simpan link embed
        if ($this->input_type === 'embed' && !empty($this->embed_url)) {
            GalleryImage::create([
                'gallery_id' => $gallery->id,
                'file' => 'embed_link',
                'embed_url' => $this->embed_url,
                'order' => 0,
            ]);
        }

        session()->flash('success', 'Galeri berhasil ditambahkan.');
        return redirect()->route('superadmin.gallery.index');
    }

    public function render()
    {
        return view('livewire.dashboard.galery.create');
    }
}
