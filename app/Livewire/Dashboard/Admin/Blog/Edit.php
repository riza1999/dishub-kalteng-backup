<?php

namespace App\Livewire\Dashboard\Admin\Blog;

use App\Models\Blog;
use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class Edit extends Component
{
    use WithFileUploads;

    public $blog;
    public $title;
    public $slug;
    public $description;
    public $tags = '';
    public $is_active = true;

    public $existingImages = []; // gambar lama
    public $newImages = [];      // gambar baru
    public $iteration = 0;

    public function mount($encrypted_id)
    {
        $id = decrypt_id($encrypted_id);
        $blog = Blog::findOrFail($id);
        abort_if($blog->user_id !== auth()->id(), 403);

        $this->blog = $blog;
        $this->title = $blog->title;
        $this->slug = $blog->slug;
        $this->description = $blog->description;
        $this->is_active = $blog->is_active;

        // ambil data lama (images & tags)
        $this->existingImages = $blog->images ?? [];
        $this->tags = $blog->tags ? implode(',', $blog->tags) : '';
    }

    protected function rules()
    {
        return [
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'newImages.*' => 'nullable|image|max:1024', // max per file 1 MB
            'tags' => 'nullable|string',
            'is_active' => 'boolean',
        ];
    }

    protected $messages = [
        'title.required' => 'Judul wajib diisi.',
        'description.required' => 'Deskripsi wajib diisi.',
        'newImages.*.image' => 'File harus berupa gambar.',
        'newImages.*.max' => 'Ukuran gambar maksimal 1 MB per file.',
    ];

    public function updatedTitle($value)
    {
        $this->slug = Str::slug($value);
    }

    // hapus gambar lama dari preview
    public function removeExistingImage($index)
    {
        if (isset($this->existingImages[$index])) {
            unset($this->existingImages[$index]);
            $this->existingImages = array_values($this->existingImages);
        }
    }

    // hapus gambar baru sebelum disimpan
    public function removeNewImage($index)
    {
        if (isset($this->newImages[$index])) {
            unset($this->newImages[$index]);
            $this->newImages = array_values($this->newImages);
            $this->iteration++;
        }
    }

    public function update()
    {
        $this->validate();

        // 🚫 Cek total ukuran semua gambar baru (maks 1 MB)
        $totalSize = 0;
        foreach ($this->newImages as $file) {
            $totalSize += $file->getSize();
        }

        if ($totalSize > 1024 * 1024) {
            // Tidak reset supaya preview tetap tampil
            throw ValidationException::withMessages([
                'newImages' => 'Total ukuran semua gambar tidak boleh lebih dari 1 MB.',
            ]);
        }

        // 🚀 Upload gambar baru jika ada
        $storedImages = [];
        foreach ($this->newImages as $file) {
            $storedImages[] = $file->store('blogs', 'public');
        }

        // 🚀 Gabungkan gambar lama + baru
        $finalImages = array_merge($this->existingImages, $storedImages);

        // 🚀 Ubah tags ke array
        $tagsArray = $this->tags
            ? array_map('trim', explode(',', $this->tags))
            : [];

        // 🚀 Update ke database
        $this->blog->update([
            'title' => $this->title,
            'slug' => $this->slug,
            'description' => $this->description,
            'tags' => $tagsArray,
            'images' => $finalImages,
            'is_active' => $this->is_active,
        ]);

        session()->flash('success', 'Berita berhasil diperbarui.');
        return redirect()->route('admin.blog.index');
    }

    public function render()
    {
        return view('livewire.dashboard.admin.blog.edit');
    }
}
