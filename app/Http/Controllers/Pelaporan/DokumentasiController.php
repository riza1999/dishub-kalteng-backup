<?php

namespace App\Http\Controllers\Pelaporan;

use App\Http\Controllers\Controller;
use App\Http\Requests\Pelaporan\DokumentasiRequest;
use App\Models\Dokumentasi;
use App\Models\KejadianMenonjol;
use App\Models\LaporanHarian;
use App\Models\Simpul;
use App\Models\User;
use App\Pelaporan\KompresiFoto;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class DokumentasiController extends Controller
{
    public function storeLaporan(DokumentasiRequest $request, Simpul $simpul, string $tanggal, KompresiFoto $kompresi): RedirectResponse
    {
        $this->izinkan($request->user(), $simpul->id);
        $tgl = LaporanHarianController::parseTanggal($tanggal);
        $laporan = LaporanHarian::firstOrCreate(['simpul_id' => $simpul->id, 'tanggal' => $tgl->toDateString()]);

        return $this->simpan($request, $laporan, $kompresi, fn () => $laporan->tandaiDiubah($request->user()));
    }

    public function storeKejadian(DokumentasiRequest $request, KejadianMenonjol $kejadian, KompresiFoto $kompresi): RedirectResponse
    {
        $this->izinkan($request->user(), $kejadian->simpul_id);

        return $this->simpan($request, $kejadian, $kompresi, fn () => $kejadian->forceFill(['diubah_oleh' => $request->user()->id])->save());
    }

    /** Hanya pengunggah (yang masih berhak atas Simpul-nya) dan Admin Pelaporan/superadmin. */
    public function destroy(Request $request, Dokumentasi $dokumentasi): RedirectResponse
    {
        $user = $request->user();
        $induk = $dokumentasi->dokumentable;
        abort_if($induk === null, 404);

        if (! $user->hasAnyRole(['admin-pelaporan', 'superadmin'])) {
            $this->izinkan($user, $induk->simpul_id);
            abort_unless($dokumentasi->diunggah_oleh === $user->id, 403);
        }

        $dokumentasi->hapusBerkas();
        if ($induk instanceof LaporanHarian) {
            $induk->tandaiDiubah($user);
        }

        return $this->kembali($induk)->with('success', 'Foto dihapus.');
    }

    /** @param \Closure(): void $tandai */
    private function simpan(DokumentasiRequest $request, LaporanHarian|KejadianMenonjol $induk, KompresiFoto $kompresi, \Closure $tandai): RedirectResponse
    {
        $hasil = array_map(fn ($berkas) => $kompresi->proses($berkas), $request->file('foto'));

        $galat = DB::transaction(function () use ($induk, $hasil, $request, $tandai) {
            // Kunci baris induk agar unggahan serentak tidak melewati batas.
            $induk->newQuery()->whereKey($induk->getKey())->lockForUpdate()->first();

            if ($induk->dokumentasis()->count() + count($hasil) > Dokumentasi::MAKS_PER_INDUK) {
                return 'Maksimal '.Dokumentasi::MAKS_PER_INDUK.' foto per '
                    .($induk instanceof LaporanHarian ? 'Laporan Harian' : 'Kejadian Menonjol').'.';
            }

            foreach ($hasil as $foto) {
                $path = 'pelaporan/dokumentasi/'.Str::uuid().'.'.$foto['ekstensi'];
                Storage::disk('public')->put($path, $foto['isi']);
                $induk->dokumentasis()->create(['path' => $path, 'diunggah_oleh' => $request->user()->id]);
            }
            $tandai();

            return null;
        });

        if ($galat !== null) {
            return $this->kembali($induk)->withErrors(['foto' => $galat]);
        }

        return $this->kembali($induk)->with('success', count($hasil).' foto diunggah.');
    }

    private function izinkan(User $user, int $simpulId): void
    {
        if ($user->hasAnyRole(['admin-pelaporan', 'superadmin'])) {
            return;
        }
        abort_unless($user->hasRole('operator-simpul') && (int) $user->simpul_id === $simpulId, 403);
    }

    private function kembali(Model $induk): RedirectResponse
    {
        return redirect('/pelaporan/laporan/'.$induk->simpul_id.'/'.$induk->tanggal->toDateString());
    }
}
