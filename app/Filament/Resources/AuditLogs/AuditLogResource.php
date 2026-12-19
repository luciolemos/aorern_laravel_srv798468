<?php

namespace App\Filament\Resources\AuditLogs;

use App\Filament\Concerns\AdminOnly;
use App\Models\AuditLog;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use UnitEnum;

/**
 * Histórico de atividades administrativas: só leitura, só para administradores.
 * Os registros vêm de AuditLog::record() e do RecordsActivity dos modelos.
 */
class AuditLogResource extends Resource
{
    use AdminOnly;

    protected static ?string $model = AuditLog::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedClipboardDocumentList;

    protected static string|UnitEnum|null $navigationGroup = 'Administração';

    protected static ?string $navigationLabel = 'Histórico de atividades';

    protected static ?string $modelLabel = 'registro';

    protected static ?string $pluralModelLabel = 'histórico de atividades';

    protected static ?string $slug = 'historico';

    protected static ?int $navigationSort = 90;

    /** Períodos do filtro, em dias (0 = tudo). */
    public const PERIODS = [7 => 'Últimos 7 dias', 30 => 'Últimos 30 dias', 90 => 'Últimos 90 dias', 365 => 'Último ano', 0 => 'Tudo'];

    public static function canCreate(): bool
    {
        return false;
    }

    public static function canEdit(Model $record): bool
    {
        return false;
    }

    public static function canDelete(Model $record): bool
    {
        return false;
    }

    public static function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query) => $query->with('user'))
            ->defaultSort(fn (Builder $query) => $query->latest('created_at')->latest('id'))
            ->paginated([25, 50, 100])
            ->defaultPaginationPageOption(50)
            ->columns([
                TextColumn::make('created_at')->label('Quando')->dateTime('d/m/Y H:i')->sortable()
                    ->description(fn (AuditLog $record) => $record->created_at?->diffForHumans()),
                TextColumn::make('user.name')->label('Quem')->placeholder('—')->searchable()
                    ->description(fn (AuditLog $record) => $record->user?->role?->getLabel()),
                TextColumn::make('action')->label('O que')
                    ->formatStateUsing(fn (AuditLog $record) => $record->label())
                    ->description(fn (AuditLog $record) => $record->subject_label)
                    ->color(fn (AuditLog $record) => $record->isAlert() ? 'danger' : null)
                    ->icon(fn (AuditLog $record) => $record->isAlert() ? Heroicon::OutlinedExclamationTriangle : null)
                    ->weight('semibold')
                    ->wrap(),
                TextColumn::make('details')->label('Detalhes')
                    ->state(fn (AuditLog $record) => $record->changeLines() ?: null)
                    ->listWithLineBreaks()->limitList(4)->expandableLimitedList()
                    ->placeholder('—')->color('gray')->size('sm')->wrap(),
                TextColumn::make('ip_address')->label('Origem')->placeholder('—')
                    ->description(fn (AuditLog $record) => $record->device())
                    ->fontFamily('mono')->size('sm')->toggleable(),
            ])
            ->filters([
                SelectFilter::make('periodo')->label('Período')
                    ->options(self::PERIODS)->default(30)
                    ->query(fn (Builder $query, array $data) => (int) ($data['value'] ?? 0) > 0
                        ? $query->where('created_at', '>=', now()->subDays((int) $data['value']))
                        : $query),
                SelectFilter::make('tipo')->label('Tipo')
                    ->options(collect(AuditLog::CATEGORIES)->map(fn ($c) => $c['label'])->all())
                    ->query(fn (Builder $query, array $data) => filled($data['value'] ?? null) ? $query->inCategory($data['value']) : $query),
                SelectFilter::make('user_id')->label('Quem')->relationship('user', 'name')->searchable()->preload(),
                TernaryFilter::make('alertas')->label('Só alertas')
                    ->trueLabel('Só alertas')->falseLabel('Sem alertas')
                    ->queries(
                        true: fn (Builder $query) => $query->whereIn('action', AuditLog::ALERT_ACTIONS),
                        false: fn (Builder $query) => $query->whereNotIn('action', AuditLog::ALERT_ACTIONS),
                        blank: fn (Builder $query) => $query,
                    ),
            ])
            ->emptyStateHeading('Nada registrado neste período')
            ->emptyStateDescription('Entradas no painel e alterações feitas pela equipe aparecem aqui.');
    }

    public static function getPages(): array
    {
        return ['index' => Pages\ListAuditLogs::route('/')];
    }
}
