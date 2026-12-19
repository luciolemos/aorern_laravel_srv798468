<?php

namespace App\Filament\Widgets;

use App\Enums\MemberStatus;
use App\Models\Member;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;

/** Aniversariantes do mês (associados ativos). */
class BirthdaysWidget extends TableWidget
{
    protected static ?int $sort = 2;

    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->heading('Aniversariantes de '.now()->translatedFormat('F'))
            ->query(fn (): Builder => Member::query()
                ->where('status', MemberStatus::Ativo)
                ->whereNotNull('birth_date')
                ->whereMonth('birth_date', now()->month))
            ->defaultSort(fn (Builder $query) => $query->orderByRaw(
                Member::query()->getConnection()->getDriverName() === 'sqlite' ? "strftime('%d', birth_date)" : 'DAY(birth_date)'
            ))
            ->paginated(false)
            ->emptyStateHeading('Nenhum aniversariante este mês')
            ->columns([
                ImageColumn::make('photo')->label('')->disk('site')->circular()->imageSize(32),
                TextColumn::make('name')->label('Associado')->description(fn (Member $record) => trim("{$record->rank} {$record->war_name}")),
                TextColumn::make('birth_date')->label('Dia')->date('d/m'),
                TextColumn::make('phone')->label('Telefone')->placeholder('—')
                    ->url(fn (Member $record) => $record->phone ? 'https://wa.me/55'.preg_replace('/\D/', '', $record->phone) : null, shouldOpenInNewTab: true),
            ]);
    }
}
