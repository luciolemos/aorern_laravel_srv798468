<?php

namespace App\Support;

use App\Enums\MemberStatus;
use App\Models\Member;
use App\Models\MemberVisit;
use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

/**
 * Acessos dos associados: quem usa a área do associado. Para cada associado ativo, o último acesso e os
 * dias de uso nos últimos 30 e 90 dias (MemberVisit, um registro por dia). O último acesso também
 * considera o último login guardado na conta, que existe desde antes deste relatório.
 */
final class MemberVisitsReport
{
    /** Dias sem entrar a partir dos quais o associado conta como "sem acesso há mais de 6 meses". */
    public const AWAY_DAYS = 180;

    public const GROUPS = [
        'recent' => 'Usaram nos últimos 30 dias',
        'away' => 'Sem acesso há mais de 6 meses',
        'never' => 'Nunca entraram',
        'no_account' => 'Sem conta no site',
    ];

    public const WHY = [
        'recent' => 'Entraram na área do associado ao menos uma vez nos últimos 30 dias.',
        'away' => 'Já entraram, mas não voltam há mais de 6 meses. Vale um lembrete, por exemplo antes do vencimento da anuidade.',
        'never' => 'Têm conta, mas nunca entraram. Talvez não tenham recebido o login ou a senha provisória: confira o e-mail na ficha e reenvie.',
        'no_account' => 'Ativos sem conta na área do associado, ou com a conta bloqueada. Crie o acesso na ficha, no botão "Criar acesso".',
    ];

    public readonly CarbonImmutable $today;

    /** @var Collection<int, array{member: Member, group: ?string, last: ?CarbonImmutable, days30: int, days90: int, blocked: bool}> */
    public readonly Collection $rows;

    public function __construct(?CarbonImmutable $today = null)
    {
        $this->today = ($today ?? CarbonImmutable::today())->startOfDay();
        $since30 = $this->today->subDays(29)->toDateString();
        $since90 = $this->today->subDays(89)->toDateString();

        $this->rows = Member::query()
            ->where('status', MemberStatus::Ativo)
            ->with('user:id,is_active,last_login_at')
            ->withMax('visits as last_visit', 'visited_on')
            ->withCount([
                'visits as days30' => fn ($q) => $q->where('visited_on', '>=', $since30),
                'visits as days90' => fn ($q) => $q->where('visited_on', '>=', $since90),
            ])
            ->orderBy('name')
            ->get(['id', 'name', 'war_name', 'rank', 'registration', 'phone', 'email', 'npor_year', 'user_id'])
            ->map(fn (Member $m) => $this->row($m));
    }

    /** @return array{member: Member, group: ?string, last: ?CarbonImmutable, days30: int, days90: int, blocked: bool} */
    private function row(Member $member): array
    {
        $dates = array_filter([
            $member->last_visit ? CarbonImmutable::parse($member->last_visit) : null,
            $member->user?->last_login_at ? CarbonImmutable::parse($member->user->last_login_at) : null,
        ]);
        $last = $dates ? max($dates)->startOfDay() : null;
        $blocked = $member->user !== null && ! $member->user->is_active;

        $group = match (true) {
            $member->user === null || $blocked => 'no_account',
            $last === null => 'never',
            (int) $member->days30 > 0 || $last->greaterThanOrEqualTo($this->today->subDays(29)) => 'recent',
            $last->lessThan($this->today->subDays(self::AWAY_DAYS)) => 'away',
            default => null,
        };

        return ['member' => $member, 'group' => $group, 'last' => $last, 'days30' => (int) $member->days30, 'days90' => (int) $member->days90, 'blocked' => $blocked];
    }

    /** @return array<string, int> */
    public function counts(): array
    {
        return collect(self::GROUPS)->map(fn ($label, $key) => $this->rows->where('group', $key)->count())->all();
    }

    public function only(?string $group): Collection
    {
        $rows = $group ? $this->rows->where('group', $group) : $this->rows;

        // Quem entrou por último primeiro; sem acesso, por nome, no fim.
        return $rows->sortBy([
            fn ($a, $b) => ($b['last']?->timestamp ?? 0) <=> ($a['last']?->timestamp ?? 0),
            fn ($a, $b) => Str::ascii($a['member']->name) <=> Str::ascii($b['member']->name),
        ])->values();
    }

    public function withAccount(): int
    {
        return $this->rows->where('group', '!=', 'no_account')->count();
    }

    /** Associados (de qualquer situação) que entraram no mês atual. */
    public function thisMonth(): int
    {
        return MemberVisit::query()->where('visited_on', '>=', $this->today->startOfMonth()->toDateString())->distinct()->count('member_id');
    }

    /**
     * Últimos 12 meses, do mais recente ao mais antigo: associados diferentes que entraram e total de dias de uso.
     *
     * @return list<array{month: CarbonImmutable, members: int, days: int}>
     */
    public function byMonth(): array
    {
        $first = $this->today->startOfMonth()->subMonths(11);
        $visits = MemberVisit::query()->where('visited_on', '>=', $first->toDateString())->get(['member_id', 'visited_on'])
            ->groupBy(fn (MemberVisit $v) => $v->visited_on->format('Y-m'));

        $months = [];
        for ($month = $this->today->startOfMonth(); $month->greaterThanOrEqualTo($first); $month = $month->subMonth()) {
            $list = $visits->get($month->format('Y-m'), collect());
            $months[] = ['month' => $month, 'members' => $list->unique('member_id')->count(), 'days' => $list->count()];
        }

        return $months;
    }

    /** Desde quando há registro de dias de uso (o primeiro guardado). */
    public static function since(): ?CarbonImmutable
    {
        $first = MemberVisit::query()->min('visited_on');

        return $first ? CarbonImmutable::parse($first) : null;
    }
}
