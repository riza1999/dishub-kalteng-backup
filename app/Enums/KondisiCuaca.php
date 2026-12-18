<?php

namespace App\Enums;

enum KondisiCuaca: string
{
    case Cerah = 'cerah';
    case Berawan = 'berawan';
    case Hujan = 'hujan';
    case Ekstrem = 'ekstrem';

    public function label(): string
    {
        return ucfirst($this->value);
    }
}
