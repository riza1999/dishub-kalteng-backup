<?php

namespace App\Livewire\Dashboard\SuperAdmin\Website\DokumenPrestasi;

use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithFileUploads;
use App\Models\DokumenPrestasi;
use Illuminate\Support\Facades\Storage;
class Index extends Component
{

     use WithPagination, WithFileUploads;

    protected $paginationTheme = 'tailwind';

    public $search = '';

    // FORM
    public $judul;
    public $tahun;
    public $tingkat;
    public $file_pdf;
    public $is_active = true;

    public int $fileKey = 0;

    public function updatingSearch()
    {
        $this->resetPage();
    }

    protected function rules()
    {
        return [
            'judul' => 'required|string|max:255|unique:dokumen_prestasi,judul',
            'tahun' => 'required|digits:4',
            'tingkat' => 'nullable|string|max:100',
            'file_pdf' => [
    'required',
    'file',
    'mimes:pdf,jpg,jpeg,png,webp',
    'mimetypes:application/pdf,image/jpeg,image/png,image/webp',
    'max:3072',
],

        ];
    }

    protected function messages()
    {
        return [
            'judul.required' => 'Judul prestasi wajib diisi',
            'judul.unique'   => 'Judul prestasi sudah ada',
            'judul.max'   => 'Judul Maksimal 255 Huruf',
            'tahun.required' => 'Tahun wajib diisi',
            'tahun.digits'   => 'Tahun harus 4 digit',
            'file_pdf.required' => 'File prestasi wajib diunggah',
            'file_pdf.mimes' => 'File harus berupa PDF atau gambar (JPG, PNG, WEBP)',
            'file_pdf.mimetypes' => 'Tipe file tidak didukung',
            'file_pdf.max'   => 'Ukuran maksimal 3MB',
        ];
    }

    protected function resetForm()
    {
        $this->reset([
            'judul',
            'tahun',
            'tingkat',
            'is_active',
        ]);

        $this->file_pdf = null;
        $this->fileKey++;
        $this->resetErrorBag();
    }

    public function save()
    {
        $this->validate();

        $path = $this->file_pdf->store('dokumen-prestasi', 'public');

        DokumenPrestasi::create([
            'judul' => $this->judul,
            'tahun' => $this->tahun,
            'tingkat' => $this->tingkat,
            'file_pdf' => $path,
            'is_active' => $this->is_active,
        ]);

        $this->resetForm();

        $this->dispatch('toast', [
            'type' => 'success',
            'message' => 'Dokumen prestasi berhasil ditambahkan',
        ]);
    }

    public function delete($id)
    {
        $doc = DokumenPrestasi::findOrFail($id);

        if ($doc->file_pdf) {
            Storage::disk('public')->delete($doc->file_pdf);
        }

        $doc->delete();

        // 🧠 Ambil halaman aktif dengan cara aman (Livewire 3)
        $currentPage = $this->getPage();

        // Hitung ulang total data setelah delete
        $totalAfterDelete = DokumenPrestasi::where('judul', 'like', '%'.$this->search.'%')
            ->orWhere('tingkat', 'like', '%'.$this->search.'%')
            ->count();

        $perPage = 5; // ⚙️ sesuaikan dengan paginate(6)
        $lastPage = (int) ceil($totalAfterDelete / $perPage);

        // Jika halaman sekarang > halaman terakhir → pindah mundur
        if ($currentPage > $lastPage && $lastPage > 0) {
            $this->previousPage();
        }
        $this->dispatch('toast', [
            'type' => 'success',
            'message' => 'Dokumen prestasi berhasil dihapus',
        ]);
    }
    public function render()
    {
        return view('livewire.dashboard.super-admin.website.dokumen-prestasi.index' ,
            [
                'items' => DokumenPrestasi::query()
                    ->where('judul', 'like', "%{$this->search}%")
                    ->orderByDesc('tahun')
                    ->paginate(5),
            ]);
    }
}
