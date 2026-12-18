<?php

namespace App\Models;

use Carbon\CarbonImmutable;
use Database\Factories\PoskoFactory;
use Illuminate\Database\Eloquent\Attributes\UseFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;

/** Titik posko terpadu milik satu kabupaten/kota. Entitas sendiri, bukan Simpul (ADR 0003). Dinonaktifkan, tidak dihapus. */
#[UseFactory(PoskoFactory::class)]
class Posko extends Model
{
    use HasFactory;

    protected $table = 'poskos';

    protected $fillable = ['nama', 'kabupaten_kota_id', 'keterangan_lokasi', 'latitude', 'longitude', 'is_active'];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'latitude' => 'float',
            'longitude' => 'float',
        ];
    }

    /**
     * Posko yang boleh dikelola pengguna. Admin Pelaporan/superadmin: semua. Operator Posko berakun Posko (posko_id): hanya
     * Posko itu. Operator Posko kabupaten/kota: Posko di kabupaten/kotanya yang tidak punya akun sendiri (mis. Posko BPJN).
     */
    public function scopeDapatDikelola(Builder $query, User $user): Builder
    {
        if ($user->hasAnyRole(['admin-pelaporan', 'superadmin'])) {
            return $query;
        }
        if ($user->posko_id !== null) {
            return $query->whereKey($user->posko_id);
        }

        return $query->where('poskos.kabupaten_kota_id', $user->kabupaten_kota_id)
            ->whereNotExists(fn ($s) => $s->from('users')->whereColumn('users.posko_id', 'poskos.id'));
    }

    public function kabupatenKota(): BelongsTo
    {
        return $this->belongsTo(KabupatenKota::class);
    }

    public function masaOperasionals(): HasMany
    {
        return $this->hasMany(MasaOperasional::class)->orderBy('tanggal_mulai');
    }

    /** Masa yang sedang berjalan pada $hari, atau bila tidak ada, yang berikutnya. Null bila semuanya sudah lewat. */
    public function masaBerjalanAtauBerikutnya(CarbonImmutable $hari): ?MasaOperasional
    {
        $tanggal = $hari->format('Y-m-d');

        return $this->masaOperasionals->first(fn (MasaOperasional $m) => $m->tanggal_selesai->format('Y-m-d') >= $tanggal);
    }

    public function laporanPoskos(): HasMany
    {
        return $this->hasMany(LaporanPosko::class);
    }

    public function dalamMasaOperasional(string $tanggal): bool
    {
        return $this->masaOperasionals->contains(fn (MasaOperasional $m) => $m->tanggal_mulai->format('Y-m-d') <= $tanggal && $m->tanggal_selesai->format('Y-m-d') >= $tanggal);
    }

    /**
     * Tanggal berlaporan (laporan atau Kejadian Menonjol) yang jatuh di luar semua Masa Operasional bila Masa $kecuali diganti $pengganti
     * (null = dihapus; $kecuali null = Masa baru ditambahkan).
     *
     * @param  array{0: string, 1: string}|null  $pengganti  [mulai, selesai]
     * @return Collection<int, string> tanggal Y-m-d, urut naik
     */
    public function laporanTerpotong(?int $kecuali, ?array $pengganti): Collection
    {
        $rentang = MasaOperasional::where('posko_id', $this->id)->when($kecuali, fn ($q) => $q->whereKeyNot($kecuali))
            ->get(['tanggal_mulai', 'tanggal_selesai'])
            ->map(fn (MasaOperasional $m) => [$m->tanggal_mulai->format('Y-m-d'), $m->tanggal_selesai->format('Y-m-d')]);
        if ($pengganti !== null) {
            $rentang->push($pengganti);
        }

        $tanggalKejadian = KejadianMenonjol::where('posko_id', $this->id)->pluck('tanggal')->map(fn ($t) => $t->format('Y-m-d'));

        return $this->laporanPoskos()->pluck('tanggal')
            ->map(fn ($t) => $t->format('Y-m-d'))
            ->merge($tanggalKejadian)->unique()->sort()
            ->reject(fn (string $t) => $rentang->contains(fn (array $r) => $r[0] <= $t && $r[1] >= $t))
            ->values();
    }

    /**
     * Tanggal Belum Lapor, terbaru dulu: tanggal di dalam Masa Operasional sampai $hariIni yang laporannya
     * belum ada atau Kondisi Lalu Lintas/Kondisi Cuaca-nya belum terisi. Dibatasi $hari hari terakhir.
     *
     * @return list<string>
     */
    public function tanggalBelumLapor(CarbonImmutable $hariIni, int $hari = 14): array
    {
        $sudah = $this->laporanPoskos()->melapor()->pluck('tanggal')->map(fn ($t) => $t->format('Y-m-d'))->flip();
        $hasil = [];
        for ($n = 0; $n < $hari; $n++) {
            $t = $hariIni->subDays($n)->format('Y-m-d');
            if ($this->dalamMasaOperasional($t) && ! $sudah->has($t)) {
                $hasil[] = $t;
            }
        }

        return $hasil;
    }
}
