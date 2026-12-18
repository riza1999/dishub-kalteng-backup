<?php

namespace App\Http\Controllers\Pelaporan;

use App\Http\Controllers\Controller;
use App\Http\Requests\Pelaporan\PoskoRequest;
use App\Models\Posko;
use App\Models\Provinsi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

/** Pengelolaan Posko oleh Operator Posko (daerahnya sendiri) dan Admin Pelaporan (semua daerah). */
class PoskoController extends Controller
{
    private const INDEX = '/pelaporan/kelola-posko';

    public function index(Request $request): Response
    {
        $user = $request->user();
        $pengelola = $user->hasAnyRole(['admin-pelaporan', 'superadmin']);
        abort_if(! $pengelola && $user->kabupaten_kota_id === null, 403);

        $filter = $pengelola && $request->filled('kabupaten_kota_id') ? (int) $request->query('kabupaten_kota_id') : null;
        $daerahId = $pengelola ? $filter : $user->kabupaten_kota_id;

        $poskos = Posko::with(['kabupatenKota', 'masaOperasionals'])
            ->dapatDikelola($user)
            ->when($daerahId, fn ($q, $id) => $q->where('poskos.kabupaten_kota_id', $id))
            ->orderBy('nama')->orderBy('id')->get();

        return Inertia::render('Posko/Index', [
            'bisaPilihDaerah' => $pengelola,
            'daerah' => $pengelola ? null : $user->kabupatenKota->only(['id', 'nama']),
            'filters' => ['kabupaten_kota_id' => $filter],
            'wilayahOptions' => $pengelola ? $this->wilayahOptions() : [],
            'poskos' => $poskos->map(fn (Posko $p) => [
                'id' => $p->id,
                'nama' => $p->nama,
                'kabupaten_kota_id' => $p->kabupaten_kota_id,
                'kabupaten_kota' => $p->kabupatenKota->nama,
                'keterangan_lokasi' => $p->keterangan_lokasi,
                'latitude' => $p->latitude,
                'longitude' => $p->longitude,
                'is_active' => $p->is_active,
                'jumlah_masa' => $p->masaOperasionals->count(),
            ]),
        ]);
    }

    public function store(PoskoRequest $request): RedirectResponse
    {
        abort_if($request->validated('kabupaten_kota_id') === null || $request->user()->posko_id !== null, 403);
        Posko::create($request->validated());

        return redirect(self::INDEX)->with('success', 'Posko ditambahkan.');
    }

    public function update(PoskoRequest $request, Posko $posko): RedirectResponse
    {
        $posko->update($request->validated());

        return redirect(self::INDEX)->with('success', 'Posko diperbarui.');
    }

    public function nonaktifkan(Posko $posko): RedirectResponse
    {
        Gate::authorize('kelola', $posko);
        $posko->update(['is_active' => false]);

        return redirect(self::INDEX)->with('success', 'Posko dinonaktifkan.');
    }

    public function aktifkan(Posko $posko): RedirectResponse
    {
        Gate::authorize('kelola', $posko);
        $posko->update(['is_active' => true]);

        return redirect(self::INDEX)->with('success', 'Posko diaktifkan kembali.');
    }

    /** Pilihan kabupaten/kota: hanya Kalimantan Tengah. */
    private function wilayahOptions(): array
    {
        return Provinsi::where('nama', 'Kalimantan Tengah')->with(['kabupatenKotas' => fn ($q) => $q->orderBy('nama')])->orderBy('kode')->get()
            ->map(fn (Provinsi $p) => [
                'id' => $p->id,
                'nama' => $p->nama,
                'kabupaten_kotas' => $p->kabupatenKotas->map(fn ($k) => ['id' => $k->id, 'nama' => $k->nama])->values(),
            ])->all();
    }
}
