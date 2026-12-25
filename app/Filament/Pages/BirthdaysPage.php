<?php

namespace App\Filament\Pages;

use App\Filament\Resources\Members\MemberResource;
use App\Support\Birthdays;
use Filament\Actions\Action;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Livewire\Attributes\Url;

/**
 * Aniversariantes do mês: lista completa dos ativos para a equipe dar os parabéns, com a marca de quem autorizou
 * aparecer. A folha para imprimir leva só os que autorizaram, com dia e mês (nunca o ano).
 */
class BirthdaysPage extends Page
{
    protected static string|\BackedEnum|null $navigationIcon = Heroicon::OutlinedCake;

    protected static ?string $navigationLabel = 'Aniversariantes';

    protected static string|\UnitEnum|null $navigationGroup = 'Relatórios';

    protected static ?int $navigationSort = 5;

    protected static ?string $slug = 'relatorios/aniversariantes';

    protected static ?string $title = 'Aniversariantes do mês';

    protected string $view = 'filament.pages.birthdays';

    #[Url(as: 'mes')]
    public ?int $month = null;

    public function mount(): void
    {
        $this->month = $this->birthdays()->month;
    }

    public function getSubheading(): ?string
    {
        return 'Associados ativos que fazem aniversário no mês. Dia e mês, nunca o ano nem a idade.';
    }

    public function birthdays(): Birthdays
    {
        return new Birthdays($this->month);
    }

    public function memberUrl(int $id): string
    {
        return MemberResource::getUrl('edit', ['record' => $id]);
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('print')->label('Imprimir lista')
                ->icon(Heroicon::OutlinedPrinter)
                ->url(fn () => route('panel.reports.birthdays', ['mes' => $this->birthdays()->month]), shouldOpenInNewTab: true),
        ];
    }
}
