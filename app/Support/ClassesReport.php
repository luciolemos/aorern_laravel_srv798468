<?php

namespace App\Support;

use App\Enums\MemberStatus;
use App\Models\Member;
use App\Models\NporClass;
use Illuminate\Support\Collection;

/**
 * Turmas do NPOR: cada ano com o nome da turma e quantos associados ela tem, por situação. Junta as turmas
 * cadastradas (mesmo sem associados) e os anos que têm associados mas ainda não têm turma cadastrada.
 * A contagem segue a página Turmas do site: o associado entra pela turma do Ano do NPOR da ficha.
 */
final class ClassesReport
{
    /** @var Collection<int, array{year: string, class: ?NporClass, counts: array<string, int>, total: int}> */
    public readonly Collection $rows;

    public function __construct()
    {
        $classes = NporClass::query()->get()->keyBy(fn (NporClass $c) => (string) $c->year);
        $members = Member::query()->whereNotNull('npor_year')->where('npor_year', '!=', '')->get(['id', 'npor_year', 'status'])
            ->groupBy(fn (Member $m) => (string) $m->npor_year);

        $this->rows = $classes->keys()->merge($members->keys())->unique()->sortDesc()->values()
            ->map(function (string $year) use ($classes, $members) {
                $group = $members->get($year, collect());
                $counts = collect(MemberStatus::cases())->mapWithKeys(fn (MemberStatus $s) => [$s->value => $group->where('status', $s)->count()])->all();

                return ['year' => $year, 'class' => $classes->get($year), 'counts' => $counts, 'total' => $group->count()];
            });
    }

    /** @return array<string, string> rótulos das situações, na ordem do enum */
    public static function statuses(): array
    {
        return collect(MemberStatus::cases())->mapWithKeys(fn (MemberStatus $s) => [$s->value => $s->getLabel()])->all();
    }

    /** Totais por situação e geral. @return array{counts: array<string, int>, total: int} */
    public function totals(): array
    {
        return [
            'counts' => collect(array_keys(self::statuses()))->mapWithKeys(fn (string $s) => [$s => $this->rows->sum(fn ($r) => $r['counts'][$s])])->all(),
            'total' => $this->rows->sum('total'),
        ];
    }

    /** Turmas cadastradas no painel (Memória → Turmas). */
    public function registered(): int
    {
        return $this->rows->filter(fn ($r) => $r['class'] !== null)->count();
    }

    /** Anos com associados e sem turma cadastrada: não aparecem na página Turmas do site. */
    public function missing(): Collection
    {
        return $this->rows->filter(fn ($r) => $r['class'] === null)->values();
    }

    /** Ativos sem Ano do NPOR (fora de qualquer turma). */
    public static function activeWithoutYear(): int
    {
        return Member::query()->where('status', MemberStatus::Ativo)->where(fn ($q) => $q->whereNull('npor_year')->orWhere('npor_year', ''))->count();
    }
}
