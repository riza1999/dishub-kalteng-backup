<?php

namespace App\Livewire\Dashboard\SuperAdmin\Website\ProdukHukum;

use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Str;
use App\Models\ProdukHukum;

class Create extends Component
{
    use WithFileUploads;

    public $judul;
    public $nomor_peraturan;
    public $tahun_terbit;
    public $tanggal_penetapan;
    public $bentuk_peraturan;
    public $file_pdf;

    protected $rules = [
        'judul'              => 'required|string',
        'bentuk_peraturan'  => 'required|string',
        'nomor_peraturan'   => 'required|string',
        'tahun_terbit'      => 'required|digits:4',
        'tanggal_penetapan' => 'required|date',
        'file_pdf'          => 'required|file|mimes:pdf|max:1024',
    ];

    protected $messages = [
        'judul.required' => 'Masukkan Nama Produk',
        'bentuk_peraturan.required' => 'Pilih Bentuk Peraturan',
        'nomor_peraturan.required' => 'Masukkan Nomor Peraturan',
        'tahun_terbit.required' => 'Masukkan Tahun Terbit',
        'tahun_terbit.digits' => 'Tahun terbit harus 4 digit (contoh: 2025)',
        'tanggal_penetapan.required' => 'Masukkan Tanggal Penetapan',
        'file_pdf.required' => 'Masukkan Produk Hukum',
        'file_pdf.mimes' => 'File Produk Hukum Harus PDF',
        'file_pdf.max' => 'Produk Hukum Maksimal 1MB',
    ];

    /**
     * Normalisasi bentuk peraturan
     */
    protected function bentukToKode(string $bentuk): string
    {
        return match (strtolower($bentuk)) {
            'perda' => 'perda',
            'pergub'   => 'pergub',
            'peraturandprd' => 'peraturan-dprd',
        };
    }

    public function save()
    {
        $this->validate();

        // slug tetap dari judul (buat URL)
        $kode = $this->bentukToKode($this->bentuk_peraturan);
        $slug = (string) Str::uuid();

        // kode bentuk peraturan
        $kodeBentuk = $this->bentukToKode($this->bentuk_peraturan);

        // nama file pendek & standar
        $fileName = $kodeBentuk . '_' . $this->nomor_peraturan . '_' . $this->tahun_terbit . '.pdf';

        // simpan file
        $filePath = $this->file_pdf->storeAs(
            'produk-hukum/' . $kodeBentuk,
            $fileName,
            'public'
        );

        ProdukHukum::create([
            'judul'              => $this->judul,
            'slug'               => $slug,
            'nomor_peraturan'    => $this->nomor_peraturan,
            'tahun_terbit'       => $this->tahun_terbit,
            'tanggal_penetapan'  => $this->tanggal_penetapan,
            'bentuk_peraturan'   => $this->bentuk_peraturan,
            'file_pdf'           => $filePath,
            'is_active'          => true,
        ]);

        return redirect()
            ->route('superadmin.produkhukum.index')
            ->with('success', 'Produk hukum berhasil ditambahkan');
    }

    public function render()
    {
        return view('livewire.dashboard.super-admin.website.produk-hukum.create');
    }
}
