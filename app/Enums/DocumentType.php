<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum DocumentType: string implements HasLabel
{
    case Estatuto = 'estatuto';
    case Ata = 'ata';
    case Oficio = 'oficio';
    case Formulario = 'formulario';
    case Politica = 'politica';
    case Termo = 'termo';
    case Marca = 'marca';
    case Outro = 'outro';

    public function getLabel(): string
    {
        return match ($this) {
            self::Estatuto => 'Estatuto',
            self::Ata => 'Ata',
            self::Oficio => 'Ofício',
            self::Formulario => 'Formulário',
            self::Politica => 'Política',
            self::Termo => 'Termo',
            self::Marca => 'Marca e identidade visual',
            self::Outro => 'Outro',
        };
    }
}
