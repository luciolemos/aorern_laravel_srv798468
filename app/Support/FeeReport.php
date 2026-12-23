<?php

namespace App\Support;

use App\Enums\AnnualFee;
use App\Enums\FeePaymentMethod;
use App\Enums\FeePaymentStatus;
use App\Enums\MemberStatus;
use App\Models\AnnualFeePayment;
use App\Models\Member;
use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;

/**
 * Arrecadação das anuidades de um ano (o ano da anuidade, não o do pagamento: a anuidade de 2027 paga em
 * dezembro de 2026 conta em 2027). Só pagamento confirmado é arrecadação; os aguardando conferência
 * aparecem à parte.
 *
 * "Devem" são os associados ativos hoje, de anuidade obrigatória, já cobrados naquele ano (entraram até o
 * ano e a partir do início da cobrança). Quem saiu do quadro não entra na conta, mas o que pagou continua
 * na arrecadação.
 */
final class FeeReport
{
    /** @var Collection<int, AnnualFeePayment> */
    public readonly Collection $confirmed;

    /** @var Collection<int, AnnualFeePayment> */
    public readonly Collection $pending;

    /** @var Collection<int, Member> */
    public readonly Collection $owing;

    /** @var Collection<int, Member> devem e ainda não têm pagamento confirmado */
    public readonly Collection $open;

    public function __construct(public readonly int $year)
    {
        $payments = AnnualFeePayment::query()->where('year', $year)->with('member')->orderBy('paid_on')->get();
        $this->confirmed = $payments->where('status', FeePaymentStatus::Confirmado)->values();
        $this->pending = $payments->where('status', FeePaymentStatus::Pendente)->values();

        $paidIds = $this->confirmed->pluck('member_id')->all();
        $this->owing = Member::query()->where('status', MemberStatus::Ativo)->with('annualFeePayments')->orderBy('name')->get()
            ->filter(fn (Member $m) => $m->annualFee() === AnnualFee::Obrigatoria && self::chargedIn($m, $year))
            ->values();
        $this->open = $this->owing->reject(fn (Member $m) => in_array($m->id, $paidIds, true))->values();
    }

    /** Anos com relatório: do início da cobrança (ou do primeiro pagamento lançado) até o ano seguinte ao atual. */
    public static function years(): array
    {
        $first = min(FeeSituation::startYear(), (int) (AnnualFeePayment::query()->min('year') ?: FeeSituation::startYear()));
        $last = max((int) now()->year, FeeSituation::startYear(), (int) (AnnualFeePayment::query()->max('year') ?: 0));

        return range($last, $first);
    }

    /** Ano padrão: o atual, ou o primeiro da cobrança se ela ainda não começou. */
    public static function defaultYear(): int
    {
        return max((int) now()->year, FeeSituation::startYear());
    }

    private static function chargedIn(Member $member, int $year): bool
    {
        $entry = CarbonImmutable::parse($member->status_since ?? $member->joined_on ?? $member->created_at ?? now());

        return $year >= FeeSituation::startYear() && $entry->year <= $year;
    }

    public function total(): float
    {
        return (float) $this->confirmed->sum('amount');
    }

    public function pendingTotal(): float
    {
        return (float) $this->pending->sum('amount');
    }

    /** Previsto: quem deve × valor da anuidade (null sem o salário mínimo configurado). */
    public function expected(): ?float
    {
        $amount = AnnualFee::amount();

        return $amount === null ? null : (float) ($this->owing->count() * $amount);
    }

    /** Quantos dos que devem já pagaram. */
    public function paidOwing(): int
    {
        return $this->owing->count() - $this->open->count();
    }

    /** Adimplência (%) entre os que devem; null se ninguém deve no ano. */
    public function rate(): ?int
    {
        return $this->owing->isEmpty() ? null : (int) round(100 * $this->paidOwing() / $this->owing->count());
    }

    /** Pagamentos de quem não tem anuidade obrigatória hoje (fundadores, honorários que contribuíram). */
    public function voluntary(): Collection
    {
        return $this->confirmed->filter(fn (AnnualFeePayment $p) => $p->member && $p->member->annualFee() !== AnnualFee::Obrigatoria)->values();
    }

    /** @return array<string, array{count: int, total: float}> por mês do pagamento ("2027-02" => ...), em ordem */
    public function byMonth(): array
    {
        return $this->confirmed->groupBy(fn (AnnualFeePayment $p) => $p->paid_on->format('Y-m'))
            ->sortKeys()
            ->map(fn (Collection $g) => ['count' => $g->count(), 'total' => (float) $g->sum('amount')])
            ->all();
    }

    /** @return array<string, array{count: int, total: float}> por forma de pagamento (rótulo => ...) */
    public function byMethod(): array
    {
        return collect(FeePaymentMethod::cases())
            ->mapWithKeys(function (FeePaymentMethod $method) {
                $group = $this->confirmed->filter(fn (AnnualFeePayment $p) => $p->method === $method);

                return [$method->getLabel() => ['count' => $group->count(), 'total' => (float) $group->sum('amount')]];
            })
            ->filter(fn (array $row) => $row['count'] > 0)
            ->all();
    }

    public static function money(?float $value): string
    {
        return $value === null ? '—' : 'R$ '.number_format($value, 2, ',', '.');
    }
}
