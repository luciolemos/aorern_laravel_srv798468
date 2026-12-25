<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Filament\Pages\AssemblyRollPage;
use App\Filament\Pages\IncompleteRecordsPage;
use App\Models\AnnualFeePayment;
use App\Models\AuditLog;
use App\Models\Member;
use App\Models\User;
use App\Support\AssemblyRoll;
use App\Support\IncompleteRecords;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

/** Relatórios do painel: lista para assembleia e cadastro incompleto. */
class ReportsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        config(['site.annual_fee.start_year' => 2027]);
    }

    private function member(string $name, array $attrs = []): Member
    {
        static $n = 0;
        $n++;

        return Member::create($attrs + [
            'registration' => 'R'.$n, 'name' => $name, 'cpf' => str_pad((string) $n, 11, '0', STR_PAD_LEFT),
            'status' => 'ativo', 'category' => 'efetivo', 'joined_on' => '2020-01-10', 'status_since' => '2020-01-10',
        ]);
    }

    private function pay(Member $member, string $paidOn, string $status = 'confirmado'): void
    {
        AnnualFeePayment::create(['member_id' => $member->id, 'year' => 2027, 'amount' => 162, 'paid_on' => $paidOn, 'method' => 'pix', 'status' => $status]);
    }

    private function staff(): User
    {
        return User::factory()->create(['role' => UserRole::Operador, 'app_authentication_secret' => 'JBSWY3DPEHPK3PXP']);
    }

    public function test_quem_vota_na_assembleia_e_na_eleicao(): void
    {
        $this->pay($paid = $this->member('PAGOU EM FEVEREIRO'), '2027-02-10');
        $this->member('NAO PAGOU');
        $this->member('HONORARIO', ['category' => 'honorario']);
        $this->pay($late = $this->member('PAGOU EM ABRIL'), '2027-04-20');
        $this->pay($this->member('COMPROVANTE PENDENTE'), '2027-02-15', 'pendente');
        $this->member('DESLIGADO', ['status' => 'desligado']);

        $roll = new AssemblyRoll(CarbonImmutable::parse('2027-05-10'));
        $this->assertSame(['PAGOU EM ABRIL', 'PAGOU EM FEVEREIRO'], $roll->voters->pluck('name')->all());
        $this->assertSame(['COMPROVANTE PENDENTE', 'HONORARIO', 'NAO PAGOU'], $roll->others->pluck('member.name')->all());
        $this->assertStringContainsString('Categoria sem direito a voto', $roll->others->firstWhere('member.name', 'HONORARIO')['reason']);
        $this->assertStringContainsString('Suspenso', $roll->others->firstWhere('member.name', 'NAO PAGOU')['reason']);
        $this->assertSame(['COMPROVANTE PENDENTE'], $roll->pending->pluck('name')->all());

        // Eleição em 10/05: só valem pagamentos até 10/04 (Art. 55, § 3º).
        $election = new AssemblyRoll(CarbonImmutable::parse('2027-05-10'), election: true);
        $this->assertSame(['PAGOU EM FEVEREIRO'], $election->voters->pluck('name')->all());
        $this->assertTrue($election->others->contains('member.id', $late->id));
        $this->assertStringContainsString('10/04/2027', $election->criteria());

        // Antes do vencimento (31/03), quem ainda não pagou continua votando.
        $this->assertContains('NAO PAGOU', (new AssemblyRoll(CarbonImmutable::parse('2027-03-20')))->voters->pluck('name')->all());
        $this->assertTrue($paid->exists);
    }

    public function test_pagina_folha_de_presenca_e_planilha_da_assembleia(): void
    {
        $this->pay($this->member('ANA VOTANTE'), '2027-02-10');
        $this->member('BIA HONORARIA', ['category' => 'honorario']);
        $this->actingAs($this->staff());

        Livewire::withQueryParams(['data' => '2027-05-10'])->test(AssemblyRollPage::class)
            ->assertSee('Com direito a voto (1)')->assertSee('ANA VOTANTE')->assertSee('Sem direito a voto (1)')->assertSee('BIA HONORARIA')
            ->set('election', true)->assertSee('pagas até 10/04/2027');

        $this->get(route('panel.reports.assembly', ['data' => '2027-05-10']))->assertOk()
            ->assertSee('Lista de presença')->assertSeeInOrder(['Com direito a voto (1)', 'ANA VOTANTE', 'Sem direito a voto (1)', 'BIA HONORARIA', 'Outros presentes'])
            ->assertDontSee('000000');   // sem CPF
        $csv = $this->get(route('panel.reports.assembly.csv', ['data' => '2027-05-10']))->assertOk()->streamedContent();
        $this->assertStringContainsString('"ANA VOTANTE";"Sócio Efetivo";;Sim', $csv);

        $this->assertSame(['report.assembly_printed', 'report.assembly_exported'], AuditLog::where('action', 'like', 'report.%')->orderBy('id')->pluck('action')->all());
    }

    public function test_cadastro_incompleto_aponta_o_que_falta_sem_mostrar_dados(): void
    {
        $user = User::factory()->create(['role' => UserRole::Associado]);
        $this->member('COMPLETO', ['user_id' => $user->id, 'npor_year' => 2010, 'military_number' => '7', 'photo' => 'uploads/a.webp',
            'birth_date' => '1990-01-01', 'phone' => '84999999999', 'email' => 'a@exemplo.com']);
        $this->member('SEM ANO', ['photo' => 'uploads/b.webp', 'birth_date' => '1990-01-01', 'phone' => '84988887777', 'email' => 'b@exemplo.com']);
        $this->member('HONORARIO SEM ANO', ['category' => 'honorario']);
        $this->member('VETERANO', ['category' => 'veterano', 'npor_year' => 1990]);

        $report = new IncompleteRecords;
        $this->assertSame(['HONORARIO SEM ANO', 'SEM ANO', 'VETERANO'], $report->rows->pluck('member.name')->all());
        $this->assertSame(['npor_year', 'access'], $report->rows->firstWhere('member.name', 'SEM ANO')['issues']);
        $this->assertNotContains('npor_year', $report->rows->firstWhere('member.name', 'HONORARIO SEM ANO')['issues']);
        $this->assertContains('category', $report->rows->firstWhere('member.name', 'VETERANO')['issues']);
        $this->assertContains('military_number', $report->rows->firstWhere('member.name', 'VETERANO')['issues']);
        $this->assertSame(1, $report->counts()['npor_year']);

        $this->actingAs($this->staff());
        Livewire::test(IncompleteRecordsPage::class)->assertSee('SEM ANO')->assertDontSee('COMPLETO')
            ->set('check', 'npor_year')->assertSee('SEM ANO')->assertDontSee('VETERANO')->assertDontSee('84988887777');

        $csv = $this->get(route('panel.reports.incomplete.csv'))->assertOk()->streamedContent();
        $this->assertStringContainsString('"SEM ANO"', $csv);
        $this->assertStringNotContainsString('b@exemplo.com', $csv);
        $this->assertTrue(AuditLog::where('action', 'report.incomplete_exported')->exists());
    }

    public function test_so_a_equipe_acessa(): void
    {
        $this->actingAs(User::factory()->create(['role' => UserRole::Associado]));
        $this->get(route('panel.reports.assembly'))->assertForbidden();
        $this->get(route('panel.reports.incomplete.csv'))->assertForbidden();
    }
}
