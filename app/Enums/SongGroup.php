<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

/** Grupo de uma canção na página Hinos e canções, na ordem em que aparecem. */
enum SongGroup: string implements HasLabel
{
    case National = 'nacional';
    case Military = 'militar';

    /** Etiqueta de uma canção na lista (singular). */
    public function singular(): string
    {
        return match ($this) {
            self::National => 'Hino',
            self::Military => 'Canção militar',
        };
    }

    public function getLabel(): string
    {
        return match ($this) {
            self::National => 'Hinos',
            self::Military => 'Canções militares',
        };
    }
}
