<?php

namespace App\Filament\Resources\NporClasses\Pages;

use App\Filament\Resources\NporClasses\NporClassResource;
use Filament\Resources\Pages\CreateRecord;

class CreateNporClass extends CreateRecord
{
    protected static string $resource = NporClassResource::class;

    protected function getRedirectUrl(): string
    {
        return NporClassResource::getUrl('index');
    }
}
