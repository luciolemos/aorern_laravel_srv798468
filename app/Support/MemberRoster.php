<?php

namespace App\Support;

use App\Enums\MemberCategory;
use App\Enums\MemberStatus;
use App\Models\Member;
use Illuminate\Support\Collection;

/**
 * Lista nominal do quadro social, com dados pessoais (CPF, nascimento, contato, endereço). Só para quem cuida
 * dos associados (gerentes e administradores); cada impressão ou planilha fica no histórico (LGPD).
 */
final class MemberRoster
{
    public const ALL = 'todos';

    /** @var Collection<int, Member> */
    public readonly Collection $members;

    public function __construct(
        public readonly ?string $status = 'ativo',
        public readonly ?string $category = null,
        public readonly ?string $year = null,
        public readonly ?string $search = null,
    ) {
        $query = Member::query()->orderBy('name');

        if ($status !== self::ALL && ($s = MemberStatus::tryFrom((string) $status))) {
            $query->where('status', $s);
        }
        if ($c = MemberCategory::tryFrom((string) $category)) {
            $query->where('category', $c);
        }
        if (filled($year)) {
            $query->where('npor_year', $year);
        }
        if (filled($search)) {
            $term = '%'.trim($search).'%';
            $digits = preg_replace('/\D/', '', $search);
            $query->where(fn ($q) => $q->where('name', 'like', $term)->orWhere('war_name', 'like', $term)->orWhere('registration', 'like', $term)
                ->when(strlen($digits) >= 3, fn ($q) => $q->orWhere('cpf', 'like', '%'.$digits.'%')));
        }

        $this->members = $query->get();
    }

    /** Filtros em texto, para o cabeçalho da folha. No histórico ($forLog) a busca entra sem o texto, que pode ser um CPF. */
    public function description(bool $forLog = false): string
    {
        return collect([
            $this->status === self::ALL ? 'todas as situações' : (MemberStatus::tryFrom((string) $this->status)?->getLabel() ?? 'Ativo'),
            MemberCategory::tryFrom((string) $this->category)?->getLabel(),
            filled($this->year) ? 'turma '.$this->year : null,
            filled($this->search) ? ($forLog ? 'com busca' : 'busca "'.trim($this->search).'"') : null,
        ])->filter()->implode(' · ');
    }

    /** Parâmetros dos filtros, para os links de impressão e planilha. @return array<string, string> */
    public function query(): array
    {
        return array_filter(['situacao' => $this->status, 'categoria' => $this->category, 'turma' => $this->year, 'busca' => $this->search], 'filled');
    }

    public static function address(Member $m): string
    {
        $line = collect([$m->street, $m->address_number, $m->address_complement])->filter()->implode(', ');

        return collect([$line, $m->district, $m->location(), filled($m->postal_code) ? 'CEP '.substr($m->postal_code, 0, 5).'-'.substr($m->postal_code, 5) : null])->filter()->implode(' · ');
    }

    /** Anos de turma presentes nos cadastros, para o filtro. @return list<string> */
    public static function years(): array
    {
        return Member::query()->whereNotNull('npor_year')->where('npor_year', '!=', '')->distinct()->orderByDesc('npor_year')->pluck('npor_year')->map(fn ($y) => (string) $y)->all();
    }
}
