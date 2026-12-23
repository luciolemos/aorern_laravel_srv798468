<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Mail\AnnualFeeReminder;
use App\Models\Member;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

/** Lembrete por e-mail da anuidade a vencer: 30 e 7 dias antes, uma vez cada. */
class AnnualFeeReminderTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        config(['site.annual_fee.start_year' => 2027, 'site.annual_fee.pix_key' => '00000000000000']);
        Mail::fake();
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
            'user_id' => $user->id, 'registration' => 'R'.$user->id, 'name' => 'Associado '.$user->id,
            'cpf' => str_pad((string) $user->id, 11, '0', STR_PAD_LEFT),
            'status' => 'ativo', 'category' => 'efetivo', 'joined_on' => '2026-01-10',
        ]);
    }

    private function runOn(string $date): void
    {
        Carbon::setTestNow($date.' 09:00');
        $this->artisan('anuidade:lembretes')->assertSuccessful();
    }

    public function test_avisa_30_e_7_dias_antes_uma_vez_cada(): void
    {
        $member = $this->member();

        $this->runOn('2027-02-27'); // 32 dias antes: nada
        Mail::assertNothingSent();

        $this->runOn('2027-03-01'); // 30 dias
        $this->runOn('2027-03-02'); // não repete
        Mail::assertSent(AnnualFeeReminder::class, 1);
        Mail::assertSent(AnnualFeeReminder::class, fn ($m) => $m->member->is($member) && $m->year === 2027 && $m->due->format('d/m/Y') === '31/03/2027');

        $this->runOn('2027-03-24'); // 7 dias
        $this->runOn('2027-03-31'); // não repete
        Mail::assertSent(AnnualFeeReminder::class, 2);

        $this->runOn('2027-04-01'); // vencida: não é lembrete
        Mail::assertSent(AnnualFeeReminder::class, 2);
    }

    public function test_nao_avisa_quem_pagou_enviou_comprovante_ou_nao_paga(): void
    {
        $this->member()->annualFeePayments()->create(['year' => 2027, 'amount' => 162, 'paid_on' => '2027-02-01', 'method' => 'pix', 'status' => 'confirmado']);
        $this->member()->annualFeePayments()->create(['year' => 2027, 'amount' => 162, 'paid_on' => '2027-02-01', 'method' => 'pix', 'status' => 'pendente']);
        $this->member(['category' => 'fundador']);
        $this->member(['category' => 'aluno']);
        $this->member(['status' => 'licenciado']);

        $this->runOn('2027-03-01');
        Mail::assertNothingSent();
    }

    public function test_antes_do_inicio_da_cobranca_nao_avisa(): void
    {
        $this->member();
        $this->runOn('2026-03-01');
        Mail::assertNothingSent();
    }

    public function test_simular_nao_envia_e_email_mostra_valor_e_pix(): void
    {
        $member = $this->member();
        Carbon::setTestNow('2027-03-01 09:00');
        $this->artisan('anuidade:lembretes', ['--simular' => true])->expectsOutputToContain('Receberiam: 1')->assertSuccessful();
        Mail::assertNothingSent();

        config(['site.annual_fee.minimum_wage' => '1627']);
        $html = (new AnnualFeeReminder($member, 2027, Carbon::parse('2027-03-31')->toImmutable()))->render();
        $this->assertStringContainsString('R$ 162', $html);
        $this->assertStringContainsString('00000000000000', $html);
        $this->assertStringContainsString('31/03/2027', $html);
    }
}
