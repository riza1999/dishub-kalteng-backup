<?php

namespace Database\Factories;

use App\Enums\Moda;
use App\Models\KabupatenKota;
use App\Models\Simpul;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Simpul> */
class SimpulFactory extends Factory
{
    protected $model = Simpul::class;

    public function definition(): array
    {
        return [
            'nama' => 'Simpul '.fake()->unique()->city(),
            'moda' => fake()->randomElement(Moda::cases()),
            'kabupaten_kota_id' => KabupatenKota::where('kode', '62.71')->value('id'),
            'is_active' => true,
        ];
    }

    public function nonaktif(): static
    {
        return $this->state(['is_active' => false]);
    }
}
