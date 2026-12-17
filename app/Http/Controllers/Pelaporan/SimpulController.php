<?php

namespace App\Http\Controllers\Pelaporan;

use App\Enums\Moda;
use App\Http\Controllers\Controller;
use App\Http\Requests\Pelaporan\SimpulRequest;
use App\Models\Provinsi;
use App\Models\Simpul;
use App\Models\Tempat;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class SimpulController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Simpul/Index', [
            'simpuls' => Simpul::with(['kabupatenKota.provinsi', 'tempat'])->orderBy('moda')->orderBy('nama')->get()->map(fn (Simpul $s) => [
                'id' => $s->id,
                'nama' => $s->nama,
                'moda' => $s->moda->value,
                'moda_label' => $s->moda->label(),
                'tempat' => $s->tempat ? "{$s->tempat->nama} ({$s->tempat->kode})" : null,
                'kabupaten_kota' => $s->kabupatenKota?->nama,
                'provinsi' => $s->kabupatenKota?->provinsi->nama,
                'is_active' => $s->is_active,
            ]),
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('Simpul/Form', ['simpul' => null, 'modaOptions' => Moda::options(), 'wilayahOptions' => $this->wilayahOptions(), 'tempatOptions' => $this->tempatOptions()]);
    }

    public function store(SimpulRequest $request): RedirectResponse
    {
        Simpul::create($request->validated());

        return redirect()->route('pelaporan.simpul.index')->with('success', 'Simpul ditambahkan.');
    }

    public function edit(Simpul $simpul): Response
    {
        return Inertia::render('Simpul/Form', [
            'simpul' => $simpul->only(['id', 'nama', 'moda', 'kabupaten_kota_id', 'tempat_id']),
            'modaOptions' => Moda::options(),
            'wilayahOptions' => $this->wilayahOptions(),
            'tempatOptions' => $this->tempatOptions($simpul),
        ]);
    }

    public function update(SimpulRequest $request, Simpul $simpul): RedirectResponse
    {
        $simpul->update($request->validated());

        return redirect()->route('pelaporan.simpul.index')->with('success', 'Simpul diperbarui.');
    }

    /** Tempat aktif untuk dipilih, ditambah Tempat milik Simpul ini sendiri bila sudah nonaktif. */
    private function tempatOptions(?Simpul $simpul = null): array
    {
        return Tempat::where('is_active', true)
            ->when($simpul?->tempat_id, fn ($q, $id) => $q->orWhere('id', $id))
            ->orderBy('kode')->get()
            ->map(fn (Tempat $t) => ['id' => $t->id, 'kode' => $t->kode, 'nama' => $t->nama, 'moda' => $t->moda->value])
            ->all();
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

    public function nonaktifkan(Simpul $simpul): RedirectResponse
    {
        $simpul->update(['is_active' => false]);

        return redirect()->route('pelaporan.simpul.index')->with('success', 'Simpul dinonaktifkan.');
    }

    public function aktifkan(Simpul $simpul): RedirectResponse
    {
        $simpul->update(['is_active' => true]);

        return redirect()->route('pelaporan.simpul.index')->with('success', 'Simpul diaktifkan kembali.');
    }
}
