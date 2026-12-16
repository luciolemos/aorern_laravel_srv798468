<?php

namespace App\Filament\Resources\Members\Pages;

use App\Filament\Resources\Members\MemberResource;
use App\Models\Member;
use Filament\Resources\Pages\CreateRecord;

class CreateMember extends CreateRecord
{
    protected static string $resource = MemberResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        if (blank($data['registration'] ?? null)) {
            $data['registration'] = Member::nextRegistration($data['npor_year'] ?? null, $data['military_number'] ?? null);
        }

        return $data;
    }
}
