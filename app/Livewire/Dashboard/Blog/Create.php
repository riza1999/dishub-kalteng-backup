<?php

namespace App\Livewire\Dashboard\Blog;

use App\Models\Blog;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Livewire\Component;
use Livewire\WithFileUploads;

class Create extends Component
{
    use WithFileUploads;

    public $title;

    public $description;

    public $tags;

    public $images = [];

    public $iteration = 0;

    public $order = 0;

    public $is_active = true;

    public $is_slider = false;

    public $is_pinned = false;

    protected $rules = [
        'title' => ['required', 'string', 'max:255'],
        'description' => ['required', 'string'],
        'tags' => ['nullable', 'string'],
        'order' => ['nullable', 'integer', 'min:0'],
        'images' => ['nullable', 'array', 'max:5'],
        'images.*' => ['nullable', 'image', 'max:700'],
        'is_active' => ['boolean'],
        'is_slider' => ['boolean'],
        'is_pinned' => ['boolean'],
    ];

    protected $messages = [
        'title.required' => 'Judul harus diisi',
        'title.max' => 'Judul tidak boleh lebih dari 255 karakter',
        'description.required' => 'Isi Konten harus diisi',
        'images.*.image' => 'File harus berupa gambar',
        'images.*.max' => 'Ukuran gambar maksimal 700KB',
        'images.max' => 'Maksimal 5 gambar boleh diunggah',
    ];

    // hapus gambar dari array preview
    public function removeImage($index)
    {
        if (isset($this->images[$index])) {
            unset($this->images[$index]);
            $this->images = array_values($this->images);
            $this->iteration++;
        }
    }

    public function store()
    {
        // validasi biasa dulu
        $this->validate();

        // 🚫 Cek total ukuran file (maks 1 MB)
        $totalSize = 0;
        foreach ($this->images as $file) {
            $totalSize += $file->getSize(); // byte
        }

        if ($totalSize > 1024 * 1024) { // lebih dari 1MB
            throw ValidationException::withMessages([
                'images' => 'Total ukuran semua gambar tidak boleh lebih dari 1MB.',
            ]);
        }

        // 🚀 ubah tags ke array
        $tagsArray = $this->tags
            ? array_map('trim', explode(',', $this->tags))
            : [];

        // 🚀 simpan gambar
        $storedImages = [];
        foreach ($this->images as $file) {
            $storedImages[] = $file->store('blogs', 'public');
        }

        // 🚀 simpan ke database
        Blog::create([
            'user_id' => Auth::id(),
            'title' => $this->title,
            'description' => $this->description,
            'tags' => $tagsArray,
            'images' => $storedImages,
            'is_active' => $this->is_active,
            'is_slider' => $this->is_slider,
            'is_pinned' => $this->is_pinned,
            'order' => $this->order ?? 0,
        ]);

        session()->flash('success', 'Blog berhasil ditambahkan');

        return redirect()->route('superadmin.blog.index');
    }

    public function render()
    {
        return view('livewire.dashboard.blog.create');
    }
}
