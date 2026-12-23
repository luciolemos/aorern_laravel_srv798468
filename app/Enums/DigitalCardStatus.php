<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum DigitalCardStatus: string implements HasColor, HasLabel
{
    case Ativa = 'ativa';
    case Revogada = 'revogada';
    case Expirada = 'expirada';

    /** Nunca gravada: calculada quando o associado não está em dia com a anuidade (Estatuto, Art. 96). */
    case Suspensa = 'suspensa';

    public function getLabel(): string
    {
        return match ($this) {
            self::Ativa => 'Válida',
            self::Revogada => 'Revogada',
            self::Expirada => 'Expirada',
            self::Suspensa => 'Suspensa',
        };
    }

    public function getColor(): string
    {
        return match ($this) {
            self::Ativa => 'success',
            self::Revogada => 'danger',
            self::Expirada => 'gray',
            self::Suspensa => 'warning',
        };
    }
}
