<?php

namespace Database\Seeders;
use App\Models\ProfileOrganization;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProfileOrganizationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        ProfileOrganization::create([
            'section' => 'visi',
            'title' => '',
            'description' => 'Terwujudnya layanan informasi publik yang Transparan, Objektif dan Prima untuk meningkatkan peran serta aktif masyarakat dalam penyelenggaraan pembangunan sektor transportasi',
            'image' => null,
            'order' => 0,
            'is_active' => true
        ]);

        ProfileOrganization::create([
            'section' => 'misi',
            'title' => '',
            'description' => 'Menjamin akses informasi publik sesuai Undang-Undang No. 14 tahun 2008 tentang Keterbukaan Informasi Publik',
            'image' => null,
            'order' => 0,
            'is_active' => true
        ]);

        profileOrganization::create([
            'section' => 'misi',
            'title' => '',
            'description' => 'Meningkatkan kualitas layanan informasi publik',
            'image' => null,
            'order' => 1,
            'is_active' => true
        ]);
    }
}
