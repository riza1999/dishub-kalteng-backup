<?php

namespace Database\Factories;

use App\Enums\Arah;
use App\Models\JadwalRutin;
use App\Models\Tempat;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<JadwalRutin> */
class JadwalRutinFactory extends Factory
{
    protected $model = JadwalRutin::class;

    public function definition(): array
    {
        return [
            'arah' => Arah::Berangkat,
            'tempat_lawan_id' => Tempat::factory(),
            'hari' => [1, 2, 3, 4, 5, 6, 7],
        ];
    }
}
