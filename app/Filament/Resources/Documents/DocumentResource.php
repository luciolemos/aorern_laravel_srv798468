<?php

namespace App\Filament\Resources\Documents;

use App\Enums\DocumentType;
use App\Enums\PublicationStatus;
use App\Models\Document;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Support\Str;
use UnitEnum;

/** Documentos institucionais publicados na página Institucional › Documentos. */
class DocumentResource extends Resource
{
    protected static ?string $model = Document::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedDocumentText;

    protected static string|UnitEnum|null $navigationGroup = 'Conteúdo do site';

    protected static ?string $modelLabel = 'documento';

    protected static ?string $pluralModelLabel = 'documentos';

    protected static ?string $slug = 'documentos';

    protected static ?int $navigationSort = 4;

    public static function form(Schema $schema): Schema
    {
        return $schema->columns(2)->components([
            TextInput::make('title')->label('Título')->required()->maxLength(180)->columnSpanFull()
                ->live(onBlur: true)
                ->afterStateUpdated(fn (Set $set, ?string $state, string $operation) => $operation === 'create' ? $set('slug', Str::slug((string) $state)) : null),
            TextInput::make('slug')->label('Identificador')->required()->alphaDash()->maxLength(190)->unique(ignoreRecord: true),
            Select::make('type')->label('Tipo')->options(DocumentType::class)->default(DocumentType::Outro->value)->required()->native(false),
            Textarea::make('summary')->label('Resumo')->rows(2)->maxLength(1000)->columnSpanFull(),
            FileUpload::make('file')->label('Arquivo')
                ->disk('site')->directory('uploads/documentos')->visibility('public')
                ->acceptedFileTypes(['application/pdf', 'image/png', 'image/jpeg', 'image/svg+xml', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'])
                ->maxSize(20480)->preserveFilenames()
                ->helperText('PDF, imagem ou Word, até 20 MB. Ou informe um link externo.')
                ->requiredWithout('external_url')
                ->columnSpanFull(),
            TextInput::make('external_url')->label('Link externo')->url()->maxLength(512)->placeholder('https://')->columnSpanFull(),
            Select::make('status')->label('Situação')->options(PublicationStatus::class)->default(PublicationStatus::Published->value)->required()->native(false),
            DatePicker::make('published_on')->label('Data do documento')->default(today()),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('sort')
            ->reorderable('sort')
            ->columns([
                TextColumn::make('title')->label('Título')->searchable()->weight('medium')
                    ->description(fn (Document $record) => $record->extension() ?? ($record->external_url ? 'Link externo' : null)),
                TextColumn::make('type')->label('Tipo')->badge()->color('gray'),
                TextColumn::make('status')->label('Situação')->badge(),
                TextColumn::make('published_on')->label('Data')->date('d/m/Y')->placeholder('—'),
            ])
            ->filters([
                SelectFilter::make('type')->label('Tipo')->options(DocumentType::class),
                SelectFilter::make('status')->label('Situação')->options(PublicationStatus::class),
            ])
            ->recordActions([EditAction::make(), DeleteAction::make()]);
    }

    public static function getPages(): array
    {
        return ['index' => Pages\ManageDocuments::route('/')];
    }
}
