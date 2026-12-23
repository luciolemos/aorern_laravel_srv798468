<?php

namespace App\Filament\Resources\StatuteVersions\Pages;

use App\Filament\Resources\StatuteVersions\StatuteVersionResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListStatuteVersions extends ListRecords
{
    protected static string $resource = StatuteVersionResource::class;

    protected ?string $subheading = 'O texto do Estatuto que aparece no site, com as versões de cada reforma. Vale sempre o registrado em cartório.';

    protected function getHeaderActions(): array
    {
        return [CreateAction::make()->label('Nova versão')];
    }
}
