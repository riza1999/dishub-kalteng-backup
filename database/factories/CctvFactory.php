<?php

namespace Database\Factories;

use App\Models\Cctv;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Cctv> */
class CctvFactory extends Factory
{
    protected $model = Cctv::class;

    public function definition(): array
    {
        return [
            'nama' => 'CCTV '.fake()->unique()->streetName(),
            'latitude' => -2.21,
            'longitude' => 113.92,
            'url_sub' => 'rtsp://user:sandi@contoh.test:554/Streaming/Channels/102',
            'transcode_h264' => false,
            'urutan' => fake()->unique()->numberBetween(100, 9999),
            'is_active' => true,
        ];
    }

    public function nonaktif(): static
    {
        return $this->state(['is_active' => false]);
    }
}
