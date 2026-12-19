<?php

namespace App\Filament\Resources\GalleryAlbums;

use App\Models\GalleryAlbum;
use BackedEnum;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;
use Illuminate\Support\Str;
use UnitEnum;

/** Galeria de fotos, organizada em álbuns (um por evento). */
class GalleryAlbumResource extends Resource
{
    protected static ?string $model = GalleryAlbum::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedPhoto;

    protected static string|UnitEnum|null $navigationGroup = 'Conteúdo do site';

    protected static ?string $modelLabel = 'álbum';

    protected static ?string $pluralModelLabel = 'galeria';

    protected static ?string $slug = 'galeria';

    protected static ?int $navigationSort = 3;

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make()->columns(2)->schema([
                TextInput::make('name')->label('Nome do álbum')->required()->maxLength(120)->unique(ignoreRecord: true)
                    ->placeholder('Ex.: Solenidade do Dia do Reservista 2026')
                    ->live(onBlur: true)
                    ->afterStateUpdated(fn (Set $set, ?string $state, string $operation) => $operation === 'create' ? $set('slug', Str::slug((string) $state)) : null),
                TextInput::make('slug')->label('Endereço')->prefix('/galeria/')->required()->alphaDash()->maxLength(150)->unique(ignoreRecord: true),
                DatePicker::make('event_date')->label('Data do evento'),
                Toggle::make('is_published')->label('Publicado no site')->default(true)->inline(false),
                Textarea::make('description')->label('Descrição')->rows(2)->maxLength(1000)->columnSpanFull(),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('sort')
            ->reorderable('sort')
            ->columns([
                ImageColumn::make('cover.image')->label('')->disk('site')->imageHeight(44)->imageWidth(66),
                TextColumn::make('name')->label('Álbum')->searchable()->weight('medium'),
                TextColumn::make('event_date')->label('Data')->date('d/m/Y')->placeholder('—'),
                TextColumn::make('photos_count')->label('Fotos')->counts('photos'),
                ToggleColumn::make('is_published')->label('No site'),
            ])
            ->recordActions([EditAction::make()]);
    }

    public static function getRelations(): array
    {
        return [RelationManagers\PhotosRelationManager::class];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListGalleryAlbums::route('/'),
            'create' => Pages\CreateGalleryAlbum::route('/novo'),
            'edit' => Pages\EditGalleryAlbum::route('/{record}'),
        ];
    }
}
