<?php

namespace App\Support;

use App\Enums\MemberStatus;
use App\Models\Member;
use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;

/**
 * Aniversariantes de um mês: associados ativos com data de nascimento, por dia. Mostra dia e mês, nunca o ano
 * nem a idade. A lista impressa leva só quem autorizou aparecer aos associados (share_with_members).
 */
final class Birthdays
{
    public const MONTHS = [1 => 'janeiro', 'fevereiro', 'março', 'abril', 'maio', 'junho', 'julho', 'agosto', 'setembro', 'outubro', 'novembro', 'dezembro'];

    public readonly int $month;

    /** @var Collection<int, Member> */
    public readonly Collection $members;

    public function __construct(?int $month = null)
    {
        $this->month = $month >= 1 && $month <= 12 ? $month : CarbonImmutable::today()->month;
        $this->members = Member::query()->where('status', MemberStatus::Ativo)->whereNotNull('birth_date')->get()
            ->filter(fn (Member $m) => $m->birth_date->month === $this->month)
            ->sortBy(fn (Member $m) => sprintf('%02d %s', $m->birth_date->day, $m->name))
            ->values();
    }

    public function monthName(): string
    {
        return self::MONTHS[$this->month];
    }

    /** Quem autorizou aparecer aos associados: os únicos da lista impressa. @return Collection<int, Member> */
    public function shared(): Collection
    {
        return $this->members->filter(fn (Member $m) => $m->share_with_members)->values();
    }

    /** Ativos sem data de nascimento, que ficam fora de todos os meses. */
    public static function withoutBirthDate(): int
    {
        return Member::query()->where('status', MemberStatus::Ativo)->whereNull('birth_date')->count();
    }
}
