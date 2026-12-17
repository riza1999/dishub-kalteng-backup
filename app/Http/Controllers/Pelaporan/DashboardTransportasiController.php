<?php

namespace App\Http\Controllers\Pelaporan;

use App\Enums\Moda;
use App\Http\Controllers\Controller;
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

        return Inertia::render('Dashboard/Index', [
            'filter' => $filter->toArray(),
            'opsi' => [
                'moda' => Moda::options(),
                'simpul' => Simpul::orderBy('nama')->get(['id', 'nama', 'moda'])
                    ->map(fn (Simpul $s) => ['id' => $s->id, 'nama' => $s->nama, 'moda' => $s->moda->value])->all(),
            ],
            'rekap' => $rekap->hitung($filter),
        ]);
    }
}
