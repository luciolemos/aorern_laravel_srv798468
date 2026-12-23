<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum FeePaymentMethod: string implements HasLabel
{
    case Pix = 'pix';
    case Transferencia = 'transferencia';
    case Dinheiro = 'dinheiro';
    case Outro = 'outro';

    public function getLabel(): string
    {
        return match ($this) {
            self::Pix => 'PIX',
            self::Transferencia => 'Transferência ou depósito',
            self::Dinheiro => 'Dinheiro',
            self::Outro => 'Outra forma',
        };
    }

    /** O associado envia comprovante só de pagamento eletrônico; dinheiro a tesouraria lança. */
    public static function forMembers(): array
    {
        return [self::Pix->value => self::Pix->getLabel(), self::Transferencia->value => self::Transferencia->getLabel()];
    }
}
