<?php

namespace App\Filament\Resources\BoardTerms\Pages;

use App\Filament\Resources\BoardTerms\BoardTermResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListBoardTerms extends ListRecords
{
    protected static string $resource = BoardTermResource::class;

    protected function getHeaderActions(): array
    {
        return [CreateAction::make()];
    }
}
