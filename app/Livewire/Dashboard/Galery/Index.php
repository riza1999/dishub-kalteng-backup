<?php

namespace App\Livewire\Dashboard\Galery;

use App\Models\Gallery;
use Illuminate\Support\Facades\Log;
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
        Log::info('✅ Tombol Hapus berhasil dipanggil');

        $gallery = Gallery::find($id);

        if (! $gallery) {
            $this->dispatch('toast', [
                'type' => 'error',
                'message' => 'Gallery tidak ditemukan.',
            ]);

            return;
        }

        $gallery->delete();

        // 🧠 Ambil halaman aktif dengan cara aman (Livewire 3)
        $currentPage = $this->getPage();

        // Hitung ulang total data setelah delete
        $totalAfterDelete = Gallery::where('title', 'like', '%'.$this->search.'%')
            ->orWhere('description', 'like', '%'.$this->search.'%')
            ->count();

        $perPage = 5; // ⚙️ sesuaikan dengan paginate(6)
        $lastPage = (int) ceil($totalAfterDelete / $perPage);

        // Jika halaman sekarang > halaman terakhir → pindah mundur
        if ($currentPage > $lastPage && $lastPage > 0) {
            $this->previousPage();
        }

        $this->dispatch('toast', [
            'type' => 'success',
            'message' => 'Gallery berhasil dihapus.',
        ]);
    }


    public function render()
    {
        $galleries = Gallery::where('title', 'like', '%'.$this->search.'%')
            ->orWhere('description', 'like', '%'.$this->search.'%')
            ->paginate(5);

        return view('livewire.dashboard.galery.index', compact('galleries'));
    }
}
