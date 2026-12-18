<?php

namespace App\Http\Controllers\Pelaporan;

use App\Enums\Arah;
use App\Enums\StatusOperasional;
use App\Http\Controllers\Controller;
use App\Http\Requests\Pelaporan\PerjalananRequest;
use App\Models\Dokumentasi;
use App\Models\JadwalRutin;
use App\Models\KejadianMenonjol;
use App\Models\LaporanHarian;
use App\Models\Perjalanan;
use App\Models\Simpul;
use App\Models\Tempat;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

class LaporanHarianController extends Controller
{
    private const RIWAYAT_HARI = 30;

    private const NAMA_HARI = [1 => 'Senin', 2 => 'Selasa', 3 => 'Rabu', 4 => 'Kamis', 5 => 'Jumat', 6 => 'Sabtu', 7 => 'Minggu'];

    /**
     * Admin Pelaporan/superadmin: status pelaporan tiap Simpul aktif selama 7 hari berakhir di `?sampai=` (default hari ini).
     * Simpul dianggap melapor pada suatu hari bila Laporan Harian-nya memuat minimal satu Perjalanan atau dinyatakan
     * operator tanpa keberangkatan dan kedatangan; baris Laporan Harian saja tidak cukup, karena membuka laporan sudah membuatnya.
     */
    public function pilih(Request $request): Response
    {
        $hariIni = self::hariIni();
        $sampai = $hariIni;
        $param = (string) $request->query('sampai', '');
        if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $param) === 1) {
            try {
                $t = CarbonImmutable::createFromFormat('!Y-m-d', $param, 'Asia/Jakarta');
                if ($t->toDateString() === $param && $t->lte($hariIni)) {
                    $sampai = $t;
                }
            } catch (\Throwable) {
                // tanggal tidak valid: pakai hari ini
            }
        }

        $hari = collect(range(6, 0))->map(fn (int $n) => $sampai->subDays($n)->toDateString())->values();
        $lapor = LaporanHarian::whereBetween('tanggal', [$hari->first(), $hari->last()])->melapor()
            ->get(['simpul_id', 'tanggal'])
            ->groupBy('simpul_id')
            ->map(fn ($g) => $g->map(fn ($l) => $l->tanggal->toDateString())->flip());

        return Inertia::render('Laporan/Index', [
            'hari' => $hari,
            'hariIni' => $hariIni->toDateString(),
            'simpuls' => Simpul::where('is_active', true)->orderBy('moda')->orderBy('nama')->get()
                ->map(fn (Simpul $s) => [
                    'id' => $s->id,
                    'nama' => $s->nama,
                    'moda' => $s->moda->value,
                    'moda_label' => $s->moda->label(),
                    'melapor' => $hari->map(fn (string $t) => $lapor->get($s->id)?->has($t) ?? false)->values(),
                ]),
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
        DB::transaction(function () use ($laporan, $request) {
            $perjalanan = $laporan->perjalanans()->create($request->dataPerjalanan());
            $perjalanan->simpanPersinggahan($request->persinggahanIds());
        });
        $laporan->tandaiDiubah($request->user());

        return $this->kembali($laporan)->with('success', 'Perjalanan ditambahkan.');
    }

    /** Operator menyatakan hari itu memang tanpa keberangkatan dan kedatangan, sehingga tidak dihitung Belum Lapor. */
    public function selesaikanTanpaPerjalanan(Request $request, Simpul $simpul, string $tanggal): RedirectResponse
    {
        $laporan = $this->laporan($request, $simpul, $tanggal);
        abort_if($laporan->perjalanans()->exists(), 422, 'Laporan Harian sudah memuat Perjalanan.');

        $laporan->forceFill(['tanpa_perjalanan' => true])->save();
        $laporan->tandaiDiubah($request->user());

        return $this->kembali($laporan)->with('success', 'Laporan diselesaikan tanpa keberangkatan dan kedatangan.');
    }

    public function batalkanTanpaPerjalanan(Request $request, Simpul $simpul, string $tanggal): RedirectResponse
    {
        $laporan = $this->laporan($request, $simpul, $tanggal);

        $laporan->forceFill(['tanpa_perjalanan' => false])->save();
        $laporan->tandaiDiubah($request->user());

        return $this->kembali($laporan)->with('success', 'Penyelesaian tanpa perjalanan dibatalkan.');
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

            foreach ($sumber->perjalanans()->with('persinggahans')->orderBy('waktu')->orderBy('id')->get() as $p) {
                $salinan = $laporan->perjalanans()->create([
                    'arah' => $p->arah,
                    'tempat_lawan_id' => $p->tempat_lawan_id,
                    'kendaraan' => $p->kendaraan,
                    'waktu' => $p->waktu,
                    'penumpang' => 0,
                    'kargo_kg' => null,
                    'status' => StatusOperasional::Normal,
                ]);
                $salinan->simpanPersinggahan($p->persinggahans->pluck('id')->all());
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

    /** Buat Perjalanan dari Jadwal Rutin Simpul yang berlaku pada hari (WIB) Laporan Harian ini. */
    public function isiJadwal(Request $request, Simpul $simpul, string $tanggal): RedirectResponse
    {
        $laporan = $this->laporan($request, $simpul, $tanggal);
        $hari = $laporan->tanggal->dayOfWeekIso;

        $galat = DB::transaction(function () use ($laporan, $simpul, $request, $hari) {
            // Kunci baris laporan agar klik ganda tidak mengisi dua kali.
            LaporanHarian::whereKey($laporan->id)->lockForUpdate()->first();

            if ($laporan->perjalanans()->exists()) {
                return 'Laporan Harian tanggal ini sudah punya Perjalanan, tidak bisa diisi dari Jadwal Rutin.';
            }

            $baris = $simpul->jadwalRutins()->with('persinggahans')->orderBy('waktu')->orderBy('id')->get()
                ->filter(fn (JadwalRutin $j) => in_array($hari, $j->hari, true));

            if ($baris->isEmpty()) {
                return 'Tidak ada Jadwal Rutin yang berlaku pada hari '.self::NAMA_HARI[$hari].'.';
            }

            foreach ($baris as $j) {
                $perjalanan = $laporan->perjalanans()->create([
                    'arah' => $j->arah,
                    'tempat_lawan_id' => $j->tempat_lawan_id,
                    'kendaraan' => $j->kendaraan,
                    'waktu' => $j->waktu,
                    'penumpang' => 0,
                    'kargo_kg' => null,
                    'status' => StatusOperasional::Normal,
                ]);
                $perjalanan->simpanPersinggahan($j->persinggahans->pluck('id')->all());
            }
            $laporan->tandaiDiubah($request->user());

            return null;
        });

        if ($galat !== null) {
            return $this->kembali($laporan)->withErrors(['isiJadwal' => $galat]);
        }

        return $this->kembali($laporan)->with('success', 'Perjalanan diisi dari Jadwal Rutin.');
    }

    public function updatePerjalanan(PerjalananRequest $request, Perjalanan $perjalanan): RedirectResponse
    {
        $laporan = $this->izinkan($request->user(), $perjalanan->laporanHarian);
        DB::transaction(function () use ($perjalanan, $request) {
            $perjalanan->update($request->dataPerjalanan());
            $perjalanan->simpanPersinggahan($request->persinggahanIds());
        });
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

        // Melapor = memuat minimal satu Perjalanan atau dinyatakan tanpa perjalanan (barisnya sendiri dibuat saat laporan dibuka).
        $ada = LaporanHarian::where('simpul_id', $simpul->id)->melapor()->pluck('tanggal')
            ->map(fn ($t) => $t->toDateString())->flip();
        $hariIni = self::hariIni();
        $riwayat = collect(range(1, self::RIWAYAT_HARI))->map(function (int $n) use ($hariIni, $ada) {
            $t = $hariIni->subDays($n)->toDateString();

            return ['tanggal' => $t, 'belum_lapor' => ! $ada->has($t)];
        })->values();

        $perjalanans = $laporan->perjalanans()->with(['tempatLawan', 'persinggahans', 'tujuanDivert'])->orderBy('waktu')->orderBy('id')->get();
        $kodeSimpul = $simpul->tempat?->kode ?? $simpul->nama;

        return Inertia::render('Laporan/Show', [
            'kejadian' => KejadianMenonjol::where('simpul_id', $simpul->id)->where('tanggal', $laporan->tanggal->toDateString())
                ->with('dokumentasis')->orderBy('waktu')->orderBy('id')->get()->map(fn (KejadianMenonjol $k) => [
                    'id' => $k->id, 'waktu' => $k->waktu, 'judul' => $k->judul, 'uraian' => $k->uraian, 'is_hidden' => $k->is_hidden,
                    'dokumentasi' => $k->dokumentasis->map(fn (Dokumentasi $d) => $d->untuk($user))->values(),
                ]),
            'dokumentasi' => $laporan->dokumentasis->map(fn (Dokumentasi $d) => $d->untuk($user))->values(),
            'maksFoto' => Dokumentasi::MAKS_PER_INDUK,
            'bisaSembunyikan' => $pengelola,
            'simpul' => $simpul->only(['id', 'nama', 'tempat_id']),
            'laporan' => array_filter([
                'tanggal' => $laporan->tanggal->toDateString(),
                'catatan' => $laporan->catatan,
                'tanpa_perjalanan' => $laporan->tanpa_perjalanan,
                'diubah_oleh' => $pengelola ? $laporan->pengubah?->name : null,
                'diubah_pada' => $pengelola ? $laporan->diubah_pada?->setTimezone('Asia/Jakarta')->format('Y-m-d H:i') : null,
            ], fn ($v, $k) => $k === 'catatan' || $k === 'tanggal' || $v !== null, ARRAY_FILTER_USE_BOTH),
            'perjalanans' => $perjalanans->map(fn (Perjalanan $p) => [
                'id' => $p->id,
                'arah' => $p->arah->value,
                'tempat_lawan_id' => $p->tempat_lawan_id,
                'persinggahan' => $p->persinggahans->pluck('id')->all(),
                'rute' => $p->rute($kodeSimpul),
                'kendaraan' => $p->kendaraan,
                'waktu' => $p->waktu,
                'penumpang' => $p->penumpang,
                'kargo_kg' => $p->kargo_kg,
                'status' => $p->status->value,
                'menit_delay' => $p->menit_delay,
                'tujuan_divert_id' => $p->tujuan_divert_id,
                'tujuan_divert' => $p->tujuanDivert?->kode,
            ]),
            'ringkasan' => $laporan->ringkasan(),
            'riwayat' => $riwayat,
            'tempatOptions' => $this->tempatOptions($simpul, $perjalanans),
            'arahOptions' => array_map(fn (Arah $a) => ['value' => $a->value, 'label' => $a->label()], Arah::cases()),
            'statusOptions' => array_map(fn (StatusOperasional $s) => ['value' => $s->value, 'label' => $s->label()], StatusOperasional::cases()),
            'bisaPilihSimpul' => $pengelola,
        ]);
    }

    /**
     * Tempat semoda dengan Simpul yang aktif, yang paling sering dipakai Simpul ini (sebagai Tempat Lawan
     * atau Persinggahan) lebih dulu. Tempat nonaktif yang masih tercatat pada Perjalanan hari ini ikut disertakan.
     *
     * @param  Collection<int, Perjalanan>  $perjalanans
     * @return Collection<int, array{id: int, kode: string, nama: string, aktif: bool}>
     */
    private function tempatOptions(Simpul $simpul, Collection $perjalanans): Collection
    {
        $dipakai = $perjalanans->flatMap(fn (Perjalanan $p) => [$p->tempat_lawan_id, $p->tujuan_divert_id, ...$p->persinggahans->pluck('id')])->filter()->unique();

        $frekuensi = Perjalanan::query()
            ->join('laporan_harians', 'laporan_harians.id', '=', 'perjalanans.laporan_harian_id')
            ->where('laporan_harians.simpul_id', $simpul->id)
            ->whereNotNull('perjalanans.tempat_lawan_id')
            ->selectRaw('perjalanans.tempat_lawan_id as tempat_id, COUNT(*) as n')
            ->groupBy('perjalanans.tempat_lawan_id')
            ->pluck('n', 'tempat_id')
            ->all();
        $singgah = DB::table('persinggahans')
            ->join('perjalanans', 'perjalanans.id', '=', 'persinggahans.perjalanan_id')
            ->join('laporan_harians', 'laporan_harians.id', '=', 'perjalanans.laporan_harian_id')
            ->where('laporan_harians.simpul_id', $simpul->id)
            ->selectRaw('persinggahans.tempat_id as tempat_id, COUNT(*) as n')
            ->groupBy('persinggahans.tempat_id')
            ->pluck('n', 'tempat_id');
        foreach ($singgah as $id => $n) {
            $frekuensi[$id] = ($frekuensi[$id] ?? 0) + $n;
        }

        return Tempat::where('moda', $simpul->moda->value)
            ->where(fn ($q) => $q->where('is_active', true)->orWhereIn('id', $dipakai))
            ->get()
            ->sortBy([fn ($a, $b) => ($frekuensi[$b->id] ?? 0) <=> ($frekuensi[$a->id] ?? 0), ['nama', 'asc']])
            ->map(fn (Tempat $t) => ['id' => $t->id, 'kode' => $t->kode, 'nama' => $t->nama, 'aktif' => $t->is_active])
            ->values();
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
