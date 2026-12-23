<?php

namespace App\Support;

use App\Enums\AnnualFee;
use App\Enums\FeePaymentStatus;
use App\Enums\FeeStanding;
use App\Enums\MemberStatus;
use App\Models\AnnualFeePayment;
use App\Models\Member;
use Carbon\CarbonImmutable;
use Carbon\CarbonInterface;

/**
 * Situação da anuidade obrigatória de um associado numa data (Estatuto, Art. 11 e 18):
 *
 * - cada ano vence em 31/03; no ano em que o associado entra (ou volta a ficar ativo) depois disso, o prazo
 *   é de 30 dias a partir da entrada (decisão da Diretoria, 23/12/2026);
 * - só conta a partir de config('site.annual_fee.start_year') (2027: antes disso não há registro no sistema);
 * - uma anuidade vencida sem pagamento confirmado suspende; duas seguidas afastam.
 *
 * Só se aplica a associado ativo de anuidade obrigatória: para os demais, Member::feeSituation() é null.
 */
final class FeeSituation
{
    /**
     * @param  list<int>  $overdue  anos vencidos sem pagamento confirmado
     * @param  array<int, CarbonImmutable>  $open  anos ainda no prazo, com o vencimento
     */
    private function __construct(
        public readonly FeeStanding $standing,
        public readonly array $overdue,
        public readonly array $open,
    ) {}

    public static function for(Member $member, ?CarbonInterface $on = null): ?self
    {
        if ($member->status !== MemberStatus::Ativo || $member->annualFee() !== AnnualFee::Obrigatoria) {
            return null;
        }

        $on = CarbonImmutable::parse($on ?? now())->startOfDay();
        $entry = CarbonImmutable::parse($member->status_since ?? $member->joined_on ?? $member->created_at ?? $on)->startOfDay();
        $first = max(self::startYear(), $entry->year);
        $paid = self::paidYears($member);

        $overdue = [];
        $open = [];
        for ($year = $first; $year <= max($first, $on->year); $year++) {
            if (in_array($year, $paid, true)) {
                continue;
            }

            $due = self::dueDate($year, $entry);
            $on->greaterThan($due) ? $overdue[] = $year : $open[$year] = $due;
        }

        $standing = match (true) {
            self::hasConsecutive($overdue) => FeeStanding::Afastado,
            $overdue !== [] => FeeStanding::Suspenso,
            $open !== [] => FeeStanding::AVencer,
            default => FeeStanding::EmDia,
        };

        return new self($standing, $overdue, $open);
    }

    public static function startYear(): int
    {
        return (int) config('site.annual_fee.start_year', 2027) ?: 2027;
    }

    /** Vencimento da anuidade de um ano: 31/03, ou 30 dias depois da entrada no ano em que entrou depois disso. */
    public static function dueDate(int $year, CarbonInterface $entry): CarbonImmutable
    {
        $due = CarbonImmutable::create($year, 3, 31);

        return $entry->year === $year ? $due->max(CarbonImmutable::parse($entry)->startOfDay()->addDays(30)) : $due;
    }

    /** @return list<int> anos com pagamento confirmado (usa a relação já carregada, se houver) */
    public static function paidYears(Member $member): array
    {
        return $member->annualFeePayments
            ->filter(fn (AnnualFeePayment $p) => $p->status === FeePaymentStatus::Confirmado)
            ->pluck('year')->map(fn ($y) => (int) $y)->unique()->values()->all();
    }

    /** @return list<int> anos em aberto (vencidos e a vencer), do mais antigo ao mais novo */
    public function unpaidYears(): array
    {
        $years = array_merge($this->overdue, array_keys($this->open));
        sort($years);

        return $years;
    }

    /** Próximo vencimento ainda no prazo, se houver. */
    public function nextDue(): ?CarbonImmutable
    {
        return $this->open === [] ? null : collect($this->open)->sort()->first();
    }

    /** Frase curta para o associado e para a ficha do painel. */
    public function summary(): string
    {
        $years = fn (array $list) => implode(', ', $list);

        return match ($this->standing) {
            FeeStanding::EmDia => 'Anuidade em dia.',
            FeeStanding::AVencer => 'Anuidade de '.$years(array_keys($this->open)).' vence em '.$this->nextDue()->format('d/m/Y').'.',
            FeeStanding::Suspenso => 'Anuidade de '.$years($this->overdue).' vencida sem pagamento.',
            FeeStanding::Afastado => 'Anuidades de '.$years($this->overdue).' em aberto.',
        };
    }

    /** @param  list<int>  $years */
    private static function hasConsecutive(array $years): bool
    {
        sort($years);
        foreach ($years as $i => $year) {
            if (isset($years[$i + 1]) && $years[$i + 1] === $year + 1) {
                return true;
            }
        }

        return false;
    }
}
