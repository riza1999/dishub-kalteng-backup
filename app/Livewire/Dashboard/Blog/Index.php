<?php

namespace App\Livewire\Dashboard\Blog;

use App\Models\Blog;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    protected $paginationTheme = 'tailwind';
    public $search = '';

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function delete($id)
    {
        $blog = Blog::find($id);

        if (!$blog) {
            $this->dispatch('toast', [
                'type' => 'error',
                'message' => 'Blog tidak ditemukan.',
            ]);
            return;
        }

        // 🔥 Hapus file gambar juga kalau ada
        if ($blog->images) {
            foreach ($blog->images as $img) {
                if (Storage::disk('public')->exists($img)) {
                    Storage::disk('public')->delete($img);
                }
            }
        }

        $blog->delete();

        // 🧠 Logika pagination aman
        $currentPage = $this->getPage();
        $totalAfterDelete = Blog::when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('title', 'like', '%' . $this->search . '%')
                      ->orWhere('description', 'like', '%' . $this->search . '%')
                      ->orWhereJsonContains('tags', $this->search);
                });
            })
            ->count();

        $perPage = 5; // ⚙️ Sesuaikan dengan paginate(5)
        $lastPage = (int) ceil($totalAfterDelete / $perPage);

        // Jika halaman sekarang > halaman terakhir, pindah ke halaman sebelumnya
        if ($currentPage > $lastPage && $lastPage > 0) {
            $this->previousPage();
        }

        $this->dispatch('toast', [
            'type' => 'success',
            'message' => 'Blog berhasil dihapus.',
        ]);
    }

    public function render()
    {
        $blogs = Blog::query()
            ->with('user')
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('title', 'like', '%' . $this->search . '%')
                      ->orWhere('description', 'like', '%' . $this->search . '%')
                      ->orWhereJsonContains('tags', $this->search);
                });
            })
            ->orderByDesc('is_pinned') // tampilkan yang dipin dulu
            ->orderBy('order', 'asc')  // lalu berdasarkan urutan manual
            ->latest()                 // kemudian berdasarkan tanggal
            ->paginate(5);

        return view('livewire.dashboard.blog.index', compact('blogs'));
    }
}
