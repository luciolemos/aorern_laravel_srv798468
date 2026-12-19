<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasLabel;
use Filament\Support\Icons\Heroicon;

/**
 * Situação de uma solicitação de filiação. Pendente e complementação estão "em aberto";
 * aprovada e rejeitada encerram o pedido.
 */
enum ApplicationStatus: string implements HasColor, HasIcon, HasLabel
{
    case Pendente = 'pendente';
    case Complementacao = 'complementacao';
    case Aprovada = 'aprovada';
    case Rejeitada = 'rejeitada';

    public function getLabel(): string
    {
        return match ($this) {
            self::Pendente => 'Pendente',
            self::Complementacao => 'Aguardando complementação',
            self::Aprovada => 'Aprovada',
            self::Rejeitada => 'Rejeitada',
        };
    }

    public function getColor(): string
    {
        return match ($this) {
            self::Pendente => 'warning',
            self::Complementacao => 'info',
            self::Aprovada => 'success',
            self::Rejeitada => 'danger',
        };
    }

    public function getIcon(): Heroicon
    {
        return match ($this) {
            self::Pendente => Heroicon::OutlinedClock,
            self::Complementacao => Heroicon::OutlinedDocumentPlus,
            self::Aprovada => Heroicon::OutlinedCheckCircle,
            self::Rejeitada => Heroicon::OutlinedXCircle,
        };
    }

    public function isOpen(): bool
    {
        return in_array($this, [self::Pendente, self::Complementacao], true);
    }

    public function canBecome(self $next): bool
    {
        return $this->isOpen() && $next !== self::Pendente;
    }

    /** @return list<self> */
    public static function open(): array
    {
        return [self::Pendente, self::Complementacao];
    }
}
