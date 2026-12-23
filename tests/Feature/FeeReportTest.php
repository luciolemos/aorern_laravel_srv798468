<?php

namespace Tests\Feature;

use App\Enums\DocumentVisibility;
use App\Enums\UserRole;
use App\Filament\Pages\FeeReportPage;
use App\Models\Document;
use App\Models\DocumentFolder;
use App\Models\Member;
use App\Models\User;
use App\Support\FeeReport;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Livewire\Livewire;
use Tests\TestCase;

/** Relatório de arrecadação das anuidades por ano. */
class FeeReportTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        config(['site.annual_fee.start_year' => 2027, 'site.annual_fee.minimum_wage' => '1627']);
    }

    private function member(array $attrs = []): Member
    {
        $user = User::factory()->create(['role' => UserRole::Associado]);

        return Member::create($attrs + [
            'user_id' => $user->id, 'registration' => 'R'.$user->id, 'name' => 'ASSOCIADO '.$user->id,
            'cpf' => str_pad((string) $user->id, 11, '0', STR_PAD_LEFT),
            'status' => 'ativo', 'category' => 'efetivo', 'joined_on' => '2026-01-10',
        ]);
    }

    private function pay(Member $member, string $status = 'confirmado', string $method = 'pix', string $paidOn = '2027-02-10', int $year = 2027): void
    {
        $member->annualFeePayments()->create(['year' => $year, 'amount' => 162, 'paid_on' => $paidOn, 'method' => $method, 'status' => $status]);
    }

    private function scenario(): array
    {
        $paid = $this->member();
        $this->pay($paid);
        $cash = $this->member();
        $this->pay($cash, method: 'dinheiro', paidOn: '2027-03-05');
        $pending = $this->member();
        $this->pay($pending, 'pendente');
        $open = $this->member();
        $founder = $this->member(['category' => 'fundador']);
        $this->pay($founder, paidOn: '2026-12-20');
        $this->member(['category' => 'aluno']);
        $this->member(['status' => 'desligado']);
        $this->member(['joined_on' => '2028-02-01', 'status_since' => '2028-02-01']);

        return compact('paid', 'cash', 'pending', 'open', 'founder');
    }

    public function test_totais_previsto_adimplencia_e_divisoes(): void
    {
        $m = $this->scenario();
        $r = new FeeReport(2027);

        $this->assertSame(486.0, $r->total());                // 3 confirmados (inclui o fundador)
        $this->assertSame(4, $r->owing->count());             // efetivos ativos já cobrados em 2027
        $this->assertSame(648.0, $r->expected());              // 4 × 162
        $this->assertSame(2, $r->paidOwing());
        $this->assertSame(50, $r->rate());
        $this->assertSame(162.0, $r->pendingTotal());
        $this->assertEqualsCanonicalizing([$m['pending']->id, $m['open']->id], $r->open->modelKeys());
        $this->assertSame(1, $r->voluntary()->count());
        $this->assertSame(['2026-12', '2027-02', '2027-03'], array_keys($r->byMonth()));
        $this->assertSame(['PIX' => ['count' => 2, 'total' => 324.0], 'Dinheiro' => ['count' => 1, 'total' => 162.0]], $r->byMethod());
    }

    public function test_pagina_e_planilha_no_painel(): void
    {
        $this->scenario();
        $this->actingAs(User::factory()->create(['role' => UserRole::Operador, 'app_authentication_secret' => 'JBSWY3DPEHPK3PXP']));

        Livewire::withQueryParams(['ano' => 2027])->test(FeeReportPage::class)
            ->assertOk()
            ->assertSee('R$ 486,00')
            ->assertSee('R$ 648,00')
            ->assertSee('50%')
            ->assertSee('Comprovante aguardando')
            ->assertSee('Março de 2027');

        $csv = $this->get(route('panel.fee-report.csv', ['ano' => 2027]))->assertOk()->streamedContent();
        $this->assertStringStartsWith("\xEF\xBB\xBF", $csv);
        $this->assertStringContainsString('Matrícula;Nome;Categoria;Anuidade;Valor', $csv);
        $this->assertStringContainsString(';162,00;', $csv);
        $this->assertSame(5, substr_count($csv, "\n")); // cabeçalho + 4 pagamentos do ano
    }

    public function test_associado_nao_abre_a_planilha(): void
    {
        $this->actingAs($this->member()->user);
        $this->get(route('panel.fee-report.csv', ['ano' => 2027]))->assertForbidden();
    }

    public function test_area_do_associado_mostra_prestacao_de_contas_sem_nomes(): void
    {
        Carbon::setTestNow('2027-05-10 10:00');
        $m = $this->scenario();

        $folder = DocumentFolder::create(['name' => 'Prestação de contas', 'accountability' => true]);
        $other = DocumentFolder::create(['name' => 'Atas']);
        $doc = fn (string $title, DocumentVisibility $v, DocumentFolder $f) => Document::create([
            'title' => $title, 'slug' => str($title)->slug(), 'visibility' => $v, 'document_folder_id' => $f->id,
            'external_url' => 'https://exemplo.test/'.str($title)->slug(), 'published_on' => '2027-04-01',
        ]);
        $doc('Balancete do 1º trimestre', DocumentVisibility::Members, $folder);
        $doc('Rascunho do balancete', DocumentVisibility::Hidden, $folder);
        $doc('Ata da assembleia', DocumentVisibility::Members, $other);

        $this->actingAs($m['paid']->user)->get(route('member.accounts', ['contas' => 2027]))->assertOk()
            ->assertSee('Prestação de contas')
            ->assertSee('R$ 486,00')
            ->assertSee('50%')
            ->assertSee('Balancete do 1º trimestre')
            ->assertDontSee('Rascunho do balancete')
            ->assertSeeInOrder(['Prestação de contas', 'Relatórios da tesouraria', 'Balancete do 1º trimestre'])
            // Sem nomes de quem deve.
            ->assertDontSee($m['open']->name);

        // Ano fora da lista cai no padrão; desligado não vê o card.
        $this->get(route('member.accounts', ['contas' => 1990]))->assertOk()->assertSee('Anuidades de 2027');
        $gone = $this->member(['status' => 'desligado']);
        $this->actingAs($gone->user)->get(route('member.accounts'))->assertForbidden();
        $this->get(route('member.area'))->assertOk()->assertDontSee('Prestação de contas');

        Carbon::setTestNow();
    }
}
