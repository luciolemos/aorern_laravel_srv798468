<?php

namespace App\Support;

use App\Enums\AnnualFee;
use App\Enums\FeeStanding;
use App\Enums\MemberCategory;
use App\Enums\MemberStatus;
use App\Models\Member;
use App\Models\NporClass;
use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;

/**
 * Quadro de associados: números do quadro social numa data (por situação, categoria, anuidade, turma, cidade
 * e entradas e saídas por ano). Só contagens, sem nomes nem dados pessoais.
 */
final class MemberBoard
{
    public readonly CarbonImmutable $date;

    /** @var Collection<int, Member> */
    private Collection $members;

    /** @var Collection<int, Member> */
    private Collection $active;

    public function __construct(?CarbonImmutable $date = null)
    {
        $this->date = ($date ?? CarbonImmutable::today())->startOfDay();
        $this->members = Member::query()->with('annualFeePayments')->get();
        $this->active = $this->members->where('status', MemberStatus::Ativo)->values();
    }

    public function total(): int
    {
        return $this->members->count();
    }

    public function activeCount(): int
    {
        return $this->active->count();
    }

    /** @return array<string, array{label: string, count: int}> por situação, na ordem do enum */
    public function byStatus(): array
    {
        return collect(MemberStatus::cases())->mapWithKeys(fn (MemberStatus $s) => [$s->value => [
            'label' => $s->getLabel(),
            'count' => $this->members->where('status', $s)->count(),
        ]])->all();
    }

    /**
     * Categoria × situação. As categorias do Estatuto sempre aparecem; as antigas e "Sem categoria", só se houver.
     *
     * @return list<array{label: string, legacy: bool, counts: array<string, int>, total: int}>
     */
    public function byCategory(): array
    {
        $rows = [];
        foreach ([...MemberCategory::statutory(), MemberCategory::Provisorio, MemberCategory::Veterano, null] as $category) {
            $group = $this->members->filter(fn (Member $m) => $m->category === $category);
            if ($group->isEmpty() && ($category === null || $category->isLegacy())) {
                continue;
            }
            $rows[] = [
                'label' => $category?->getLabel() ?? 'Sem categoria',
                'legacy' => $category === null || $category->isLegacy(),
                'counts' => collect(MemberStatus::cases())->mapWithKeys(fn (MemberStatus $s) => [$s->value => $group->where('status', $s)->count()])->all(),
                'total' => $group->count(),
            ];
        }

        return $rows;
    }

    /**
     * Anuidade dos ativos na data: obrigatória por situação (em dia, a vencer, suspenso, afastado), facultativa
     * e isenta. Mais quantos têm direito a voto.
     *
     * @return array{standing: array<string, array{label: string, count: int}>, facultativa: int, isenta: int, voters: int}
     */
    public function fees(): array
    {
        $standing = collect(FeeStanding::cases())->mapWithKeys(fn (FeeStanding $f) => [$f->value => ['label' => $f->getLabel(), 'count' => 0]])->all();
        foreach ($this->active as $member) {
            if ($situation = $member->feeSituation($this->date)) {
                $standing[$situation->standing->value]['count']++;
            }
        }

        return [
            'standing' => $standing,
            'facultativa' => $this->active->filter(fn (Member $m) => $m->annualFee() === AnnualFee::Facultativa)->count(),
            'isenta' => $this->active->filter(fn (Member $m) => $m->annualFee() === AnnualFee::Isenta)->count(),
            'voters' => $this->active->filter(fn (Member $m) => $m->canVote($this->date))->count(),
        ];
    }

    /**
     * Ativos por turma (Ano do NPOR), do ano mais recente ao mais antigo, com o nome da turma cadastrada.
     *
     * @return list<array{year: string, name: ?string, count: int}>
     */
    public function byClass(): array
    {
        $names = NporClass::query()->pluck('name', 'year');

        return $this->active->filter(fn (Member $m) => filled($m->npor_year))
            ->groupBy(fn (Member $m) => (string) $m->npor_year)
            ->map(fn (Collection $g, string $year) => ['year' => $year, 'name' => $names[$year] ?? null, 'count' => $g->count()])
            ->sortByDesc('year')->values()->all();
    }

    /** Ativos sem Ano do NPOR, separando honorários e beneméritos (que não têm turma). @return array{missing: int, no_class: int} */
    public function withoutClass(): array
    {
        $without = $this->active->filter(fn (Member $m) => blank($m->npor_year));
        $noClass = $without->filter(fn (Member $m) => in_array($m->category, [MemberCategory::Honorario, MemberCategory::Benemerito], true))->count();

        return ['missing' => $without->count() - $noClass, 'no_class' => $noClass];
    }

    /**
     * Ativos por cidade onde moram: as mais frequentes e o resto somado.
     *
     * @return array{cities: list<array{label: string, count: int}>, others: int, unknown: int}
     */
    public function byCity(int $limit = 10): array
    {
        $known = $this->active->filter(fn (Member $m) => filled($m->city));
        $grouped = $known->groupBy(fn (Member $m) => mb_convert_case(trim($m->city), MB_CASE_TITLE).(filled($m->state) ? '/'.mb_strtoupper($m->state) : ''))
            ->map(fn (Collection $g, string $label) => ['label' => $label, 'count' => $g->count()])
            ->sortBy([['count', 'desc'], ['label', 'asc']])->values();

        return [
            'cities' => $grouped->take($limit)->all(),
            'others' => $grouped->slice($limit)->sum('count'),
            'unknown' => $this->active->count() - $known->count(),
        ];
    }

    /**
     * Entradas (data de admissão) e saídas (desligados e falecidos, pela data da situação) por ano.
     *
     * @return list<array{year: int, joined: int, left: int, deceased: int}>
     */
    public function movement(): array
    {
        $years = [];
        foreach ($this->members as $member) {
            if ($member->joined_on) {
                $years[$member->joined_on->year]['joined'] = ($years[$member->joined_on->year]['joined'] ?? 0) + 1;
            }
            $key = match ($member->status) {
                MemberStatus::Desligado => 'left',
                MemberStatus::Falecido => 'deceased',
                default => null,
            };
            if ($key && $member->status_since) {
                $years[$member->status_since->year][$key] = ($years[$member->status_since->year][$key] ?? 0) + 1;
            }
        }
        krsort($years);

        return collect($years)->map(fn (array $c, int $year) => [
            'year' => $year, 'joined' => $c['joined'] ?? 0, 'left' => $c['left'] ?? 0, 'deceased' => $c['deceased'] ?? 0,
        ])->values()->all();
    }

    /** Associados sem data de admissão (ficam fora das entradas por ano). */
    public function withoutJoinDate(): int
    {
        return $this->members->filter(fn (Member $m) => $m->joined_on === null)->count();
    }
}
