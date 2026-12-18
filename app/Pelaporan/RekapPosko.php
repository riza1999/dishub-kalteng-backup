<?php

namespace App\Pelaporan;

use App\Enums\KondisiCuaca;
use App\Enums\KondisiLaluLintas;
use App\Models\Instansi;
use App\Models\KabupatenKota;
use App\Models\LaporanPosko;
use App\Models\Posko;
use Carbon\CarbonImmutable;

/**
 * Rekap Posko: angka tab Posko di dashboard publik (filter -> hasil), di samping RekapPelaporan untuk Simpul.
 * Filter Moda dan Simpul tidak berlaku. Catatan Petugas sengaja tidak pernah dibaca di sini.
 */
class RekapPosko
{
    private const PELAYANAN = ['pengunjung_posko', 'pelayanan_kesehatan', 'pelayanan_informasi', 'penggunaan_rest_area'];

    /** Daerah yang punya Posko, untuk pilihan filter kabupaten/kota. */
    public function opsiKabupatenKota(): array
    {
        return KabupatenKota::whereIn('id', Posko::query()->select('kabupaten_kota_id'))
            ->orderBy('nama')->get(['id', 'nama'])
            ->map(fn (KabupatenKota $k) => ['id' => $k->id, 'nama' => $k->nama])->all();
    }

    public function hitung(FilterRekap $filter): array
    {
        $dari = $filter->dari->format('Y-m-d');
        $sampai = $filter->sampai->format('Y-m-d');

        $poskos = Posko::query()
            ->with(['kabupatenKota:id,nama', 'masaOperasionals'])
            ->where('is_active', true)
            ->when($filter->kabupatenKotaId, fn ($q, $id) => $q->where('kabupaten_kota_id', $id))
            ->whereHas('masaOperasionals', fn ($q) => $q->where('tanggal_mulai', '<=', $sampai)->where('tanggal_selesai', '>=', $dari))
            ->orderBy('nama')->orderBy('id')
            ->get();

        $laporans = LaporanPosko::query()
            ->melapor()
            ->with('personils')
            ->whereIn('posko_id', $poskos->modelKeys())
            ->whereBetween('tanggal', [$dari, $sampai])
            ->orderByDesc('tanggal')
            ->get(['id', 'posko_id', 'tanggal', 'kondisi_lalu_lintas', 'kondisi_cuaca', ...self::PELAYANAN])
            ->groupBy('posko_id');

        $pelayanan = array_fill_keys(self::PELAYANAN, 0);
        $personilHarian = [];          // tanggal => total semua Instansi
        $instansiHarian = [];          // instansi_id => tanggal => jumlah
        $perPosko = [];

        foreach ($poskos as $posko) {
            $hari = [];
            $kondisiTerakhir = null;
            foreach ($laporans[$posko->id] ?? [] as $l) {
                $tgl = $l->tanggal->format('Y-m-d');
                $total = 0;
                foreach ($l->personils as $p) {
                    $total += $p->jumlah;
                    $instansiHarian[$p->instansi_id][$tgl] = ($instansiHarian[$p->instansi_id][$tgl] ?? 0) + $p->jumlah;
                }
                $personilHarian[$tgl] = ($personilHarian[$tgl] ?? 0) + $total;
                $baris = [];
                foreach (self::PELAYANAN as $kolom) {
                    $pelayanan[$kolom] += (int) $l->{$kolom};
                    $baris[$kolom] = (int) $l->{$kolom};
                }
                $hari[] = [
                    'tanggal' => $tgl,
                    'kondisi_lalu_lintas' => $l->kondisi_lalu_lintas->label(),
                    'kondisi_cuaca' => $l->kondisi_cuaca->label(),
                    'personil_total' => $total,
                    'pelayanan' => $baris,
                ];
                if ($tgl === $sampai) {
                    $kondisiTerakhir = ['tanggal' => $tgl, 'value' => $l->kondisi_lalu_lintas->value, 'label' => $l->kondisi_lalu_lintas->label()];
                }
            }
            $perPosko[$posko->kabupaten_kota_id][] = [
                'id' => $posko->id,
                'nama' => $posko->nama,
                'keterangan_lokasi' => $posko->keterangan_lokasi,
                'kondisi_terakhir' => $kondisiTerakhir,
                'belum_lapor' => $this->belumLapor($posko, $filter, collect($hari)->pluck('tanggal')->flip()),
                'hari' => $hari,
            ];
        }

        $instansis = Instansi::whereIn('id', array_keys($instansiHarian))->orderBy('urutan')->orderBy('id')->get();

        return [
            'ringkasan' => [
                'posko_aktif' => $poskos->count(),
                'personil_terbanyak' => $personilHarian ? max($personilHarian) : 0,
                'pelayanan' => $pelayanan,
            ],
            'personil_per_instansi' => $instansis->map(fn (Instansi $i) => [
                'id' => $i->id,
                'nama' => $i->nama,
                'jumlah' => max($instansiHarian[$i->id]),
            ])->values()->all(),
            'kabupaten_kota' => $poskos->pluck('kabupatenKota')->unique('id')->sortBy('nama')
                ->map(fn (KabupatenKota $k) => ['id' => $k->id, 'nama' => $k->nama, 'posko' => $perPosko[$k->id]])
                ->values()->all(),
        ];
    }

    /**
     * Tanggal Belum Lapor dalam rentang filter, terbaru dulu: hanya tanggal di dalam Masa Operasional
     * yang belum punya Laporan Posko terisi.
     *
     * @param  \Illuminate\Support\Collection<string, int>  $sudahLapor  tanggal => indeks
     * @return list<string>
     */
    private function belumLapor(Posko $posko, FilterRekap $filter, $sudahLapor): array
    {
        $hasil = [];
        for ($t = $filter->sampai; $t->greaterThanOrEqualTo($filter->dari); $t = $t->subDay()) {
            $tgl = $t->format('Y-m-d');
            if ($posko->dalamMasaOperasional($tgl) && ! $sudahLapor->has($tgl)) {
                $hasil[] = $tgl;
            }
        }

        return $hasil;
    }
}
