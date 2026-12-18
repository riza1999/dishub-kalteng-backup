<?php

namespace App\Http\Controllers\Pelaporan;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

/** Beranda Operator Posko. Masih kosong sampai Posko tersedia. */
class PoskoBerandaController extends Controller
{
    public function __invoke(Request $request): Response
    {
        $kabupatenKota = $request->user()->kabupatenKota;
        abort_if($kabupatenKota === null, 403);

        return Inertia::render('Posko/Beranda', [
            'kabupatenKota' => $kabupatenKota->only(['id', 'nama']),
        ]);
    }
}
