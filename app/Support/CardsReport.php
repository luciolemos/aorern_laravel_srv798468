<?php

namespace App\Support;

use App\Enums\DigitalCardStatus;
use App\Enums\MemberStatus;
use App\Models\DigitalCard;
use App\Models\Member;
use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;

/**
 * Carteirinhas: o que a secretaria precisa fazer. Para cada associado ativo, se falta emitir, se a carteirinha
 * venceu, vence em breve, está desatualizada (dados ou foto mudaram depois da emissão) ou suspensa pela
 * anuidade. À parte, carteirinhas ainda válidas de quem não está mais ativo (para revogar).
 */
final class CardsReport
{
    /** Dias antes do vencimento em que a carteirinha passa a "vence em breve" (o mesmo aviso da área do associado). */
    public const EXPIRING_DAYS = 60;

    public const CHECKS = [
        'none' => 'Falta emitir',
        'expired' => 'Vencida',
        'expiring' => 'Vence em breve',
        'outdated' => 'Desatualizada',
        'suspended' => 'Suspensa pela anuidade',
        'revoke' => 'Revogar (não está ativo)',
    ];

    public const WHY = [
        'none' => 'Associado ativo sem carteirinha válida: emita na ficha, em Carteirinhas. Confira antes se a ficha tem foto.',
        'expired' => 'Passou da validade: emita uma nova.',
        'expiring' => 'Vence nos próximos '.self::EXPIRING_DAYS.' dias. O associado já vê o aviso na área dele.',
        'outdated' => 'Nome, matrícula, categoria, turma, arma ou foto mudaram depois da emissão: emita uma nova para a carteirinha mostrar os dados atuais.',
        'suspended' => 'Anuidade vencida: a validação mostra "suspensa" e volta a valer sozinha quando o pagamento for confirmado. Não precisa emitir.',
        'revoke' => 'Licenciado, desligado ou falecido com carteirinha ainda válida: revogue na ficha, informando o motivo.',
    ];

    /** Campos da ficha que aparecem na carteirinha e, se mudarem, a deixam desatualizada. */
    private const FIELDS = ['name' => 'nome', 'registration' => 'matrícula', 'category' => 'categoria', 'npor_year' => 'turma', 'branch' => 'arma'];

    public readonly CarbonImmutable $today;

    /** @var Collection<int, array{member: Member, card: ?DigitalCard, issues: list<string>, details: list<string>}> */
    public readonly Collection $rows;

    /** Associados ativos com carteirinha válida, sem nenhuma pendência. */
    public readonly int $ok;

    public function __construct(?CarbonImmutable $today = null)
    {
        $this->today = ($today ?? CarbonImmutable::today())->startOfDay();

        $members = Member::query()->with(['activeCard', 'annualFeePayments'])->orderBy('name')->get();
        $all = $members->map(fn (Member $m) => $this->row($m))->filter();

        $this->ok = $all->filter(fn (array $row) => $row['issues'] === [] && $row['card'] !== null)->count();
        $this->rows = $all->filter(fn (array $row) => $row['issues'] !== [])->values();
    }

    /** @return array{member: Member, card: ?DigitalCard, issues: list<string>, details: list<string>}|null */
    private function row(Member $member): ?array
    {
        $card = $member->activeCard;
        $card?->setRelation('member', $member);

        if ($member->status !== MemberStatus::Ativo) {
            return $card && ($card->valid_until === null || $card->valid_until->endOfDay()->greaterThanOrEqualTo($this->today))
                ? ['member' => $member, 'card' => $card, 'issues' => ['revoke'], 'details' => [$member->status->getLabel()]]
                : null;
        }

        if ($card === null) {
            return ['member' => $member, 'card' => null, 'issues' => ['none'], 'details' => blank($member->photo) ? ['ficha sem foto'] : []];
        }

        $issues = [];
        $details = [];
        if ($card->valid_until && $card->valid_until->endOfDay()->lessThan($this->today)) {
            $issues[] = 'expired';
        } elseif ($card->valid_until && $card->valid_until->lessThanOrEqualTo($this->today->addDays(self::EXPIRING_DAYS))) {
            $issues[] = 'expiring';
        }

        $changed = collect(self::FIELDS)->filter(fn (string $label, string $field) => (string) ($card->snapshot[$field] ?? '') !== (string) self::current($member, $field))->values()->all();
        if ($card->photoChanged() || $card->photoMissing()) {
            $changed[] = 'foto';
        }
        if ($changed !== []) {
            $issues[] = 'outdated';
            $details[] = 'mudou: '.implode(', ', $changed);
        }

        if (! in_array('expired', $issues, true) && ! $member->isInGoodStanding($this->today)) {
            $issues[] = 'suspended';
        }

        return ['member' => $member, 'card' => $card, 'issues' => $issues, 'details' => $details];
    }

    private static function current(Member $member, string $field): string
    {
        return (string) match ($field) {
            'category' => $member->category?->getLabel(),
            default => $member->{$field},
        };
    }

    /** @return array<string, int> */
    public function counts(): array
    {
        return collect(array_keys(self::CHECKS))
            ->mapWithKeys(fn (string $key) => [$key => $this->rows->filter(fn ($row) => in_array($key, $row['issues'], true))->count()])
            ->all();
    }

    /** @return Collection<int, array{member: Member, card: ?DigitalCard, issues: list<string>, details: list<string>}> */
    public function only(?string $check): Collection
    {
        return $check === null ? $this->rows : $this->rows->filter(fn ($row) => in_array($check, $row['issues'], true))->values();
    }

    /** Carteirinhas válidas hoje (status ativa e dentro da validade), de qualquer associado. */
    public static function validCount(): int
    {
        return DigitalCard::query()->where('status', DigitalCardStatus::Ativa)
            ->where(fn ($q) => $q->whereNull('valid_until')->orWhereDate('valid_until', '>=', CarbonImmutable::today()))->count();
    }
}
