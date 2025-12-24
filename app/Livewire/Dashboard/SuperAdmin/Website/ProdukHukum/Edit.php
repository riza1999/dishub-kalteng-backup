<?php

namespace App\Livewire\Dashboard\SuperAdmin\Website\ProdukHukum;

use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Storage;
use App\Models\ProdukHukum;

class Edit extends Component
{

    use WithFileUploads;

    public ProdukHukum $produk;
     public $judul;
    public $nomor_peraturan;
    public $tahun_terbit;
    public $tanggal_penetapan;
    public $bentuk_peraturan;
    public $file_pdf;

    protected $rules = [
            'judul' => 'required',
            'bentuk_peraturan' => 'required',
            'nomor_peraturan' => 'required',
            'tahun_terbit' => 'required|digits:4',
            'tanggal_penetapan' => 'required',
            'file_pdf' => 'nullable|file|mimes:pdf|max:1024',
    ];

    protected $messages = [
        'judul.required' => 'Masukkan Nama Produk',
        'bentuk_peraturan.required' => 'Pilih Bentuk Peraturan',
        'nomor_peraturan.required' => 'Masukkan Nomor Peraturan',
        'tahun_terbit.required' => 'Masukkan Tahun Terbit',
        'tahun_terbit.digits' => 'Tahun terbit harus 4 digit (contoh: 2025)',
        'tanggal_penetapan.required' => 'Masukkan Tanggal Penetapan',
        'file_pdf.mimes' => 'File Produk Hukum Harus PDF',
        'file_pdf.max' => 'Produk Hukum Maksimal 1MB',
    ];

    public function mount($encrypted_id){

        $id = decrypt_id($encrypted_id);

        $this->produk = ProdukHukum::findOrFail($id);

        $this->judul = $this->produk->judul;
        $this->nomor_peraturan = $this->produk->nomor_peraturan;
        $this->bentuk_peraturan = $this->produk->bentuk_peraturan;
        $this->tahun_terbit = $this->produk->tahun_terbit;
        $this->tanggal_penetapan = $this->produk->tanggal_penetapan;
    }

    protected function bentukToKode(string $bentuk): string {

        return match (strtolower($bentuk)) {
            'perda' => 'perda',
            'pergub'   => 'pergub',
            'peraturandprd' => 'peraturan-dprd',
        };
    }

    public function update(){
        $this->validate();

        $kode = $this->bentukToKode($this->bentuk_peraturan);

        $filePath = $this->produk->file_pdf;

        if($this->file_pdf){
            if($this->produk->file_pdf && Storage::disk('public')->exists($this->produk->file_pdf)){
                 Storage::disk('public')->delete($this->produk->file_pdf);
            }

            $filename = "{$kode}_{$this->nomor_peraturan}_{$this->tahun_terbit}.pdf";

            $filePath = $this->file_pdf->storeAs("produk-hukum/{$kode}", $filename, 'public');
        }

        $this->produk->update([
            'judul' => $this->judul,
            'nomor_peraturan' => $this->nomor_peraturan,
            'tahun_terbit' => $this->tahun_terbit,
            'tanggal_penetapan' => $this->tanggal_penetapan,
            'bentuk_peraturan' => $kode,
            'file_pdf' => $filePath,
        ]);

        return redirect()
            ->route('superadmin.produkhukum.index')
            ->with('success', 'Produk hukum berhasil diperbarui');
    }
    public function render()
    {
        return view('livewire.dashboard.super-admin.website.produk-hukum.edit');
    }
}
