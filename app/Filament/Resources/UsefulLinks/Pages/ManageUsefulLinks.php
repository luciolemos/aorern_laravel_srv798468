<?php

namespace App\Filament\Resources\UsefulLinks\Pages;

use App\Filament\Resources\UsefulLinks\UsefulLinkResource;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageUsefulLinks extends ManageRecords
{
    protected static string $resource = UsefulLinkResource::class;

    protected ?string $subheading = 'Aparecem na página Links úteis, agrupados e na ordem desta lista (arraste para reordenar).';

    protected function getHeaderActions(): array
    {
        return [
            Action::make('site')->label('Ver no site')->icon('heroicon-o-arrow-top-right-on-square')->color('gray')
                ->url(fn () => route('institutional.show', 'links'), shouldOpenInNewTab: true),
            CreateAction::make(),
        ];
    }
}
