<?php

namespace App\Filament\Pages;

use App\Filament\Resources\Members\MemberResource;
use App\Support\CardsReport;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Livewire\Attributes\Url;

/** Carteirinhas: quem precisa de uma nova (falta emitir, vencida, vencendo, desatualizada) e quais revogar. */
class CardsReportPage extends Page
{
    protected static string|\BackedEnum|null $navigationIcon = Heroicon::OutlinedIdentification;

    protected static ?string $navigationLabel = 'Carteirinhas';

    protected static string|\UnitEnum|null $navigationGroup = 'Relatórios';

    protected static ?int $navigationSort = 7;

    protected static ?string $slug = 'relatorios/carteirinhas';

    protected static ?string $title = 'Carteirinhas';

    protected string $view = 'filament.pages.cards-report';

    #[Url(as: 'situacao')]
    public ?string $check = null;

    public function mount(): void
    {
        if (! array_key_exists((string) $this->check, CardsReport::CHECKS)) {
            $this->check = null;
        }
    }

    public function getSubheading(): ?string
    {
        return 'Quem precisa de carteirinha nova e quais revogar. Clique no nome para abrir a ficha e emitir ou revogar.';
    }

    public function report(): CardsReport
    {
        return new CardsReport;
    }

    public function memberUrl(int $id): string
    {
        return MemberResource::getUrl('edit', ['record' => $id]);
    }
}
