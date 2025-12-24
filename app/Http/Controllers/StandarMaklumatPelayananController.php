<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MaklumatPelayanan;
use App\Models\StandarPelayanan;
class StandarMaklumatPelayananController extends Controller
{

    public function index(){
        $maklumat = MaklumatPelayanan::where('is_active', 1)->first();
        $standars = StandarPelayanan::orderByDesc('id')->get();

        return view('landing.maklumatstandarpelayanan.index', compact('maklumat','standars'));
    }
}
