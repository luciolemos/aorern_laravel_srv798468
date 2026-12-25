<?php

namespace App\Filament\Pages;

use App\Filament\Resources\Members\MemberResource;
use App\Models\User;
use App\Support\MemberRoster;
use Filament\Actions\Action;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Livewire\Attributes\Url;

/**
 * Lista nominal: os associados com CPF, nascimento, contato e data de adesão. Só gerentes e administradores
 * (os que cuidam dos associados). Na tela o CPF aparece mascarado; a folha e a planilha trazem o completo e
 * ficam no histórico de atividades.
 */
class MemberRosterPage extends Page
{
    protected static string|\BackedEnum|null $navigationIcon = Heroicon::OutlinedQueueList;

    protected static ?string $navigationLabel = 'Lista nominal';

    protected static string|\UnitEnum|null $navigationGroup = 'Relatórios';

    protected static ?int $navigationSort = 1;

    protected static ?string $slug = 'relatorios/lista-nominal';

    protected static ?string $title = 'Lista nominal de associados';

    protected string $view = 'filament.pages.member-roster';

    #[Url(as: 'situacao')]
    public ?string $status = 'ativo';

    #[Url(as: 'categoria')]
    public ?string $category = null;

    #[Url(as: 'turma')]
    public ?string $year = null;

    #[Url(as: 'busca')]
    public ?string $search = null;

    public static function canAccess(): bool
    {
        $user = auth()->user();

        return $user instanceof User && $user->managesMembers();
    }

    public function getSubheading(): ?string
    {
        return 'Associados com CPF, nascimento, contato e data de adesão. Dados pessoais: use só para a gestão da associação.';
    }

    public function roster(): MemberRoster
    {
        return new MemberRoster($this->status, $this->category, $this->year, $this->search);
    }

    public function memberUrl(int $id): string
    {
        return MemberResource::getUrl('edit', ['record' => $id]);
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('print')->label('Imprimir')
                ->icon(Heroicon::OutlinedPrinter)
                ->url(fn () => route('panel.reports.roster', $this->roster()->query()), shouldOpenInNewTab: true),
            Action::make('csv')->label('Baixar planilha (CSV)')
                ->icon(Heroicon::OutlinedArrowDownTray)->color('gray')
                ->url(fn () => route('panel.reports.roster.csv', $this->roster()->query())),
        ];
    }
}
