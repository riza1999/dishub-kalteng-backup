<?php

namespace App\Livewire\Dashboard\SuperAdmin\Website\ProdukHukum;

use Livewire\Component;
use App\Models\ProdukHukum;
use App\Models\ProdukHukumRelation;


class StatusPerubahan extends Component
{
    public ProdukHukum $produk;

    public $produk_hukum_ref_id = '';
    public $jenis_relasi = '';
    public $catatan = '';
public $searchProduk = '';
public $formKey;
    protected $rules = [
        'produk_hukum_ref_id' => 'required|exists:produk_hukums,id',
        'jenis_relasi'        => 'required|in:diubah_oleh,dicabut_oleh',
        'catatan'             => 'required|string',
    ];

    protected $messages = [
        'produk_hukum_ref_id.required' => 'Pilih produk hukum rujukan',
        'produk_hukum_ref_id.exists'   => 'Produk hukum tidak valid',
        'jenis_relasi.required'        => 'Pilih jenis status',
        'catatan.required'        => 'Masukan Keterangan Berkas',
    ];

    public function mount(ProdukHukum $produk)
    {
        $this->produk = $produk;
        $this->formKey = uniqid();
    }

   public function addStatus()
    {
        $this->validate();

        // ❌ tidak boleh relasi ke diri sendiri
        if ($this->produk_hukum_ref_id == $this->produk->id) {
            $this->addError(
                'produk_hukum_ref_id',
                'Produk rujukan tidak boleh dokumen yang sama'
            );
            return;
        }

           $exists = ProdukHukumRelation::where([
            'produk_hukum_id'     => $this->produk->id,
            'produk_hukum_ref_id' => $this->produk_hukum_ref_id,
            'jenis_relasi'        => $this->jenis_relasi,
        ])->exists();

        if ($exists) {
            $this->addError('produk_hukum_ref_id', 'Status ini sudah ada');
            return;
        }

        ProdukHukumRelation::create([
            'produk_hukum_id'     => $this->produk->id,
            'produk_hukum_ref_id' => $this->produk_hukum_ref_id,
            'jenis_relasi'        => $this->jenis_relasi,
            'catatan'             => $this->catatan,
        ]);

        $this->reset(['produk_hukum_ref_id', 'jenis_relasi', 'catatan']);
         $this->formKey = uniqid();
        session()->flash('success', 'Status perubahan ditambahkan');
    }

    public function deleteStatus($id)
    {
        ProdukHukumRelation::where('id', $id)
            ->where('produk_hukum_id', $this->produk->id)
            ->delete();
    }

    public function render()
    {
        // 🔹 ambil ID produk yang SUDAH dipakai sebagai rujukan
        $usedRefIds = ProdukHukumRelation::where('produk_hukum_id', $this->produk->id)
            ->pluck('produk_hukum_ref_id');

        return view('livewire.dashboard.super-admin.website.produk-hukum.status-perubahan', [
            'relasi' => $this->produk
                ->relasiKeluar()
                ->with('dokumenRujukan')
                ->get(),

            // 🔹 list produk = BELUM dipakai + SEARCHABLE
            'listProduk' => ProdukHukum::where('id', '!=', $this->produk->id)
                ->whereNotIn('id', $usedRefIds)
                ->when($this->searchProduk, function ($q) {
                    $q->where(function ($qq) {
                        $qq->where('judul', 'like', '%' . $this->searchProduk . '%')
                           ->orWhere('nomor_peraturan', 'like', '%' . $this->searchProduk . '%')
                           ->orWhere('tahun_terbit', 'like', '%' . $this->searchProduk . '%');
                    });
                })
                ->orderBy('tahun_terbit', 'desc')
                ->get(),
        ]);
    }
}
