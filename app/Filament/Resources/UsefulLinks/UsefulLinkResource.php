<?php

namespace App\Filament\Resources\UsefulLinks;

use App\Models\UsefulLink;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use UnitEnum;

/** Links da página institucional "Links úteis", em grupos. */
class UsefulLinkResource extends Resource
{
    protected static ?string $model = UsefulLink::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedLink;

    protected static string|UnitEnum|null $navigationGroup = 'Conteúdo do site';

    protected static ?string $navigationLabel = 'Links úteis';

    protected static ?string $modelLabel = 'link';

    protected static ?string $pluralModelLabel = 'links úteis';

    protected static ?string $slug = 'links-uteis';

    protected static ?int $navigationSort = 7;

    public static function form(Schema $schema): Schema
    {
        return $schema->columns(2)->components([
            TextInput::make('title')->label('Título')->required()->maxLength(160)
                ->placeholder('AORE/PE · Recife'),
            Select::make('link_group_id')->label('Grupo')->required()
                ->relationship('group', 'name', fn ($query) => $query->orderBy('sort')->orderBy('name'))
                ->preload()->searchable()
                ->createOptionForm([
                    TextInput::make('name')->label('Nome do grupo')->required()->maxLength(80),
                ])
                ->createOptionModalHeading('Novo grupo'),
            TextInput::make('url')->label('Endereço')->required()->maxLength(255)->columnSpanFull()
                ->placeholder('https://')
                ->regex(UsefulLink::URL_PATTERN)
                ->validationMessages(['regex' => 'Use o endereço completo (https://...) ou uma página do site começando com /.'])
                ->helperText('Endereço completo, com https://. Para uma página deste site, comece com / (ex.: /contato).'),
            Textarea::make('description')->label('Descrição (opcional)')->rows(2)->maxLength(300)->columnSpanFull(),
            Toggle::make('is_active')->label('Visível no site')->default(true),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('sort')
            ->reorderable('sort')
            ->columns([
                TextColumn::make('title')->label('Título')->searchable()->weight('medium')
                    ->description(fn (UsefulLink $record) => $record->domain()),
                TextColumn::make('group.name')->label('Grupo')->badge()->color('gray'),
                ToggleColumn::make('is_active')->label('No site'),
            ])
            ->filters([
                SelectFilter::make('link_group_id')->label('Grupo')->relationship('group', 'name'),
            ])
            ->recordActions([EditAction::make(), DeleteAction::make()]);
    }

    public static function getPages(): array
    {
        return ['index' => Pages\ManageUsefulLinks::route('/')];
    }
}
