<?php

namespace Tests\Feature;

use App\Enums\DigitalCardStatus;
use App\Enums\FeePaymentStatus;
use App\Enums\FeeStanding;
use App\Enums\UserRole;
use App\Filament\Resources\AnnualFeePayments\Pages\ManageAnnualFeePayments;
use App\Mail\AnnualFeeUpdate;
use App\Models\AnnualFeePayment;
use App\Models\DigitalCard;
use App\Models\Member;
use App\Models\User;
use Filament\Actions\Testing\TestAction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

/** Fase 2 do financeiro: pagamentos de anuidade, situação (Art. 11 e 18), carteirinha (Art. 96) e voto. */
class AnnualFeePaymentTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        config(['site.annual_fee.start_year' => 2027, 'site.annual_fee.minimum_wage' => '1627']);
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    private function member(array $attrs = []): Member
    {
        $user = User::factory()->create(['role' => UserRole::Associado]);

        return Member::create($attrs + [
            'user_id' => $user->id, 'registration' => 'R'.$user->id, 'name' => 'Associado '.$user->id, 'cpf' => str_pad((string) $user->id, 11, '0', STR_PAD_LEFT),
            'status' => 'ativo', 'category' => 'efetivo', 'joined_on' => '2026-01-10',
        ]);
    }

    private function pay(Member $member, int $year, string $status = 'confirmado'): AnnualFeePayment
    {
        return $member->annualFeePayments()->create(['year' => $year, 'amount' => 162, 'paid_on' => "{$year}-02-01", 'method' => 'pix', 'status' => $status]);
    }

    private function standing(Member $member, string $on): ?FeeStanding
    {
        return $member->fresh()->feeSituation(Carbon::parse($on))?->standing;
    }

    public function test_situacao_segue_vencimento_e_inicio_da_cobranca(): void
    {
        $member = $this->member();

        // Antes de 2027 nada vence: a primeira anuidade cobrada é a de 2027 (decisão da Diretoria).
        $this->assertSame(FeeStanding::AVencer, $this->standing($member, '2026-12-23'));
        $this->assertSame('31/03/2027', $member->fresh()->feeSituation(Carbon::parse('2026-12-23'))->nextDue()->format('d/m/Y'));
        $this->assertSame(FeeStanding::AVencer, $this->standing($member, '2027-03-31'));
        $this->assertSame(FeeStanding::Suspenso, $this->standing($member, '2027-04-01'));
        $this->assertTrue($member->fresh()->isInGoodStanding(Carbon::parse('2027-03-31')));
        $this->assertFalse($member->fresh()->isInGoodStanding(Carbon::parse('2027-04-01')));

        // Duas seguidas em aberto: afastado (Art. 18, e).
        $this->assertSame(FeeStanding::Afastado, $this->standing($member, '2028-04-01'));

        $this->pay($member, 2027);
        $this->assertSame(FeeStanding::EmDia, $this->standing($member, '2027-06-01'));
        $this->assertSame(FeeStanding::AVencer, $this->standing($member, '2028-01-15'));
        $this->assertSame(FeeStanding::Suspenso, $this->standing($member, '2028-04-01'));

        // Comprovante só aguardando conferência não conta.
        $this->pay($member, 2028, 'pendente');
        $this->assertSame(FeeStanding::Suspenso, $this->standing($member, '2028-04-01'));
    }

    public function test_quem_entra_depois_de_marco_tem_30_dias(): void
    {
        $member = $this->member(['joined_on' => '2027-06-10', 'status_since' => '2027-06-10']);

        $this->assertSame(FeeStanding::AVencer, $this->standing($member, '2027-07-10'));
        $this->assertSame(FeeStanding::Suspenso, $this->standing($member, '2027-07-11'));
    }

    public function test_facultativa_isento_e_inativo_nao_tem_situacao(): void
    {
        $this->assertNull($this->member(['category' => 'fundador'])->feeSituation(Carbon::parse('2028-05-01')));
        $this->assertNull($this->member(['category' => 'aluno'])->feeSituation(Carbon::parse('2028-05-01')));
        $this->assertNull($this->member(['status' => 'licenciado'])->feeSituation(Carbon::parse('2028-05-01')));
        $this->assertTrue($this->member(['category' => 'fundador'])->canVote(Carbon::parse('2028-05-01')));
        $this->assertFalse($this->member(['category' => 'honorario'])->canVote(Carbon::parse('2028-05-01')));
    }

    public function test_voto_e_carteirinha_dependem_de_estar_em_dia(): void
    {
        Carbon::setTestNow('2027-05-02 10:00');
        $member = $this->member();
        $card = DigitalCard::issueFor($member, Carbon::parse('2029-12-31'));

        $this->assertFalse($member->fresh()->canVote());
        $this->assertSame(DigitalCardStatus::Suspensa, $card->fresh()->effectiveStatus());
        $this->get($card->validationUrl())->assertOk()->assertSee('Carteirinha suspensa')->assertSee('Situação a regularizar')->assertDontSee('anuidade', false);

        $this->pay($member, 2027);
        $this->assertTrue($member->fresh()->canVote());
        $this->assertSame(DigitalCardStatus::Ativa, $card->fresh()->effectiveStatus());
    }

    public function test_associado_envia_comprovante_e_tesouraria_confere(): void
    {
        Carbon::setTestNow('2027-02-10 10:00');
        Mail::fake();
        Storage::fake('private');
        config(['site.annual_fee.pix_key' => 'tesouraria@exemplo.test']);
        $member = $this->member();

        $this->actingAs($member->user)->get(route('member.fee'))->assertOk()
            ->assertSee('Anuidade de 2027 vence em 31/03/2027')
            ->assertSee('tesouraria@exemplo.test')
            ->assertSee('Enviar comprovante');

        $this->post(route('member.fee.store'), [
            'year' => 2027, 'amount' => '162', 'paid_on' => '2027-02-09', 'method' => 'pix',
            'receipt' => UploadedFile::fake()->create('comprovante.pdf', 80, 'application/pdf'),
        ])->assertSessionHasNoErrors()->assertRedirect();

        $payment = AnnualFeePayment::sole();
        $this->assertSame(FeePaymentStatus::Pendente, $payment->status);
        $this->assertTrue($payment->sent_by_member);
        Storage::disk('private')->assertExists($payment->receipt);
        Mail::assertSent(AnnualFeeUpdate::class, fn ($m) => $m->type === 'sent');

        // Com o comprovante aguardando, o ano sai da lista para pagar (sem envio em dobro).
        $this->assertSame([], $member->fresh()->payableYears());
        $this->post(route('member.fee.store'), [
            'year' => 2027, 'amount' => '162', 'paid_on' => '2027-02-09', 'method' => 'pix',
            'receipt' => UploadedFile::fake()->create('outro.pdf', 80, 'application/pdf'),
        ])->assertSessionHasErrors('year');

        // A tesouraria confere no painel.
        $this->actingAs(User::factory()->create(['role' => UserRole::Admin, 'app_authentication_secret' => 'JBSWY3DPEHPK3PXP']));
        Livewire::test(ManageAnnualFeePayments::class)
            ->assertCanSeeTableRecords([$payment])
            ->callAction(TestAction::make('confirm')->table($payment))
            ->assertHasNoActionErrors();

        $this->assertSame(FeePaymentStatus::Confirmado, $payment->fresh()->status);
        $this->assertSame(FeeStanding::EmDia, $member->fresh()->feeSituation()->standing);
        Mail::assertSent(AnnualFeeUpdate::class, fn ($m) => $m->type === 'confirmed');
        $this->get(route('panel.fee-receipt', $payment))->assertOk();
    }

    public function test_recusa_com_motivo_libera_novo_envio(): void
    {
        Carbon::setTestNow('2027-02-10 10:00');
        Mail::fake();
        $member = $this->member();
        $payment = $this->pay($member, 2027, 'pendente');
        $payment->update(['sent_by_member' => true]);

        $this->actingAs(User::factory()->create(['role' => UserRole::Admin, 'app_authentication_secret' => 'JBSWY3DPEHPK3PXP']));
        Livewire::test(ManageAnnualFeePayments::class)
            ->callAction(TestAction::make('refuse')->table($payment), ['reason' => 'Valor diferente do extrato.'])
            ->assertHasNoActionErrors();

        $this->assertSame(FeePaymentStatus::Recusado, $payment->fresh()->status);
        Mail::assertSent(AnnualFeeUpdate::class, fn ($m) => $m->type === 'refused');
        $this->assertSame([2027], $member->fresh()->payableYears());

        $this->actingAs($member->user)->get(route('member.fee'))->assertSee('Valor diferente do extrato.');
        $this->get(route('member.area'))->assertSee('Enviar outro comprovante');
    }

    public function test_tesouraria_lanca_pagamento_confirmado_sem_duplicar_o_ano(): void
    {
        $member = $this->member();
        $this->actingAs(User::factory()->create(['role' => UserRole::Admin, 'app_authentication_secret' => 'JBSWY3DPEHPK3PXP']));

        $data = ['member_id' => $member->id, 'year' => 2027, 'amount' => 162, 'paid_on' => today()->toDateString(), 'method' => 'dinheiro'];

        Livewire::test(ManageAnnualFeePayments::class)
            ->callAction('create', $data)
            ->assertHasNoActionErrors();

        $payment = AnnualFeePayment::sole();
        $this->assertSame(FeePaymentStatus::Confirmado, $payment->status);
        $this->assertFalse($payment->sent_by_member);
        $this->assertNotNull($payment->reviewed_by);

        Livewire::test(ManageAnnualFeePayments::class)
            ->callAction('create', $data)
            ->assertHasActionErrors(['year']);
    }

    public function test_operador_consulta_mas_nao_confere(): void
    {
        $payment = $this->pay($this->member(), 2027, 'pendente');
        $this->actingAs(User::factory()->create(['role' => UserRole::Operador, 'app_authentication_secret' => 'JBSWY3DPEHPK3PXP']));

        Livewire::test(ManageAnnualFeePayments::class)
            ->assertCanSeeTableRecords([$payment])
            ->assertActionHidden(TestAction::make('confirm')->table($payment))
            ->assertActionHidden('create');
    }
}
