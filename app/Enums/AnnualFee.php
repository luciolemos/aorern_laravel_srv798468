<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

/**
 * Anuidade pelo Estatuto Social (Art. 7, 9, 10 e 46, f): vem da categoria do associado.
 * O valor é 1/10 do salário mínimo, sem centavos, e vence em 31 de março do ano social.
 * Se a anuidade obrigatória não for paga até lá, o associado é suspenso (Art. 18, d) e, com duas
 * seguidas em aberto, afastado (Art. 18, e). O controle dos pagamentos vem no financeiro.
 */
enum AnnualFee: string implements HasColor, HasLabel
{
    case Obrigatoria = 'obrigatoria';
    case Facultativa = 'facultativa';
    case Isenta = 'isenta';

    public function getLabel(): string
    {
        return match ($this) {
            self::Obrigatoria => 'Obrigatória',
            self::Facultativa => 'Facultativa',
            self::Isenta => 'Isento',
        };
    }

    public function getColor(): string
    {
        return match ($this) {
            self::Obrigatoria => 'warning',
            self::Facultativa => 'info',
            self::Isenta => 'gray',
        };
    }

    /** Explicação curta, com o artigo do estatuto. */
    public function description(): string
    {
        return match ($this) {
            self::Obrigatoria => 'Vence em 31 de março; quem não paga fica suspenso (Estatuto, Art. 11 e 18).',
            self::Facultativa => 'Pagamento facultativo para fundadores e honorários (Estatuto, Art. 9).',
            self::Isenta => 'Alunos não pagam até a declaração de Aspirante (Estatuto, Art. 10).',
        };
    }

    /** Valor da anuidade em reais: 1/10 do salário mínimo, sem centavos (Art. 46, f). Null sem SITE_SALARIO_MINIMO. */
    public static function amount(): ?int
    {
        $wage = (float) config('site.annual_fee.minimum_wage');

        return $wage > 0 ? (int) floor($wage / 10) : null;
    }

    /** "R$ 162 (1/10 do salário mínimo)" ou só a regra, quando o salário mínimo não está configurado. */
    public static function amountText(): string
    {
        $amount = static::amount();

        return $amount
            ? 'R$ '.number_format($amount, 0, ',', '.').' (1/10 do salário mínimo)'
            : '1/10 do salário mínimo vigente';
    }
}
