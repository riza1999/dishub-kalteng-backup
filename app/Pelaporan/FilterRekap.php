<?php

namespace App\Pelaporan;

use App\Enums\Moda;
use Carbon\CarbonImmutable;

final class FilterRekap
{
    public function __construct(
        public readonly CarbonImmutable $dari,
        public readonly CarbonImmutable $sampai,
        public readonly ?Moda $moda = null,
        public readonly ?int $simpulId = null,
        public readonly ?int $periodeId = null,
    ) {}

    /** @return array{dari: string, sampai: string, moda: ?string, simpul: ?int, periode: ?int} */
    public function toArray(): array
    {
        return [
            'dari' => $this->dari->format('Y-m-d'),
            'sampai' => $this->sampai->format('Y-m-d'),
            'moda' => $this->moda?->value,
            'simpul' => $this->simpulId,
            'periode' => $this->periodeId,
        ];
    }
}
