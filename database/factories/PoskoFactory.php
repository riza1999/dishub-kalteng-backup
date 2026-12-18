<?php

namespace Database\Factories;

use App\Models\KabupatenKota;
use App\Models\Posko;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Posko> */
class PoskoFactory extends Factory
{
    protected $model = Posko::class;

    public function definition(): array
    {
        return [
            'nama' => 'Posko '.fake()->unique()->streetName(),
            'kabupaten_kota_id' => KabupatenKota::where('kode', '62.71')->value('id'),
            'keterangan_lokasi' => 'Rest area '.fake()->streetName(),
            'is_active' => true,
        ];
    }

    public function nonaktif(): static
    {
        return $this->state(['is_active' => false]);
    }
}
