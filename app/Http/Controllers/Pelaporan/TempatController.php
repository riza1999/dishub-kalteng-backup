<?php

namespace App\Http\Controllers\Pelaporan;

use App\Enums\Moda;
use App\Http\Controllers\Controller;
use App\Http\Requests\Pelaporan\TempatRequest;
use App\Models\Provinsi;
use App\Models\Tempat;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class TempatController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Tempat/Index', [
            'tempats' => Tempat::with('kabupatenKota.provinsi')->orderBy('moda')->orderBy('kode')->get()->map(fn (Tempat $t) => [
                'id' => $t->id,
                'kode' => $t->kode,
                'nama' => $t->nama,
                'moda' => $t->moda->value,
                'moda_label' => $t->moda->label(),
                'kabupaten_kota_id' => $t->kabupaten_kota_id,
                'kabupaten_kota' => $t->kabupatenKota->nama,
                'provinsi' => $t->kabupatenKota->provinsi->nama,
                'is_active' => $t->is_active,
            ]),
            'modaOptions' => Moda::options(),
            'wilayahOptions' => $this->wilayahOptions(),
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('Tempat/Form', ['tempat' => null, 'modaOptions' => Moda::options(), 'wilayahOptions' => $this->wilayahOptions()]);
    }

    public function store(TempatRequest $request): RedirectResponse
    {
        Tempat::create($request->validated());

        return redirect()->route('pelaporan.tempat.index')->with('success', 'Tempat ditambahkan.');
    }

    public function edit(Tempat $tempat): Response
    {
        return Inertia::render('Tempat/Form', [
            'tempat' => $tempat->only(['id', 'kode', 'nama', 'moda', 'kabupaten_kota_id']),
            'modaOptions' => Moda::options(),
            'wilayahOptions' => $this->wilayahOptions(),
        ]);
    }

    public function update(TempatRequest $request, Tempat $tempat): RedirectResponse
    {
        $tempat->update($request->validated());

        return redirect()->route('pelaporan.tempat.index')->with('success', 'Tempat diperbarui.');
    }

    public function nonaktifkan(Tempat $tempat): RedirectResponse
    {
        $tempat->update(['is_active' => false]);

        return redirect()->route('pelaporan.tempat.index')->with('success', 'Tempat dinonaktifkan.');
    }

    public function aktifkan(Tempat $tempat): RedirectResponse
    {
        $tempat->update(['is_active' => true]);

        return redirect()->route('pelaporan.tempat.index')->with('success', 'Tempat diaktifkan kembali.');
    }

    /** Pilihan kabupaten/kota dari daftar baku, dikelompokkan per provinsi. */
    private function wilayahOptions(): array
    {
        return Provinsi::with(['kabupatenKotas' => fn ($q) => $q->orderBy('nama')])->orderBy('kode')->get()
            ->map(fn (Provinsi $p) => [
                'id' => $p->id,
                'nama' => $p->nama,
                'kabupaten_kotas' => $p->kabupatenKotas->map(fn ($k) => ['id' => $k->id, 'nama' => $k->nama])->values(),
            ])->all();
    }
}
