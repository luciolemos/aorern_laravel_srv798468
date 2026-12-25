<?php

namespace App\Filament\Pages;

use App\Filament\Resources\Members\MemberResource;
use App\Support\AssemblyRoll;
use Carbon\CarbonImmutable;
use Filament\Actions\Action;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Livewire\Attributes\Url;

/**
 * Lista para assembleia (Estatuto, Art. 25 e 57: a secretaria disponibiliza a lista de adimplentes): quem vota
 * na data escolhida, quem não vota e por quê, com folha de presença para imprimir. Todos do painel consultam.
 */
class AssemblyRollPage extends Page
{
    protected static string|\BackedEnum|null $navigationIcon = Heroicon::OutlinedClipboardDocumentList;

    protected static ?string $navigationLabel = 'Lista para assembleia';

    protected static string|\UnitEnum|null $navigationGroup = 'Relatórios';

    protected static ?int $navigationSort = 1;

    protected static ?string $slug = 'relatorios/assembleia';

    protected static ?string $title = 'Lista para assembleia';

    protected string $view = 'filament.pages.assembly-roll';

    #[Url(as: 'data')]
    public ?string $date = null;

    #[Url(as: 'eleicao')]
    public bool $election = false;

    public function mount(): void
    {
        $this->date = $this->validDate()->format('Y-m-d');
    }

    public function getSubheading(): ?string
    {
        return 'Quem tem direito a voto na data da assembleia, pelas regras do Estatuto. Só pagamentos confirmados contam.';
    }

    private function validDate(): CarbonImmutable
    {
        try {
            return filled($this->date) ? CarbonImmutable::createFromFormat('!Y-m-d', $this->date) : CarbonImmutable::today();
        } catch (\Throwable) {
            return CarbonImmutable::today();
        }
    }

    public function roll(): AssemblyRoll
    {
        return new AssemblyRoll($this->validDate(), $this->election);
    }

    public function memberUrl(int $id): string
    {
        return MemberResource::getUrl('edit', ['record' => $id]);
    }

    protected function getHeaderActions(): array
    {
        $params = fn () => ['data' => $this->validDate()->format('Y-m-d'), 'eleicao' => $this->election ? 1 : 0];

        return [
            Action::make('print')->label('Imprimir lista de presença')
                ->icon(Heroicon::OutlinedPrinter)
                ->url(fn () => route('panel.reports.assembly', $params()), shouldOpenInNewTab: true),
            Action::make('csv')->label('Baixar planilha (CSV)')
                ->icon(Heroicon::OutlinedArrowDownTray)->color('gray')
                ->url(fn () => route('panel.reports.assembly.csv', $params())),
        ];
    }
}
