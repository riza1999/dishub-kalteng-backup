<?php

namespace App\Enums;

enum Arah: string
{
    case Berangkat = 'berangkat';
    case Datang = 'datang';

    public function label(): string
    {
        return $this->name;
    }
}
