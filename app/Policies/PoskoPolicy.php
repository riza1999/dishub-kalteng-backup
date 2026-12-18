<?php

namespace App\Policies;

use App\Models\Posko;
use App\Models\User;

class PoskoPolicy
{
    /** Admin Pelaporan dan superadmin mengelola semua Posko; Operator Posko hanya Posko di kabupaten/kotanya. */
    public function kelola(User $user, Posko $posko): bool
    {
        return $user->hasAnyRole(['admin-pelaporan', 'superadmin'])
            || ($user->hasRole('operator-posko') && $user->kabupaten_kota_id !== null && (int) $user->kabupaten_kota_id === $posko->kabupaten_kota_id);
    }
}
