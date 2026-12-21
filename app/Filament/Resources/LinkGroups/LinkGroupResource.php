<?php

namespace App\Filament\Resources\LinkGroups;

use App\Models\LinkGroup;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use UnitEnum;

/** Grupos da página "Links úteis" (ex.: AOREs do Brasil), na ordem em que aparecem no site. */
class LinkGroupResource extends Resource
{
    protected static ?string $model = LinkGroup::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedFolder;

    protected static string|UnitEnum|null $navigationGroup = 'Conteúdo do site';

    protected static ?string $navigationParentItem = 'Links úteis';

    protected static ?string $navigationLabel = 'Grupos de links';

    protected static ?string $modelLabel = 'grupo de links';

    protected static ?string $pluralModelLabel = 'grupos de links';

    protected static ?string $slug = 'grupos-de-links';

    protected static ?int $navigationSort = 8;

    public static function form(Schema $schema): Schema
    {
        return $schema->columns(1)->components([
            TextInput::make('name')->label('Nome')->required()->maxLength(80),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('sort')
            ->reorderable('sort')
            ->columns([
                TextColumn::make('name')->label('Nome')->weight('medium'),
                TextColumn::make('links_count')->label('Links')->counts('links'),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make()->before(function (DeleteAction $action, LinkGroup $record): void {
                    if ($record->links()->exists()) {
                        Notification::make()->danger()->title('Este grupo ainda tem links')
                            ->body('Mova os links para outro grupo ou exclua-os antes de excluir o grupo.')->send();
                        $action->cancel();
                    }
                }),
            ]);
    }

    public static function getPages(): array
    {
        return ['index' => Pages\ManageLinkGroups::route('/')];
    }
}
