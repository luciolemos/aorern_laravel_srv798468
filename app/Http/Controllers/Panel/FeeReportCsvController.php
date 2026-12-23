<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Models\AnnualFeePayment;
use App\Models\User;
use App\Support\FeeReport;
use Filament\Facades\Filament;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Planilha (CSV) dos pagamentos de anuidade de um ano, para a tesouraria abrir no Excel ou no Google
 * Planilhas: separador ";", vírgula decimal e BOM, como as planilhas em português esperam. Só a equipe do painel.
 */
class FeeReportCsvController extends Controller
{
    public function __invoke(Request $request): StreamedResponse
    {
        $user = auth()->user();
        abort_unless($user instanceof User && $user->canAccessPanel(Filament::getPanel('admin')), 403);

        $year = (int) $request->query('ano', FeeReport::defaultYear());
        abort_unless(in_array($year, FeeReport::years(), true), 404);

        $payments = AnnualFeePayment::query()->where('year', $year)->with('member', 'reviewer')->orderBy('paid_on')->get();

        return response()->streamDownload(function () use ($payments) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['Matrícula', 'Nome', 'Categoria', 'Anuidade', 'Valor', 'Pago em', 'Forma', 'Situação', 'Origem', 'Conferido por', 'Conferido em', 'Motivo da recusa'], ';');
            foreach ($payments as $p) {
                fputcsv($out, [
                    $p->member?->registration,
                    $p->member?->name,
                    $p->member?->category?->getLabel(),
                    $p->year,
                    number_format((float) $p->amount, 2, ',', ''),
                    $p->paid_on?->format('d/m/Y'),
                    $p->method?->getLabel(),
                    $p->status->getLabel(),
                    $p->sent_by_member ? 'Associado' : 'Tesouraria',
                    $p->reviewer?->name,
                    $p->reviewed_at?->format('d/m/Y H:i'),
                    $p->status === \App\Enums\FeePaymentStatus::Recusado ? $p->review_note : null,
                ], ';');
            }
            fclose($out);
        }, "anuidades-{$year}.csv", ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
