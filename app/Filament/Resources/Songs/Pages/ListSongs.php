<?php

namespace App\Filament\Resources\Songs\Pages;

use App\Filament\Resources\Songs\SongResource;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Support\Icons\Heroicon;

class ListSongs extends ListRecords
{
    protected static string $resource = SongResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('site')->label('Ver página no site')->icon(Heroicon::OutlinedArrowTopRightOnSquare)->color('gray')
                ->url(route('institutional.songs'), shouldOpenInNewTab: true),
            CreateAction::make(),
        ];
    }
}
