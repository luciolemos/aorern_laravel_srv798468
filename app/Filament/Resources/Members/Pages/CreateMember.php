<?php

namespace App\Filament\Resources\Members\Pages;

use App\Filament\Resources\Members\MemberResource;
use App\Models\Member;
use Filament\Resources\Pages\CreateRecord;

class CreateMember extends CreateRecord
{
    protected static string $resource = MemberResource::class;

    protected function getHeaderActions(): array
    {
        return [
            MemberResource::printFormsAction(),
        ];
    }

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        // A matrícula nunca é digitada: sai do ano do NPOR + número de aluno.
        $data['registration'] = Member::nextRegistration($data['npor_year'] ?? null, $data['military_number'] ?? null);

        return $data;
    }
}
