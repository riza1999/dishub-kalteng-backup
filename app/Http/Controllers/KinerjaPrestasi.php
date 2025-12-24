<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DokumenKinerja;
use App\Models\DokumenPrestasi;
class KinerjaPrestasi extends Controller
{
    public function index(){

        $kinerjas = DokumenKinerja::where('is_published', true)->orderByDesc('tahun')->get();
        $prestasis = DokumenPrestasi::where('is_active', true)->orderByDesc('tahun')->get();
        return view('landing.kinerjaprestasi.index', compact('kinerjas','prestasis'));
    }
}
