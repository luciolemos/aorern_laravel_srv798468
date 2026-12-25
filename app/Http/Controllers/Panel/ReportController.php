<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\User;
use App\Support\AssemblyRoll;
use App\Support\Birthdays;
use App\Support\IncompleteRecords;
use App\Support\MemberBoard;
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
