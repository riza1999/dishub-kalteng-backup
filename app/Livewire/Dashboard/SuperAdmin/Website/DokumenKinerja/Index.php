<?php

namespace App\Livewire\Dashboard\SuperAdmin\Website\DokumenKinerja;

use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithFileUploads;
use App\Models\DokumenKinerja;
use Illuminate\Support\Facades\Storage;

class Index extends Component
{
    use WithPagination, WithFileUploads;

    protected $paginationTheme = 'tailwind';

    public $search = '';

    // FORM
    public $judul;
    public $tahun;
    public $jenis;
    public $file_pdf;
    public $is_active = true;

public int $fileKey = 0;
    /**
     * Reset pagination saat search berubah
     */
    public function updatingSearch()
    {
        $this->resetPage();
    }

     protected function resetForm()
{
    $this->reset([
        'judul',
        'tahun',
        'jenis',
        'is_active',
    ]);

    // reset file upload HARUS manual
    $this->file_pdf = null;
     $this->fileKey++;
    // reset validasi error
    $this->resetErrorBag();
}
    /**
     * Validasi
     */
    protected function rules()
    {
        return [

            'judul' => [
            'required',
            'string',
            'max:255',
            'unique:dokumen_kinerja,judul',
        ],
            'tahun'    => 'required|digits:4',
            'jenis'    => 'required|string|max:100',
            'file_pdf' => 'required|file|mimes:pdf|max:3072', // 3MB
            'is_active'=> 'boolean',
        ];
    }

    protected function messages(){
        return [
            'judul.required' => ' Masukan Judul atau tentang Kinerja',
            'judul.unique' => ' Judul Sudah Ada',
            'judul.max' => ' Maksimal 255 Huruf',
            'tahun.required' => ' masukan Tahun Kinerja',
            'tahun.digits' => ' Masukkan Tahun Yang sesuai Misal 2024',
            'jenis.max' => 'Jenis Dokumen Kinerja (optional)',
            'file_pdf.required' => 'Masukkan Berkas Kinerja',
            'file_pdf.mimes' => 'File Harus Berupa PDF',
            'file_pdf.max' => 'Maksimal File berukuran 3MB',
        ];
    }

    /**
     * Simpan data (CREATE)
     */
    public function save()
    {
        $this->validate();

        $path = $this->file_pdf->store('dokumen-kinerja', 'public');

        DokumenKinerja::create([
            'judul'     => $this->judul,
            'tahun'     => $this->tahun,
            'jenis'     => $this->jenis,
            'file_pdf'  => $path,
            'is_active' => $this->is_active,
        ]);

        $this->resetForm();

        $this->dispatch('toast', [
            'type' => 'success',
            'message' => 'Data Kinerja Berhasil Ditambahkan.',
        ]);
    }

    /**
     * Hapus data
     */
    public function delete($id)
    {
        $dokumen = DokumenKinerja::findOrFail($id);

        if ($dokumen->file_pdf) {
            Storage::disk('public')->delete($dokumen->file_pdf);
        }

        $dokumen->delete();
// 🧠 Ambil halaman aktif dengan cara aman (Livewire 3)
        $currentPage = $this->getPage();

        // Hitung ulang total data setelah delete
        $totalAfterDelete = DokumenKinerja::where('judul', 'like', '%'.$this->search.'%')
            ->orWhere('jenis', 'like', '%'.$this->search.'%')
            ->count();

        $perPage = 5; // ⚙️ sesuaikan dengan paginate(6)
        $lastPage = (int) ceil($totalAfterDelete / $perPage);

        // Jika halaman sekarang > halaman terakhir → pindah mundur
        if ($currentPage > $lastPage && $lastPage > 0) {
            $this->previousPage();
        }

       $this->dispatch('toast', [
            'type' => 'success',
            'message' => 'Data Kinerja Berhasil Dihapus.',
        ]);
    }


    public function render()
    {
        return view(
            'livewire.dashboard.super-admin.website.dokumen-kinerja.index',
            [
                'items' => DokumenKinerja::query()
                    ->where('judul', 'like', "%{$this->search}%")
                    ->orderByDesc('tahun')
                    ->paginate(5),
            ]
        );
    }
}
