<?php

namespace App\Filament\Resources\Documents;

use App\Enums\DocumentVisibility;
use App\Models\Document;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use UnitEnum;

/**
 * Documentos institucionais, em pastas. A visibilidade decide onde aparecem: página Documentos
 * (público), área do associado (só associados) ou só aqui (oculto). Os arquivos ficam fora de
 * public/ e são entregues pela rota documents.file, que confere quem pode abrir.
 */
class DocumentResource extends Resource
{
    protected static ?string $model = Document::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedDocumentText;

    protected static string|UnitEnum|null $navigationGroup = 'Memória';

    protected static ?string $modelLabel = 'documento';

    protected static ?string $pluralModelLabel = 'documentos';

    protected static ?string $slug = 'documentos';

    protected static ?int $navigationSort = 3;

    public static function form(Schema $schema): Schema
    {
        return $schema->columns(2)->components([
            TextInput::make('title')->label('Título')->required()->maxLength(180)->columnSpanFull()
                ->live(onBlur: true)
                ->afterStateUpdated(fn (Set $set, ?string $state, string $operation) => $operation === 'create' ? $set('slug', Str::slug((string) $state)) : null),
            TextInput::make('slug')->label('Identificador')->required()->alphaDash()->maxLength(190)->unique(ignoreRecord: true)
                ->helperText('Vira o nome do arquivo ao baixar e o endereço do documento.'),
            Select::make('document_folder_id')->label('Pasta')
                ->relationship('folder', 'name', fn (Builder $query) => $query->orderBy('sort'))
                ->required()->native(false)->preload()->searchable()
                ->createOptionForm([TextInput::make('name')->label('Nome da pasta')->required()->maxLength(80)])
                ->createOptionModalHeading('Nova pasta'),
            Textarea::make('summary')->label('Resumo')->rows(2)->maxLength(1000)->columnSpanFull()
                ->helperText('Aparece abaixo do título e entra na busca do site.'),
            FileUpload::make('file')->label('Arquivo')
                ->disk(Document::DISK)->directory(Document::DIRECTORY)->visibility('private')
                ->acceptedFileTypes([
                    'application/pdf', 'image/png', 'image/jpeg', 'image/webp', 'image/svg+xml',
                    'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                    'application/vnd.ms-excel', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                ])
                ->getUploadedFileNameForStorageUsing(fn (TemporaryUploadedFile $file): string => Str::limit(Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)), 80, '')
                    .'-'.Str::lower(Str::random(6)).'.'.Str::lower($file->getClientOriginalExtension()))
                ->maxSize(20480)->previewable(false)
                ->helperText('PDF, imagem, Word ou Excel, até 20 MB. Ou informe um link externo.')
                ->requiredWithout('external_url')
                ->columnSpanFull(),
            TextInput::make('external_url')->label('Link externo')->url()->maxLength(512)->placeholder('https://')->columnSpanFull()
                ->helperText('Para documento hospedado em outro site. Um link externo abre para qualquer pessoa que o tiver, mesmo marcado "Só associados".'),
            Radio::make('visibility')->label('Quem vê')->options(DocumentVisibility::class)
                ->default(DocumentVisibility::Public->value)->required(),
            DatePicker::make('published_on')->label('Data do documento')->default(today())
                ->helperText('Ordena a lista (mais recentes primeiro) e alimenta o filtro por ano.'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('published_on', 'desc')
            ->columns([
                TextColumn::make('title')->label('Título')->searchable(['title', 'summary'])->weight('medium')->wrap()
                    ->description(fn (Document $record) => collect([$record->format(), $record->humanSize()])->filter()->implode(' · ')),
                TextColumn::make('folder.name')->label('Pasta')->badge()->color('gray'),
                TextColumn::make('visibility')->label('Quem vê')->badge(),
                TextColumn::make('published_on')->label('Data')->date('d/m/Y')->sortable()->placeholder('—'),
            ])
            ->filters([
                SelectFilter::make('document_folder_id')->label('Pasta')->relationship('folder', 'name')->preload(),
                SelectFilter::make('visibility')->label('Quem vê')->options(DocumentVisibility::class),
                SelectFilter::make('year')->label('Ano')
                    ->options(fn () => Document::query()->whereNotNull('published_on')->pluck('published_on')
                        ->map->format('Y')->unique()->sortDesc()->mapWithKeys(fn ($year) => [$year => $year])->all())
                    ->query(fn (Builder $query, array $data) => filled($data['value'] ?? null) ? $query->whereYear('published_on', $data['value']) : $query),
            ])
            ->recordActions([
                Action::make('open')->label('Abrir')->icon(Heroicon::OutlinedArrowTopRightOnSquare)->color('gray')
                    ->url(fn (Document $record) => $record->url())->openUrlInNewTab()
                    ->visible(fn (Document $record) => filled($record->url())),
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return ['index' => Pages\ManageDocuments::route('/')];
    }
}
