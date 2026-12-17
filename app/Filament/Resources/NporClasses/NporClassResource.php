<?php

namespace App\Filament\Resources\NporClasses;

use App\Filament\Concerns\UploadsImages;
use App\Models\GalleryAlbum;
use App\Models\NporClass;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;
use UnitEnum;

/**
 * Turmas do NPOR (página /turmas). Uma por ano de formação. Os associados entram na
 * contagem pelo "Ano do NPOR" do cadastro; o site mostra só quantos são, não os nomes.
 */
class NporClassResource extends Resource
{
    use UploadsImages;

    protected static ?string $model = NporClass::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedAcademicCap;

    protected static string|UnitEnum|null $navigationGroup = 'Conteúdo do site';

    protected static ?string $modelLabel = 'turma do NPOR';

    protected static ?string $pluralModelLabel = 'turmas do NPOR';

    protected static ?string $slug = 'turmas';

    protected static ?int $navigationSort = 4;

    protected static ?string $recordTitleAttribute = 'year';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make()->columns(2)->schema([
                TextInput::make('year')->label('Ano de formação')->required()->numeric()->length(4)
                    ->minValue(1940)->maxValue((int) date('Y'))->unique(ignoreRecord: true)
                    ->helperText('Os associados com este "Ano do NPOR" no cadastro entram na contagem da turma.'),
                TextInput::make('name')->label('Denominação ou patrono')->maxLength(120)->placeholder('Ex.: Turma Tiradentes'),
                static::imageUpload('photo', 'Foto da turma', 'turmas')->columnSpanFull()
                    ->helperText('Foto de formatura ou do grupo, na horizontal.'),
                Textarea::make('description')->label('Texto')->rows(3)->maxLength(1500)->columnSpanFull()
                    ->placeholder('Ex.: comandante do NPOR, número de formandos, fatos marcantes da turma.'),
                Select::make('gallery_album_id')->label('Álbum da galeria')
                    ->options(fn () => GalleryAlbum::query()->orderByDesc('event_date')->pluck('name', 'id'))
                    ->searchable()->placeholder('Nenhum')
                    ->helperText('Opcional: mostra o link "Fotos da turma".'),
                Toggle::make('is_published')->label('Publicada no site')->default(true)->inline(false)
                    ->helperText('Desligada, a turma some da página, mesmo com associados.'),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('year', 'desc')
            ->columns([
                ImageColumn::make('photo')->label('')->disk('site')->imageHeight(44)->imageWidth(66),
                TextColumn::make('year')->label('Ano')->sortable()->weight('bold'),
                TextColumn::make('name')->label('Denominação')->placeholder('—')->searchable(),
                TextColumn::make('active_members_count')->label('Associados ativos')->counts('activeMembers'),
                ToggleColumn::make('is_published')->label('No site'),
            ])
            ->recordActions([EditAction::make(), DeleteAction::make()]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListNporClasses::route('/'),
            'create' => Pages\CreateNporClass::route('/nova'),
            'edit' => Pages\EditNporClass::route('/{record}'),
        ];
    }
}
