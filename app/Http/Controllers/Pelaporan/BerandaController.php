<?php

namespace App\Http\Controllers\Pelaporan;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class BerandaController extends Controller
{
    /** Beranda Operator Simpul; placeholder Laporan Harian hari ini sampai tiketnya dikerjakan. */
    public function index(Request $request): Response
    {
        return Inertia::render('Beranda/Index', [
            'simpul' => $request->user()->simpul->only(['id', 'nama']),
            'tanggal' => now('Asia/Jakarta')->toDateString(),
        ]);
    }
}
