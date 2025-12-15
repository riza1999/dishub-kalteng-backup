<?php

namespace App\Livewire\Dashboard\Blog;

use App\Models\Blog;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Livewire\Component;
use Livewire\WithFileUploads;

class Edit extends Component
{
    use WithFileUploads;

    public $blog;

    public $title;

    public $description;

    public $tags;

    public $order = 0;

    public $newImages = [];

    public $oldImages = [];

    public $iteration = 0;

    // Status
    public $is_active = true;

    public $is_slider = false;

    public $is_pinned = false;

    protected $rules = [
        'title' => ['required', 'string', 'max:255'],
        'description' => ['required', 'string'],
        'tags' => ['nullable', 'string'],
        'order' => ['nullable', 'integer', 'min:0'],
        'newImages' => ['nullable', 'array', 'max:5'],
        'newImages.*' => ['nullable', 'image', 'max:700'],
        'is_active' => ['boolean'],
        'is_slider' => ['boolean'],
        'is_pinned' => ['boolean'],
    ];

    protected $messages = [
        'title.required' => 'Judul Blog Harus Diisi',
        'title.max' => 'Judul Blog Maksimal 255 Karakter',
        'description.required' => 'Deskripsi Blog Harus Diisi',
        'order.integer' => 'Urutan harus berupa angka',
        'newImages.*.image' => 'File harus berupa gambar',
        'newImages.*.max' => 'Ukuran gambar maksimal 700KB',
        'newImages.max' => 'Maksimal 5 gambar boleh diunggah',
    ];

    public function mount($encrypted_id)
    {
        $id = decrypt_id($encrypted_id);
        $blog = Blog::findOrFail($id);
        $this->blog = $blog;
        $this->title = $blog->title;
        $this->description = $blog->description;
        $this->tags = $blog->tags ? implode(',', $blog->tags) : '';
        $this->oldImages = $blog->images ?? [];

        // Status & order
        $this->order = $blog->order ?? 0;
        $this->is_active = $blog->is_active ?? true;
        $this->is_slider = $blog->is_slider ?? false;
        $this->is_pinned = $blog->is_pinned ?? false;
    }

    public function removeImagesUp($index)
    {
        if (isset($this->oldImages[$index])) {
            Storage::disk('public')->delete($this->oldImages[$index]);
            unset($this->oldImages[$index]);
            $this->oldImages = array_values($this->oldImages);
        }
    }

    public function removeImages($index)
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

        // 🚫 Batasi total ukuran upload baru (maks 1MB)
        $totalSize = 0;
        foreach ($this->newImages as $file) {
            $totalSize += $file->getSize(); // byte
        }

        if ($totalSize > 1024 * 1024) { // 1MB = 1024*1024 byte
            throw ValidationException::withMessages([
                'newImages' => 'Total ukuran semua gambar tidak boleh lebih dari 1MB.',
            ]);
        }

        // 🚀 Tags ke array
        $tagsArray = $this->tags
            ? array_map('trim', explode(',', $this->tags))
            : [];

        // 🚀 Simpan gambar baru
        $storedImages = [];
        foreach ($this->newImages as $file) {
            $storedImages[] = $file->store('blogs', 'public');
        }

        // 🚀 Gabungkan gambar lama + baru
        $finalImages = array_merge($this->oldImages, $storedImages);

        // 🚀 Update data (slug otomatis di model)
        $this->blog->update([
            'title' => $this->title,
            'description' => $this->description,
            'tags' => $tagsArray,
            'images' => $finalImages,
            'order' => $this->order ?? 0,
            'is_active' => $this->is_active,
            'is_slider' => $this->is_slider,
            'is_pinned' => $this->is_pinned,
        ]);

        return redirect()
            ->route('superadmin.blog.index')
            ->with('success', 'Blog berhasil diubah');
    }

    public function render()
    {
        return view('livewire.dashboard.blog.edit');
    }
}
