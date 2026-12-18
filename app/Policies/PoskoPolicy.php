<?php

namespace App\Policies;

use App\Models\Posko;
use App\Models\User;

class PoskoPolicy
{
    /**
     * Admin Pelaporan dan superadmin mengelola semua Posko. Operator Posko: Posko di kabupaten/kotanya, kecuali Posko
     * yang punya akun sendiri (posko_id); akun itu hanya mengelola Posko-nya.
     */
    public function kelola(User $user, Posko $posko): bool
    {
        if ($user->hasAnyRole(['admin-pelaporan', 'superadmin'])) {
            return true;
        }

        return $user->hasRole('operator-posko')
            && $user->kabupaten_kota_id !== null
            && Posko::dapatDikelola($user)->whereKey($posko->id)->exists();
    }
}
