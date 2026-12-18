<?php

namespace App\Pelaporan;

use App\Enums\Moda;
use App\Enums\StatusOperasional;
use App\Models\Dokumentasi;
use App\Models\KejadianMenonjol;
use App\Models\LaporanHarian;
use App\Models\LaporanPosko;
use App\Models\PeriodePemantauan;
use App\Models\Perjalanan;
use App\Models\Simpul;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

/**
 * Rekap Pelaporan: satu-satunya tempat angka dashboard dihitung (filter -> hasil).
 * Hanya memakai kolom biasa (tanpa fungsi tanggal khusus DB) agar jalan di SQLite dan MySQL.
 * hitung() sengaja hanya angka; Catatan dan daftar Perjalanan hanya lewat rincianInternal().
 */
class RekapPelaporan
{
    public const MAKS_HARI = 366;

    public const DEFAULT_HARI = 7;

    /** Nilai ?kelompok= yang sah untuk Rute; yang pertama menjadi default. */
    public const KELOMPOK_RUTE = ['tempat', 'kabupaten_kota', 'provinsi'];

    /** Bentuk filter dari query string; nilai tidak valid jatuh ke default. */
    public static function filterDariQuery(array $query, ?CarbonImmutable $sekarang = null): FilterRekap
    {
        $hariIni = ($sekarang ?? CarbonImmutable::now('Asia/Jakarta'))->setTimezone('Asia/Jakarta')->startOfDay();

        // Periode Pemantauan menentukan rentang: dipilih lewat ?periode=, atau otomatis
        // (yang mencakup hari ini) bila tidak ada filter tanggal sama sekali.
        $periode = self::periodeDariQuery($query, $hariIni);
        if ($periode) {
            $query['dari'] = $periode->tanggal_mulai->format('Y-m-d');
            $query['sampai'] = $periode->tanggal_selesai->format('Y-m-d');
        }

        $sampai = self::tanggal($query['sampai'] ?? null) ?? $hariIni;
        if ($sampai->greaterThan($hariIni)) {
            $sampai = $hariIni;
        }
        $dari = self::tanggal($query['dari'] ?? null) ?? $sampai->subDays(self::DEFAULT_HARI - 1);
        if ($dari->greaterThan($sampai)) {
            $dari = $sampai->subDays(self::DEFAULT_HARI - 1);
        }
        if ($dari->diffInDays($sampai) >= self::MAKS_HARI) {
            $dari = $sampai->subDays(self::MAKS_HARI - 1);
        }

        $simpul = $query['simpul'] ?? null;
        $kabupatenKota = $query['kabupaten_kota'] ?? null;

        return new FilterRekap(
            dari: $dari,
            sampai: $sampai,
            moda: is_string($query['moda'] ?? null) ? Moda::tryFrom($query['moda']) : null,
            simpulId: is_string($simpul) && ctype_digit($simpul) ? (int) $simpul : null,
            periodeId: $periode?->id,
            kelompok: is_string($query['kelompok'] ?? null) && in_array($query['kelompok'], self::KELOMPOK_RUTE, true)
                ? $query['kelompok'] : 'tempat',
            kabupatenKotaId: is_string($kabupatenKota) && ctype_digit($kabupatenKota) ? (int) $kabupatenKota : null,
        );
    }

    private static function periodeDariQuery(array $query, CarbonImmutable $hariIni): ?PeriodePemantauan
    {
        $id = $query['periode'] ?? null;
        if (is_string($id) && ctype_digit($id)) {
            $periode = PeriodePemantauan::find((int) $id);

            // Periode yang belum mulai belum punya data: jatuh ke default.
            return $periode && $periode->tanggal_mulai->format('Y-m-d') <= $hariIni->format('Y-m-d') ? $periode : null;
        }

        if (isset($query['dari']) || isset($query['sampai'])) {
            return null;
        }

        return PeriodePemantauan::yangMencakup($hariIni);
    }

    /**
     * @return array{
     *   total: array{penumpang: array, kargo: array, armada: array},
     *   tren: array<int, array<string, int|string>>,
     *   tren_armada: array<int, array<string, int|string>>,
     *   tren_kargo: array<int, array<string, int|string>>,
     *   simpul: array<int, array<string, mixed>>,
     *   rute: array{kelompok: string, berangkat: array, datang: array}
     * }
     */
    public function hitung(FilterRekap $filter): array
    {
        $dari = $filter->dari->format('Y-m-d');
        $sampai = $filter->sampai->format('Y-m-d');

        $simpuls = Simpul::query()
            ->when($filter->moda, fn ($q, $moda) => $q->where('moda', $moda->value))
            ->when($filter->simpulId, fn ($q, $id) => $q->where('id', $id))
            ->orderBy('nama')->orderBy('id')
            ->get()->keyBy('id');

        $baris = Perjalanan::query()
            ->join('laporan_harians', 'laporan_harians.id', '=', 'perjalanans.laporan_harian_id')
            ->whereIn('laporan_harians.simpul_id', $simpuls->keys())
            ->whereBetween('laporan_harians.tanggal', [$dari, $sampai])
            ->groupBy('laporan_harians.simpul_id', 'laporan_harians.tanggal', 'perjalanans.arah', 'perjalanans.status')
            ->selectRaw('laporan_harians.simpul_id as simpul_id, laporan_harians.tanggal as tanggal, perjalanans.arah as arah, perjalanans.status as status')
            ->selectRaw('COUNT(*) as jumlah, COALESCE(SUM(perjalanans.penumpang), 0) as penumpang, COALESCE(SUM(perjalanans.kargo_kg), 0) as kargo')
            ->toBase()
            ->get();

        // Melapor = memuat minimal satu Perjalanan atau dinyatakan operator tanpa perjalanan; laporan kosong biasa Belum Lapor.
        $laporanAda = LaporanHarian::query()
            ->melapor()
            ->whereIn('simpul_id', $simpuls->keys())
            ->whereBetween('tanggal', [$dari, $sampai])
            ->get(['simpul_id', 'tanggal'])
            ->groupBy('simpul_id')
            ->map(fn ($g) => $g->map(fn ($l) => $l->tanggal->format('Y-m-d'))->flip());

        $total = ['penumpang' => $this->nolArah(), 'kargo' => $this->nolArah(), 'armada' => $this->nolArah()];
        $perSimpul = [];
        $tren = [];
        for ($t = $filter->dari; $t->lessThanOrEqualTo($filter->sampai); $t = $t->addDay()) {
            $tren[$t->format('Y-m-d')] = ['tanggal' => $t->format('Y-m-d')] + array_fill_keys(array_column(Moda::cases(), 'value'), 0);
        }
        $trenArmada = $trenKargo = $tren;

        foreach ($baris as $b) {
            $simpul = $simpuls[$b->simpul_id];
            $arah = $b->arah;
            $tgl = substr((string) $b->tanggal, 0, 10);

            $total['penumpang'][$arah] += (int) $b->penumpang;
            $total['kargo'][$arah] += (int) $b->kargo;
            $total['armada'][$arah] += (int) $b->jumlah;

            $perSimpul[$b->simpul_id][$b->status] = ($perSimpul[$b->simpul_id][$b->status] ?? 0) + (int) $b->jumlah;
            $tren[$tgl][$simpul->moda->value] += (int) $b->penumpang;
            $trenArmada[$tgl][$simpul->moda->value] += (int) $b->jumlah;
            $trenKargo[$tgl][$simpul->moda->value] += (int) $b->kargo;
        }
        foreach ($total as $k => $v) {
            $total[$k]['gabungan'] = $v['berangkat'] + $v['datang'];
        }

        $semuaTanggal = array_keys($tren);
        $tabel = [];
        foreach ($simpuls as $simpul) {
            $status = [];
            foreach (StatusOperasional::cases() as $s) {
                $status[$s->value] = $perSimpul[$simpul->id][$s->value] ?? 0;
            }
            $armada = array_sum($status);
            $adaLaporan = $laporanAda[$simpul->id] ?? collect();

            // Simpul nonaktif hanya tampil bila punya data pada rentang ini.
            if (! $simpul->is_active && $adaLaporan->isEmpty()) {
                continue;
            }

            $tabel[] = [
                'id' => $simpul->id,
                'nama' => $simpul->nama,
                'moda' => $simpul->moda->value,
                'moda_label' => $simpul->moda->label(),
                'aktif' => $simpul->is_active,
                'latitude' => $simpul->latitude,
                'longitude' => $simpul->longitude,
                'armada' => $armada,
                'status' => $status,
                'belum_lapor' => $simpul->is_active
                    ? array_values(array_filter($semuaTanggal, fn ($tgl) => ! $adaLaporan->has($tgl)))
                    : [],
            ];
        }

        return ['total' => $total, 'tren' => array_values($tren), 'tren_armada' => array_values($trenArmada), 'tren_kargo' => array_values($trenKargo), 'simpul' => $tabel, 'rute' => $this->rute($filter)];
    }

    /**
     * Peringkat Tempat Lawan (atau kabupaten/kota, provinsi) menurut Penumpang dan Armada,
     * terpisah per arah. Tiap Perjalanan dihitung sekali menurut Tempat Lawan-nya;
     * Persinggahan tidak ikut. Hanya agregat, tanpa detail Perjalanan.
     *
     * @return array{kelompok: string, berangkat: array, datang: array}
     */
    private function rute(FilterRekap $filter): array
    {
        $kolom = match ($filter->kelompok) {
            'kabupaten_kota' => ['kabupaten_kotas.id', 'kabupaten_kotas.kode', 'kabupaten_kotas.nama'],
            'provinsi' => ['provinsis.id', 'provinsis.kode', 'provinsis.nama'],
            default => ['tempats.id', 'tempats.kode', 'tempats.nama'],
        };

        $query = Perjalanan::query()
            ->join('laporan_harians', 'laporan_harians.id', '=', 'perjalanans.laporan_harian_id')
            ->join('simpuls', 'simpuls.id', '=', 'laporan_harians.simpul_id')
            ->join('tempats', 'tempats.id', '=', 'perjalanans.tempat_lawan_id')
            ->whereBetween('laporan_harians.tanggal', [$filter->dari->format('Y-m-d'), $filter->sampai->format('Y-m-d')])
            ->when($filter->moda, fn ($q, $moda) => $q->where('simpuls.moda', $moda->value))
            ->when($filter->simpulId, fn ($q, $id) => $q->where('simpuls.id', $id));

        if ($filter->kelompok !== 'tempat') {
            $query->join('kabupaten_kotas', 'kabupaten_kotas.id', '=', 'tempats.kabupaten_kota_id');
        }
        if ($filter->kelompok === 'provinsi') {
            $query->join('provinsis', 'provinsis.id', '=', 'kabupaten_kotas.provinsi_id');
        }

        $baris = $query
            ->groupBy('perjalanans.arah', ...$kolom)
            ->selectRaw("perjalanans.arah as arah, {$kolom[1]} as kode, {$kolom[2]} as nama")
            ->selectRaw('COUNT(*) as armada, COALESCE(SUM(perjalanans.penumpang), 0) as penumpang')
            ->toBase()
            ->get();

        $hasil = ['kelompok' => $filter->kelompok, 'berangkat' => [], 'datang' => []];
        foreach ($baris as $b) {
            $hasil[$b->arah][] = [
                'nama' => $b->nama,
                'kode' => $b->kode,
                'penumpang' => (int) $b->penumpang,
                'armada' => (int) $b->armada,
            ];
        }
        foreach (['berangkat', 'datang'] as $arah) {
            usort($hasil[$arah], fn (array $a, array $b) => [$b['penumpang'], $b['armada'], $a['nama'], $a['kode']]
                <=> [$a['penumpang'], $a['armada'], $b['nama'], $b['kode']]);
        }

        return $hasil;
    }

    /**
     * Perbandingan antartahun: hanya bila filter memilih sebuah Periode Pemantauan dan rentangnya
     * masih persis rentang Periode itu (atau sampai hari ini bila Periode masih berjalan), dan Periode itu punya Periode Pembanding. Hari dicocokkan
     * menurut label H±n, bukan tanggal kalender. Baris memuat setiap label Periode terpilih
     * (pembanding null bila Periode Pembanding tak punya label itu); total dan persen hanya
     * dari label yang ada di kedua Periode. Hanya agregat Gabungan.
     *
     * @return ?array{periode: array, pembanding: array, total: array, baris: array}
     */
    public function perbandingan(FilterRekap $filter): ?array
    {
        $periode = $filter->periodeId ? PeriodePemantauan::with('periodePembanding')->find($filter->periodeId) : null;
        $pembanding = $periode?->periodePembanding;
        // Periode yang masih berjalan berakhir hari ini (filter memotongnya); itu tetap "persis".
        $hariIni = CarbonImmutable::now('Asia/Jakarta')->format('Y-m-d');
        $akhir = min($periode?->tanggal_selesai->format('Y-m-d') ?? '', $hariIni);
        if (! $periode || ! $pembanding
            || $filter->dari->format('Y-m-d') !== $periode->tanggal_mulai->format('Y-m-d')
            || $filter->sampai->format('Y-m-d') !== $akhir) {
            return null;
        }

        $perLabel = function (PeriodePemantauan $p, string $sampai) use ($filter): array {
            $dari = $p->tanggal_mulai->format('Y-m-d');
            $agregat = Perjalanan::query()
                ->join('laporan_harians', 'laporan_harians.id', '=', 'perjalanans.laporan_harian_id')
                ->join('simpuls', 'simpuls.id', '=', 'laporan_harians.simpul_id')
                ->whereBetween('laporan_harians.tanggal', [$dari, $sampai])
                ->when($filter->moda, fn ($q, $moda) => $q->where('simpuls.moda', $moda->value))
                ->when($filter->simpulId, fn ($q, $id) => $q->where('simpuls.id', $id))
                ->groupBy('laporan_harians.tanggal')
                ->selectRaw('laporan_harians.tanggal as tanggal, COALESCE(SUM(perjalanans.penumpang), 0) as penumpang, COUNT(*) as armada, COALESCE(SUM(perjalanans.kargo_kg), 0) as kargo')
                ->toBase()->get()
                ->keyBy(fn ($b) => substr((string) $b->tanggal, 0, 10));

            $hasil = [];
            for ($t = CarbonImmutable::parse($dari); $t->format('Y-m-d') <= $sampai; $t = $t->addDay()) {
                $tgl = $t->format('Y-m-d');
                $b = $agregat[$tgl] ?? null;
                $hasil[$p->labelH($t)] = [
                    'tanggal' => $tgl,
                    'penumpang' => (int) ($b->penumpang ?? 0),
                    'armada' => (int) ($b->armada ?? 0),
                    'kargo' => (int) ($b->kargo ?? 0),
                ];
            }

            return $hasil;
        };

        $sekarang = $perLabel($periode, $akhir);
        $lalu = $perLabel($pembanding, $pembanding->tanggal_selesai->format('Y-m-d'));
        $ukuran = ['penumpang', 'armada', 'kargo'];

        $baris = [];
        $total = array_fill_keys($ukuran, ['sekarang' => 0, 'pembanding' => 0]);
        foreach ($sekarang as $label => $nilai) {
            $banding = $lalu[$label] ?? null;
            $baris[] = [
                'label' => $label,
                'tanggal' => $nilai['tanggal'],
                'sekarang' => array_intersect_key($nilai, array_flip($ukuran)),
                'pembanding' => $banding ? array_intersect_key($banding, array_flip($ukuran)) : null,
                'persen' => $banding ? array_combine($ukuran, array_map(fn ($u) => self::persen($nilai[$u], $banding[$u]), $ukuran)) : null,
            ];
            if ($banding) {
                foreach ($ukuran as $u) {
                    $total[$u]['sekarang'] += $nilai[$u];
                    $total[$u]['pembanding'] += $banding[$u];
                }
            }
        }
        foreach ($total as $u => $t) {
            $total[$u]['persen'] = self::persen($t['sekarang'], $t['pembanding']);
        }

        return [
            'periode' => ['id' => $periode->id, 'nama' => $periode->nama],
            'pembanding' => ['id' => $pembanding->id, 'nama' => $pembanding->nama],
            'total' => $total,
            'baris' => $baris,
        ];
    }

    /** Perubahan dalam persen (1 desimal); null bila pembanding 0. */
    private static function persen(int $sekarang, int $pembanding): ?float
    {
        return $pembanding === 0 ? null : round(($sekarang - $pembanding) / $pembanding * 100, 1);
    }

    /**
     * Kejadian Menonjol (Simpul dan Posko) yang tidak disembunyikan dalam rentang dan filter, terbaru dulu.
     * Filter Moda atau Simpul hanya berlaku untuk Simpul, jadi saat aktif kejadian Posko dikecualikan.
     *
     * Dengan $termasukTersembunyi (hanya Admin Pelaporan/superadmin) yang disembunyikan ikut,
     * ditandai `disembunyikan`.
     *
     * @return array<int, array{id: int, sumber: string, label: string, kabupaten_kota: ?string, tanggal: string, waktu: ?string, judul: string, uraian: string, disembunyikan?: bool}>
     */
    public function kejadianMenonjol(FilterRekap $filter, bool $termasukTersembunyi = false): array
    {
        return KejadianMenonjol::query()
            ->with(['simpul:id,nama', 'posko:id,nama,kabupaten_kota_id', 'posko.kabupatenKota:id,nama'])
            ->when(! $termasukTersembunyi, fn ($q) => $q->where('is_hidden', false))
            ->whereBetween('tanggal', [$filter->dari->format('Y-m-d'), $filter->sampai->format('Y-m-d')])
            ->where(fn ($q) => $this->kejadianSimpulAtauPosko($q, $filter))
            ->orderByDesc('tanggal')->orderByDesc('waktu')->orderByDesc('id')
            ->get()
            ->map(fn (KejadianMenonjol $k) => [
                'id' => $k->id,
                'tanggal' => $k->tanggal->format('Y-m-d'),
                'waktu' => $k->waktu,
                'judul' => $k->judul,
                'uraian' => $k->uraian,
            ] + $this->sumber($k) + ($termasukTersembunyi ? ['disembunyikan' => (bool) $k->is_hidden] : []))->all();
    }

    /** Kejadian milik Simpul yang lolos filter Moda/Simpul, atau milik Posko bila kedua filter itu tidak aktif. */
    private function kejadianSimpulAtauPosko($q, FilterRekap $filter): void
    {
        $q->whereHas('simpul', fn ($q) => $this->filterSimpul($q, $filter));
        if (! $filter->moda && ! $filter->simpulId) {
            $q->orWhereNotNull('posko_id');
        }
    }

    private function filterSimpul($q, FilterRekap $filter): void
    {
        $q->when($filter->moda, fn ($q, $moda) => $q->where('moda', $moda->value))
            ->when($filter->simpulId, fn ($q, $id) => $q->where('id', $id));
    }

    /**
     * Sumber sebuah Kejadian Menonjol atau Dokumentasi untuk label di dashboard: Simpul atau Posko (dengan kabupaten/kota).
     *
     * @return array{sumber: string, simpul: ?string, label: string, kabupaten_kota: ?string}
     */
    private function sumber(Model $induk): array
    {
        $posko = $induk instanceof KejadianMenonjol ? $induk->posko : ($induk instanceof LaporanPosko ? $induk->posko : null);
        if ($posko) {
            return ['sumber' => 'posko', 'simpul' => null, 'label' => $posko->nama, 'kabupaten_kota' => $posko->kabupatenKota?->nama];
        }

        return ['sumber' => 'simpul', 'simpul' => $induk->simpul->nama, 'label' => $induk->simpul->nama, 'kabupaten_kota' => null];
    }

    /**
     * Rincian internal: Catatan dan daftar Perjalanan per Laporan Harian, dikelompokkan per Simpul.
     * $batasSimpulId membatasi ke satu Simpul (Operator Simpul); filter yang memilih Simpul lain
     * menghasilkan daftar kosong, bukan data Simpul itu.
     *
     * @return array<int, array{id: int, nama: string, moda_label: string, laporan: array<int, array<string, mixed>>}>
     */
    public function rincianInternal(FilterRekap $filter, ?int $batasSimpulId = null): array
    {
        $laporans = LaporanHarian::query()
            ->with(['simpul.tempat', 'perjalanans' => fn ($q) => $q->with(['tempatLawan', 'persinggahans', 'tujuanDivert'])->orderBy('waktu')->orderBy('id')])
            ->whereBetween('tanggal', [$filter->dari->format('Y-m-d'), $filter->sampai->format('Y-m-d')])
            ->when($batasSimpulId, fn ($q, $id) => $q->where('simpul_id', $id))
            ->whereHas('simpul', fn ($q) => $q
                ->when($filter->moda, fn ($q, $moda) => $q->where('moda', $moda->value))
                ->when($filter->simpulId, fn ($q, $id) => $q->where('id', $id)))
            ->orderByDesc('tanggal')->orderBy('id')
            ->get();

        return $laporans->groupBy('simpul_id')
            ->map(fn ($grup, $simpul) => [
                'id' => (int) $simpul,
                'nama' => $grup->first()->simpul->nama,
                'moda_label' => $grup->first()->simpul->moda->label(),
                'laporan' => $grup->map(fn (LaporanHarian $l) => [
                    'tanggal' => $l->tanggal->format('Y-m-d'),
                    'catatan' => $l->catatan,
                    'perjalanan' => $l->perjalanans->map(fn (Perjalanan $p) => [
                        'id' => $p->id,
                        'arah' => $p->arah->value,
                        'rute' => $p->rute($l->simpul->tempat?->kode ?? $l->simpul->nama),
                        'kendaraan' => $p->kendaraan,
                        'waktu' => $p->waktu,
                        'status' => $p->status->value,
                        'menit_delay' => $p->menit_delay,
                        'tujuan_divert' => $p->tujuanDivert?->kode,
                    ])->all(),
                ])->values()->all(),
            ])
            ->sortBy(fn (array $s) => mb_strtolower($s['nama']).sprintf('%012d', $s['id']))
            ->values()->all();
    }

    /**
     * Galeri Dokumentasi (Simpul dan Posko) dalam rentang dan filter, terbaru dulu. Foto Kejadian Menonjol
     * yang disembunyikan tidak ikut. Filter Moda atau Simpul mengecualikan Dokumentasi Posko.
     *
     * @return array<int, array{id: int, url: string, sumber: string, label: string, kabupaten_kota: ?string, tanggal: string}>
     */
    public function dokumentasi(FilterRekap $filter): array
    {
        $dari = $filter->dari->format('Y-m-d');
        $sampai = $filter->sampai->format('Y-m-d');
        $filterAktif = $filter->moda || $filter->simpulId;

        $tipe = $filterAktif
            ? [LaporanHarian::class, KejadianMenonjol::class]
            : [LaporanHarian::class, KejadianMenonjol::class, LaporanPosko::class];

        return Dokumentasi::query()
            ->whereHasMorph('dokumentable', $tipe,
                function ($q, string $jenis) use ($dari, $sampai, $filter) {
                    $q->whereBetween('tanggal', [$dari, $sampai]);
                    if ($jenis === KejadianMenonjol::class) {
                        $q->where('is_hidden', false)->where(fn ($q) => $this->kejadianSimpulAtauPosko($q, $filter));
                    } elseif ($jenis === LaporanHarian::class) {
                        $q->whereHas('simpul', fn ($q) => $this->filterSimpul($q, $filter));
                    }
                })
            ->with(['dokumentable' => fn (MorphTo $m) => $m->morphWith([
                LaporanHarian::class => ['simpul:id,nama'],
                KejadianMenonjol::class => ['simpul:id,nama', 'posko:id,nama,kabupaten_kota_id', 'posko.kabupatenKota:id,nama'],
                LaporanPosko::class => ['posko:id,nama,kabupaten_kota_id', 'posko.kabupatenKota:id,nama'],
            ])])
            ->get()
            ->sortByDesc(fn (Dokumentasi $d) => $d->dokumentable->tanggal->format('Y-m-d').sprintf('%012d', $d->id))
            ->map(fn (Dokumentasi $d) => [
                'id' => $d->id,
                'url' => $d->url(),
                'tanggal' => $d->dokumentable->tanggal->format('Y-m-d'),
            ] + $this->sumber($d->dokumentable))->values()->all();
    }

    /** @return array{berangkat: int, datang: int, gabungan: int} */
    private function nolArah(): array
    {
        return ['berangkat' => 0, 'datang' => 0, 'gabungan' => 0];
    }

    private static function tanggal(mixed $nilai): ?CarbonImmutable
    {
        if (! is_string($nilai) || ! preg_match('/^\d{4}-\d{2}-\d{2}$/', $nilai)) {
            return null;
        }
        try {
            $t = CarbonImmutable::createFromFormat('!Y-m-d', $nilai, 'Asia/Jakarta');
        } catch (\Throwable) {
            return null;
        }

        return $t && $t->format('Y-m-d') === $nilai ? $t : null;
    }
}
