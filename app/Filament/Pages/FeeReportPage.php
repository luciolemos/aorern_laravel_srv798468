<?php

namespace App\Filament\Pages;

use App\Filament\Resources\Members\MemberResource;
use App\Support\FeeReport;
use Filament\Actions\Action;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Livewire\Attributes\Url;

/**
 * Arrecadação das anuidades por ano (Estatuto, Art. 50: o Diretor Financeiro controla as anuidades e presta
 * contas). Todos do painel consultam, como a lista de anuidades.
 */
class FeeReportPage extends Page
{
    protected static string|\BackedEnum|null $navigationIcon = Heroicon::OutlinedChartBar;

    protected static ?string $navigationLabel = 'Arrecadação';

    protected static string|\UnitEnum|null $navigationGroup = 'Associados';

    protected static ?int $navigationSort = 4;

    protected static ?string $slug = 'arrecadacao';

    protected static ?string $title = 'Arrecadação das anuidades';

    protected string $view = 'filament.pages.fee-report';

    #[Url(as: 'ano')]
    public ?int $year = null;

    public function mount(): void
    {
        if (! in_array($this->year, FeeReport::years(), true)) {
            $this->year = FeeReport::defaultYear();
        }
    }

    public function getSubheading(): ?string
    {
        return 'Pelo ano da anuidade: só pagamentos confirmados contam como arrecadação.';
    }

    public function report(): FeeReport
    {
        return new FeeReport((int) $this->year);
    }

    public function memberUrl(int $id): string
    {
        return MemberResource::getUrl('edit', ['record' => $id]);
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('csv')->label('Baixar planilha (CSV)')
                ->icon(Heroicon::OutlinedArrowDownTray)->color('gray')
                ->url(fn () => route('panel.fee-report.csv', ['ano' => $this->year])),
        ];
    }
}
