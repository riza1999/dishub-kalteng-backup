<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /** Aman dijalankan ulang: akun yang sudah ada tidak diduplikasi dan password-nya tidak diubah. */
    public function run(): void
    {
        // 🧑‍💼 Super Admin
        $superadmin = User::firstOrCreate(
            ['email' => 'superadmin@gmail.com'],
            ['name' => 'Admin Web DishubKalteng', 'password' => Hash::make('123456')],
        );
        if (! $superadmin->username) {
            $superadmin->update(['username' => 'superadmin']);
        }
        $superadmin->assignRole('superadmin');

        // 👨‍💻 Admin utama (opsional)
        $mainAdmin = User::firstOrCreate(
            ['email' => 'admin@gmail.com'],
            ['name' => 'Admin', 'password' => Hash::make('123456')],
        );
        $mainAdmin->assignRole('admin');

        // Contoh Admin Pelaporan (ganti password setelah deploy)
        $adminPelaporan = User::firstOrCreate(
            ['username' => 'adminpelaporan'],
            ['name' => 'Admin Pelaporan', 'password' => Hash::make('123456')],
        );
        $adminPelaporan->assignRole('admin-pelaporan');
    }
}
