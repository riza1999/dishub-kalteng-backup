<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // 🧑‍💼 Super Admin
        $superadmin = User::create([
            'name' => 'Admin Web DishubKalteng',
            'username' => 'superadmin',
            'email' => 'superadmin@gmail.com',
            'password' => Hash::make('123456'),
        ]);
        $superadmin->assignRole('superadmin');

        // 👨‍💻 Admin utama (opsional)
        $mainAdmin = User::create([
            'name' => 'Admin',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('123456'),
        ]);
        $mainAdmin->assignRole('admin');

        // Contoh Admin Pelaporan (ganti password setelah deploy)
        $adminPelaporan = User::create([
            'name' => 'Admin Pelaporan',
            'username' => 'adminpelaporan',
            'password' => Hash::make('123456'),
        ]);
        $adminPelaporan->assignRole('admin-pelaporan');
    }
}
