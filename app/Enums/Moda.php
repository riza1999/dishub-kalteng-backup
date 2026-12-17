<?php

namespace App\Enums;

enum Moda: string
{
    case Udara = 'udara';
    case LautSungai = 'laut_sungai';
    case Darat = 'darat';

    public function label(): string
    {
        return match ($this) {
            self::Udara => 'Udara',
            self::LautSungai => 'Laut & Sungai',
            self::Darat => 'Darat',
        };
    }

    /** @return array<int, array{value: string, label: string}> */
    public static function options(): array
    {
        return array_map(
            fn (self $moda) => ['value' => $moda->value, 'label' => $moda->label()],
            self::cases(),
        );
    }
}
