<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

/** Grupo de uma canção na página Hinos e canções, na ordem em que aparecem. */
enum SongGroup: string implements HasLabel
{
    case National = 'nacional';
    case Military = 'militar';
    case House = 'casa';

    public function getLabel(): string
    {
        return match ($this) {
            self::National => 'Hinos nacionais',
            self::Military => 'Canções militares',
            self::House => 'Canções do NPOR e da AORE/RN',
        };
    }
}
