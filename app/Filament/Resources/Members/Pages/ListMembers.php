<?php

namespace App\Filament\Resources\Members\Pages;

use App\Filament\Resources\Members\MemberResource;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Support\Icons\Heroicon;
use Filament\Resources\Pages\ListRecords;

class ListMembers extends ListRecords
{
    protected static string $resource = MemberResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('memberForm')->label('Imprimir ficha cadastral')->icon(Heroicon::OutlinedPrinter)->color('gray')
                ->tooltip('Ficha em branco para colher os dados à mão e depois cadastrar aqui')
                ->url(route('panel.member-form'), shouldOpenInNewTab: true),
            CreateAction::make(),
        ];
    }
}
