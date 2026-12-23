<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

/** Pagamento de anuidade: o enviado pelo associado espera a conferência da tesouraria. */
enum FeePaymentStatus: string implements HasColor, HasLabel
{
    case Pendente = 'pendente';
    case Confirmado = 'confirmado';
    case Recusado = 'recusado';

    public function getLabel(): string
    {
        return match ($this) {
            self::Pendente => 'Aguardando conferência',
            self::Confirmado => 'Confirmado',
            self::Recusado => 'Recusado',
        };
    }

    public function getColor(): string
    {
        return match ($this) {
            self::Pendente => 'warning',
            self::Confirmado => 'success',
            self::Recusado => 'danger',
        };
    }
}
