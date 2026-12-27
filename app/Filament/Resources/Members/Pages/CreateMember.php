<?php

namespace App\Filament\Resources\Members\Pages;

use App\Filament\Resources\Members\MemberResource;
use App\Models\Member;
use Filament\Actions\Action;
use Filament\Resources\Pages\CreateRecord;
use Filament\Support\Icons\Heroicon;

class CreateMember extends CreateRecord
{
    protected static string $resource = MemberResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('memberForm')->label('Imprimir ficha cadastral')->icon(Heroicon::OutlinedPrinter)->color('gray')
                ->tooltip('Ficha em branco para colher os dados à mão e depois cadastrar aqui')
                ->url(route('panel.member-form'), shouldOpenInNewTab: true),
        ];
    }

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        // A matrícula nunca é digitada: sai do ano do NPOR + número de aluno.
        $data['registration'] = Member::nextRegistration($data['npor_year'] ?? null, $data['military_number'] ?? null);

        return $data;
    }
}
