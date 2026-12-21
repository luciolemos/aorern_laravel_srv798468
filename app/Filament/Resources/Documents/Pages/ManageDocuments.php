<?php

namespace App\Filament\Resources\Documents\Pages;

use App\Filament\Resources\Documents\DocumentResource;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;
use Filament\Support\Icons\Heroicon;

class ManageDocuments extends ManageRecords
{
    protected static string $resource = DocumentResource::class;

    protected ?string $subheading = 'Público aparece na página Documentos; Só associados, na área do associado; Oculto fica só aqui.';

    protected function getHeaderActions(): array
    {
        return [
            Action::make('site')->label('Ver no site')->icon(Heroicon::OutlinedArrowTopRightOnSquare)->color('gray')
                ->url(route('institutional.documents'))->openUrlInNewTab(),
            CreateAction::make(),
        ];
    }
}
