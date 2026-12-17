<?php

namespace App\Http\Controllers\Pelaporan;

use App\Enums\Arah;
use App\Enums\StatusOperasional;
use App\Http\Controllers\Controller;
use App\Http\Requests\Pelaporan\PerjalananRequest;
use App\Models\Dokumentasi;
use App\Models\KejadianMenonjol;
use App\Models\LaporanHarian;
use App\Models\Perjalanan;
use App\Models\Simpul;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

class LaporanHarianController extends Controller
{
    private const RIWAYAT_HARI = 30;

    /** Admin Pelaporan/superadmin memilih Simpul dan tanggal. */
    public function pilih(): Response
    {
        return Inertia::render('Laporan/Pilih', [
            'simpuls' => Simpul::where('is_active', true)->orderBy('moda')->orderBy('nama')->get(['id', 'nama']),
            'tanggal' => self::hariIni()->toDateString(),
        ]);
    }

    public function show(Request $request, Simpul $simpul, string $tanggal): Response
    {
        return $this->tampilkan($request, $simpul, $tanggal);
    }

    /** Beranda Operator Simpul: Laporan Harian hari ini untuk Simpul-nya. */
    public function beranda(Request $request): Response
    {
        $simpul = $request->user()->simpul;
        abort_if($simpul === null, 403);

        return $this->tampilkan($request, $simpul, self::hariIni()->toDateString());
    }

    public function updateCatatan(Request $request, Simpul $simpul, string $tanggal): RedirectResponse
    {
        $laporan = $this->laporan($request, $simpul, $tanggal);
        $data = $request->validate(['catatan' => ['nullable', 'string', 'max:5000']]);

        $laporan->update($data);
        $laporan->tandaiDiubah($request->user());

        return $this->kembali($laporan)->with('success', 'Catatan disimpan.');
    }

    public function storePerjalanan(PerjalananRequest $request, Simpul $simpul, string $tanggal): RedirectResponse
    {
        $laporan = $this->laporan($request, $simpul, $tanggal);
        $laporan->perjalanans()->create($request->dataPerjalanan());
        $laporan->tandaiDiubah($request->user());

        return $this->kembali($laporan)->with('success', 'Perjalanan ditambahkan.');
    }

    /** Salin daftar Perjalanan dari Laporan Harian terdekat sebelumnya (status Normal, 0 penumpang, tanpa Kargo). */
    public function salin(Request $request, Simpul $simpul, string $tanggal): RedirectResponse
    {
        $laporan = $this->laporan($request, $simpul, $tanggal);

        $hasil = DB::transaction(function () use ($laporan, $simpul, $request) {
            // Kunci baris laporan agar klik ganda tidak menyalin dua kali.
            LaporanHarian::whereKey($laporan->id)->lockForUpdate()->first();

            if ($laporan->perjalanans()->exists()) {
                return 'Laporan Harian tanggal ini sudah punya Perjalanan, tidak bisa disalin.';
            }

            $sumber = LaporanHarian::where('simpul_id', $simpul->id)
                ->where('tanggal', '<', $laporan->tanggal->toDateString())
                ->whereHas('perjalanans')
                ->orderByDesc('tanggal')
                ->first();

            if ($sumber === null) {
                return 'Tidak ada Laporan Harian sebelumnya yang bisa disalin.';
            }

            foreach ($sumber->perjalanans()->orderBy('waktu')->orderBy('id')->get() as $p) {
                $laporan->perjalanans()->create([
                    'arah' => $p->arah,
                    'rute' => $p->rute,
                    'kendaraan' => $p->kendaraan,
                    'waktu' => $p->waktu,
                    'penumpang' => 0,
                    'kargo_kg' => null,
                    'status' => StatusOperasional::Normal,
                ]);
            }
            $laporan->tandaiDiubah($request->user());

            return $sumber;
        });

        if (is_string($hasil)) {
            return $this->kembali($laporan)->withErrors(['salin' => $hasil]);
        }
        $sumber = $hasil;

        return $this->kembali($laporan)->with('success', 'Perjalanan disalin dari '.$sumber->tanggal->toDateString().'.');
    }

    public function updatePerjalanan(PerjalananRequest $request, Perjalanan $perjalanan): RedirectResponse
    {
        $laporan = $this->izinkan($request->user(), $perjalanan->laporanHarian);
        $perjalanan->update($request->dataPerjalanan());
        $laporan->tandaiDiubah($request->user());

        return $this->kembali($laporan)->with('success', 'Perjalanan diperbarui.');
    }

    public function destroyPerjalanan(Request $request, Perjalanan $perjalanan): RedirectResponse
    {
        $laporan = $this->izinkan($request->user(), $perjalanan->laporanHarian);
        $perjalanan->delete();
        $laporan->tandaiDiubah($request->user());

        return $this->kembali($laporan)->with('success', 'Perjalanan dihapus.');
    }

    private function tampilkan(Request $request, Simpul $simpul, string $tanggal): Response
    {
        $laporan = $this->laporan($request, $simpul, $tanggal);
        $user = $request->user();
        $pengelola = $user->hasAnyRole(['admin-pelaporan', 'superadmin']);

        $ada = LaporanHarian::where('simpul_id', $simpul->id)->pluck('tanggal')
            ->map(fn ($t) => $t->toDateString())->flip();
        $hariIni = self::hariIni();
        $riwayat = collect(range(1, self::RIWAYAT_HARI))->map(function (int $n) use ($hariIni, $ada) {
            $t = $hariIni->subDays($n)->toDateString();

            return ['tanggal' => $t, 'belum_lapor' => ! $ada->has($t)];
        })->values();

        return Inertia::render('Laporan/Show', [
            'kejadian' => KejadianMenonjol::where('simpul_id', $simpul->id)->where('tanggal', $laporan->tanggal->toDateString())
                ->with('dokumentasis')->orderBy('waktu')->orderBy('id')->get()->map(fn (KejadianMenonjol $k) => [
                    'id' => $k->id, 'waktu' => $k->waktu, 'judul' => $k->judul, 'uraian' => $k->uraian, 'is_hidden' => $k->is_hidden,
                    'dokumentasi' => $k->dokumentasis->map(fn (Dokumentasi $d) => $d->untuk($user))->values(),
                ]),
            'dokumentasi' => $laporan->dokumentasis->map(fn (Dokumentasi $d) => $d->untuk($user))->values(),
            'maksFoto' => Dokumentasi::MAKS_PER_INDUK,
            'bisaSembunyikan' => $pengelola,
            'simpul' => $simpul->only(['id', 'nama']),
            'laporan' => array_filter([
                'tanggal' => $laporan->tanggal->toDateString(),
                'catatan' => $laporan->catatan,
                'diubah_oleh' => $pengelola ? $laporan->pengubah?->name : null,
                'diubah_pada' => $pengelola ? $laporan->diubah_pada?->setTimezone('Asia/Jakarta')->format('Y-m-d H:i') : null,
            ], fn ($v, $k) => $k === 'catatan' || $k === 'tanggal' || $v !== null, ARRAY_FILTER_USE_BOTH),
            'perjalanans' => $laporan->perjalanans()->orderBy('waktu')->orderBy('id')->get()->map(fn (Perjalanan $p) => [
                'id' => $p->id,
                'arah' => $p->arah->value,
                'rute' => $p->rute,
                'kendaraan' => $p->kendaraan,
                'waktu' => $p->waktu,
                'penumpang' => $p->penumpang,
                'kargo_kg' => $p->kargo_kg,
                'status' => $p->status->value,
                'menit_delay' => $p->menit_delay,
                'tujuan_divert' => $p->tujuan_divert,
            ]),
            'ringkasan' => $laporan->ringkasan(),
            'riwayat' => $riwayat,
            'saranRute' => Perjalanan::whereHas('laporanHarian', fn ($q) => $q->where('simpul_id', $simpul->id))
                ->distinct()->orderBy('rute')->pluck('rute')->values(),
            'arahOptions' => array_map(fn (Arah $a) => ['value' => $a->value, 'label' => $a->label()], Arah::cases()),
            'statusOptions' => array_map(fn (StatusOperasional $s) => ['value' => $s->value, 'label' => $s->label()], StatusOperasional::cases()),
            'bisaPilihSimpul' => $pengelola,
        ]);
    }

    /** Izin akses lalu ambil (atau buat) Laporan Harian untuk Simpul dan tanggal. */
    private function laporan(Request $request, Simpul $simpul, string $tanggal): LaporanHarian
    {
        $this->izinkanSimpul($request->user(), $simpul->id);
        $tgl = self::parseTanggal($tanggal);

        return LaporanHarian::firstOrCreate(['simpul_id' => $simpul->id, 'tanggal' => $tgl->toDateString()]);
    }

    private function izinkan(User $user, LaporanHarian $laporan): LaporanHarian
    {
        $this->izinkanSimpul($user, $laporan->simpul_id);

        return $laporan;
    }

    private function izinkanSimpul(User $user, int $simpulId): void
    {
        if ($user->hasAnyRole(['admin-pelaporan', 'superadmin'])) {
            return;
        }
        abort_unless($user->hasRole('operator-simpul') && (int) $user->simpul_id === $simpulId, 403);
    }

    private function kembali(LaporanHarian $laporan): RedirectResponse
    {
        return redirect('/pelaporan/laporan/'.$laporan->simpul_id.'/'.$laporan->tanggal->toDateString());
    }

    public static function hariIni(): CarbonImmutable
    {
        return CarbonImmutable::now('Asia/Jakarta')->startOfDay();
    }

    /** Tanggal valid YYYY-MM-DD dan tidak di masa depan (WIB); selain itu 404. */
    public static function parseTanggal(string $tanggal): CarbonImmutable
    {
        abort_unless(preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggal) === 1, 404);
        try {
            $tgl = CarbonImmutable::createFromFormat('!Y-m-d', $tanggal, 'Asia/Jakarta');
        } catch (\Throwable) {
            abort(404);
        }
        abort_if($tgl->toDateString() !== $tanggal || $tgl->gt(self::hariIni()), 404);

        return $tgl;
    }
}
