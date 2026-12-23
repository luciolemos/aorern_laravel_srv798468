<?php

namespace App\Filament\Resources\DocumentFolders;

use App\Models\DocumentFolder;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\TextInput;
use Filament\Tables\Columns\IconColumn;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use UnitEnum;

/** Pastas de documentos (ex.: Atas, Estatuto e regimentos), na ordem em que aparecem no site. */
class DocumentFolderResource extends Resource
{
    protected static ?string $model = DocumentFolder::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedFolder;

    protected static string|UnitEnum|null $navigationGroup = 'Memória';

    protected static ?string $navigationLabel = 'Pastas de documentos';

    protected static ?string $modelLabel = 'pasta de documentos';

    protected static ?string $pluralModelLabel = 'pastas de documentos';

    protected static ?string $slug = 'pastas-de-documentos';

    protected static ?int $navigationSort = 4;

    public static function form(Schema $schema): Schema
    {
        return $schema->columns(1)->components([
            TextInput::make('name')->label('Nome')->required()->maxLength(80),
            Toggle::make('accountability')->label('Pasta de prestação de contas')
                ->helperText('Os documentos desta pasta (públicos ou só associados) aparecem também no card "Prestação de contas" da área do associado: balancetes, relatórios da tesouraria, parecer do Conselho Fiscal.'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('sort')
            ->reorderable('sort')
            ->columns([
                TextColumn::make('name')->label('Nome')->weight('medium'),
                TextColumn::make('documents_count')->label('Documentos')->counts('documents'),
                IconColumn::make('accountability')->label('Prestação de contas')->boolean()->trueIcon(Heroicon::OutlinedBanknotes)->falseIcon(null),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make()->before(function (DeleteAction $action, DocumentFolder $record): void {
                    if ($record->documents()->exists()) {
                        Notification::make()->danger()->title('Esta pasta ainda tem documentos')
                            ->body('Mova os documentos para outra pasta ou exclua-os antes de excluir a pasta.')->send();
                        $action->cancel();
                    }
                }),
            ]);
    }

    public static function getPages(): array
    {
        return ['index' => Pages\ManageDocumentFolders::route('/')];
    }
}
