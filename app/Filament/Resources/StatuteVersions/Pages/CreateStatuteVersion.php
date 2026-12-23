<?php

namespace App\Filament\Resources\StatuteVersions\Pages;

use App\Filament\Resources\StatuteVersions\StatuteVersionResource;
use Filament\Resources\Pages\CreateRecord;

class CreateStatuteVersion extends CreateRecord
{
    protected static string $resource = StatuteVersionResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('edit', ['record' => $this->getRecord()]);
    }
}
