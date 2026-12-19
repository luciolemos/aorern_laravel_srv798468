<?php

namespace App\Filament\Resources\BoardPositions;

use App\Filament\Concerns\ManagersWrite;
use App\Models\BoardPosition;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use UnitEnum;

/** Cargos da diretoria; a ordem aqui é a ordem em que aparecem no site. */
class BoardPositionResource extends Resource
{
    use ManagersWrite;

    protected static ?string $model = BoardPosition::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBriefcase;

    protected static string|UnitEnum|null $navigationGroup = 'Diretoria';

    protected static ?string $modelLabel = 'cargo';

    protected static ?string $pluralModelLabel = 'cargos';

    protected static ?string $slug = 'cargos';

    protected static ?int $navigationSort = 2;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')->label('Cargo')->required()->maxLength(120)->unique(ignoreRecord: true)
                ->placeholder('Ex.: Presidente'),
            TextInput::make('group')->label('Grupo')->maxLength(120)
                ->placeholder('Ex.: Diretoria executiva, Conselho fiscal')
                ->datalist(fn () => BoardPosition::query()->whereNotNull('group')->distinct()->pluck('group')->all()),
            TextInput::make('seats')->label('Vagas')->numeric()->integer()->minValue(1)->maxValue(20)->default(1)->required()
                ->helperText('Quantas pessoas ocupam este cargo no mesmo mandato (ex.: conselheiros fiscais e suplentes, conforme o estatuto).'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('sort')
            ->reorderable('sort', fn () => static::currentUserManages())
            ->columns([
                TextColumn::make('name')->label('Cargo')->searchable()->weight('medium'),
                TextColumn::make('group')->label('Grupo')->placeholder('—'),
                TextColumn::make('seats')->label('Vagas')->alignCenter(),
                TextColumn::make('memberships_count')->label('Ocupações')->counts('memberships'),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make()
                    ->disabled(fn (BoardPosition $record) => $record->memberships()->exists())
                    ->tooltip(fn (BoardPosition $record) => $record->memberships()->exists() ? 'Cargo usado em mandatos.' : null),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ManageBoardPositions::route('/'),
        ];
    }
}
