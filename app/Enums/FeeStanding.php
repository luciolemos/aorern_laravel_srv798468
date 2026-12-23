<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasDescription;
use Filament\Support\Contracts\HasLabel;

/**
 * Situação de quem tem anuidade obrigatória (Estatuto, Art. 11 e 18): em dia; a vencer (a do ano ainda
 * no prazo); suspenso (uma vencida sem pagamento); afastado (duas seguidas em aberto).
 */
enum FeeStanding: string implements HasColor, HasDescription, HasLabel
{
    case EmDia = 'em_dia';
    case AVencer = 'a_vencer';
    case Suspenso = 'suspenso';
    case Afastado = 'afastado';

    public function getLabel(): string
    {
        return match ($this) {
            self::EmDia => 'Em dia',
            self::AVencer => 'A vencer',
            self::Suspenso => 'Suspenso',
            self::Afastado => 'Afastado',
        };
    }

    public function getColor(): string
    {
        return match ($this) {
            self::EmDia => 'success',
            self::AVencer => 'info',
            self::Suspenso => 'warning',
            self::Afastado => 'danger',
        };
    }

    public function getDescription(): string
    {
        return match ($this) {
            self::EmDia => 'Anuidade paga.',
            self::AVencer => 'Anuidade do ano ainda no prazo.',
            self::Suspenso => 'Anuidade vencida sem pagamento: suspenso até pagar (Estatuto, Art. 18, d).',
            self::Afastado => 'Duas anuidades seguidas em aberto: afastado; volta por novo cadastro, pagando duas (Estatuto, Art. 18, e).',
        };
    }

    /** Em dia para o estatuto: vota, é votado e a carteirinha vale (Art. 11 e 96). */
    public function inGoodStanding(): bool
    {
        return in_array($this, [self::EmDia, self::AVencer], true);
    }
}
