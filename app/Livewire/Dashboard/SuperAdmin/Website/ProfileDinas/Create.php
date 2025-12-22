<?php

namespace App\Livewire\Dashboard\SuperAdmin\Website\ProfileDinas;

use Livewire\Component;
use App\Models\ProfileDinas;
use Livewire\WithFileUploads;
class Create extends Component
{

     use WithFileUploads;

     public $nama ;
     public $jabatan;
     public $foto;
    //  konten lhkpn
     public $lhkpn_type = '';
     public $lhkpn_embed_url;
     public $lhkpn_pdf_path;

    //konten Data lengkap
    public $detail_type = '';
     public $detail_embed_url;
     public $detail_pdf_path;
     public $is_active = false;

     public $urutan = 0;

     protected $rules = [
        'nama' => ['required', 'string'],
        'jabatan' => ['required', 'string'],
        'foto' => ['nullable' , 'image', 'max:500'],
        'lhkpn_type' => ['required', 'in:embed,pdf'],
        // hanya divalidasi kalau embed dipilih
    'lhkpn_embed_url' => [
        'exclude_unless:lhkpn_type,embed',
        'required',
        'url',
    ],

    // hanya divalidasi kalau pdf dipilih
    'lhkpn_pdf_path' => [
        'exclude_unless:lhkpn_type,pdf',
        'required',
        'mimes:pdf',
        'max:600',
    ],


    'detail_type' => ['required', 'in:embed,pdf'],
        // hanya divalidasi kalau embed dipilih
    'detail_embed_url' => [
        'exclude_unless:detail_type,embed',
        'required',
        'url',
    ],

    // hanya divalidasi kalau pdf dipilih
    'detail_pdf_path' => [
        'exclude_unless:detail_type,pdf',
        'required',
        'mimes:pdf',
        'max:600',
    ],

     ];

     protected $messages = [
        'nama.required' => 'Nama Tidak Boleh Kosong',
        'jabatan.required' => 'Jabatan Tidak Boleh Kosong',
        'foto.image' => 'Format harus berupa Gambar',
        'foto.max' => 'Foto Maksimal 500KB',

        'lhkpn_type.required' => 'Tipe Harus Dipilih',
        'lhkpn_embed_url.required' => 'Link harus Diisi',
        'lhkpn_pdf_path.required' => 'File Harus diupload',
        'lhkpn_pdf_path.mimes' => 'Tipe File Harus Berbentuk PDF',
        'lhkpn_pdf_path.max' => 'Maksimal Ukuran PDF 600kb',

        'detail_type.required' => 'Tipe Harus Dipilih',
        'detail_embed_url.required' => 'Link harus Diisi',
        'detail_pdf_path.required' => 'File Harus diupload',
        'detail_pdf_path.mimes' => 'Tipe File Harus Berbentuk PDF',
        'detail_pdf_path.max' => 'Maksimal Ukuran PDF 600kb',
     ];

     public function store()
{
    $this->validate();

    // ================= FOTO =================
    $fotoPath = null;
    if ($this->foto) {
        $fotoPath = $this->foto->store('profile-dinas/foto', 'public');
    }

    // ================= LHKPN =================
    $lhkpn_pdf_path = null;
    if ($this->lhkpn_type === 'pdf' && $this->lhkpn_pdf_path) {
        $lhkpn_pdf_path = $this->lhkpn_pdf_path->store('profile-dinas/lhkpn', 'public');
    }

    // ================= DETAIL =================
    $detail_pdf_path = null;
    if ($this->detail_type === 'pdf' && $this->detail_pdf_path) {
        $detail_pdf_path = $this->detail_pdf_path->store('profile-dinas/detail', 'public');
    }

    ProfileDinas::create([
        'nama' => $this->nama,
        'jabatan' => $this->jabatan,
        'foto' => $fotoPath,
        'is_active' => $this->is_active,

        // LHKPN
        'lhkpn_type' => $this->lhkpn_type,
        'lhkpn_embed_url' => $this->lhkpn_type === 'embed'
            ? $this->lhkpn_embed_url
            : null,
        'lhkpn_pdf_path' => $detail_pdf_path,

        // DETAIL
        'detail_type' => $this->detail_type,
        'detail_embed_url' => $this->detail_type === 'embed'
            ? $this->detail_embed_url
            : null,
        'detail_pdf_path' => $detail_pdf_path,

        'urutan' => $this->urutan,
    ]);

    return redirect()
        ->route('superadmin.profiledinas.index')
        ->with('success', 'Profil pejabat berhasil disimpan');
}



    public function render()
    {
        return view('livewire.dashboard.super-admin.website.profile-dinas.create');
    }
}
