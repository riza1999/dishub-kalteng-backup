<?php

namespace App\Policies;

use App\Models\Simpul;
use App\Models\User;

class JadwalRutinPolicy
{
    /** Admin Pelaporan dan superadmin mengelola semua Simpul; Operator Simpul hanya Simpul-nya sendiri. */
    public function kelola(User $user, Simpul $simpul): bool
    {
        return $user->hasAnyRole(['admin-pelaporan', 'superadmin'])
            || ($user->hasRole('operator-simpul') && (int) $user->simpul_id === $simpul->id);
    }
}
