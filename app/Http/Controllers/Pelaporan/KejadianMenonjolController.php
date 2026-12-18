<?php

namespace App\Http\Controllers\Pelaporan;

use App\Http\Controllers\Controller;
use App\Http\Requests\Pelaporan\KejadianMenonjolRequest;
use App\Models\KejadianMenonjol;
use App\Models\Posko;
use App\Models\Simpul;
use App\Pelaporan\AksesPelaporan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class KejadianMenonjolController extends Controller
{
    public function store(KejadianMenonjolRequest $request, Simpul $simpul, string $tanggal): RedirectResponse
    {
        AksesPelaporan::izinkanSimpul($request->user(), $simpul->id);
        $tgl = LaporanHarianController::parseTanggal($tanggal);

        $kejadian = KejadianMenonjol::create($request->validated() + [
            'simpul_id' => $simpul->id,
            'tanggal' => $tgl->toDateString(),
            'diubah_oleh' => $request->user()->id,
        ]);

        return $this->kembali($kejadian)->with('success', 'Kejadian Menonjol ditambahkan.');
    }

    public function storePosko(KejadianMenonjolRequest $request, Posko $posko, string $tanggal): RedirectResponse
    {
        AksesPelaporan::izinkanPosko($request->user(), $posko);
        $tgl = LaporanHarianController::parseTanggal($tanggal)->toDateString();
        AksesPelaporan::pastikanDalamMasaOperasional($posko, $tgl);

        $kejadian = KejadianMenonjol::create($request->validated() + [
            'posko_id' => $posko->id,
            'tanggal' => $tgl,
            'diubah_oleh' => $request->user()->id,
        ]);

        return $this->kembali($kejadian)->with('success', 'Kejadian Menonjol ditambahkan.');
    }

    public function update(KejadianMenonjolRequest $request, KejadianMenonjol $kejadian): RedirectResponse
    {
        AksesPelaporan::izinkanInduk($request->user(), $kejadian);
        $kejadian->update($request->validated() + ['diubah_oleh' => $request->user()->id]);

        return $this->kembali($kejadian)->with('success', 'Kejadian Menonjol diperbarui.');
    }

    public function destroy(Request $request, KejadianMenonjol $kejadian): RedirectResponse
    {
        AksesPelaporan::izinkanInduk($request->user(), $kejadian);
        $kejadian->dokumentasis->each->hapusBerkas();
        $kejadian->delete();

        return $this->kembali($kejadian)->with('success', 'Kejadian Menonjol dihapus.');
    }

    /** Hanya Admin Pelaporan/superadmin (dijaga middleware rute). */
    public function sembunyikan(KejadianMenonjol $kejadian): RedirectResponse
    {
        $kejadian->forceFill(['is_hidden' => true])->save();

        return $this->kembali($kejadian)->with('success', 'Kejadian Menonjol disembunyikan dari publik.');
    }

    public function tampilkan(KejadianMenonjol $kejadian): RedirectResponse
    {
        $kejadian->forceFill(['is_hidden' => false])->save();

        return $this->kembali($kejadian)->with('success', 'Kejadian Menonjol ditampilkan ke publik.');
    }

    private function kembali(KejadianMenonjol $kejadian): RedirectResponse
    {
        return redirect(AksesPelaporan::urlLaporan($kejadian));
    }
}
