<?php

namespace App\Filament\Resources\BoardTerms;

use App\Enums\BoardTermStatus;
use App\Filament\Concerns\ManagersWrite;
use App\Models\BoardTerm;
use BackedEnum;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use UnitEnum;

/**
 * Mandatos da diretoria. O mandato "em exercício" é o que o site mostra; marcar outro
 * como em exercício encerra o atual. Cargos com perfil de painel só valem no mandato em exercício.
 */
class BoardTermResource extends Resource
{
    use ManagersWrite;

    protected static ?string $model = BoardTerm::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBuildingLibrary;

    protected static string|UnitEnum|null $navigationGroup = 'Diretoria';

    protected static ?string $modelLabel = 'mandato';

    protected static ?string $pluralModelLabel = 'mandatos';

    protected static ?string $slug = 'mandatos';

    protected static ?int $navigationSort = 1;

    public static function getRecordTitle(?Model $record): string
    {
        return $record instanceof BoardTerm ? $record->fullTitle() : 'Mandato';
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make()
                ->columns(2)
                ->schema([
                    TextInput::make('name')->label('Nome da chapa')->maxLength(160)
                        ->placeholder('Ex.: AORE/RN unida, jamais será vencida')->columnSpanFull()
                        ->helperText('Opcional. Não repita os anos: o site mostra "Mandato 2025–2026" a partir das datas de início e fim.'),
                    DatePicker::make('starts_on')->label('Início')->required(),
                    DatePicker::make('ends_on')->label('Fim')->after('starts_on'),
                    Select::make('status')->label('Situação')->options(BoardTermStatus::class)
                        ->default(BoardTermStatus::Planned->value)->required()->native(false)
                        ->helperText('Só um mandato fica em exercício: marcar este encerra o atual.'),
                    Textarea::make('notes')->label('Observações')->rows(3)->maxLength(3000)->columnSpanFull(),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('starts_on', 'desc')
            ->columns([
                TextColumn::make('mandato')->label('Mandato')->weight('medium')
                    ->state(fn (BoardTerm $record) => $record->title())
                    ->description(fn (BoardTerm $record) => filled($record->name) ? 'Chapa “'.$record->name.'”' : null)
                    ->searchable(['name']),
                TextColumn::make('starts_on')->label('Início')->date('d/m/Y')->sortable(),
                TextColumn::make('ends_on')->label('Fim')->date('d/m/Y')->placeholder('—'),
                TextColumn::make('status')->label('Situação')->badge(),
                TextColumn::make('memberships_count')->label('Membros')->counts('memberships'),
            ])
            ->recordActions([EditAction::make()]);
    }

    public static function getRelations(): array
    {
        return [RelationManagers\MembershipsRelationManager::class];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListBoardTerms::route('/'),
            'create' => Pages\CreateBoardTerm::route('/novo'),
            'edit' => Pages\EditBoardTerm::route('/{record}'),
        ];
    }
}
