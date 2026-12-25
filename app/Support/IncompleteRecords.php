<?php

namespace App\Support;

use App\Enums\MemberCategory;
use App\Enums\MemberStatus;
use App\Models\Member;
use Illuminate\Support\Collection;

/**
 * Cadastro incompleto: associados ativos com dados faltando que atrapalham turma, carômetro, aniversariantes,
 * carteirinha ou contato. Só diz o que falta, nunca mostra o valor dos dados (LGPD).
 */
final class IncompleteRecords
{
    /** Pendências, na ordem em que aparecem. */
    public const CHECKS = [
        'npor_year' => 'Sem Ano do NPOR',
        'military_number' => 'Sem número de aluno',
        'photo' => 'Sem foto',
        'birth_date' => 'Sem data de nascimento',
        'phone' => 'Sem telefone',
        'email' => 'Sem e-mail',
        'access' => 'Sem acesso ao site',
        'category' => 'Categoria fora do Estatuto',
    ];

    /** Para que serve cada dado: aparece na tela, para a equipe saber o que corrigir primeiro. */
    public const WHY = [
        'npor_year' => 'Fica fora da contagem da turma, do carômetro e de "Minha turma". Não vale para honorários e beneméritos.',
        'military_number' => 'Fica sem o "Al" e fora da ordem no carômetro.',
        'photo' => 'Carteirinha e carômetro sem foto.',
        'birth_date' => 'Fica fora dos aniversariantes.',
        'phone' => 'Sem WhatsApp para contato.',
        'email' => 'Não recebe os e-mails do sistema.',
        'access' => 'Não entra na área do associado (carteirinha, anuidade, carômetro).',
        'category' => 'Provisório ou Veterano: escolha uma categoria do Estatuto.',
    ];

    /** @var Collection<int, array{member: Member, issues: list<string>}> */
    public readonly Collection $rows;

    public function __construct()
    {
        $this->rows = Member::query()->where('status', MemberStatus::Ativo)->orderBy('name')->get()
            ->map(fn (Member $m) => ['member' => $m, 'issues' => self::issues($m)])
            ->filter(fn (array $row) => $row['issues'] !== [])
            ->values();
    }

    /** @return list<string> chaves de CHECKS que faltam no cadastro */
    public static function issues(Member $member): array
    {
        $noClassYear = in_array($member->category, [MemberCategory::Honorario, MemberCategory::Benemerito], true);

        return array_values(array_filter([
            blank($member->npor_year) && ! $noClassYear ? 'npor_year' : null,
            blank($member->military_number) && filled($member->npor_year) ? 'military_number' : null,
            blank($member->photo) ? 'photo' : null,
            blank($member->birth_date) ? 'birth_date' : null,
            blank($member->phone) ? 'phone' : null,
            blank($member->email) ? 'email' : null,
            $member->user_id === null ? 'access' : null,
            $member->category === null || $member->category->isLegacy() ? 'category' : null,
        ]));
    }

    /** Quantos associados têm cada pendência. @return array<string, int> */
    public function counts(): array
    {
        return collect(array_keys(self::CHECKS))
            ->mapWithKeys(fn (string $key) => [$key => $this->rows->filter(fn ($row) => in_array($key, $row['issues'], true))->count()])
            ->all();
    }

    /** @return Collection<int, array{member: Member, issues: list<string>}> */
    public function only(?string $check): Collection
    {
        return $check === null ? $this->rows : $this->rows->filter(fn ($row) => in_array($check, $row['issues'], true))->values();
    }
}
