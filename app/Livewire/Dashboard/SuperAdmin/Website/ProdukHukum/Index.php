<?php

namespace App\Livewire\Dashboard\SuperAdmin\Website\ProdukHukum;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\ProdukHukum;
use Illuminate\Support\Facades\Storage;
class Index extends Component
{
    use WithPagination;

    protected $paginationTheme = 'tailwind';

    public function delete($id)
    {
        $item = ProdukHukum::findOrFail($id);
        Storage::disk('public')->delete($item->file_pdf);
        $item->delete();
// 🧠 Ambil halaman aktif dengan cara aman (Livewire 3)
        $currentPage = $this->getPage();

        // Hitung ulang total data setelah delete
        $totalAfterDelete = ProdukHukum::where('judul', 'like', '%'.$this->search.'%')
            ->orWhere('bentuk_peraturan', 'like', '%'.$this->search.'%')
            ->count();

        $perPage = 5; // ⚙️ sesuaikan dengan paginate(6)
        $lastPage = (int) ceil($totalAfterDelete / $perPage);

        // Jika halaman sekarang > halaman terakhir → pindah mundur
        if ($currentPage > $lastPage && $lastPage > 0) {
            $this->previousPage();
        }

        $this->dispatch('toast', type: 'success', message: 'Produk hukum dihapus');
    }

    public function render()
    {
        return view('livewire.dashboard.super-admin.website.produk-hukum.index', [
            'items' => ProdukHukum::latest()->paginate(5),
        ]);
    }
}
