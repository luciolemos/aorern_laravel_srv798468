<?php

namespace App\Filament\Pages;

use App\Filament\Resources\Members\MemberResource;
use App\Models\User;
use App\Support\MemberVisitsReport;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Livewire\Attributes\Url;

/**
 * Acessos dos associados: quem usa a área do associado, quem não volta há meses, quem nunca entrou e quem
 * está sem conta. Só gerentes e administradores, como a lista nominal.
 */
class MemberVisitsPage extends Page
{
    protected static string|\BackedEnum|null $navigationIcon = Heroicon::OutlinedArrowRightEndOnRectangle;

    protected static ?string $navigationLabel = 'Acessos dos associados';

    protected static string|\UnitEnum|null $navigationGroup = 'Relatórios';

    protected static ?int $navigationSort = 8;

    protected static ?string $slug = 'relatorios/acessos-dos-associados';

    protected static ?string $title = 'Acessos dos associados';

    protected string $view = 'filament.pages.member-visits';

    #[Url(as: 'situacao')]
    public ?string $group = null;

    public static function canAccess(): bool
    {
        $user = auth()->user();

        return $user instanceof User && $user->managesMembers();
    }

    public function mount(): void
    {
        if (! array_key_exists((string) $this->group, MemberVisitsReport::GROUPS)) {
            $this->group = null;
        }
    }

    public function getSubheading(): ?string
    {
        return 'Quem usa a área do associado. Conta os dias de uso, não as páginas abertas; cada registro fica 12 meses.';
    }

    public function report(): MemberVisitsReport
    {
        return new MemberVisitsReport;
    }

    public function memberUrl(int $id): string
    {
        return MemberResource::getUrl('edit', ['record' => $id]);
    }
}
