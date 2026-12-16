<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

/** Situação do associado no quadro social. */
enum MemberStatus: string implements HasColor, HasLabel
{
    case Ativo = 'ativo';
    case Licenciado = 'licenciado';
    case Desligado = 'desligado';
    case Falecido = 'falecido';

    public function getLabel(): string
    {
        return match ($this) {
            self::Ativo => 'Ativo',
            self::Licenciado => 'Licenciado',
            self::Desligado => 'Desligado',
            self::Falecido => 'Falecido',
        };
    }

    public function getColor(): string
    {
        return match ($this) {
            self::Ativo => 'success',
            self::Licenciado => 'warning',
            self::Desligado => 'danger',
            self::Falecido => 'gray',
        };
    }
}
