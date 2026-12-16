<?php

namespace App\Filament\Resources\BoardTerms\Pages;

use App\Filament\Resources\BoardTerms\BoardTermResource;
use Filament\Resources\Pages\CreateRecord;

class CreateBoardTerm extends CreateRecord
{
    protected static string $resource = BoardTermResource::class;

    protected function getRedirectUrl(): string
    {
        return BoardTermResource::getUrl('edit', ['record' => $this->getRecord()]);
    }
}
