<?php

namespace App\Http\Controllers\Pelaporan;

use App\Enums\Arah;
use App\Http\Controllers\Controller;
use App\Http\Requests\Pelaporan\JadwalRutinRequest;
use App\Models\JadwalRutin;
use App\Models\Simpul;
use App\Models\Tempat;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

class JadwalRutinController extends Controller
{
    /** Operator ke Jadwal Rutin Simpul-nya; pengelola melihat daftar semua Simpul beserta jumlah jadwalnya. */
    public function arahkan(Request $request): RedirectResponse|Response
    {
        $user = $request->user();
        if ($user->hasAnyRole(['admin-pelaporan', 'superadmin'])) {
            return Inertia::render('JadwalRutin/Daftar', [
                'simpuls' => Simpul::withCount('jadwalRutins')->orderBy('moda')->orderBy('nama')->get()
                    ->map(fn (Simpul $s) => [
                        'id' => $s->id,
                        'nama' => $s->nama,
                        'moda' => $s->moda->value,
                        'moda_label' => $s->moda->label(),
                        'is_active' => $s->is_active,
                        'jumlah_jadwal' => $s->jadwal_rutins_count,
                    ]),
            ]);
        }

        abort_if($user->simpul === null, 404);

        return redirect('/pelaporan/jadwal-rutin/'.$user->simpul->id);
    }

    public function index(Request $request, Simpul $simpul): Response
    {
        Gate::authorize('kelola', [JadwalRutin::class, $simpul]);
        $pengelola = $request->user()->hasAnyRole(['admin-pelaporan', 'superadmin']);
        $kodeSimpul = $simpul->tempat?->kode ?? $simpul->nama;
        $jadwals = $simpul->jadwalRutins()->with(['tempatLawan', 'persinggahans'])->orderBy('waktu')->orderBy('id')->get();
        $dipakai = $jadwals->flatMap(fn (JadwalRutin $j) => [$j->tempat_lawan_id, ...$j->persinggahans->pluck('id')])->filter()->unique();

        return Inertia::render('JadwalRutin/Index', [
            'simpul' => $simpul->only(['id', 'nama', 'tempat_id']),
            'simpuls' => $pengelola
                ? Simpul::where('is_active', true)->orderBy('moda')->orderBy('nama')->get(['id', 'nama'])
                : [],
            'bisaPilihSimpul' => $pengelola,
            'jadwals' => $jadwals->map(fn (JadwalRutin $j) => [
                'id' => $j->id,
                'arah' => $j->arah->value,
                'tempat_lawan_id' => $j->tempat_lawan_id,
                'persinggahan' => $j->persinggahans->pluck('id')->all(),
                'rute' => $j->rute($kodeSimpul),
                'kendaraan' => $j->kendaraan,
                'waktu' => $j->waktu,
                'hari' => $j->hari,
            ]),
            // Tempat semoda yang aktif; yang nonaktif tetap muncul bila masih dipakai baris yang ada.
            'tempatOptions' => Tempat::where('moda', $simpul->moda->value)
                ->where(fn ($q) => $q->where('is_active', true)->orWhereIn('id', $dipakai))
                ->orderBy('nama')->get()
                ->map(fn (Tempat $t) => ['id' => $t->id, 'kode' => $t->kode, 'nama' => $t->nama, 'aktif' => $t->is_active])
                ->values(),
            'arahOptions' => array_map(fn (Arah $a) => ['value' => $a->value, 'label' => $a->label()], Arah::cases()),
        ]);
    }

    public function store(JadwalRutinRequest $request, Simpul $simpul): RedirectResponse
    {
        DB::transaction(function () use ($request, $simpul) {
            $jadwal = $simpul->jadwalRutins()->create($request->dataJadwal());
            $jadwal->simpanPersinggahan($request->persinggahanIds());
        });

        return $this->kembali($simpul)->with('success', 'Jadwal Rutin ditambahkan.');
    }

    public function update(JadwalRutinRequest $request, Simpul $simpul, JadwalRutin $jadwal): RedirectResponse
    {
        abort_unless($jadwal->simpul_id === $simpul->id, 404);
        DB::transaction(function () use ($request, $jadwal) {
            $jadwal->update($request->dataJadwal());
            $jadwal->simpanPersinggahan($request->persinggahanIds());
        });

        return $this->kembali($simpul)->with('success', 'Jadwal Rutin diperbarui.');
    }

    public function destroy(Simpul $simpul, JadwalRutin $jadwal): RedirectResponse
    {
        Gate::authorize('kelola', [JadwalRutin::class, $simpul]);
        abort_unless($jadwal->simpul_id === $simpul->id, 404);
        $jadwal->delete();

        return $this->kembali($simpul)->with('success', 'Jadwal Rutin dihapus.');
    }

    private function kembali(Simpul $simpul): RedirectResponse
    {
        return redirect('/pelaporan/jadwal-rutin/'.$simpul->id);
    }
}
