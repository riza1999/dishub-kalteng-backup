<?php

namespace App\Livewire\Dashboard\SuperAdmin\Website\ProfileDinas;

use Livewire\Component;
use App\Models\ProfileDinas;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Storage;

class Edit extends Component
{
    use WithFileUploads;

    public $profileId;

    public $nama;
    public $jabatan;

    public $foto;
    public $old_foto;

    // ================= LHKPN =================
    public $lhkpn_type = '';
    public $lhkpn_embed_url;
    public $lhkpn_pdf_path;
    public $old_lhkpn_pdf;

    // ================= DETAIL =================
    public $detail_type = '';
    public $detail_embed_url;
    public $detail_pdf_path;
    public $old_detail_pdf;

    public $is_active = false;

    public $urutan;

    /**
     * RULES EDIT
     * - PDF TIDAK required
     * - Required dicek manual
     */
    protected function rules()
    {
        return [
            'nama' => ['required', 'string'],
            'jabatan' => ['required', 'string'],
            'foto' => ['nullable', 'image', 'max:500'],

            // LHKPN
            'lhkpn_type' => ['required', 'in:embed,pdf'],
            'lhkpn_embed_url' => [
                'exclude_unless:lhkpn_type,embed',
                'required',
                'url',
            ],
            'lhkpn_pdf_path' => [
                'exclude_unless:lhkpn_type,pdf',
                'nullable',
                'mimes:pdf',
                'max:600',
            ],

            // DETAIL
            'detail_type' => ['required', 'in:embed,pdf'],
            'detail_embed_url' => [
                'exclude_unless:detail_type,embed',
                'required',
                'url',
            ],
            'detail_pdf_path' => [
                'exclude_unless:detail_type,pdf',
                'nullable',
                'mimes:pdf',
                'max:600',
            ],
        ];
    }

    protected function messages()
{
    return [
        'nama.required' => 'Nama Tidak Boleh Kosong',
        'jabatan.required' => 'Jabatan Tidak Boleh Kosong',

        'foto.image' => 'Format harus berupa gambar',
        'foto.max' => 'Foto maksimal 500 KB',

        'lhkpn_type.required' => 'Tipe LHKPN harus dipilih',
        'lhkpn_embed_url.required' => 'Link LHKPN harus diisi',
        'lhkpn_embed_url.url' => 'Format link LHKPN tidak valid',
        'lhkpn_pdf_path.mimes' => 'File LHKPN harus berupa PDF',
        'lhkpn_pdf_path.max' => 'Ukuran PDF LHKPN maksimal 600 KB',

        'detail_type.required' => 'Tipe Detail harus dipilih',
        'detail_embed_url.required' => 'Link Detail harus diisi',
        'detail_embed_url.url' => 'Format link Detail tidak valid',
        'detail_pdf_path.mimes' => 'File Detail harus berupa PDF',
        'detail_pdf_path.max' => 'Ukuran PDF Detail maksimal 600 KB',
    ];
}

    public function mount($encrypted_id)
    {
        $id = decrypt_id($encrypted_id);
        $profile = ProfileDinas::findOrFail($id);

        $this->profileId = $profile->id;
        $this->nama = $profile->nama;
        $this->jabatan = $profile->jabatan;
        $this->is_active = $profile->is_active;

        // FOTO
        $this->old_foto = $profile->foto;

        // LHKPN
        $this->lhkpn_type = $profile->lhkpn_type;
        $this->lhkpn_embed_url = $profile->lhkpn_embed_url;
        $this->old_lhkpn_pdf = $profile->lhkpn_pdf_path;

        // DETAIL
        $this->detail_type = $profile->detail_type;
        $this->detail_embed_url = $profile->detail_embed_url;
        $this->old_detail_pdf = $profile->detail_pdf_path;

        // urutan
        $this->urutan = $profile->urutan;
    }

    public function update()
    {
        /**
         * ================= VALIDASI LOGIKA =================
         * PDF hanya wajib jika:
         * - pilih pdf
         * - DAN belum ada pdf lama
         */
        if ($this->lhkpn_type === 'pdf'
            && !$this->lhkpn_pdf_path
            && !$this->old_lhkpn_pdf) {
            $this->addError('lhkpn_pdf_path', 'PDF LHKPN wajib diupload.');
        }

        if ($this->detail_type === 'pdf'
            && !$this->detail_pdf_path
            && !$this->old_detail_pdf) {
            $this->addError('detail_pdf_path', 'PDF Detail wajib diupload.');
        }

        if ($this->getErrorBag()->isNotEmpty()) {
            return;
        }

        // VALIDASI FORMAL
        $this->validate();

        $profile = ProfileDinas::findOrFail($this->profileId);

        // ================= FOTO =================
        $fotoPath = $this->old_foto;
        if ($this->foto) {
            if ($this->old_foto && Storage::disk('public')->exists($this->old_foto)) {
                Storage::disk('public')->delete($this->old_foto);
            }
            $fotoPath = $this->foto->store('profile-dinas/foto', 'public');
        }

        // ================= LHKPN =================
        $lhkpnPdfPath = null;

        if ($this->lhkpn_type === 'embed') {
            // pindah ke embed → hapus pdf lama
            if ($this->old_lhkpn_pdf && Storage::disk('public')->exists($this->old_lhkpn_pdf)) {
                Storage::disk('public')->delete($this->old_lhkpn_pdf);
            }
        }

        if ($this->lhkpn_type === 'pdf') {
            if ($this->lhkpn_pdf_path) {
                // upload pdf baru → hapus pdf lama
                if ($this->old_lhkpn_pdf && Storage::disk('public')->exists($this->old_lhkpn_pdf)) {
                    Storage::disk('public')->delete($this->old_lhkpn_pdf);
                }
                $lhkpnPdfPath = $this->lhkpn_pdf_path->store('profile-dinas/lhkpn', 'public');
            } else {
                // tetap pakai pdf lama
                $lhkpnPdfPath = $this->old_lhkpn_pdf;
            }
        }

        // ================= DETAIL =================
        $detailPdfPath = null;

        if ($this->detail_type === 'embed') {
            if ($this->old_detail_pdf && Storage::disk('public')->exists($this->old_detail_pdf)) {
                Storage::disk('public')->delete($this->old_detail_pdf);
            }
        }

        if ($this->detail_type === 'pdf') {
            if ($this->detail_pdf_path) {
                if ($this->old_detail_pdf && Storage::disk('public')->exists($this->old_detail_pdf)) {
                    Storage::disk('public')->delete($this->old_detail_pdf);
                }
                $detailPdfPath = $this->detail_pdf_path->store('profile-dinas/detail', 'public');
            } else {
                $detailPdfPath = $this->old_detail_pdf;
            }
        }

        // ================= UPDATE DB =================
        $profile->update([
            'nama' => $this->nama,
            'jabatan' => $this->jabatan,
            'foto' => $fotoPath,
            'is_active' => $this->is_active,

            // LHKPN
            'lhkpn_type' => $this->lhkpn_type,
            'lhkpn_embed_url' => $this->lhkpn_type === 'embed'
                ? $this->lhkpn_embed_url
                : null,
            'lhkpn_pdf_path' => $lhkpnPdfPath,

            // DETAIL
            'detail_type' => $this->detail_type,
            'detail_embed_url' => $this->detail_type === 'embed'
                ? $this->detail_embed_url
                : null,
            'detail_pdf_path' => $detailPdfPath,

            // urutan
            'urutan' => $this->urutan,
        ]);

        return redirect()
            ->route('superadmin.profiledinas.index')
            ->with('success', 'Profil pejabat berhasil diperbarui');
    }

    public function render()
    {
        return view('livewire.dashboard.super-admin.website.profile-dinas.edit');
    }
}
