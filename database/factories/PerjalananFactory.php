<?php

namespace Database\Factories;

use App\Enums\Arah;
use App\Enums\StatusOperasional;
use App\Models\Perjalanan;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Perjalanan> */
class PerjalananFactory extends Factory
{
    protected $model = Perjalanan::class;

    public function definition(): array
    {
        return [
            'arah' => Arah::Berangkat,
            'rute' => 'PKY-CGK',
            'penumpang' => 0,
            'status' => StatusOperasional::Normal,
        ];
    }
}
