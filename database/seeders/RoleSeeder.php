<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        Role::firstOrCreate(
            ['name' => 'superadmin'],
            ['guard_name' => 'web']
        );

        Role::firstOrCreate(
            ['name' => 'admin'],
            ['guard_name' => 'web']
        );

        // Pelaporan Transportasi
        Role::firstOrCreate(['name' => 'admin-pelaporan'], ['guard_name' => 'web']);
        Role::firstOrCreate(['name' => 'operator-simpul'], ['guard_name' => 'web']);
        Role::firstOrCreate(['name' => 'operator-posko'], ['guard_name' => 'web']);

        // === Seeder Role Akun Sebelumnya ===
        // Role::firstOrCreate([
        //     'name' => 'superadmin'
        // ]);

        // Role::firstOrCreate([
        //     'name' => 'admin'
        // ]);
    }
}
