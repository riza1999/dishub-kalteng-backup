<?php

namespace Database\Factories;

use App\Enums\Moda;
use App\Models\KabupatenKota;
use App\Models\Tempat;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Tempat> */
class TempatFactory extends Factory
{
    protected $model = Tempat::class;

    public function definition(): array
    {
        return [
            'kode' => strtoupper(fake()->unique()->lexify('???')).fake()->unique()->numerify('##'),
            'nama' => 'Tempat '.fake()->unique()->city(),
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
