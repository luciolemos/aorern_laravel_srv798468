<?php

namespace App\Filament\Resources\PostCategories;

use App\Models\PostCategory;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\ColorColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Str;
use UnitEnum;

class PostCategoryResource extends Resource
{
    protected static ?string $model = PostCategory::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedTag;

    protected static string|UnitEnum|null $navigationGroup = 'Notícias';

    protected static ?string $navigationLabel = 'Categorias';

    protected static ?string $modelLabel = 'categoria de notícia';

    protected static ?string $pluralModelLabel = 'categorias de notícia';

    protected static ?string $slug = 'categorias';

    protected static ?int $navigationSort = 2;

    public static function form(Schema $schema): Schema
    {
        return $schema->columns(1)->components([
            TextInput::make('name')->label('Nome')->required()->maxLength(120)->unique(ignoreRecord: true)
                ->live(onBlur: true)
                ->afterStateUpdated(fn (Set $set, ?string $state, string $operation) => $operation === 'create' ? $set('slug', Str::slug((string) $state)) : null),
            TextInput::make('slug')->label('Endereço')->prefix('/noticias?categoria=')->required()->alphaDash()->maxLength(150)->unique(ignoreRecord: true),
            ColorPicker::make('color')->label('Cor da etiqueta')->default('#556b2f'),
            Textarea::make('description')->label('Descrição')->rows(2)->maxLength(500),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('name')
            ->columns([
                ColorColumn::make('color')->label(''),
                TextColumn::make('name')->label('Nome')->searchable()->weight('medium'),
                TextColumn::make('posts_count')->label('Notícias')->counts('posts'),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make()->modalDescription('As notícias desta categoria ficam sem categoria.'),
            ]);
    }

    public static function getPages(): array
    {
        return ['index' => Pages\ManagePostCategories::route('/')];
    }
}
