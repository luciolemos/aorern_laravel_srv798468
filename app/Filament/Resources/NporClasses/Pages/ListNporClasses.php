<?php

namespace App\Filament\Resources\NporClasses\Pages;

use App\Filament\Resources\NporClasses\NporClassResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListNporClasses extends ListRecords
{
    protected static string $resource = NporClassResource::class;

    protected function getHeaderActions(): array
    {
        return [CreateAction::make()];
    }
}
