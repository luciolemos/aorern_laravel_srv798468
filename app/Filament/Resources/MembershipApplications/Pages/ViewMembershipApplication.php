<?php

namespace App\Filament\Resources\MembershipApplications\Pages;

use App\Models\AuditLog;
use App\Filament\Resources\MembershipApplications\Actions\ReviewApplicationActions;
use App\Filament\Resources\MembershipApplications\MembershipApplicationResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\ViewRecord;

class ViewMembershipApplication extends ViewRecord
{
    protected static string $resource = MembershipApplicationResource::class;

    /** Histórico de atividades: a ficha tem dados pessoais, então abrir também fica registrado. */
    public function mount(int|string $record): void
    {
        parent::mount($record);

        AuditLog::record('membership_application.viewed', $this->getRecord());
    }

    protected function getHeaderActions(): array
    {
        return [
            ...ReviewApplicationActions::all(),
            DeleteAction::make()
                ->modalDescription('Apaga o pedido e os documentos enviados (por exemplo, a pedido do titular, pela LGPD). O cadastro de associado, se houver, continua.'),
        ];
    }
}
