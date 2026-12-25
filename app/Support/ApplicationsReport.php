<?php

namespace App\Support;

use App\Enums\ApplicationStatus;
use App\Models\MembershipApplication;
use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;

/**
 * Relatório de filiações num período: pedidos recebidos, decisões (aprovados e rejeitados), tempo até a decisão,
 * mês a mês, e a fila em aberto hoje com há quanto tempo cada pedido espera.
 */
final class ApplicationsReport
{
    /** Dias na fila a partir dos quais o pedido pendente aparece em destaque. */
    public const LATE_DAYS = 7;

    public readonly CarbonImmutable $from;

    public readonly CarbonImmutable $to;

    /** @var Collection<int, MembershipApplication> pedidos recebidos no período */
    public readonly Collection $received;

    /** @var Collection<int, MembershipApplication> aprovados e rejeitados com a decisão no período */
    public readonly Collection $decided;

    public function __construct(CarbonImmutable $from, CarbonImmutable $to)
    {
        [$from, $to] = $from->greaterThan($to) ? [$to, $from] : [$from, $to];
        $this->from = $from->startOfDay();
        $this->to = $to->endOfDay();

        $this->received = MembershipApplication::query()->whereBetween('created_at', [$this->from, $this->to])->orderBy('created_at')->get();
        $this->decided = MembershipApplication::query()
            ->whereIn('status', [ApplicationStatus::Aprovada, ApplicationStatus::Rejeitada])
            ->whereBetween('reviewed_at', [$this->from, $this->to])->orderBy('reviewed_at')->get();
    }

    /** Período padrão: do começo do ano até hoje. */
    public static function defaultPeriod(): array
    {
        return [CarbonImmutable::today()->startOfYear(), CarbonImmutable::today()];
    }

    public function approved(): int
    {
        return $this->decided->where('status', ApplicationStatus::Aprovada)->count();
    }

    public function rejected(): int
    {
        return $this->decided->where('status', ApplicationStatus::Rejeitada)->count();
    }

    /**
     * Dias do recebimento até a decisão (aprovados e rejeitados no período). Conta também o tempo em que o pedido
     * esperou complementação do solicitante.
     *
     * @return array{average: ?float, median: ?float, max: ?int}
     */
    public function decisionDays(): array
    {
        $days = $this->decided->map(fn (MembershipApplication $a) => (int) $a->created_at->startOfDay()->diffInDays($a->reviewed_at->startOfDay()))->sort()->values();
        if ($days->isEmpty()) {
            return ['average' => null, 'median' => null, 'max' => null];
        }

        return ['average' => round($days->avg(), 1), 'median' => (float) $days->median(), 'max' => $days->max()];
    }

    /**
     * Mês a mês no período: recebidos (pela data do pedido) e decisões (pela data da decisão).
     *
     * @return list<array{month: CarbonImmutable, received: int, approved: int, rejected: int}>
     */
    public function byMonth(): array
    {
        $rows = [];
        for ($m = $this->from->startOfMonth(); $m->lessThanOrEqualTo($this->to); $m = $m->addMonth()) {
            $key = $m->format('Y-m');
            $rows[] = [
                'month' => $m,
                'received' => $this->received->filter(fn ($a) => $a->created_at->format('Y-m') === $key)->count(),
                'approved' => $this->decided->filter(fn ($a) => $a->status === ApplicationStatus::Aprovada && $a->reviewed_at->format('Y-m') === $key)->count(),
                'rejected' => $this->decided->filter(fn ($a) => $a->status === ApplicationStatus::Rejeitada && $a->reviewed_at->format('Y-m') === $key)->count(),
            ];
        }

        return $rows;
    }

    /**
     * Fila em aberto hoje (independe do período): pendentes, com a vez da secretaria, e aguardando complementação,
     * com a vez do solicitante. "Desde" é quando o pedido passou a esperar quem precisa agir.
     *
     * @return Collection<int, array{application: MembershipApplication, since: CarbonImmutable, days: int, late: bool}>
     */
    public static function open(): Collection
    {
        $today = CarbonImmutable::today();

        return MembershipApplication::query()->open()->get()
            ->map(function (MembershipApplication $a) use ($today) {
                $since = CarbonImmutable::parse($a->status === ApplicationStatus::Complementacao
                    ? ($a->reviewed_at ?? $a->created_at)
                    : ($a->complemented_at ?? $a->created_at));
                $days = (int) $since->startOfDay()->diffInDays($today);

                return ['application' => $a, 'since' => $since, 'days' => $days, 'late' => $a->status === ApplicationStatus::Pendente && $days >= self::LATE_DAYS];
            })
            ->sortBy([fn ($x, $y) => ($x['application']->status === ApplicationStatus::Pendente ? 0 : 1) <=> ($y['application']->status === ApplicationStatus::Pendente ? 0 : 1), fn ($x, $y) => $y['days'] <=> $x['days']])
            ->values();
    }
}
