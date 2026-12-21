<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasDescription;
use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasLabel;

/** Quem vê um documento: qualquer pessoa, só associados ativos ou só a equipe do painel. */
enum DocumentVisibility: string implements HasColor, HasDescription, HasIcon, HasLabel
{
    case Public = 'public';
    case Members = 'members';
    case Hidden = 'hidden';

    public function getLabel(): string
    {
        return match ($this) {
            self::Public => 'Público',
            self::Members => 'Só associados',
            self::Hidden => 'Oculto',
        };
    }

    public function getDescription(): string
    {
        return match ($this) {
            self::Public => 'Aparece na página Documentos do site, para qualquer pessoa.',
            self::Members => 'Aparece só na área do associado, para associados ativos que entraram com a senha.',
            self::Hidden => 'Fica guardado só no painel (rascunho ou arquivo antigo).',
        };
    }

    public function getColor(): string
    {
        return match ($this) {
            self::Public => 'success',
            self::Members => 'info',
            self::Hidden => 'gray',
        };
    }

    public function getIcon(): string
    {
        return match ($this) {
            self::Public => 'heroicon-m-globe-americas',
            self::Members => 'heroicon-m-lock-closed',
            self::Hidden => 'heroicon-m-eye-slash',
        };
    }
}
