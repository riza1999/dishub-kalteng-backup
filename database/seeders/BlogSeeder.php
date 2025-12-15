<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Blog;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Faker\Factory as Faker;

class BlogSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('id_ID');

        // Ambil semua user dengan role admin & superadmin
        $users = User::whereHas('roles', function ($q) {
            $q->whereIn('name', ['admin', 'superadmin']);
        })->get();

        foreach ($users as $user) {

            // Semua user (admin/superadmin) punya 5 blog
            $blogCount = 5;

            for ($i = 1; $i <= $blogCount; $i++) {
                $title = $faker->sentence(6);

                Blog::create([
                    'user_id'     => $user->id,
                    'title'       => $title,
                    'slug'        => Str::slug($title) . '-' . Str::random(4),
                    'description' => $faker->paragraph(5),
                    'images'      => [],
                    'tags'        => ['dishub', 'kalteng', 'ppid'],
                    'is_slider'   => $faker->boolean(30),
                    'is_pinned'   => $faker->boolean(20),
                    'is_active'   => true,
                    'order'       => 0,
                ]);
            }
        }
    }
}
