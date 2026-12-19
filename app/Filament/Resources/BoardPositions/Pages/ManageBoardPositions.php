<?php

namespace App\Filament\Resources\BoardPositions\Pages;

use App\Filament\Resources\BoardPositions\BoardPositionResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageBoardPositions extends ManageRecords
{
    protected static string $resource = BoardPositionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->mutateDataUsing(fn (array $data) => $data + ['sort' => (int) \App\Models\BoardPosition::max('sort') + 1]),
        ];
    }
}
