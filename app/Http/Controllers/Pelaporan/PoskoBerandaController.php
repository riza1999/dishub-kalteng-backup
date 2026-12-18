<?php

namespace App\Http\Controllers\Pelaporan;

use App\Http\Controllers\Controller;
use App\Models\Posko;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

/** Beranda Operator Posko: Posko di daerahnya beserta Masa Operasional yang sedang berjalan atau berikutnya. */
class PoskoBerandaController extends Controller
{
    public function __invoke(Request $request): Response
    {
        $kabupatenKota = $request->user()->kabupatenKota;
        abort_if($kabupatenKota === null, 403);

        $hari = CarbonImmutable::now('Asia/Jakarta')->startOfDay();

        return Inertia::render('Posko/Beranda', [
            'hariIni' => $hari->toDateString(),
            'kabupatenKota' => $kabupatenKota->only(['id', 'nama']),
            'poskos' => Posko::with('masaOperasionals')->where('kabupaten_kota_id', $kabupatenKota->id)
                ->orderByDesc('is_active')->orderBy('nama')->orderBy('id')->get()
                ->map(function (Posko $p) use ($hari) {
                    $masa = $p->masaBerjalanAtauBerikutnya($hari);

                    return [
                        'id' => $p->id,
                        'nama' => $p->nama,
                        'keterangan_lokasi' => $p->keterangan_lokasi,
                        'is_active' => $p->is_active,
                        'belum_lapor' => $p->is_active ? $p->tanggalBelumLapor($hari) : [],
                        'masa' => $masa ? $masa->toOpsi() + ['berjalan' => $masa->berjalanPada($hari)] : null,
                    ];
                })->values(),
        ]);
    }
}
