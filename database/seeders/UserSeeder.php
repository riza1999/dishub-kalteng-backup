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

        // 🔁 Generate 20 admin tambahan
        for ($i = 1; $i <= 5; $i++) {
            $admin = User::create([
                'name' => "Admin{$i}",
                'email' => "admin{$i}@gmail.com",
                'password' => Hash::make('123456'),
            ]);

            $admin->assignRole('admin');
        }
    }
}
