<?php

namespace App\Http\Controllers\Panel;

use App\Filament\Pages\ApplicationsReportPage;
use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\User;
use App\Support\ApplicationsReport;
use App\Support\AssemblyRoll;
use App\Support\Birthdays;
use App\Support\ClassesReport;
use App\Support\Cpf;
use App\Support\IncompleteRecords;
use App\Support\MemberBoard;
use App\Support\MemberRoster;
use App\Support\Phone;
use Carbon\CarbonImmutable;
use Filament\Facades\Filament;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Saídas dos relatórios do painel (folhas para imprimir e planilhas CSV). Só a equipe do painel. As que levam
 * nomes de associados para fora do painel ficam no histórico de atividades (LGPD); o quadro de associados,
 * só com contagens, não.
 */
class ReportController extends Controller
{
    /** Lista nominal com dados pessoais completos: só gerentes e administradores, registrada no histórico. */
    public function roster(Request $request): View
    {
        $roster = $this->rosterFor($request);
        AuditLog::record('report.roster_printed', details: ['filtros' => $roster->description(forLog: true), 'associados' => $roster->members->count()]);

        return view('print.lista-nominal', ['roster' => $roster]);
    }

    public function rosterCsv(Request $request): StreamedResponse
    {
        $roster = $this->rosterFor($request);
        AuditLog::record('report.roster_exported', details: ['filtros' => $roster->description(forLog: true), 'associados' => $roster->members->count()]);

        return $this->csv('lista-nominal-'.now()->format('Y-m-d').'.csv',
            ['Matrícula', 'Nome', 'Nome de guerra', 'Posto', 'CPF', 'Categoria', 'Situação', 'Associado desde', 'Nascimento', 'Telefone', 'E-mail',
                'Logradouro', 'Número', 'Complemento', 'Bairro', 'Cidade', 'UF', 'CEP', 'Ano do NPOR', 'Número de aluno'],
            $roster->members->map(fn ($m) => [
                $m->registration, $m->name, $m->war_name, $m->rank, filled($m->cpf) ? Cpf::format($m->cpf) : '', $m->category?->getLabel(), $m->status?->getLabel(),
                $m->joined_on?->format('d/m/Y'), $m->birth_date?->format('d/m/Y'), filled($m->phone) ? Phone::format($m->phone) : '', $m->email,
                $m->street, $m->address_number, $m->address_complement, $m->district, $m->city, $m->state, $m->postal_code, $m->npor_year, $m->military_number,
            ]));
    }

    private function rosterFor(Request $request): MemberRoster
    {
        $user = auth()->user();
        abort_unless($user instanceof User && $user->canAccessPanel(Filament::getPanel('admin')) && $user->managesMembers(), 403);

        return new MemberRoster(
            $request->query('situacao', 'ativo'), $request->query('categoria'), $request->query('turma'), $request->query('busca'),
        );
    }

    public function board(): View
    {
        $this->authorizeStaff();

        return view('print.quadro-associados', ['board' => new MemberBoard]);
    }

    /** Lista impressa dos aniversariantes: só quem autorizou aparecer aos associados. */
    public function birthdays(Request $request): View
    {
        $this->authorizeStaff();
        $birthdays = new Birthdays($request->integer('mes') ?: null);
        AuditLog::record('report.birthdays_printed', details: ['mês' => $birthdays->monthName(), 'na lista' => $birthdays->shared()->count()]);

        return view('print.aniversariantes', ['birthdays' => $birthdays]);
    }

    public function classes(): View
    {
        $this->authorizeStaff();

        return view('print.turmas', ['report' => new ClassesReport]);
    }

    public function classesCsv(): StreamedResponse
    {
        $this->authorizeStaff();
        $statuses = ClassesReport::statuses();

        return $this->csv('turmas-'.now()->format('Y-m-d').'.csv',
            ['Ano', 'Turma', 'Cadastrada no painel', ...array_values($statuses), 'Total'],
            (new ClassesReport)->rows->map(fn ($r) => [
                $r['year'], $r['class']?->name, $r['class'] ? 'Sim' : 'Não', ...array_values($r['counts']), $r['total'],
            ]));
    }

    public function assembly(Request $request): View
    {
        $roll = $this->roll($request);
        AuditLog::record('report.assembly_printed', details: $this->assemblyDetails($roll));

        return view('print.assembleia', ['roll' => $roll]);
    }

    public function assemblyCsv(Request $request): StreamedResponse
    {
        $roll = $this->roll($request);
        AuditLog::record('report.assembly_exported', details: $this->assemblyDetails($roll));

        $rows = $roll->voters->map(fn ($m) => [$m, 'Sim', ''])
            ->concat($roll->others->map(fn ($row) => [$row['member'], 'Não', $row['reason']]));

        return $this->csv('lista-assembleia-'.$roll->date->format('Y-m-d').'.csv',
            ['Matrícula', 'Nome', 'Categoria', 'Ano do NPOR', 'Direito a voto', 'Motivo'],
            $rows->map(fn ($r) => [$r[0]->registration, $r[0]->name, $r[0]->category?->getLabel(), $r[0]->npor_year, $r[1], $r[2]]));
    }

    /** Pedidos recebidos no período, com situação, data da decisão e dias até ela. */
    public function applicationsCsv(Request $request): StreamedResponse
    {
        $this->authorizeStaff();
        [$defaultFrom, $defaultTo] = ApplicationsReport::defaultPeriod();
        $report = new ApplicationsReport(
            ApplicationsReportPage::parse($request->query('de')) ?? $defaultFrom,
            ApplicationsReportPage::parse($request->query('ate')) ?? $defaultTo,
        );
        AuditLog::record('report.applications_exported', details: ['período' => $report->from->format('d/m/Y').' a '.$report->to->format('d/m/Y'), 'pedidos' => $report->received->count()]);

        return $this->csv('filiacoes-'.$report->from->format('Y-m-d').'-a-'.$report->to->format('Y-m-d').'.csv',
            ['Pedido em', 'Nome', 'Ano do NPOR', 'Situação', 'Última decisão em', 'Dias até a decisão'],
            $report->received->map(fn ($a) => [
                $a->created_at->format('d/m/Y'), $a->name, $a->npor_year, $a->status->getLabel(), $a->reviewed_at?->format('d/m/Y'),
                in_array($a->status, [\App\Enums\ApplicationStatus::Aprovada, \App\Enums\ApplicationStatus::Rejeitada], true) && $a->reviewed_at
                    ? (int) $a->created_at->startOfDay()->diffInDays($a->reviewed_at->startOfDay()) : '',
            ]));
    }

    public function incompleteCsv(): StreamedResponse
    {
        $this->authorizeStaff();
        $report = new IncompleteRecords;
        AuditLog::record('report.incomplete_exported', details: ['associados' => $report->rows->count()]);

        return $this->csv('cadastro-incompleto-'.now()->format('Y-m-d').'.csv',
            ['Matrícula', 'Nome', 'Categoria', 'Ano do NPOR', ...array_values(IncompleteRecords::CHECKS)],
            $report->rows->map(fn ($row) => [
                $row['member']->registration, $row['member']->name, $row['member']->category?->getLabel(), $row['member']->npor_year,
                ...array_map(fn ($key) => in_array($key, $row['issues'], true) ? 'Falta' : '', array_keys(IncompleteRecords::CHECKS)),
            ]));
    }

    private function roll(Request $request): AssemblyRoll
    {
        $this->authorizeStaff();

        try {
            $date = CarbonImmutable::createFromFormat('!Y-m-d', (string) $request->query('data'));
        } catch (\Throwable) {
            $date = CarbonImmutable::today();
        }

        return new AssemblyRoll($date ?: CarbonImmutable::today(), $request->boolean('eleicao'));
    }

    /** @return array<string, string|int> */
    private function assemblyDetails(AssemblyRoll $roll): array
    {
        return ['data da assembleia' => $roll->date->format('d/m/Y'), 'eleição' => $roll->election ? 'sim' : 'não', 'com direito a voto' => $roll->voters->count()];
    }

    /** Fichas cadastrais em branco, para a secretaria colher os dados à mão (toda a equipe do painel). */
    public function memberForm(): View
    {
        $this->authorizeStaff();

        return view('print.ficha-cadastral');
    }

    /** Sócio honorário (Estatuto, Art. 8): fundamento nato ou por assembleia, sem dados do NPOR. */
    public function honoraryMemberForm(): View
    {
        $this->authorizeStaff();

        return view('print.ficha-cadastral-honorario');
    }

    private function authorizeStaff(): void
    {
        $user = auth()->user();
        abort_unless($user instanceof User && $user->canAccessPanel(Filament::getPanel('admin')), 403);
    }

    /** Planilha para Excel e Google Planilhas em português: separador ";" e BOM. */
    private function csv(string $name, array $header, iterable $rows): StreamedResponse
    {
        return response()->streamDownload(function () use ($header, $rows) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, $header, ';');
            foreach ($rows as $row) {
                fputcsv($out, $row, ';');
            }
            fclose($out);
        }, $name, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
