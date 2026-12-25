<?php

namespace App\Filament\Pages;

use App\Filament\Resources\NporClasses\NporClassResource;
use App\Support\ClassesReport;
use Filament\Actions\Action;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;

/** Turmas: ano, nome da turma e quantos associados ela tem, por situação. Só contagens, sem nomes. */
class ClassesReportPage extends Page
{
    protected static string|\BackedEnum|null $navigationIcon = Heroicon::OutlinedUserGroup;

    protected static ?string $navigationLabel = 'Turmas';

    protected static string|\UnitEnum|null $navigationGroup = 'Relatórios';

    protected static ?int $navigationSort = 2;

    protected static ?string $slug = 'relatorios/turmas';

    protected static ?string $title = 'Turmas do NPOR';

    protected string $view = 'filament.pages.classes-report';

    public function getSubheading(): ?string
    {
        return 'Cada turma com o nome e quantos associados tem. Conta pelo Ano do NPOR da ficha, como a página Turmas do site.';
    }

    public function report(): ClassesReport
    {
        return new ClassesReport;
    }

    public function classUrl(int $id): string
    {
        return NporClassResource::getUrl('edit', ['record' => $id]);
    }

    public function newClassUrl(): string
    {
        return NporClassResource::getUrl('create');
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('print')->label('Imprimir')
                ->icon(Heroicon::OutlinedPrinter)
                ->url(fn () => route('panel.reports.classes'), shouldOpenInNewTab: true),
            Action::make('csv')->label('Baixar planilha (CSV)')
                ->icon(Heroicon::OutlinedArrowDownTray)->color('gray')
                ->url(fn () => route('panel.reports.classes.csv')),
        ];
    }
}
