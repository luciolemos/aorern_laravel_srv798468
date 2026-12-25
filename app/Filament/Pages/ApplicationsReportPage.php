<?php

namespace App\Filament\Pages;

use App\Filament\Resources\MembershipApplications\MembershipApplicationResource;
use App\Support\ApplicationsReport;
use Carbon\CarbonImmutable;
use Filament\Actions\Action;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Livewire\Attributes\Url;

/** Relatório de filiações: pedidos recebidos e decididos num período, tempo até a decisão e a fila em aberto. */
class ApplicationsReportPage extends Page
{
    protected static string|\BackedEnum|null $navigationIcon = Heroicon::OutlinedInboxStack;

    protected static ?string $navigationLabel = 'Filiações em números';

    protected static string|\UnitEnum|null $navigationGroup = 'Relatórios';

    protected static ?int $navigationSort = 5;

    protected static ?string $slug = 'relatorios/filiacoes';

    protected static ?string $title = 'Relatório de filiações';

    protected string $view = 'filament.pages.applications-report';

    #[Url(as: 'de')]
    public ?string $from = null;

    #[Url(as: 'ate')]
    public ?string $to = null;

    public function mount(): void
    {
        [$from, $to] = $this->period();
        $this->from = $from->format('Y-m-d');
        $this->to = $to->format('Y-m-d');
    }

    public function getSubheading(): ?string
    {
        return 'Pedidos recebidos e decididos no período, quanto tempo levam e quem está esperando agora.';
    }

    /** @return array{0: CarbonImmutable, 1: CarbonImmutable} */
    public function period(): array
    {
        [$defaultFrom, $defaultTo] = ApplicationsReport::defaultPeriod();

        return [self::parse($this->from) ?? $defaultFrom, self::parse($this->to) ?? $defaultTo];
    }

    public static function parse(?string $value): ?CarbonImmutable
    {
        try {
            return filled($value) ? (CarbonImmutable::createFromFormat('!Y-m-d', $value) ?: null) : null;
        } catch (\Throwable) {
            return null;
        }
    }

    public function report(): ApplicationsReport
    {
        return new ApplicationsReport(...$this->period());
    }

    public function open(): \Illuminate\Support\Collection
    {
        return ApplicationsReport::open();
    }

    public function applicationUrl(int $id): string
    {
        return MembershipApplicationResource::getUrl('view', ['record' => $id]);
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('csv')->label('Baixar planilha (CSV)')
                ->icon(Heroicon::OutlinedArrowDownTray)->color('gray')
                ->url(fn () => route('panel.reports.applications.csv', ['de' => $this->from, 'ate' => $this->to])),
        ];
    }
}
