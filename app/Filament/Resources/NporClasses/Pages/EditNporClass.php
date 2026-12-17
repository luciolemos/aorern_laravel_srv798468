<?php

namespace App\Filament\Resources\NporClasses\Pages;

use App\Filament\Resources\NporClasses\NporClassResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditNporClass extends EditRecord
{
    protected static string $resource = NporClassResource::class;

    protected function getHeaderActions(): array
    {
        return [DeleteAction::make()];
    }
}
