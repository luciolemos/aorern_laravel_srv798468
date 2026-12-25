<?php

namespace App\Support;

use App\Enums\FeePaymentStatus;
use App\Enums\MemberStatus;
use App\Models\AnnualFeePayment;
use App\Models\Member;
use Carbon\CarbonImmutable;
use Carbon\CarbonInterface;
use Illuminate\Support\Collection;

/**
 * Lista para assembleia: os associados ativos, separados entre quem tem direito a voto na data e quem não tem.
 *
 * - Votam fundadores, efetivos e beneméritos (Art. 23, § 2º, b; Member::canVote()) em dia com a anuidade
 *   na data da assembleia (Art. 11 e 18).
 * - Em eleição, só valem os pagamentos feitos até 30 dias antes (Art. 55, § 3º): um pagamento posterior
 *   não devolve o direito a voto.
 * - Só pagamento confirmado pela tesouraria conta; comprovantes aguardando conferência são avisados à parte.
 */
final class AssemblyRoll
{
    public readonly CarbonImmutable $date;

    public readonly ?CarbonImmutable $paymentCutoff;

    /** @var Collection<int, Member> */
    public readonly Collection $voters;

    /** @var Collection<int, array{member: Member, reason: string}> */
    public readonly Collection $others;

    /** @var Collection<int, Member> associados com comprovante aguardando conferência */
    public readonly Collection $pending;

    public function __construct(CarbonInterface $date, public readonly bool $election = false)
    {
        $this->date = CarbonImmutable::parse($date)->startOfDay();
        $this->paymentCutoff = $election ? $this->date->subDays(30) : null;

        $members = Member::query()->where('status', MemberStatus::Ativo)->with('annualFeePayments')->orderBy('name')->get();

        $this->pending = $members->filter(fn (Member $m) => $m->annualFeePayments->contains('status', FeePaymentStatus::Pendente))->values();

        if ($this->paymentCutoff) {
            $members->each(fn (Member $m) => $m->setRelation('annualFeePayments', $m->annualFeePayments
                ->filter(fn (AnnualFeePayment $p) => $p->paid_on !== null && $p->paid_on->lte($this->paymentCutoff))->values()));
        }

        $voters = collect();
        $others = collect();
        foreach ($members as $member) {
            $reason = $this->reasonNotToVote($member);
            $reason === null ? $voters->push($member) : $others->push(['member' => $member, 'reason' => $reason]);
        }

        $this->voters = $voters;
        $this->others = $others;
    }

    /** Por que o associado ativo não vota na data; null se vota. */
    private function reasonNotToVote(Member $member): ?string
    {
        if (! ($member->category?->canVote() ?? false)) {
            return 'Categoria sem direito a voto'.($member->category ? ' ('.$member->category->getLabel().')' : '');
        }

        if (! $member->isInGoodStanding($this->date)) {
            $situation = $member->feeSituation($this->date);

            return $situation->standing->getLabel().': '.$situation->summary();
        }

        return null;
    }

    /** Critério usado, para a tela e para a folha impressa. */
    public function criteria(): string
    {
        return $this->election
            ? 'Eleição: fundadores, efetivos e beneméritos ativos, com as anuidades pagas até '.$this->paymentCutoff->format('d/m/Y').' (30 dias antes, Estatuto, Art. 55, § 3º).'
            : 'Fundadores, efetivos e beneméritos ativos, em dia com a anuidade em '.$this->date->format('d/m/Y').' (Estatuto, Art. 11 e 23).';
    }
}
