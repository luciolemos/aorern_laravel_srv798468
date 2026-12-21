<?php

namespace App\Filament\Resources\LinkGroups\Pages;

use App\Filament\Resources\LinkGroups\LinkGroupResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageLinkGroups extends ManageRecords
{
    protected static string $resource = LinkGroupResource::class;

    protected ?string $subheading = 'Os grupos aparecem no site nesta ordem (arraste para reordenar). Grupo sem link visível não aparece.';

    protected function getHeaderActions(): array
    {
        return [CreateAction::make()];
    }
}
