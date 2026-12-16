<?php

namespace App\Filament\Resources\BoardTerms\Pages;

use App\Filament\Resources\BoardTerms\BoardTermResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditBoardTerm extends EditRecord
{
    protected static string $resource = BoardTermResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make()->modalDescription('Apaga o mandato e a composição dele. Para um mandato que terminou, prefira a situação "Encerrado".'),
        ];
    }
}
