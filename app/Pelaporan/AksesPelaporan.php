<?php

namespace App\Pelaporan;

use App\Models\KejadianMenonjol;
use App\Models\LaporanHarian;
use App\Models\LaporanPosko;
use App\Models\Posko;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;

/** Aturan akses dan tanggal yang dipakai bersama oleh Kejadian Menonjol dan Dokumentasi, milik Simpul maupun Posko. */
final class AksesPelaporan
{
    /** Admin Pelaporan/superadmin boleh semua; Operator Simpul hanya Simpul-nya. */
    public static function izinkanSimpul(User $user, int $simpulId): void
    {
        if ($user->hasAnyRole(['admin-pelaporan', 'superadmin'])) {
            return;
        }
        abort_unless($user->hasRole('operator-simpul') && (int) $user->simpul_id === $simpulId, 403);
    }

    /** Admin Pelaporan/superadmin boleh semua; Operator Posko hanya Posko di kabupaten/kotanya. */
    public static function izinkanPosko(User $user, Posko $posko): void
    {
        Gate::forUser($user)->authorize('kelola', $posko);
    }

    /** @param LaporanHarian|LaporanPosko|KejadianMenonjol $induk */
    public static function izinkanInduk(User $user, Model $induk): void
    {
        if ($induk->posko_id !== null) {
            self::izinkanPosko($user, $induk->posko);
        } else {
            self::izinkanSimpul($user, $induk->simpul_id);
        }
    }

    /** Tanggal Laporan Posko hanya boleh di dalam Masa Operasional Posko. */
    public static function pastikanDalamMasaOperasional(Posko $posko, string $tanggal): void
    {
        if (! $posko->dalamMasaOperasional($tanggal)) {
            throw ValidationException::withMessages(['tanggal' => 'Tanggal ini di luar Masa Operasional Posko.']);
        }
    }

    /** @param LaporanHarian|LaporanPosko|KejadianMenonjol $induk */
    public static function urlLaporan(Model $induk): string
    {
        $tanggal = $induk->tanggal->toDateString();

        return $induk->posko_id !== null
            ? "/pelaporan/laporan-posko/{$induk->posko_id}/{$tanggal}"
            : "/pelaporan/laporan/{$induk->simpul_id}/{$tanggal}";
    }
}
