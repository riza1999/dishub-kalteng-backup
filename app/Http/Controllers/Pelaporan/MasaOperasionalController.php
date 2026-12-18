<?php

namespace App\Http\Controllers\Pelaporan;

use App\Http\Controllers\Controller;
use App\Http\Requests\Pelaporan\MasaOperasionalRequest;
use App\Models\MasaOperasional;
use App\Models\Posko;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

class MasaOperasionalController extends Controller
{
    public function index(Posko $posko): Response
    {
        Gate::authorize('kelola', $posko);

        return Inertia::render('Posko/MasaOperasional', [
            'posko' => $posko->load('kabupatenKota')->only(['id', 'nama']) + ['kabupaten_kota' => $posko->kabupatenKota->nama],
            'masas' => $posko->masaOperasionals->map->toOpsi()->values(),
        ]);
    }

    public function store(MasaOperasionalRequest $request, Posko $posko): RedirectResponse
    {
        $posko->masaOperasionals()->create($request->validated());

        return $this->kembali($posko, 'Masa Operasional ditambahkan.');
    }

    public function update(MasaOperasionalRequest $request, Posko $posko, MasaOperasional $masaOperasional): RedirectResponse
    {
        $masaOperasional->update($request->validated());

        return $this->kembali($posko, 'Masa Operasional diperbarui.');
    }

    public function destroy(Posko $posko, MasaOperasional $masaOperasional): RedirectResponse
    {
        Gate::authorize('kelola', $posko);

        $terpotong = $posko->laporanTerpotong($masaOperasional->id, null);
        if ($terpotong->isNotEmpty()) {
            return redirect("/pelaporan/kelola-posko/{$posko->id}/masa-operasional")->withErrors([
                'masa' => 'Masa Operasional tidak bisa dihapus karena memuat tanggal yang sudah punya Laporan Posko: '
                    .$terpotong->map(fn (string $t) => \Carbon\Carbon::parse($t)->locale('id')->translatedFormat('j M Y'))->implode(', ').'.',
            ]);
        }

        $masaOperasional->delete();

        return $this->kembali($posko, 'Masa Operasional dihapus.');
    }

    private function kembali(Posko $posko, string $pesan): RedirectResponse
    {
        return redirect("/pelaporan/kelola-posko/{$posko->id}/masa-operasional")->with('success', $pesan);
    }
}
