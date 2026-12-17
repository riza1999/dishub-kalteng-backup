<?php

namespace App\Enums;

enum StatusOperasional: string
{
    case Normal = 'normal';
    case Divert = 'divert';
    case Delay = 'delay';
    case Cancel = 'cancel';

    public function label(): string
    {
        return $this->name;
    }
}
