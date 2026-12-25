<?php

namespace App\Filament\Pages;

use App\Support\MemberBoard;
use Filament\Actions\Action;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;

/** Quadro de associados: os números do quadro social hoje. Só contagens, sem nomes. */
class MemberBoardPage extends Page
{
    protected static string|\BackedEnum|null $navigationIcon = Heroicon::OutlinedChartBar;

    protected static ?string $navigationLabel = 'Quadro de associados';

    protected static string|\UnitEnum|null $navigationGroup = 'Relatórios';

    protected static ?int $navigationSort = 0;

    protected static ?string $slug = 'relatorios/quadro-de-associados';

    protected static ?string $title = 'Quadro de associados';

    protected string $view = 'filament.pages.member-board';

    public function getSubheading(): ?string
    {
        return 'Os números do quadro social hoje, para o relatório da Diretoria e as assembleias. Só contagens, sem dados pessoais.';
    }

    public function board(): MemberBoard
    {
        return new MemberBoard;
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('print')->label('Imprimir quadro')
                ->icon(Heroicon::OutlinedPrinter)
                ->url(fn () => route('panel.reports.board'), shouldOpenInNewTab: true),
        ];
    }
}
