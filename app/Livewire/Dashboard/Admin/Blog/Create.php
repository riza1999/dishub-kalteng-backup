<?php

namespace App\Livewire\Dashboard\Admin\Blog;

use App\Models\Blog;
use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class Create extends Component
{
    use WithFileUploads;

    public $title, $slug, $description, $images = [], $tags = '';
    public $is_active = true;
    public $iteration = 0;

    protected $rules = [
        'title' => 'required|string|max:255',
        'description' => 'required|string',
        'images.*' => 'image|max:1024',
        'tags' => 'nullable|string',
        'is_active' => 'boolean',
    ];

    protected $messages = [
        'title.required' => 'Judul wajib diisi.',
        'description.required' => 'Deskripsi/Cerita wajib diisi.',
        'images.*.image' => 'Format gambar harus jpg, jpeg, png, atau gif.',
        'images.*.max' => 'Setiap gambar maksimal 1 MB.',
    ];

    public function updatedTitle($value)
    {
        $this->slug = Str::slug($value);
    }

    public function store()
    {
        $this->validate();

        // 🚫 Batasi total ukuran semua file (maks 1 MB)
        $totalSize = 0;
        foreach ($this->images as $file) {
            $totalSize += $file->getSize();
        }

        if ($totalSize > 1024 * 1024) {
            throw ValidationException::withMessages([
                'images' => 'Total ukuran semua gambar tidak boleh lebih dari 1 MB.',
            ]);
        }

        // 🚀 Simpan gambar
        $imagePaths = [];
        if (!empty($this->images)) {
            foreach ($this->images as $image) {
                $imagePaths[] = $image->store('blogs', 'public');
            }
        }

        // 🚀 Proses tag
        $tagsArray = $this->tags
            ? array_map('trim', explode(',', $this->tags))
            : [];

        // 🚀 Simpan ke database
        Blog::create([
            'user_id' => auth()->id(),
            'title' => $this->title,
            'slug' => $this->slug,
            'description' => $this->description,
            'images' => $imagePaths,
            'tags' => $tagsArray,
            'is_active' => $this->is_active,
        ]);

        // 🚀 Reset form
        $this->reset(['title', 'slug', 'description', 'images', 'tags', 'is_active']);
        $this->iteration++;

        session()->flash('success', 'Berita berhasil ditambahkan.');
        return redirect()->route('admin.blog.index');
    }

    public function removeImage($index)
    {
        if (isset($this->images[$index])) {
            array_splice($this->images, $index, 1);
            $this->iteration++;
        }
    }

    public function render()
    {
        return view('livewire.dashboard.admin.blog.create');
    }
}
