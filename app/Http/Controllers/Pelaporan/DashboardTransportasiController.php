<?php

namespace App\Http\Controllers\Pelaporan;

use App\Enums\Moda;
use App\Http\Controllers\Controller;
use App\Models\PeriodePemantauan;
use App\Models\Simpul;
use App\Pelaporan\RekapPelaporan;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class DashboardTransportasiController extends Controller
{
    public function index(Request $request, RekapPelaporan $rekap): Response
    {
        $filter = RekapPelaporan::filterDariQuery($request->query());

        $periodes = PeriodePemantauan::orderByDesc('tanggal_mulai')->orderByDesc('id')->get();
        $aktif = $periodes->firstWhere('id', $filter->periodeId);

        $labelH = [];
        if ($aktif) {
            for ($t = $filter->dari; $t->lessThanOrEqualTo($filter->sampai); $t = $t->addDay()) {
                $labelH[$t->format('Y-m-d')] = $aktif->labelH($t);
            }
        }

        return Inertia::render('Dashboard/Index', [
            'filter' => $filter->toArray(),
            'periodes' => $periodes->map(fn (PeriodePemantauan $p) => $p->toOpsi())->all(),
            'labelH' => (object) $labelH,
            'opsi' => [
                'moda' => Moda::options(),
                'simpul' => Simpul::orderBy('nama')->get(['id', 'nama', 'moda'])
                    ->map(fn (Simpul $s) => ['id' => $s->id, 'nama' => $s->nama, 'moda' => $s->moda->value])->all(),
            ],
            'rekap' => $rekap->hitung($filter),
            'kejadian' => $rekap->kejadianMenonjol($filter),
            'dokumentasi' => $rekap->dokumentasi($filter),
        ]);
    }
}
