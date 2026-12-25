<?php

namespace App\Filament\Pages;

use App\Filament\Resources\Members\MemberResource;
use App\Support\IncompleteRecords;
use Filament\Actions\Action;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Livewire\Attributes\Url;

/** Cadastro incompleto: o que falta na ficha de cada associado ativo. Só aponta a falta, sem mostrar dados. */
class IncompleteRecordsPage extends Page
{
    protected static string|\BackedEnum|null $navigationIcon = Heroicon::OutlinedExclamationTriangle;

    protected static ?string $navigationLabel = 'Cadastro incompleto';

    protected static string|\UnitEnum|null $navigationGroup = 'Relatórios';

    protected static ?int $navigationSort = 2;

    protected static ?string $slug = 'relatorios/cadastro-incompleto';

    protected static ?string $title = 'Cadastro incompleto';

    protected string $view = 'filament.pages.incomplete-records';

    #[Url(as: 'falta')]
    public ?string $check = null;

    public function mount(): void
    {
        if (! array_key_exists((string) $this->check, IncompleteRecords::CHECKS)) {
            $this->check = null;
        }
    }

    public function getSubheading(): ?string
    {
        return 'Associados ativos com dados faltando na ficha. Clique no nome para completar.';
    }

    public function report(): IncompleteRecords
    {
        return new IncompleteRecords;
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
                ->url(fn () => route('panel.reports.incomplete.csv')),
        ];
    }
}
