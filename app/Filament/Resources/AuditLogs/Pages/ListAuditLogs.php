<?php

namespace App\Filament\Resources\AuditLogs\Pages;

use App\Filament\Resources\AuditLogs\AuditLogResource;
use Filament\Resources\Pages\ListRecords;

class ListAuditLogs extends ListRecords
{
    protected static string $resource = AuditLogResource::class;

    protected ?string $subheading = 'Quem fez o quê no painel. Os registros não podem ser editados nem apagados. Dados pessoais aparecem só como "campo alterado", sem o conteúdo.';
}
