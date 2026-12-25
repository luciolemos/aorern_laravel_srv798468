<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Filament\Pages\ApplicationsReportPage;
use App\Filament\Pages\AssemblyRollPage;
use App\Filament\Pages\CardsReportPage;
use App\Filament\Pages\ClassesReportPage;
use App\Filament\Pages\BirthdaysPage;
use App\Filament\Pages\IncompleteRecordsPage;
use App\Filament\Pages\MemberBoardPage;
use App\Filament\Pages\MemberRosterPage;
use App\Filament\Pages\MemberVisitsPage;
use App\Models\AnnualFeePayment;
use App\Models\AuditLog;
use App\Models\DigitalCard;
use App\Models\Member;
use App\Models\MembershipApplication;
use App\Models\MemberVisit;
use App\Models\NporClass;
use App\Models\User;
use App\Support\ApplicationsReport;
use App\Support\AssemblyRoll;
use App\Support\Birthdays;
use App\Support\CardsReport;
use App\Support\ClassesReport;
use App\Support\IncompleteRecords;
use App\Support\MemberBoard;
use App\Support\MemberVisitsReport;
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

    public function test_quadro_de_associados_conta_sem_mostrar_nomes(): void
    {
        NporClass::create(['year' => '2010', 'name' => 'Turma Tiradentes']);
        $this->pay($this->member('EFETIVO EM DIA', ['npor_year' => '2010', 'city' => 'natal', 'state' => 'rn']), '2027-02-10');
        $this->member('EFETIVO SUSPENSO', ['npor_year' => '2010', 'city' => 'Natal', 'state' => 'RN']);
        $this->member('FUNDADOR', ['category' => 'fundador', 'npor_year' => '1995', 'city' => 'Mossoró', 'state' => 'RN', 'joined_on' => '2019-05-01']);
        $this->member('HONORARIO', ['category' => 'honorario']);
        $this->member('ALUNO', ['category' => 'aluno', 'npor_year' => '2026']);
        $this->member('VETERANO', ['category' => 'veterano']);
        $this->member('DESLIGADO', ['status' => 'desligado', 'status_since' => '2026-03-01']);
        $this->member('FALECIDO', ['category' => 'fundador', 'status' => 'falecido', 'status_since' => '2025-08-01']);

        $board = new MemberBoard(CarbonImmutable::parse('2027-05-10'));
        $this->assertSame(8, $board->total());
        $this->assertSame(6, $board->activeCount());
        $this->assertSame(['ativo' => 6, 'licenciado' => 0, 'desligado' => 1, 'falecido' => 1], array_map(fn ($s) => $s['count'], $board->byStatus()));

        $categories = collect($board->byCategory())->keyBy('label');
        $this->assertSame(['ativo' => 2, 'licenciado' => 0, 'desligado' => 1, 'falecido' => 0], $categories['Sócio Efetivo']['counts']);
        $this->assertSame(2, $categories['Sócio Fundador']['total']);
        $this->assertTrue($categories['Sócio Veterano']['legacy']);
        $this->assertArrayNotHasKey('Sócio Provisório', $categories->all());

        $fees = $board->fees();
        $this->assertSame(1, $fees['standing']['em_dia']['count']);
        $this->assertSame(2, $fees['standing']['suspenso']['count']);   // efetivo sem pagar e veterano (regra dos efetivos)
        $this->assertSame(2, $fees['facultativa']);
        $this->assertSame(1, $fees['isenta']);
        $this->assertSame(2, $fees['voters']);   // efetivo em dia e fundador

        $this->assertSame([['year' => '2026', 'name' => null, 'count' => 1], ['year' => '2010', 'name' => 'Turma Tiradentes', 'count' => 2], ['year' => '1995', 'name' => null, 'count' => 1]], $board->byClass());
        $this->assertSame(['missing' => 1, 'no_class' => 1], $board->withoutClass());
        $this->assertSame(['cities' => [['label' => 'Natal/RN', 'count' => 2], ['label' => 'Mossoró/RN', 'count' => 1]], 'others' => 0, 'unknown' => 3], $board->byCity());

        $movement = collect($board->movement())->keyBy('year');
        $this->assertSame(7, $movement[2020]['joined']);
        $this->assertSame(1, $movement[2019]['joined']);
        $this->assertSame(1, $movement[2026]['left']);
        $this->assertSame(1, $movement[2025]['deceased']);

        $this->actingAs($this->staff());
        Livewire::test(MemberBoardPage::class)->assertSee('Por categoria e situação')->assertSee('Turma Tiradentes')->assertSee('Natal/RN')
            ->assertDontSee('EFETIVO EM DIA');
        $this->get(route('panel.reports.board'))->assertOk()->assertSee('Quadro de associados')->assertSee('Turma Tiradentes')->assertDontSee('FUNDADOR');
    }

    public function test_aniversariantes_do_mes_e_folha_so_com_quem_autorizou(): void
    {
        $this->member('BRUNO AUTORIZOU', ['birth_date' => '1980-03-20', 'share_with_members' => true, 'rank' => 'Ten', 'war_name' => 'BRUNO', 'npor_year' => '2001']);
        $this->member('ANA AUTORIZOU', ['birth_date' => '1985-03-05', 'share_with_members' => true]);
        $this->member('CAIO NAO AUTORIZOU', ['birth_date' => '1990-03-12']);
        $this->member('DORA DE ABRIL', ['birth_date' => '1990-04-01', 'share_with_members' => true]);
        $this->member('ELIS DESLIGADA', ['birth_date' => '1990-03-01', 'share_with_members' => true, 'status' => 'desligado']);
        $this->member('SEM DATA');

        $birthdays = new Birthdays(3);
        $this->assertSame(['ANA AUTORIZOU', 'CAIO NAO AUTORIZOU', 'BRUNO AUTORIZOU'], $birthdays->members->pluck('name')->all());
        $this->assertSame(['ANA AUTORIZOU', 'BRUNO AUTORIZOU'], $birthdays->shared()->pluck('name')->all());
        $this->assertSame(1, Birthdays::withoutBirthDate());
        $this->assertSame('março', $birthdays->monthName());

        $this->actingAs($this->staff());
        Livewire::withQueryParams(['mes' => 3])->test(BirthdaysPage::class)
            ->assertSee('Aniversariantes de março (3)')->assertSee('CAIO NAO AUTORIZOU')->assertSee('Não vai para a folha')->assertDontSee('DORA DE ABRIL')
            ->set('month', 4)->assertSee('DORA DE ABRIL')->assertDontSee('CAIO NAO AUTORIZOU');

        $this->get(route('panel.reports.birthdays', ['mes' => 3]))->assertOk()
            ->assertSee('Aniversariantes de março')->assertSeeInOrder(['05/03', 'ANA AUTORIZOU', '20/03', 'Ten BRUNO', 'Turma 2001'])
            ->assertDontSee('CAIO NAO AUTORIZOU')->assertDontSee('1980')->assertDontSee('1985');
        $this->assertTrue(AuditLog::where('action', 'report.birthdays_printed')->exists());
    }

    private function application(string $name, string $createdAt, string $status = 'pendente', ?string $reviewedAt = null, ?string $complementedAt = null): MembershipApplication
    {
        static $n = 0;
        $n++;

        return MembershipApplication::forceCreate([
            'name' => $name, 'email' => "pedido{$n}@exemplo.com", 'password' => 'x', 'cpf' => str_pad((string) (500 + $n), 11, '0', STR_PAD_LEFT),
            'rg' => '1', 'birth_date' => '1990-01-01', 'phone' => '84911112222', 'city' => 'Natal', 'state' => 'RN',
            'npor_year' => '2012', 'military_number' => '15', 'war_name' => 'X', 'rank' => 'Asp Of', 'branch' => 'Infantaria',
            'photo' => 'uploads/filiacao/x.webp', 'documents' => [], 'terms_accepted_at' => $createdAt, 'status' => $status,
            'created_at' => $createdAt, 'updated_at' => $createdAt, 'reviewed_at' => $reviewedAt, 'complemented_at' => $complementedAt,
        ]);
    }

    public function test_relatorio_de_filiacoes(): void
    {
        $this->travelTo(CarbonImmutable::parse('2027-03-20 10:00'));
        $this->application('APROVADO RAPIDO', '2027-01-05 09:00', 'aprovada', '2027-01-07 15:00');
        $this->application('APROVADO LENTO', '2027-01-20 09:00', 'aprovada', '2027-02-19 15:00');
        $this->application('REJEITADO', '2027-02-01 09:00', 'rejeitada', '2027-02-11 15:00');
        $this->application('PENDENTE ANTIGO', '2027-03-01 09:00');
        $this->application('PENDENTE NOVO', '2027-03-18 09:00');
        $this->application('COMPLEMENTADO', '2027-02-20 09:00', 'pendente', '2027-02-25 09:00', '2027-03-15 09:00');
        $this->application('AGUARDA SOLICITANTE', '2027-03-02 09:00', 'complementacao', '2027-03-10 09:00');
        $this->application('DO ANO PASSADO', '2026-12-20 09:00', 'aprovada', '2027-01-04 09:00');

        $report = new ApplicationsReport(CarbonImmutable::parse('2027-01-01'), CarbonImmutable::parse('2027-03-20'));
        $this->assertSame(7, $report->received->count());
        $this->assertSame(3, $report->approved());   // inclui o pedido de 2026 decidido em janeiro
        $this->assertSame(1, $report->rejected());
        $this->assertSame(['average' => 14.3, 'median' => 12.5, 'max' => 30], $report->decisionDays());   // 2, 30, 10 e 15 dias

        $months = collect($report->byMonth())->map(fn ($r) => [$r['month']->format('m'), $r['received'], $r['approved'], $r['rejected']])->all();
        $this->assertSame([['01', 2, 2, 0], ['02', 2, 1, 1], ['03', 3, 0, 0]], $months);

        $open = ApplicationsReport::open();
        $this->assertSame(['PENDENTE ANTIGO', 'COMPLEMENTADO', 'PENDENTE NOVO', 'AGUARDA SOLICITANTE'], $open->pluck('application.name')->all());
        $this->assertSame([19, 5, 2, 10], $open->pluck('days')->all());
        $this->assertSame([true, false, false, false], $open->pluck('late')->all());

        $this->actingAs($this->staff());
        Livewire::withQueryParams(['de' => '2027-01-01', 'ate' => '2027-03-20'])->test(ApplicationsReportPage::class)
            ->assertSee('Em aberto agora (4)')->assertSee('PENDENTE ANTIGO')->assertSee('há 19 dias')->assertSee('14,3')
            ->assertDontSee('84911112222')
            ->set('from', '2027-03-01')->assertSee('Março de 2027')->assertDontSee('Janeiro de 2027');

        $csv = $this->get(route('panel.reports.applications.csv', ['de' => '2027-01-01', 'ate' => '2027-03-20']))->assertOk()->streamedContent();
        $this->assertStringContainsString('05/01/2027;"APROVADO RAPIDO";2012;Aprovada;07/01/2027;2', $csv);
        $this->assertStringNotContainsString('DO ANO PASSADO', $csv);
        $this->assertStringNotContainsString('pedido1@exemplo.com', $csv);
        $this->assertTrue(AuditLog::where('action', 'report.applications_exported')->exists());
    }

    public function test_relatorio_de_carteirinhas(): void
    {
        $this->travelTo(CarbonImmutable::parse('2027-05-10 10:00'));
        $card = fn (Member $m, string $until) => DigitalCard::issueFor($m, CarbonImmutable::parse($until));

        $this->pay($ok = $this->member('EM ORDEM'), '2027-02-10');
        $card($ok, '2028-12-31');
        $this->member('SEM CARTEIRINHA');
        $this->pay($expired = $this->member('VENCIDA'), '2027-02-10');
        $card($expired, '2027-04-30');
        $this->pay($soon = $this->member('VENCE LOGO'), '2027-02-10');
        $card($soon, '2027-06-30');
        $this->pay($changed = $this->member('MUDOU CATEGORIA'), '2027-02-10');
        $card($changed, '2028-12-31');
        $changed->update(['category' => 'benemerito']);
        $card($suspended = $this->member('SEM ANUIDADE'), '2028-12-31');
        $card($left = $this->member('DESLIGADO COM CARTAO'), '2028-12-31');
        $left->update(['status' => 'desligado']);
        $card($revoked = $this->member('DESLIGADO REVOGADO'), '2028-12-31');
        $revoked->activeCard->revoke('Desligamento.');
        $revoked->update(['status' => 'desligado']);

        $report = new CardsReport;
        $issues = $report->rows->mapWithKeys(fn ($r) => [$r['member']->name => $r['issues']])->all();
        $this->assertSame([
            'DESLIGADO COM CARTAO' => ['revoke'],
            'MUDOU CATEGORIA' => ['outdated'],
            'SEM ANUIDADE' => ['suspended'],
            'SEM CARTEIRINHA' => ['none'],
            'VENCE LOGO' => ['expiring'],
            'VENCIDA' => ['expired'],
        ], $issues);
        $this->assertSame(['mudou: categoria'], $report->rows->firstWhere('member.name', 'MUDOU CATEGORIA')['details']);
        $this->assertSame(['ficha sem foto'], $report->rows->firstWhere('member.name', 'SEM CARTEIRINHA')['details']);
        $this->assertSame(1, $report->ok);
        $this->assertSame(5, CardsReport::validCount());   // em ordem, vence logo, mudou, sem anuidade, desligado

        $this->actingAs($this->staff());
        Livewire::test(CardsReportPage::class)->assertSee('SEM CARTEIRINHA')->assertDontSee('EM ORDEM')->assertDontSee('DESLIGADO REVOGADO')
            ->set('check', 'revoke')->assertSee('DESLIGADO COM CARTAO')->assertDontSee('SEM CARTEIRINHA');
    }

    public function test_relatorio_de_turmas(): void
    {
        NporClass::create(['year' => '2010', 'name' => 'Turma Tiradentes']);
        NporClass::create(['year' => '2020', 'name' => 'Turma Caxias', 'is_published' => false]);
        $this->member('ANA 2010', ['npor_year' => '2010']);
        $this->member('BIA 2010', ['npor_year' => '2010']);
        $this->member('CAIO 2010 DESLIGADO', ['npor_year' => '2010', 'status' => 'desligado']);
        $this->member('DANI 2015', ['npor_year' => '2015']);
        $this->member('EDU SEM ANO');

        $report = new ClassesReport;
        $rows = $report->rows->map(fn ($r) => [$r['year'], $r['class']?->name, $r['counts']['ativo'], $r['counts']['desligado'], $r['total']])->all();
        $this->assertSame([['2020', 'Turma Caxias', 0, 0, 0], ['2015', null, 1, 0, 1], ['2010', 'Turma Tiradentes', 2, 1, 3]], $rows);
        $this->assertSame(2, $report->registered());
        $this->assertSame(['2015'], $report->missing()->pluck('year')->all());
        $this->assertSame(3, $report->totals()['counts']['ativo']);
        $this->assertSame(1, ClassesReport::activeWithoutYear());

        $this->actingAs($this->staff());
        Livewire::test(ClassesReportPage::class)->assertSee('Turma Tiradentes')->assertSee('(não publicada)')->assertSee('Sem turma cadastrada')
            ->assertSee('O ano 2015 tem')->assertDontSee('ANA 2010');
        $this->get(route('panel.reports.classes'))->assertOk()->assertSeeInOrder(['2020', 'Turma Caxias', '2015', '2010', 'Turma Tiradentes'])->assertDontSee('ANA 2010');
        $csv = $this->get(route('panel.reports.classes.csv'))->assertOk()->streamedContent();
        $this->assertStringContainsString('2010;"Turma Tiradentes";Sim;2;0;1;0;3', $csv);
        $this->assertStringContainsString('2015;;Não;1;0;0;0;1', $csv);
    }

    public function test_lista_nominal_so_para_gerente_com_cpf_mascarado_na_tela(): void
    {
        $this->member('ANA NOMINAL', ['cpf' => '52998224725', 'phone' => '84988887777', 'email' => 'ana@exemplo.com', 'birth_date' => '1980-03-05',
            'joined_on' => '2019-04-01', 'npor_year' => '2010', 'street' => 'Rua Fictícia', 'address_number' => '10', 'city' => 'Natal', 'state' => 'RN', 'postal_code' => '59000000']);
        $this->member('BIA HONORARIA', ['category' => 'honorario']);
        $this->member('CAIO DESLIGADO', ['status' => 'desligado']);

        $this->assertSame(['ANA NOMINAL', 'BIA HONORARIA'], (new \App\Support\MemberRoster)->members->pluck('name')->all());
        $this->assertSame(['CAIO DESLIGADO'], (new \App\Support\MemberRoster('desligado'))->members->pluck('name')->all());
        $this->assertCount(3, (new \App\Support\MemberRoster('todos'))->members);
        $this->assertSame(['BIA HONORARIA'], (new \App\Support\MemberRoster('ativo', 'honorario'))->members->pluck('name')->all());
        $this->assertSame(['ANA NOMINAL'], (new \App\Support\MemberRoster('ativo', null, null, '224.725'))->members->pluck('name')->all());

        // Operador consulta associados, mas não a lista com dados pessoais completos
        $this->actingAs($this->staff());
        $this->assertFalse(MemberRosterPage::canAccess());
        $this->get(route('panel.reports.roster'))->assertForbidden();
        $this->get(route('panel.reports.roster.csv'))->assertForbidden();

        $this->actingAs(User::factory()->create(['role' => UserRole::Gerente, 'app_authentication_secret' => 'JBSWY3DPEHPK3PXP']));
        Livewire::test(MemberRosterPage::class)->assertSee('ANA NOMINAL')->assertSee('***.982.247-**')->assertDontSee('529.982.247-25')
            ->assertSee('(84) 98888-7777')->assertSee('05/03/1980')->assertSee('01/04/2019')->assertDontSee('CAIO DESLIGADO')
            ->set('status', 'todos')->assertSee('CAIO DESLIGADO');

        $this->get(route('panel.reports.roster', ['situacao' => 'ativo']))->assertOk()
            ->assertSee('529.982.247-25')->assertSee('Rua Fictícia, 10')->assertSee('CEP 59000-000')->assertSee('Documento com dados pessoais')->assertDontSee('CAIO DESLIGADO');
        $csv = $this->get(route('panel.reports.roster.csv', ['situacao' => 'ativo']))->assertOk()->streamedContent();
        $this->assertStringContainsString('"ANA NOMINAL"', $csv);
        $this->assertStringContainsString('529.982.247-25', $csv);
        $this->assertStringContainsString('ana@exemplo.com', $csv);
        $this->assertSame(['report.roster_printed', 'report.roster_exported'], AuditLog::where('action', 'like', 'report.roster%')->orderBy('id')->pluck('action')->all());
    }

    public function test_acessos_dos_associados(): void
    {
        $this->travelTo(CarbonImmutable::parse('2027-03-15 10:00'));
        $account = fn (array $attrs = []) => User::factory()->create($attrs + ['role' => UserRole::Associado, 'last_login_at' => null]);

        $ana = $this->member('ANA USA', ['user_id' => ($anaUser = $account())->id]);
        $this->member('BRUNO SUMIDO', ['user_id' => $account(['last_login_at' => '2026-07-01 08:00'])->id]);
        $this->member('CARLA NUNCA', ['user_id' => $account()->id]);
        $this->member('DANI SEM CONTA');
        $this->member('EDU BLOQUEADO', ['user_id' => $account(['is_active' => false])->id]);
        $this->member('FABIO DESLIGADO', ['status' => 'desligado', 'user_id' => $account()->id]);

        // A área do associado anota o dia uma vez só, mesmo com várias páginas
        $this->actingAs($anaUser)->get(route('member.area'))->assertOk();
        $this->get(route('member.profile'))->assertOk();
        $this->assertSame(1, MemberVisit::where('member_id', $ana->id)->count());
        MemberVisit::create(['member_id' => $ana->id, 'visited_on' => '2027-01-20']);
        MemberVisit::create(['member_id' => $ana->id, 'visited_on' => '2025-12-01']); // mais de 12 meses

        $report = new MemberVisitsReport;
        $this->assertSame(['recent' => 1, 'away' => 1, 'never' => 1, 'no_account' => 2], $report->counts());
        $ana = $report->rows->firstWhere('member.name', 'ANA USA');
        $this->assertSame(['2027-03-15', 1, 2], [$ana['last']->toDateString(), $ana['days30'], $ana['days90']]);
        $this->assertSame(1, $report->thisMonth());
        $this->assertSame([1, 0, 1], array_column(array_slice($report->byMonth(), 0, 3), 'members'));
        $this->assertNull($report->rows->firstWhere('member.name', 'FABIO DESLIGADO'));

        // Registros com mais de 12 meses são apagados
        $this->artisan('model:prune', ['--model' => [MemberVisit::class]])->assertSuccessful();
        $this->assertSame(['2027-01-20', '2027-03-15'], MemberVisit::orderBy('visited_on')->pluck('visited_on')->map->toDateString()->all());

        // Só gerentes e administradores
        $this->actingAs($this->staff());
        $this->assertFalse(MemberVisitsPage::canAccess());
        $this->actingAs(User::factory()->create(['role' => UserRole::Gerente, 'app_authentication_secret' => 'JBSWY3DPEHPK3PXP']));
        Livewire::test(MemberVisitsPage::class)->assertSee('ANA USA')->assertSee('CARLA NUNCA')->assertSee('Conta bloqueada')
            ->set('group', 'never')->assertSee('CARLA NUNCA')->assertDontSee('BRUNO SUMIDO');
    }

    public function test_so_a_equipe_acessa(): void
    {
        $this->actingAs(User::factory()->create(['role' => UserRole::Associado]));
        $this->get(route('panel.reports.assembly'))->assertForbidden();
        $this->get(route('panel.reports.incomplete.csv'))->assertForbidden();
        $this->get(route('panel.reports.board'))->assertForbidden();
        $this->get(route('panel.reports.birthdays'))->assertForbidden();
        $this->get(route('panel.reports.applications.csv'))->assertForbidden();
        $this->get(route('panel.reports.classes'))->assertForbidden();
        $this->get(route('panel.reports.classes.csv'))->assertForbidden();
    }
}
