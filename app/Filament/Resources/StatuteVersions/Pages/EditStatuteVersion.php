<?php

namespace App\Filament\Resources\StatuteVersions\Pages;

use App\Filament\Resources\StatuteVersions\StatuteVersionResource;
use App\Models\StatuteVersion;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Filament\Support\Icons\Heroicon;

class EditStatuteVersion extends EditRecord
{
    protected static string $resource = StatuteVersionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('preview')->label(fn (StatuteVersion $record) => $record->isCurrent() ? 'Ver no site' : 'Pré-visualizar')
                ->icon(Heroicon::OutlinedEye)->color('gray')
                ->url(fn (StatuteVersion $record) => $record->isCurrent() ? route('institutional.statute') : route('institutional.statute', ['versao' => $record->id]), shouldOpenInNewTab: true),
            StatuteVersionResource::publishAction(),
            ActionGroup::make([
                StatuteVersionResource::duplicateAction(),
                DeleteAction::make()->visible(fn (StatuteVersion $record) => ! $record->isCurrent()),
            ]),
        ];
    }
}
