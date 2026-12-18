<?php

namespace App\Http\Controllers\Pelaporan;

use App\Enums\KondisiCuaca;
use App\Enums\KondisiLaluLintas;
use App\Http\Controllers\Controller;
use App\Http\Requests\Pelaporan\LaporanPoskoRequest;
use App\Models\Dokumentasi;
use App\Models\Instansi;
use App\Models\KejadianMenonjol;
use App\Models\LaporanPosko;
use App\Models\Posko;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

/** Laporan Posko: satu per Posko per tanggal. Barisnya baru dibuat saat isian disimpan. */
class LaporanPoskoController extends Controller
{
    public function show(Request $request, Posko $posko, string $tanggal): Response
    {
        Gate::authorize('kelola', $posko);
        $user = $request->user();
        $tgl = LaporanHarianController::parseTanggal($tanggal)->toDateString();
        $laporan = $posko->laporanPoskos()->with('pengubah')->where('tanggal', $tgl)->first();
        abort_if($laporan === null && ! $posko->dalamMasaOperasional($tgl), 404);

        $tercatat = $laporan?->personils()->pluck('jumlah', 'instansi_id') ?? collect();
        $personil = Instansi::untukLaporan($laporan)->get()->map(fn (Instansi $i) => [
            'instansi_id' => $i->id, 'nama' => $i->nama, 'aktif' => $i->is_active, 'jumlah' => (int) ($tercatat[$i->id] ?? 0),
        ])->values();

        return Inertia::render('Posko/Laporan', [
            'kejadian' => KejadianMenonjol::where('posko_id', $posko->id)->where('tanggal', $tgl)
                ->with('dokumentasis')->orderBy('waktu')->orderBy('id')->get()->map(fn (KejadianMenonjol $k) => [
                    'id' => $k->id, 'waktu' => $k->waktu, 'judul' => $k->judul, 'uraian' => $k->uraian, 'is_hidden' => (bool) $k->is_hidden,
                    'dokumentasi' => $k->dokumentasis->map(fn (Dokumentasi $d) => $d->untuk($user))->values(),
                ])->values(),
            'dokumentasi' => ($laporan?->dokumentasis ?? collect())->map(fn (Dokumentasi $d) => $d->untuk($user))->values(),
            'maksFoto' => Dokumentasi::MAKS_PER_INDUK,
            'bisaSembunyikan' => $user->hasAnyRole(['admin-pelaporan', 'superadmin']),
            'personil' => $personil,
            'total_personil' => $personil->sum('jumlah'),
            'posko' => ['id' => $posko->id, 'nama' => $posko->nama, 'keterangan_lokasi' => $posko->keterangan_lokasi, 'kabupaten_kota' => $posko->kabupatenKota->nama],
            'tanggal' => $tgl,
            'laporan' => [
                'kondisi_lalu_lintas' => $laporan?->kondisi_lalu_lintas?->value,
                'kondisi_cuaca' => $laporan?->kondisi_cuaca?->value,
                'pengunjung_posko' => $laporan?->pengunjung_posko ?? 0,
                'pelayanan_kesehatan' => $laporan?->pelayanan_kesehatan ?? 0,
                'pelayanan_informasi' => $laporan?->pelayanan_informasi ?? 0,
                'penggunaan_rest_area' => $laporan?->penggunaan_rest_area ?? 0,
                'catatan_petugas' => $laporan?->catatan_petugas,
                'diubah_oleh' => $laporan?->pengubah?->name,
                'diubah_pada' => $laporan?->diubah_pada?->setTimezone('Asia/Jakarta')->format('Y-m-d H:i'),
            ],
            'lalulintasOptions' => array_map(fn (KondisiLaluLintas $k) => ['value' => $k->value, 'label' => $k->label(), 'uraian' => $k->uraian()], KondisiLaluLintas::cases()),
            'cuacaOptions' => array_map(fn (KondisiCuaca $k) => ['value' => $k->value, 'label' => $k->label()], KondisiCuaca::cases()),
        ]);
    }

    public function update(LaporanPoskoRequest $request, Posko $posko, string $tanggal): RedirectResponse
    {
        $tgl = LaporanHarianController::parseTanggal($tanggal)->toDateString();
        $laporan = $posko->laporanPoskos()->where('tanggal', $tgl)->first();
        if ($laporan === null && ! $posko->dalamMasaOperasional($tgl)) {
            throw ValidationException::withMessages(['tanggal' => 'Tanggal ini di luar Masa Operasional Posko.']);
        }

        $laporan ??= new LaporanPosko(['posko_id' => $posko->id, 'tanggal' => $tgl]);
        $laporan->fill($request->dataLaporan());
        $laporan->forceFill(['diubah_oleh' => $request->user()->id, 'diubah_pada' => now()])->save();
        foreach ($request->dataPersonil() as $instansiId => $jumlah) {
            $laporan->personils()->updateOrCreate(['instansi_id' => $instansiId], ['jumlah' => $jumlah]);
        }

        return redirect("/pelaporan/laporan-posko/{$posko->id}/{$tgl}")->with('success', 'Laporan Posko disimpan.');
    }
}
